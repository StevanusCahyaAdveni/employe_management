<?php
include 'functions/pagination.php';
// include 'functions/getallmenu.php';

// Get all menus for select2
$allMenus = getAllMenuForSelect2();
$allMenusJson = json_encode($allMenus);

// Debug: uncomment untuk test
// echo '<pre>'; var_dump($allMenus); echo '</pre>'; die();

$whereClause = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = sani($_GET['search']);
    $whereClause = " AND (role_name LIKE '%$search%')";
}
$query = "SELECT * FROM roles WHERE 1=1" . $whereClause;
$pagination = makePagination($con, $query, 10);
?>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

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
                <input type="hidden" name="hal" value="users_role-management">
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
                            <th>Nama Role</th>
                            <th>Akses</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($pagination['data'] as $row): ?>
                            <tr class="pt-1 pb-1">
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['role_name']) ?></td>
                                <td>
                                    <?php
                                    $aksesArray = json_decode($row['role_akses'], true);
                                    if (is_array($aksesArray)) {
                                        $aksesLabels = [];
                                        foreach ($allMenus as $menu) {
                                            if (in_array($menu['id'], $aksesArray)) {
                                                $aksesLabels[] = $menu['text'];
                                            }
                                        }
                                        echo implode(', ', $aksesLabels);
                                    } else {
                                        echo htmlspecialchars($row['role_akses']);
                                    }
                                    ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" onclick="upData(
                                        '<?= $row['id'] ?>',
                                        '<?= htmlspecialchars($row['role_name'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($row['role_akses'], ENT_QUOTES) ?>'
                                    )">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="actions/?hal=users_role-management&delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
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
                <h5 class="modal-title">Add New Role-management</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=users_role-management" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Role</label>
                        <input type="text" class="form-control" name="role_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Akses Menu</label>
                        <select class="form-select" name="role_akses[]" id="add_role_akses" multiple required>
                        </select>
                        <small class="text-muted">Pilih menu yang bisa diakses oleh role ini</small>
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
                <h5 class="modal-title">Edit Role-management</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=users_role-management" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Role</label>
                        <input type="text" class="form-control" name="role_name" id="edit_role_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Akses Menu</label>
                        <select class="form-select" name="role_akses[]" id="edit_role_akses" multiple required>
                        </select>
                        <small class="text-muted">Pilih menu yang bisa diakses oleh role ini</small>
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

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Menu data from PHP
    const allMenus = <?= $allMenusJson ?>;

    // Debug: cek apakah data ada
    console.log('All Menus:', allMenus);
    console.log('Total menus:', allMenus.length);

    // Initialize Select2 when document ready
    $(document).ready(function() {
        // Initialize Add Modal Select2
        $('#add_role_akses').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#addModal'),
            placeholder: 'Pilih menu...',
            allowClear: true,
            data: allMenus,
            width: '100%'
        });

        // Initialize Edit Modal Select2
        $('#edit_role_akses').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#editModal'),
            placeholder: 'Pilih menu...',
            allowClear: true,
            data: allMenus,
            width: '100%'
        });

        console.log('Select2 initialized');
    });

    function upData(id, role_name, role_akses) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_role_name').value = role_name;

        // Parse role_akses (bisa JSON array atau string)
        let aksesArray = [];
        try {
            aksesArray = JSON.parse(role_akses);
            if (!Array.isArray(aksesArray)) {
                aksesArray = [];
            }
        } catch (e) {
            // Jika bukan JSON, split by comma
            aksesArray = role_akses.split(',').map(s => s.trim()).filter(s => s);
        }

        // Set Select2 value
        $('#edit_role_akses').val(aksesArray).trigger('change');

        var editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }
</script>