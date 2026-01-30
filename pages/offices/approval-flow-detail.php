<?php
include 'functions/pagination.php';

$flowId = sani($_GET['detail']);
$single = querySecure($con, "SELECT * FROM approval_flows WHERE id = ?", [$flowId], 's')->fetch_assoc();

if (!$single) {
    header('Location: index.php?hal=offices_approval-flows');
    exit;
}

// Get approval flow details
$query = "SELECT * FROM approval_flow_details WHERE approval_flow_id = '$flowId' ORDER BY step_order ASC";
$pagination = makePagination($con, $query, 10);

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
    <!-- Back Button -->
    <p align="between" class="mb-2">
        <a href="index.php?hal=offices_approval-flows" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button type="button" class="btn shadow-sm btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Tambah Step
        </button>
    </p>
    
    <!-- Flow Details Card -->
    <div class="card shadow p-3 mb-2">
        <div class="row">
            <div class="col-md-6">
                <h5 class="card-title mb-0">Detail Approval Flow</h5>
                <h6 class="mt-0">
                    <?= htmlspecialchars($single['flow_name']) ?> (<?= htmlspecialchars($single['type']) ?>)
                </h6>
            </div>
        </div>
    </div>

    <section class="section">
        <!-- Add Button -->

        <!-- Data Table -->
        <div class="card p-2 mb-1 shadow-sm">
            <div class="table-responsive">
                <table class="table table-sm table-hover table-striped" style="font-size: 12px;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Langkah Ke</th>
                            <th>Role Penyetuju</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($pagination['data'] as $row): 
                            $roleName = '';
                            foreach ($roles as $role) {
                                if ($role['id'] === $row['role_id']) {
                                    $roleName = $role['role_name'];
                                    break;
                                }
                            }
                        ?>
                            <tr class="pt-1 pb-1">
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['step_order']) ?></td>
                                <td>
                                    <span class="badge bg-info"><?= htmlspecialchars($roleName) ?></span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" onclick="upData(
                                        '<?= $row['id'] ?>',
                                        '<?= htmlspecialchars($row['step_order']) ?>',
                                        '<?= $row['role_id'] ?>'
                                    )">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="actions/?hal=offices_approval-flow-detail&delete=<?= $row['id'] ?>&flowId=<?= $flowId ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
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
                <h5 class="modal-title">Tambah Step Persetujuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=offices_approval-flow-detail" method="POST">
                <input type="hidden" name="approval_flow_id" value="<?= $flowId ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label m-0">Langkah Ke (Step Order)</label>
                        <input type="number" class="form-control form-control-sm" name="step_order" placeholder="Contoh: 1, 2, 3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Role Penyetuju</label>
                        <select class="form-select form-select-sm" name="role_id" id="role_id_add" required>
                            <option value="" hidden>Pilih Role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>"><?= htmlspecialchars($role['role_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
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
                <h5 class="modal-title">Edit Step Persetujuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=offices_approval-flow-detail" method="POST">
                <input type="hidden" name="approval_flow_id" value="<?= $flowId ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label m-0">Langkah Ke (Step Order)</label>
                        <input type="number" class="form-control form-control-sm" name="step_order" id="edit_step_order" placeholder="Contoh: 1, 2, 3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Role Penyetuju</label>
                        <select class="form-select form-select-sm" name="role_id" id="edit_role_id" required>
                            <option value="" hidden>Pilih Role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>"><?= htmlspecialchars($role['role_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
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
function upData(id, step_order, role_id) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_step_order').value = step_order;
    document.getElementById('edit_role_id').value = role_id;
    var editModal = new bootstrap.Modal(document.getElementById('editModal'));
    editModal.show();
}
</script>