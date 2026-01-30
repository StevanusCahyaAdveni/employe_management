<?php
include 'functions/pagination.php';
$query = "SELECT * FROM approval_flows";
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

// Get all roles for dropdown
$rolesQuery = "SELECT id, role_name FROM roles ORDER BY role_name ASC";
$rolesResult = mysqli_query($con, $rolesQuery);
$roles = [];
if ($rolesResult) {
    while ($role = mysqli_fetch_assoc($rolesResult)) {
        $roles[] = $role;
    }
}
?>

<!-- Alert Message -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
<?php endif; ?>

<!-- Header Section -->
<div class="page-heading">
    <!-- Action Buttons -->
    <p align="right" class="mb-1">
        <button type="button" class="btn shadow-sm btn-sm btn-primary " data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Add New
        </button>
    </p>
    <section class="section">
        <!-- Search Form -->
        <div class="card p-2 mb-1 shadow-sm">
            <form method="GET" action="">
                <input type="hidden" name="hal" value="offices_approval-flows">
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
                            <th>Nama Flow</th>
                            <th>Tipe Flow</th>
                            <th>Kantor yang Menggunakan</th>
                            <th>Role yang Menggunakan</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($pagination['data'] as $row): ?>
                            <tr class="pt-1 pb-1">
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['flow_name']) ?></td>
                                <td><?= htmlspecialchars($row['type']) ?></td>
                                <td>
                                    <?php
                                    $officeIds = json_decode($row['offices'], true);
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
                                    <?php
                                    $roleIds = json_decode($row['roles'], true);
                                    if (!empty($roleIds) && is_array($roleIds)) {
                                        $roleNames = [];
                                        foreach ($roleIds as $roleId) {
                                            foreach ($roles as $role) {
                                                if ($role['id'] === $roleId) {
                                                    $roleNames[] = $role['role_name'];
                                                    break;
                                                }
                                            }
                                        }
                                        if (!empty($roleNames)) {
                                            foreach ($roleNames as $roleName) {
                                                echo '<span class="badge bg-success me-1 mb-1" style="font-size: 11px;">' . htmlspecialchars($roleName) . '</span><br>';
                                            }
                                        } else {
                                            echo '<span class="text-muted" style="font-size: 11px;">Tidak ada role</span>';
                                        }
                                    } else {
                                        echo '<span class="text-muted" style="font-size: 11px;">Tidak ada role</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <a href="?hal=offices_approval-flow-detail&detail=<?= $row['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-list-ol"></i></a>
                                    <button type="button" class="btn btn-sm btn-warning" onclick="upData(
                                        '<?= $row['id'] ?>',
                                        '<?= htmlspecialchars($row['flow_name']) ?>',
                                        '<?= htmlspecialchars($row['offices']) ?>',
                                        '<?= htmlspecialchars($row['roles']) ?>',
                                        '<?= htmlspecialchars($row['type']) ?>'
                                    )">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="actions/?hal=offices_approval-flows&delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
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
                <h5 class="modal-title">Add New Approval Flow</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=offices_approval-flows" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label m-0">Nama Flow</label>
                        <input type="text" class="form-control form-control-sm" name="flow_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Tipe Flow</label>
                        <select name="type" class="form-select form-select-sm" id="" required>
                            <option value="" hidden>Pilih Tipe Flow</option>
                            <option value="Cuti">Cuti</option>
                            <option value="Luar Cuti">Luar Cuti</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Kantor yang Menggunakan</label>
                        <select class="form-select" name="offices[]" id="offices_add" multiple required>
                            <?php foreach ($offices as $office): ?>
                                <option value="<?= $office['id'] ?>"><?= htmlspecialchars($office['office_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih satu atau lebih kantor</small>
                    </div>
                    <div class="mt-2 d-none">
                        <strong class="text-muted" style="font-size: 13px;">Kantor yang dipilih:</strong>
                        <div id="selectedOfficesListAdd" class="mt-2">
                            <span class="text-muted">Belum ada kantor dipilih</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Role yang Menggunakan</label>
                        <select class="form-select" name="roles[]" id="roles_add" multiple required>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>"><?= htmlspecialchars($role['role_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih satu atau lebih role</small>
                    </div>
                    <div class="mt-2 d-none">
                        <strong class="text-muted" style="font-size: 13px;">Role yang dipilih:</strong>
                        <div id="selectedRolesListAdd" class="mt-2">
                            <span class="text-muted">Belum ada role dipilih</span>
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
                <h5 class="modal-title">Edit Approval Flow</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=offices_approval-flows" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label m-0">Nama Flow</label>
                        <input type="text" class="form-control form-control-sm" name="flow_name" id="edit_flow_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Tipe Flow</label>
                        <select name="type" class="form-select form-select-sm" id="edit_type" required>
                            <option value="" hidden>Pilih Tipe Flow</option>
                            <option value="Cuti">Cuti</option>
                            <option value="Luar Cuti">Luar Cuti</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Kantor yang Menggunakan</label>
                        <select class="form-select" name="offices[]" id="offices_edit" multiple required>
                            <?php foreach ($offices as $office): ?>
                                <option value="<?= $office['id'] ?>"><?= htmlspecialchars($office['office_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih satu atau lebih kantor</small>
                    </div>
                    <div class="mt-2 d-none">
                        <strong class="text-muted" style="font-size: 13px;">Kantor yang dipilih:</strong>
                        <div id="selectedOfficesListEdit" class="mt-2">
                            <span class="text-muted">Belum ada kantor dipilih</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Role yang Menggunakan</label>
                        <select class="form-select" name="roles[]" id="roles_edit" multiple required>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>"><?= htmlspecialchars($role['role_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih satu atau lebih role</small>
                    </div>
                    <div class="mt-2 d-none">
                        <strong class="text-muted" style="font-size: 13px;">Role yang dipilih:</strong>
                        <div id="selectedRolesListEdit" class="mt-2">
                            <span class="text-muted">Belum ada role dipilih</span>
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
            // Initialize for Add Modal - Offices
            $('#offices_add').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih kantor...',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#addModal')
            });

            // Initialize for Add Modal - Roles
            $('#roles_add').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih role...',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#addModal')
            });

            // Initialize for Edit Modal - Offices
            $('#offices_edit').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih kantor...',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#editModal')
            });

            // Initialize for Edit Modal - Roles
            $('#roles_edit').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih role...',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#editModal')
            });
        }

        // Update selected offices display for Add Modal
        $('#offices_add').on('change', function() {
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
        $('#offices_edit').on('change', function() {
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

        // Update selected roles display for Add Modal
        $('#roles_add').on('change', function() {
            const selectedOptions = $(this).select2('data');
            const listDiv = $('#selectedRolesListAdd');

            if (selectedOptions.length === 0) {
                listDiv.html('<span class="text-muted">Belum ada role dipilih</span>');
            } else {
                let badges = '';
                selectedOptions.forEach(function(option) {
                    badges += '<span class="badge bg-primary me-1 mb-1">' + option.text + '</span>';
                });
                listDiv.html(badges);
            }
        });

        // Update selected roles display for Edit Modal
        $('#roles_edit').on('change', function() {
            const selectedOptions = $(this).select2('data');
            const listDiv = $('#selectedRolesListEdit');

            if (selectedOptions.length === 0) {
                listDiv.html('<span class="text-muted">Belum ada role dipilih</span>');
            } else {
                let badges = '';
                selectedOptions.forEach(function(option) {
                    badges += '<span class="badge bg-primary me-1 mb-1">' + option.text + '</span>';
                });
                listDiv.html(badges);
            }
        });

        // Re-initialize when modals are shown
        $('#addModal, #editModal').on('shown.bs.modal', function() {
            initializeAllSelect2();
        });

        // Edit data function
        window.upData = function(id, flow_name, offices, roles, type) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_flow_name').value = flow_name;
            document.getElementById('edit_type').value = type;

            try {
                const officesArray = JSON.parse(offices);
                $('#offices_edit').val(officesArray).trigger('change');
            } catch (e) {
                $('#offices_edit').val([]).trigger('change');
            }

            try {
                const rolesArray = JSON.parse(roles);
                $('#roles_edit').val(rolesArray).trigger('change');
            } catch (e) {
                $('#roles_edit').val([]).trigger('change');
            }

            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        };

    })(jQuery);
</script>
