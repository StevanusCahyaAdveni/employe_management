<div class="card shadow p-2 mb-1">
    <div class="row g-1">
        <div class="col-12">
            <input type="text" name="key" class="form-control form-control-sm" placeholder="Cari..." id="">
        </div>
        <div class="col-5">
            <input type="text" name="date_start" class="form-control form-control-sm" placeholder="Dari Tanggal" onclick="this.type='date'" onfocus="this.type='date'" onblur="this.type='text'" value="<?= $date_start = isset($_GET['date_start']) ? $_GET['date_start'] : date('Y-m-d', strtotime('2000-01-01')) ?>">
        </div>
        <div class="col-5">
            <input type="text" name="date_end" class="form-control form-control-sm" placeholder="Dari Tanggal" onclick="this.type='date'" onfocus="this.type='date'" onblur="this.type='text'" value="<?= $date_end =isset($_GET['date_end']) ? $_GET['date_end'] : date('Y-m-d') ?>">
        </div>
        <div class="col-2">
            <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
        </div>
    </div>
</div>
<div class="card shadow p-2">
    <div class="table-responsive">
        <table class="table table-sm table-hover table-striped" style="font-size: 12px;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Office</th>
                    <th>Rentan Cuti</th>
                    <th>Deskripsi</th>
                    <th>Approval</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    include 'functions/pagination.php';
                    $whereClause = "AND 1=1 ";
                    if(isset($_GET['key']) && $_GET['key'] !== '') {
                        $key = '%' . sani($_GET['key']) . '%';
                        $whereClause .= "AND (u.username LIKE '%$key%' OR u.fullname LIKE '%$key%' OR o.office_name LIKE '%$key%' OR p.description LIKE '%$key%') ";
                    }
                    if(isset($_GET['office']) && $_GET['office'] !== '') {
                        $office = sani($_GET['office']);
                        $whereClause .= "AND u.office_id = '$office' ";
                    }
                    if(isset($_GET['date_start']) && isset($_GET['date_end'])) {
                        $date_start = sani($_GET['date_start']);
                        $date_end = sani($_GET['date_end']);
                        $whereClause .= "AND DATE_FORMAT(p.created_at, '%Y-%m-%d') BETWEEN '$date_start' AND '$date_end' ";
                    }
                    $query = "SELECT p.*, u.fullname, o.office_name, lp.start_date_leave, lp.end_date_leave, lp.description as leave_description FROM leave_permission_approvals p INNER JOIN leave_permissions lp ON p.leave_permission_id = lp.id INNER JOIN users u ON lp.user_id = u.id JOIN offices o ON u.office_id = o.id WHERE p.role_id = '".$_SESSION['admin']['role_id']."' AND lp.office_id = '".$_SESSION['admin']['office_id']."' $whereClause ORDER BY p.created_at DESC";
                    $no = 1;
                    $pagination= makePagination($con, $query, 10);
                    foreach ($pagination['data'] as $row){
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['fullname'] ?></td>
                    <td><?= $row['office_name'] ?></td>
                    <td>
                        <?= $row['start_date_leave'] ?> to <?= $row['end_date_leave'] ?>
                    </td>
                    <td><?= $row['leave_description'] ?></td>
                    <td>
                        <?php if($row['status'] == 'Pending'){ ?>
                            <?php 
                                $row['step_order'] = (int)$row['step_order'];
                                $prev_step = $row['step_order'] - 1;
                                $query = "SELECT status FROM leave_permission_approvals WHERE leave_permission_id = ? AND step_order = ? LIMIT 1";
                                $prev_step_approval = querySecure($con, $query, [$row['leave_permission_id'], $prev_step], 'si')->fetch_assoc();
                                
                                if($prev_step > 0 && $prev_step_approval) {
                                    if($prev_step_approval['status'] == 'Pending') {
                                        echo '<span class="badge bg-secondary">Menunggu approval step sebelumnya</span>';
                                    } elseif($prev_step_approval['status'] == 'Reject') {
                                        echo '<span class="badge bg-danger">Ditolak pada step sebelumnya</span>';
                                    } else {
                                        echo '<span style="font-size: 12px;" class="badge bg-success" data-bs-toggle="modal" data-bs-target="#approvalModal" onclick="setApprovalData(\'' . $row['id'] . '\', \'Approve\')">Approve</span> ';
                                        echo '<span style="font-size: 12px;" class="badge bg-danger" data-bs-toggle="modal" data-bs-target="#approvalModal" onclick="setApprovalData(\'' . $row['id'] . '\', \'Reject\')">Reject</span>';
                                    }
                                } else {
                                    echo '<span style="font-size: 12px;" class="badge bg-success" data-bs-toggle="modal" data-bs-target="#approvalModal" onclick="setApprovalData(\'' . $row['id'] . '\', \'Approve\')">Approve</span> ';
                                    echo '<span style="font-size: 12px;" class="badge bg-danger" data-bs-toggle="modal" data-bs-target="#approvalModal" onclick="setApprovalData(\'' . $row['id'] . '\', \'Reject\')">Reject</span>';
                                }
                            ?>
                        <?php } else { ?>
                            <span class="badge bg-<?= $row['status'] == 'Approve' ? 'success' : 'danger' ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    <?= showPagination($pagination['total_pages'], $pagination['current_page']); ?>
</div>

<!-- Approval Modal -->
<div class="modal fade" id="approvalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approval Cuti</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="actions/?hal=users_permission-list-office" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="approval_id">
                    <input type="hidden" name="action" id="approval_action">
                    
                    <div class="mb-3">
                        <label class="form-label m-0">Tindakan</label>
                        <div class="alert alert-info mb-3" id="actionAlert" style="font-size: 12px;">
                            <span id="actionText"></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label m-0">Keterangan/Catatan <span class="text-muted">(Opsional)</span></label>
                        <textarea class="form-control form-control-sm" name="description" id="approval_description" rows="4" placeholder="Masukkan catatan atau keterangan..."></textarea>
                        <small class="text-muted">Kolom ini boleh dikosongkan</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="submitApproval" class="btn btn-primary" id="submitBtn">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function setApprovalData(id, action) {
    document.getElementById('approval_id').value = id;
    document.getElementById('approval_action').value = action;
    document.getElementById('approval_description').value = '';
    
    const actionLabel = action === 'Approve' ? 'Setujui' : 'Tolak';
    const actionColor = action === 'Approve' ? 'success' : 'danger';
    const actionAlert = document.getElementById('actionAlert');
    
    actionAlert.className = `alert alert-${actionColor} mb-3`;
    document.getElementById('actionText').textContent = `Anda akan ${action === 'Approve' ? 'menyetujui' : 'menolak'} pengajuan cuti ini.`;
    
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.className = `btn btn-${actionColor}`;
    submitBtn.textContent = actionLabel;
}
</script>