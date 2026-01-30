<?php
include 'functions/pagination.php';
$query = "SELECT * FROM working_times";
$pagination = makePagination($con, $query, 10);

// Get all offices for dropdown
$officesQuery = "SELECT id, office_name FROM offices ORDER BY office_name ASC";
$officesResult = mysqli_query($con, $officesQuery);
$offices = [];
if ($officesResult) {
    while ($office = mysqli_fetch_assoc($officesResult)) {
        $offices[] = $office;
    }
}
?>

<!-- Alert Message -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['message']);
    unset($_SESSION['message_type']); ?>
<?php endif; ?>

<!-- Header Section -->
<div class="page-heading">
    <!-- Action Buttons -->
    <p align="right">
        <button type="button" class="btn shadow-sm btn-sm btn-primary " data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Add New
        </button>
    </p>
    <section class="section">
        <!-- Search Form -->
        <div class="card p-2 mb-1 shadow-sm">
            <form method="GET" action="">
                <input type="hidden" name="hal" value="offices_working-times-management">
                <div class="row g-1">
                    <div class="col-10">
                        <input type="text" class="form-control form-control-sm" name="search" placeholder="Search..." value="<?= $_GET['search'] ?? '' ?>">
                    </div>
                    <div class="col-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Data Table -->
        <div class="card p-2 mb-1 shadow-sm">
            <div class="table-responsive">
                <table class="table table-sm table-hover table-striped" style="font-size: 12px;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Jam Kerja</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>ID Kantor Kantor</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($pagination['data'] as $row): ?>
                            <tr class="pt-1 pb-1">
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['working_time_name']) ?></td>
                                <td><?= htmlspecialchars($row['time_start']) ?></td>
                                <td><?= htmlspecialchars($row['time_end']) ?></td>
                                <td>
                                    <?php
                                    $officeIds = json_decode($row['office_ids'], true);
                                    if (!empty($officeIds) && is_array($officeIds)) {
                                        $officeNames = [];
                                        foreach ($officeIds as $officeId) {
                                            foreach ($offices as $office) {
                                                if ($office['id'] === $officeId) {
                                                    $officeNames[] = $office['office_name'];
                                                    break;
                                                }
                                            }
                                        }
                                        if (!empty($officeNames)) {
                                            foreach ($officeNames as $officeName) {
                                                echo '<span class="badge bg-info me-1 mb-1" style="font-size: 11px;">' . htmlspecialchars($officeName) . '</span><br>';
                                            }
                                        } else {
                                            echo '<span class="text-muted" style="font-size: 11px;">Tidak ada kantor</span>';
                                        }
                                    } else {
                                        echo '<span class="text-muted" style="font-size: 11px;">Tidak ada kantor</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" onclick="upData(
                                        '<?= $row['id'] ?>',
                                        '<?= htmlspecialchars($row['working_time_name']) ?>',
                                        '<?= htmlspecialchars($row['time_start']) ?>',
                                        '<?= htmlspecialchars($row['time_end']) ?>',
                                        '<?= htmlspecialchars($row['office_ids']) ?>'
                                    )">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="actions/?hal=offices_working-time-management&delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <?= showPagination($pagination['total_pages'], $pagination['current_page']); ?>
        </div>
    </section>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New working-time-management</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=offices_working-time-management" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Jam Kerja</label>
                        <input type="text" class="form-control" name="working_time_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" class="form-control" name="time_start" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" class="form-control" name="time_end" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih Kantor</label>
                        <select class="form-select" name="office_ids[]" id="office_ids_add" multiple required>
                            <?php foreach ($offices as $office): ?>
                                <option value="<?= $office['id'] ?>"><?= htmlspecialchars($office['office_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih satu atau lebih kantor</small>
                    </div>
                    <div class="mt-2">
                        <strong class="text-muted" style="font-size: 13px;">Kantor yang dipilih:</strong>
                        <div id="selectedOfficesListAdd" class="mt-2">
                            <span class="text-muted">Belum ada kantor dipilih</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="addData" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit working-time-management</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=offices_working-time-management" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Jam Kerja</label>
                        <input type="text" class="form-control" name="working_time_name" id="edit_working_time_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" class="form-control" name="time_start" id="edit_time_start" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" class="form-control" name="time_end" id="edit_time_end" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih Kantor</label>
                        <select class="form-select" name="office_ids[]" id="office_ids_edit" multiple required>
                            <?php foreach ($offices as $office): ?>
                                <option value="<?= $office['id'] ?>"><?= htmlspecialchars($office['office_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih satu atau lebih kantor</small>
                    </div>
                    <div class="mt-2">
                        <strong class="text-muted" style="font-size: 13px;">Kantor yang dipilih:</strong>
                        <div id="selectedOfficesListEdit" class="mt-2">
                            <span class="text-muted">Belum ada kantor dipilih</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="updateData" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Kelola Kantor -->
<div class="modal fade" id="officeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="bi bi-building"></i> Kelola Kantor - <span id="office_working_time_name"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=offices_working-time-management" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="office_working_time_id">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Pilih kantor yang akan menggunakan jam kerja ini
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Kantor</label>
                        <select class="form-select" name="office_ids[]" id="office_ids_manage" multiple required style="width: 100%;">
                            <?php foreach ($offices as $office): ?>
                                <option value="<?= $office['id'] ?>"><?= htmlspecialchars($office['office_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Gunakan Ctrl/Cmd untuk memilih lebih dari satu kantor</small>
                    </div>

                    <div class="mt-3">
                        <strong>Kantor yang dipilih:</strong>
                        <div id="selectedOfficesList" class="mt-2">
                            <span class="text-muted">Belum ada kantor dipilih</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="updateOffices" class="btn btn-info">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 42px !important;
    }

    .select2-container--bootstrap-5 .select2-selection--multiple {
        padding: 0.375rem 0.75rem !important;
    }

    .select2-container {
        z-index: 9999 !important;
    }
</style>

<!-- jQuery -->
<script src="assets/vendors/jquery/jquery.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    (function($) {
        'use strict';

        // Initialize Select2 on document ready
        $(document).ready(function() {
            initializeAllSelect2();
        });

        // Function to initialize all Select2
        function initializeAllSelect2() {
            // Initialize for Add Modal
            $('#office_ids_add').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih kantor...',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#addModal')
            });

            // Initialize for Edit Modal
            $('#office_ids_edit').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih kantor...',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#editModal')
            });

            // Initialize for Office Management Modal
            $('#office_ids_manage').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih kantor...',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#officeModal')
            });
        }

        // Update selected offices display
        $('#office_ids_manage').on('change', function() {
            const selectedOptions = $(this).select2('data');
            const listDiv = $('#selectedOfficesList');

            if (selectedOptions.length === 0) {
                listDiv.html('<span class="text-muted">Belum ada kantor dipilih</span>');
            } else {
                let badges = '';
                selectedOptions.forEach(function(option) {
                    badges += '<span class="badge bg-primary me-1 mb-1">' + option.text + '</span>';
                });
                listDiv.html(badges);
            }
        });

        // Update selected offices display for Add Modal
        $('#office_ids_add').on('change', function() {
            const selectedOptions = $(this).select2('data');
            const listDiv = $('#selectedOfficesListAdd');

            if (selectedOptions.length === 0) {
                listDiv.html('<span class="text-muted">Belum ada kantor dipilih</span>');
            } else {
                let badges = '';
                selectedOptions.forEach(function(option) {
                    badges += '<span class="badge bg-success me-1 mb-1">' + option.text + '</span>';
                });
                listDiv.html(badges);
            }
        });

        // Update selected offices display for Edit Modal
        $('#office_ids_edit').on('change', function() {
            const selectedOptions = $(this).select2('data');
            const listDiv = $('#selectedOfficesListEdit');

            if (selectedOptions.length === 0) {
                listDiv.html('<span class="text-muted">Belum ada kantor dipilih</span>');
            } else {
                let badges = '';
                selectedOptions.forEach(function(option) {
                    badges += '<span class="badge bg-warning me-1 mb-1">' + option.text + '</span>';
                });
                listDiv.html(badges);
            }
        });

        // Re-initialize when modals are shown
        $('#addModal, #editModal, #officeModal').on('shown.bs.modal', function() {
            initializeAllSelect2();
        });

        // Show Office Management Modal
        window.showOfficeModal = function(id, workTimeName, officeIds) {
            document.getElementById('office_working_times_id').value = id;
            document.getElementById('office_working_times_name').textContent = workTimeName;

            // Parse and set selected offices
            try {
                const officeIdsArray = JSON.parse(officeIds);
                $('#office_ids_manage').val(officeIdsArray).trigger('change');
            } catch (e) {
                $('#office_ids_manage').val([]).trigger('change');
            }

            const modal = new bootstrap.Modal(document.getElementById('officeModal'));
            modal.show();
        };

        // Edit data function
        window.upData = function(id, working_time_name, time_start, time_end, office_ids) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_working_time_name').value = working_time_name;
            document.getElementById('edit_time_start').value = time_start;
            document.getElementById('edit_time_end').value = time_end;

            try {
                const officeIdsArray = JSON.parse(office_ids);
                $('#office_ids_edit').val(officeIdsArray).trigger('change');
            } catch (e) {
                $('#office_ids_edit').val([]).trigger('change');
            }

            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        };

    })(jQuery);
</script>