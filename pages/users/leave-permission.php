<?php
include 'functions/pagination.php';

// Get current user info
$currentUserId = $_SESSION['admin']['id'];
$currentUserName = $_SESSION['admin']['fullname'];

// Build query with search
$search = isset($_GET['search']) ? sani($_GET['search']) : '';
$whereClause = "WHERE user_id = '$currentUserId'";
$params = [];
$types = '';

if (!empty($search)) {
    $searchParam = '%' . $search . '%';
    $whereClause .= " AND (description LIKE '$searchParam' OR start_date_leave LIKE '$searchParam' OR end_date_leave LIKE '$searchParam')";
}

$query = "SELECT * FROM leave_permissions $whereClause ORDER BY created_at DESC";
$pagination = makePagination($con, $query, 10);
?>

<!-- Alert Message -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
<?php endif; ?>

<!-- Header Section -->
<div class="page-heading">
    <!-- Action Buttons -->
    <p align="right">
        <button type="button" class="btn shadow-sm btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Ajukan Cuti
        </button>
    </p>
    <section class="section">
        <!-- Search Form -->
        <div class="card p-2 mb-1 shadow-sm">
            <form method="GET" action="">
                <input type="hidden" name="hal" value="users_leave-permission">
                <div class="row g-1">
                    <div class="col-10">
                        <input type="text" class="form-control form-control-sm" name="search" placeholder="Search..." value="<?= $search ?>">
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
                            <th>Tanggal Awal</th>
                            <th>Tanggal Akhir</th>
                            <th>Durasi</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($pagination['data'] as $row): 
                            // Calculate duration
                            $start = new DateTime($row['start_date_leave']);
                            $end = new DateTime($row['end_date_leave']);
                            $duration = $start->diff($end)->days + 1;
                        ?>
                            <tr class="pt-1 pb-1">
                                <td><?= $no++ ?></td>
                                <td><?= date('d/m/Y', strtotime($row['start_date_leave'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($row['end_date_leave'])) ?></td>
                                <td><?= $duration ?> hari</td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td>
                                    <span class="badge bg-success" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#approvalModal<?= $row['id'] ?>">Check Approvals</span>
                                </td>
                                <td>
                                    <?php 
                                        $cekApprovals = querySecure($con, "SELECT * FROM leave_permission_approvals WHERE leave_permission_id = ? AND (status = 'Approve' OR status = 'Reject') ORDER BY step_order ASC", [$row['id']], 's');
                                        if($cekApprovals->num_rows == 0){ 
                                    ?>
                                        <a href="actions/?hal=users_leave-permission&delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pengajuan cuti ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php }else{?>
                                        <?php
                                            // Efficient: 1 query instead of 3
                                            $statusQuery = "SELECT 
                                                COUNT(*) as total,
                                                SUM(CASE WHEN status = 'Approve' THEN 1 ELSE 0 END) as approved,
                                                SUM(CASE WHEN status = 'Reject' THEN 1 ELSE 0 END) as rejected
                                                FROM leave_permission_approvals 
                                                WHERE leave_permission_id = ?";
                                            $statusData = querySecure($con, $statusQuery, [$row['id']], 's')->fetch_assoc();
                                            
                                            if($statusData['rejected'] > 0){
                                                echo '<b class="text-danger">Ditolak</b>';
                                            } elseif($statusData['total'] == $statusData['approved']){
                                                echo '<b class="text-success">Disetujui</b>';
                                            } else {
                                                echo '<b class="text-warning">Dalam Proses</b>';
                                            }
                                        ?>
                                    <?php }?>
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
<?php
    $no = 1;
    foreach ($pagination['data'] as $row): 
        // Calculate duration
        $start = new DateTime($row['start_date_leave']);
        $end = new DateTime($row['end_date_leave']);
        $duration = $start->diff($end)->days + 1;
?>
    <div class="modal fade" id="approvalModal<?= $row['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Approval Details</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                <table class="table-sm table-hover table table-striped" style="font-size: 11px;">
                    <thead>
                        <tr>
                            <th>Roles</th>
                            <th>Office</th>
                            <th>Step Order</th>
                            <th>Status</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $approvals = querySecure($con, "SELECT status, step_order, (SELECT role_name FROM roles WHERE id = leave_permission_approvals.role_id) as role_name, (SELECT office_name FROM offices WHERE id = leave_permission_approvals.office_id) as office_name, leave_permission_approvals.description as descr FROM leave_permission_approvals WHERE leave_permission_id = ?  ORDER BY step_order ASC", [$row['id']], 's');
                        if ($approvals->num_rows > 0) {
                            while ($approval = $approvals->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($approval['role_name']) ?></td>
                                <td><?= htmlspecialchars($approval['office_name']) ?></td>
                                <td>Ke-<?= htmlspecialchars($approval['step_order']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $approval['status'] == 'Approve' ? 'success' : ($approval['status'] == 'Pending' ? 'warning' : 'danger') ?>">
                                        <?= htmlspecialchars($approval['status']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($approval['descr']) ?></td>
                            </tr>
                        <?php 
                            }
                        }
                        ?>
                    </tbody>
                </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>


<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajukan Cuti Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=users_leave-permission" method="POST">
                <div class="modal-body">
                    <div class="alert alert-info alert-sm" style="font-size: 12px;">
                        <i class="bi bi-info-circle"></i> Pengajuan cuti untuk: <strong><?= htmlspecialchars($currentUserName) ?></strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Jenis Cuti</label>
                        <select name="approval_flow_id" class="form-select form-control-sm" id="">
                            <?php 
                                $getFlows = querySecure($con, "SELECT * FROM approval_flows WHERE type = 'Cuti' AND roles LIKE ? AND offices LIKE ?", ['%' . $_SESSION['admin']['role_id'] . '%', '%' . $_SESSION['admin']['office_id'] . '%'], 'ss');
                                if ($getFlows->num_rows > 0) {
                                    while ($flow = mysqli_fetch_assoc($getFlows)) {
                            ?>
                                <option value="<?= htmlspecialchars($flow['id']) ?>"><?= htmlspecialchars($flow['flow_name']) ?></option>
                            <?php
                                    }
                                }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Tanggal Awal Cuti</label>
                        <input type="date" min="<?= date('Y-m-d') ?>" class="form-control form-control-sm" name="start_date_leave" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Tanggal Akhir Cuti</label>
                        <input type="date" min="<?= date('Y-m-d') ?>" class="form-control form-control-sm" name="end_date_leave" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label m-0">Keterangan/Alasan Cuti</label>
                        <textarea class="form-control form-control-sm" name="description" rows="4" placeholder="Masukkan alasan atau keterangan cuti..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <?php 
                        $getSingleFlow = querySecure($con, "SELECT *, COUNT(*) AS jumlah FROM approval_flows WHERE roles LIKE ? AND offices LIKE ?", ['%' . $_SESSION['admin']['role_id'] . '%', '%' . $_SESSION['admin']['office_id'] . '%'], 'ss')->fetch_assoc();
                        if ($getSingleFlow['jumlah'] != 0){
                    ?>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="addData" class="btn btn-primary">Ajukan</button>
                    <?php } else { ?>
                        <div class="alert alert-danger w-100 m-0" role="alert" style="font-size: 12px;">
                            <i class="bi bi-exclamation-triangle"></i> Tidak dapat mengajukan cuti karena tidak ada alur persetujuan yang ditetapkan untuk Anda. Silakan hubungi administrator.
                        </div>
                    <?php } ?>
                </div>
            </form>
        </div>
    </div>
</div>