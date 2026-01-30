<?php
include 'functions/pagination.php';
include 'functions/convert_nohp.php';
$whereCondition = "";
if(isset($_GET['search']) && !empty($_GET['search'])){
    $search = sani($_GET['search']);
    $whereCondition = " AND (office_name LIKE '%$search%' OR office_telp LIKE '%$search%' OR office_email LIKE '%$search%' OR office_address LIKE '%$search%')";
}
$query = "SELECT * FROM offices WHERE 1=1".$whereCondition;
$pagination = makePagination($con, $query, 10);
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
    <p align="right">
        <button type="button" class="btn shadow-sm btn-sm btn-primary " data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Add New
        </button>
    </p>
    <section class="section">
        <!-- Search Form -->
        <div class="card p-2 mb-1 shadow-sm">
            <form method="GET" action="">
                <input type="hidden" name="hal" value="offices_office-management">
                <div class="row g-1">
                    <div class="col-10">
                        <input type="text" class="form-control form-control-sm mt-0 form-control form-control-sm mt-0-sm" name="search" placeholder="Search..." value="<?= $_GET['search'] ?? '' ?>">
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
                            <th>Nama Kantor</th>
                            <th>Telp Kantor</th>
                            <th>Email Kantor</th>
                            <th>Alamat Kantor</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($pagination['data'] as $row): ?>
                            <tr class="pt-1 pb-1">
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['office_name']) ?></td>
                                <td><?= htmlspecialchars($row['office_telp']) ?></td>
                                <td><?= htmlspecialchars($row['office_email']) ?></td>
                                <td><?= htmlspecialchars($row['office_address']) ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" onclick="upData(
                                        '<?= $row['id'] ?>',
                                        '<?= htmlspecialchars($row['office_name']) ?>',
                                        '<?= htmlspecialchars($row['office_telp']) ?>',
                                        '<?= htmlspecialchars($row['office_email']) ?>',
                                        '<?= htmlspecialchars($row['office_address']) ?>'
                                    )">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="actions/?hal=offices_office-management&delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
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
                <h5 class="modal-title">Add New Office-management</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=offices_office-management" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label mb-0">Nama Kantor</label>
                        <input type="text" class="form-control form-control-sm mt-0" name="office_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-0">Telp Kantor</label>
                        <input type="number" class="form-control form-control-sm mt-0" name="office_telp" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-0">Email Kantor</label>
                        <input type="email" class="form-control form-control-sm mt-0" name="office_email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-0">Alamat Kantor</label>
                        <textarea class="form-control form-control-sm mt-0" name="office_address" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="addData" class="btn btn-sm btn-primary">Save</button>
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
                <h5 class="modal-title">Edit Office-management</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=offices_office-management" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label mb-0">Nama Kantor</label>
                        <input type="text" class="form-control form-control-sm mt-0" name="office_name" id="edit_office_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-0">Telp Kantor</label>
                        <input type="number" class="form-control form-control-sm mt-0" name="office_telp" id="edit_office_telp" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-0">Email Kantor</label>
                        <input type="email" class="form-control form-control-sm mt-0" name="office_email" id="edit_office_email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-0">Alamat Kantor</label>
                        <textarea class="form-control form-control-sm mt-0" name="office_address" id="edit_office_address" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="updateData" class="btn btn-sm btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function upData(id, office_name, office_telp, office_email, office_address) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_office_name').value = office_name;
    document.getElementById('edit_office_telp').value = office_telp;
    document.getElementById('edit_office_email').value = office_email;
    document.getElementById('edit_office_address').value = office_address;
    var editModal = new bootstrap.Modal(document.getElementById('editModal'));
    editModal.show();
}
</script>
