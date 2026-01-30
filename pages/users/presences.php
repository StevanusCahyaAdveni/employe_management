<?php
include 'functions/pagination.php';

// Get current user ID from session
$current_user_id = $_SESSION['user_id'] ?? '';

// Filter by current user
$query = "SELECT * FROM presences WHERE user_id = '$current_user_id' ORDER BY created_at DESC";
$pagination = makePagination($con, $query, 10);

// Get jam kerja list for dropdown
$jam_kerja_query = "SELECT * FROM working_times WHERE office_ids LIKE '%{$_SESSION['admin']['office_id']}%'";
$jam_kerja_result = mysqli_query($con, $jam_kerja_query);

// Get user's instansi
$user_query = "SELECT office_id FROM users WHERE id = '$current_user_id'";
$user_result = mysqli_query($con, $user_query);
$user_data = mysqli_fetch_assoc($user_result);
$user_instansi = $user_data['office_id'] ?? '';

// Check today's attendance to auto-select type
$today = date('Y-m-d');
$today_absen_query = "SELECT tipe FROM presences 
                      WHERE user_id = '$current_user_id' 
                      AND DATE(created_at) = '$today' 
                      ORDER BY created_at DESC 
                      LIMIT 1";
$today_absen_result = mysqli_query($con, $today_absen_query);
$today_absen = mysqli_fetch_assoc($today_absen_result);

// Determine auto-select tipe
if ($today_absen) {
    // If last attendance today was "Datang", auto-select "Pulang"
    // If last attendance today was "Pulang", auto-select "Datang"
    $auto_select_tipe = ($today_absen['tipe'] == 'Datang') ? 'Pulang' : 'Datang';
} else {
    // No attendance today, auto-select "Datang"
    $auto_select_tipe = 'Datang';
}
?>

