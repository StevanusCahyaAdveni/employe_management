<div>
    <?php
    $date_start = isset($_GET['date_start']) ? $_GET['date_start'] : date('Y-m-01');
    $date_end = isset($_GET['date_end']) ? $_GET['date_end'] : date('Y-m-d');
    $key = isset($_GET['key']) ? sani($_GET['key']) : '';
    $office = isset($_GET['office']) ? sani($_GET['office']) : 'All';
    $working_times = isset($_GET['working_times']) ? sani($_GET['working_times']) : 'All';
    ?>
    <div class="card shadow p-2 mb-1">
        <form method="get">
            <div class="row g-1">
                <input type="hidden" name="hal" value="users_presences-history" id="">
                <div class="col-6">
                    <input type="text" placeholder="Dari Tanggal" name="date_start" onfocus="this.type='date'" onblur="this.type='text'" class="form-control form-control-sm" id="" value="<?= isset($_GET['date_start']) ? sani($_GET['date_start']) : '' ?>">
                </div>
                <div class="col-6">
                    <input type="text" placeholder="Sampai Tanggal" name="date_end" onfocus="this.type='date'" onblur="this.type='text'" class="form-control form-control-sm" id="" value="<?= isset($_GET['date_end']) ? sani($_GET['date_end']) : '' ?>">
                </div>
                <div class="col-4">
                    <input type="text" placeholder="Cari..." name="key" class="form-control form-control-sm" id="" value="<?= isset($_GET['key']) ? sani($_GET['key']) : '' ?>">
                </div>
                <div class="col-4">
                    <select name="office" class="form-select form-select-sm" id="">
                        <option value="All" hidden>All Office</option>
                        <?php
                        $officeQuery = "SELECT id, office_name FROM offices ORDER BY office_name ASC";
                        $officeResult = querySecure($con, $officeQuery, [], '');
                        while ($officeRow = mysqli_fetch_assoc($officeResult)) {
                            $selected = ($officeRow['id'] == $office) ? 'selected' : '';
                            echo "<option value='" . $officeRow['id'] . "' $selected>" . htmlspecialchars($officeRow['office_name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-4">
                    <select name="working_times" class="form-select form-select-sm" id="">
                        <option value="All" hidden>All Jam Kerja</option>
                        <?php
                        $workingTimeQuery = "SELECT id, working_time_name FROM working_times ORDER BY working_time_name ASC";
                        $workingTimeResult = querySecure($con, $workingTimeQuery, [], '');
                        while ($workingTimeRow = mysqli_fetch_assoc($workingTimeResult)) {
                            $selected = ($workingTimeRow['id'] == $working_times) ? 'selected' : '';
                            echo "<option value='" . $workingTimeRow['id'] . "' $selected>" . htmlspecialchars($workingTimeRow['working_time_name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-8 col-md-10">

                </div>
                <div class="col-4 col-md-2">
                    <button class="btn btn-primary btn-sm w-100" name="search">Submit</button>
                </div>
            </div>
        </form>
    </div>
    <?php
    $whereClauses = "";
    if ($key != '') {
        $whereClauses .= " AND (u.fullname LIKE '%$key%' OR u.email LIKE '%$key%')";
    }
    if ($office != 'All') {
        $whereClauses .= " AND o.id = '$office'";
    }
    if ($working_times != 'All') {
        $whereClauses .= " AND w.id = '$working_times'";
    }
    if ($date_start != '' && $date_end != '') {
        $whereClauses .= " AND DATE_FORMAT(a.created_at, '%Y-%m-%d') BETWEEN '$date_start' AND '$date_end'";
    }
    $query = "SELECT a.*, u.fullname, u.email, o.office_name, w.working_time_name, w.time_start, w.time_end, COUNT(CASE WHEN a.tipe = 'Datang' THEN 1 ELSE NULL END) AS jumlah_masuk, COUNT(CASE WHEN a.tipe = 'Pulang' THEN 1 ELSE NULL END) AS jumlah_pulang
                  FROM presences a
                  JOIN users u ON a.user_id = u.id
                  JOIN offices o ON a.office_id = o.id
                  JOIN working_times w ON a.working_time_id = w.id
                  WHERE 1=1 $whereClauses
                  GROUP BY u.id ORDER BY a.created_at DESC";
    ?>
    <div class="card shadow p-2 ">
        <div class="table-responsive">
            <table class="table table-sm table-hover table-striped" style="font-size: 12px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Office</th>
                        <th>Jam Kerja</th>
                        <th>Jumlah Masuk</th>
                        <th>Jumlah Pulang</th>
                        <th>Masuk Keluar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'functions/pagination.php';
                    $no = 1;
                    $pagination = makePagination($con, $query, 20);
                    // End searching Mecanism
                    foreach ($pagination['data'] as $data) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $data['fullname']; ?></td>
                            <td><?= $data['office_name']; ?></td>
                            <td><?= $data['working_time_name']; ?><br>(<?= $data['time_start']; ?> - <?= $data['time_end']; ?>)</td>
                            <td>
                                <span class="badge bg-success" style="font-size: 12px;" data-bs-toggle="modal" onclick="upData('Datang', '<?= $data['user_id'] ?>', '<?= $date_start ?>', '<?= $date_end ?>')" data-bs-target="#jumlahDatang">
                                    <?= $data['jumlah_masuk']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-danger" style="font-size: 12px;" data-bs-toggle="modal" onclick="upData('Pulang', '<?= $data['user_id'] ?>', '<?= $date_start ?>', '<?= $date_end ?>')" data-bs-target="#jumlahDatang">
                                    <?= $data['jumlah_pulang']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-warning" data-bs-toggle="modal" style="font-size: 12px;" data-bs-target="#showAll" onclick="upData('All', '<?= $data['user_id'] ?>', '<?= $date_start ?>', '<?= $date_end ?>')">
                                    <i class="bi bi-eye"> Lihat All</i>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <br>
        <?= showPagination($pagination['total_pages'], $pagination['current_page']); ?>
    </div>
    <!-- Modal Datang -->
    <script>
        function upData(tipe, user_id, date_start, date_end) {
            const modalTitle = document.getElementById('staticBackdropLabel');
            const modalBody = document.querySelector('.modal-body');

            modalTitle.textContent = 'presences ' + tipe + ' Details';

            if (tipe == '') {
                document.getElementById('showDetailAbsen').innerHTML = '';
            } else {
                document.getElementById('showDetailAbsen').innerHTML = '<iframe src="pages/users/presences-history-raw.php?tipe=' + tipe + '&user_id=' + user_id + '&date_start=' + date_start + '&date_end=' + date_end + '" style="width:100%; height:400px; border:none;"></iframe>';
                if (tipe == 'All') {
                    document.getElementById('showAllDatang').innerHTML = '<iframe src="pages/users/presences-history-raw.php?tipe=Datang&user_id=' + user_id + '&date_start=' + date_start + '&date_end=' + date_end + '" style="width:100%; height:400px; border:none;"></iframe>';
                    document.getElementById('showAllPulang').innerHTML = '<iframe src="pages/users/presences-history-raw.php?tipe=Pulang&user_id=' + user_id + '&date_start=' + date_start + '&date_end=' + date_end + '" style="width:100%; height:400px; border:none;"></iframe>';
                }
            }
        }
    </script>
    <div class="modal fade" id="jumlahDatang" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel"></h1>
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>
                <div class="modal-body">
                    <div id="showDetailAbsen">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="upData('','','','')">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal All -->
    <div class="modal fade" id="showAll" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Detail Pulang</h1>
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>
                <div class="modal-body">
                    <div class="row g-1">
                        <div class="col-6">
                            <div id="showAllDatang">

                            </div>
                        </div>
                        <div class="col-6">
                            <div id="showAllPulang">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="upData('','','','')">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>
</div>