<!-- Header Section -->
<div class="page-heading">
    <!-- presences Form -->
    <section class="section">
        <?php if (!isset($_GET['riwayatUser'])) { ?>
            <div class="card shadow-sm mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Form presences</h5>
                    <a href="?hal=users_presences&riwayatUser" class="btn btn-sm btn-primary"><i class="bi bi-list-columns-reverse"></i> Riwayat</a>
                </div>
                <div class="card-body">
                    <form action="actions/?hal=users_presences" method="POST" id="presencesForm" enctype="multipart/form-data">
                        <div class="row">
                            <!-- Camera Section -->
                            <div class="col-md-6">
                                <center>
                                    <div class="mb-3">
                                        <label class="form-label">Foto presences</label>
                                        <div class="text-center">
                                            <video id="camera" width="100%" height="300" autoplay style="border: 2px solid #ddd; border-radius: 8px; display: none;"></video>
                                            <canvas id="canvas" width="640" height="480" style="border: 2px solid #ddd; border-radius: 8px; display: none;"></canvas>
                                            <img id="preview" src="" style="max-width: 100%; width: 100%; height: 300px; border: 2px solid #ddd; border-radius: 8px; display: none; object-fit: cover; margin: 0 auto;">
                                        </div>
                                        <div class="mt-2 text-center">
                                            <button type="button" class="btn btn-primary btn-sm" id="startCamera">
                                                <i class="bi bi-camera"></i> Buka Kamera
                                            </button>
                                            <button type="button" class="btn btn-info btn-sm" id="switchCamera" style="display: none;">
                                                <i class="bi bi-arrow-repeat"></i> Balik Kamera
                                            </button>
                                            <button type="button" class="btn btn-success btn-sm" id="captureBtn" style="display: none;">
                                                <i class="bi bi-camera-fill"></i> Ambil Foto
                                            </button>
                                            <button type="button" class="btn btn-warning btn-sm" id="retakeBtn" style="display: none;">
                                                <i class="bi bi-arrow-clockwise"></i> Ulangi
                                            </button>
                                        </div>
                                        <input type="hidden" name="foto_base64" id="fotoBase64" required>
                                        <small class="text-danger" id="fotoError" style="display: none;">Foto wajib diambil!</small>
                                    </div>
                                </center>
                            </div>

                            <!-- Form Fields -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Jam Kerja</label>
                                    <select class="form-control" name="jam_kerja_id" id="jamKerjaSelect" required>
                                        <option value="">-- Pilih Jam Kerja --</option>
                                        <?php while ($jk = mysqli_fetch_assoc($jam_kerja_result)): ?>
                                            <option value="<?= $jk['id'] ?>" data-jam="<?= $jk['time_start'] ?> - <?= $jk['time_end'] ?>">
                                                <?= $jk['time_start'] . ' - ' . $jk['time_end'] ?> (<?= $jk['working_time_name'] ?>)
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                    <input type="hidden" name="jam_kerja" id="jamKerja">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tipe presences</label>
                                    <select class="form-control" name="tipe" required>
                                        <option value="">-- Pilih Tipe --</option>
                                        <option value="Datang" <?= ($auto_select_tipe == 'Datang') ? 'selected' : '' ?>>Datang</option>
                                        <option value="Pulang" <?= ($auto_select_tipe == 'Pulang') ? 'selected' : '' ?>>Pulang</option>
                                    </select>
                                    <small class="text-muted">
                                        <?php if ($today_absen): ?>
                                            <i class="bi bi-info-circle"></i> Terakhir absen: <?= $today_absen['tipe'] ?>
                                        <?php else: ?>
                                            <i class="bi bi-info-circle"></i> Belum ada presences hari ini
                                        <?php endif; ?>
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Lokasi</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="locationText" readonly placeholder="Mencari lokasi...">
                                        <button type="button" class="btn btn-outline-secondary" id="getLocation">
                                            <i class="bi bi-geo-alt"></i>
                                        </button>
                                    </div>
                                    <input type="hidden" name="lat" id="latitude" required>
                                    <input type="hidden" name="long" id="longitude" required>
                                    <small class="text-danger" id="locationError" style="display: none;">Lokasi wajib ditemukan!</small>
                                    <small class="text-muted" id="locationHint">Lokasi akan dideteksi otomatis</small>
                                </div>

                                <input type="hidden" name="user_id" value="<?= $current_user_id ?>">
                                <input type="hidden" name="office_id" value="<?= $user_instansi ?>">
                                <input type="hidden" name="jam_check" id="jamCheck">

                                <div class="mt-4">
                                    <button type="submit" name="addData" class="btn btn-primary w-100" id="submitBtn">
                                        <i class="bi bi-check-circle"></i> Submit presences
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php } elseif (isset($_GET['riwayatUser'])) { ?>
            <!-- Riwayat presences -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Riwayat presences</h5>
                        <a href="?hal=users_presences" class="btn btn-sm btn-dark"><i class="bi bi-arrow-left"></i> Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover" style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Jam Kerja</th>
                                    <th>Jam Absen</th>
                                    <th>Tipe</th>
                                    <th>Foto</th>
                                    <th>Lokasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = ($pagination['current_page'] - 1) * 10 + 1;
                                if (count($pagination['data']) > 0):
                                    foreach ($pagination['data'] as $row):
                                        // Format jam ke TIME format
                                        $jam_kerja = date('H:i:s', strtotime($row['working_time']));
                                        $jam_check = date('H:i:s', strtotime($row['time_check']));

                                        // Tentukan warna badge berdasarkan ketepatan waktu
                                        // Jika jam_check > jam_kerja = terlambat (merah)
                                        // Jika jam_check <= jam_kerja = tepat waktu/lebih awal (hijau)
                                        $badgeColor = (strtotime($jam_check) > strtotime($jam_kerja)) ? 'bg-danger' : 'bg-success';
                                ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                            <td><?= $jam_kerja ?></td>
                                            <td>
                                                <span class="badge <?= $badgeColor ?>"><?= $jam_check ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $row['tipe'] == 'Datang' ? 'primary' : 'warning' ?>">
                                                    <?= htmlspecialchars($row['tipe']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($row['photo']): ?>
                                                    <img src="<?= $row['photo'] ?>"
                                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; cursor: pointer;">
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="https://www.google.com/maps?q=<?= $row['lat'] ?>,<?= $row['long'] ?>"
                                                    target="_blank" class="btn btn-outline-primary">
                                                    <i class="bi bi-geo-alt"></i> Lihat
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach;
                                else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada riwayat presences</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination -->
                    <?= showPagination($pagination['total_pages'], $pagination['current_page']); ?>
                </div>
            </div>
        <?php } ?>

    </section>
</div>

<script>
    // Camera Variables
    let camera = document.getElementById('camera');
    let canvas = document.getElementById('canvas');
    let preview = document.getElementById('preview');
    let captureBtn = document.getElementById('captureBtn');
    let retakeBtn = document.getElementById('retakeBtn');
    let startCamera = document.getElementById('startCamera');
    let switchCameraBtn = document.getElementById('switchCamera');
    let stream = null;
    let currentFacingMode = 'user'; // 'user' for front, 'environment' for back

    // Check if mobile device
    function isMobileDevice() {
        return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    }

    // Start Camera with specific facing mode
    async function startCameraStream(facingMode) {
        try {
            // Stop existing stream if any
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }

            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    width: {
                        ideal: 1280
                    },
                    height: {
                        ideal: 720
                    },
                    facingMode: facingMode
                }
            });
            camera.srcObject = stream;

            // Mirror video preview hanya untuk kamera depan
            if (facingMode === 'user') {
                camera.style.transform = 'scaleX(-1)';
            } else {
                camera.style.transform = 'scaleX(1)';
            }

            camera.style.display = 'block';
            preview.style.display = 'none';
            captureBtn.style.display = 'inline-block';
            startCamera.style.display = 'none';
            document.getElementById('fotoError').style.display = 'none';

            // Show switch camera button only on mobile
            if (isMobileDevice()) {
                switchCameraBtn.style.display = 'inline-block';
            }
        } catch (err) {
            alert('Tidak dapat mengakses kamera. Pastikan Anda memberikan izin kamera.');
            console.error('Error accessing camera:', err);
        }
    }

    // Start Camera
    startCamera.addEventListener('click', async function() {
        await startCameraStream(currentFacingMode);
    });

    // Switch Camera (front/back)
    switchCameraBtn.addEventListener('click', async function() {
        // Toggle facing mode
        currentFacingMode = (currentFacingMode === 'user') ? 'environment' : 'user';
        await startCameraStream(currentFacingMode);
    });

    // Capture Photo
    captureBtn.addEventListener('click', function() {
        let context = canvas.getContext('2d');
        canvas.width = camera.videoWidth;
        canvas.height = camera.videoHeight;

        // Jika kamera depan, flip horizontal agar foto tidak terbalik
        if (currentFacingMode === 'user') {
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
        }

        // Draw image
        context.drawImage(camera, 0, 0, canvas.width, canvas.height);

        let dataURL = canvas.toDataURL('image/jpeg', 0.8);
        preview.src = dataURL;
        document.getElementById('fotoBase64').value = dataURL;

        // Stop camera
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }

        camera.style.display = 'none';
        preview.style.display = 'block';
        captureBtn.style.display = 'none';
        switchCameraBtn.style.display = 'none';
        retakeBtn.style.display = 'inline-block';
    });

    // Retake Photo
    retakeBtn.addEventListener('click', async function() {
        await startCameraStream(currentFacingMode);
        retakeBtn.style.display = 'none';
        document.getElementById('fotoBase64').value = '';
    });

    // Get Location
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            document.getElementById('locationText').value = 'Geolocation tidak didukung browser';
        }
    }

    function showPosition(position) {
        document.getElementById('latitude').value = position.coords.latitude;
        document.getElementById('longitude').value = position.coords.longitude;
        document.getElementById('locationText').value = `${position.coords.latitude}, ${position.coords.longitude}`;
        document.getElementById('locationError').style.display = 'none';
        document.getElementById('locationHint').style.display = 'block';
    }

    function showError(error) {
        let errorMsg = '';
        switch (error.code) {
            case error.PERMISSION_DENIED:
                errorMsg = "Izin lokasi ditolak";
                break;
            case error.POSITION_UNAVAILABLE:
                errorMsg = "Informasi lokasi tidak tersedia";
                break;
            case error.TIMEOUT:
                errorMsg = "Request timeout";
                break;
            default:
                errorMsg = "Error tidak diketahui";
        }
        document.getElementById('locationText').value = errorMsg;
        document.getElementById('latitude').value = '';
        document.getElementById('longitude').value = '';
    }

    // Auto get location on page load
    window.addEventListener('load', function() {
        getLocation();
    });

    document.getElementById('getLocation').addEventListener('click', function() {
        getLocation();
    });

    // Handle jam kerja selection
    document.getElementById('jamKerjaSelect').addEventListener('change', function() {
        let selectedOption = this.options[this.selectedIndex];
        let jamKerja = selectedOption.getAttribute('data-jam');
        document.getElementById('jamKerja').value = jamKerja || '';
    });

    // Set current time on form submit
    document.getElementById('presencesForm').addEventListener('submit', function(e) {
        // Check if photo is taken
        if (!document.getElementById('fotoBase64').value) {
            e.preventDefault();
            document.getElementById('fotoError').style.display = 'block';
            alert('Silakan ambil foto terlebih dahulu!');
            return false;
        }

        // Check if location is available
        let latitude = document.getElementById('latitude').value;
        let longitude = document.getElementById('longitude').value;

        if (!latitude || !longitude) {
            e.preventDefault();
            document.getElementById('locationError').style.display = 'block';
            document.getElementById('locationHint').style.display = 'none';
            alert('Lokasi belum ditemukan! Pastikan Anda memberikan izin lokasi dan coba lagi.');
            return false;
        }

        // Set current time
        let now = new Date();
        let hours = String(now.getHours()).padStart(2, '0');
        let minutes = String(now.getMinutes()).padStart(2, '0');
        let seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('jamCheck').value = `${hours}:${minutes}:${seconds}`;
    });

    // Cleanup camera on page unload
    window.addEventListener('beforeunload', function() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }
    });
</script>