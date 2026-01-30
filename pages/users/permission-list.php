<?php include 'functions/pagination.php';?>
<div class="card shadow p-2 mb-1">
    <div class="row g-1">
        <div class="col-6">
            <input type="text" name="key" class="form-control form-control-sm" placeholder="Cari..." id="">
        </div>
        <div class="col-6">
            <select name="office" class="form-select form-select-sm" id="">
                <option value="" hidden>All Office</option>
                <?php
                    $getOffices = querySecure($con, "SELECT * FROM offices", [], '')->fetch_all(MYSQLI_ASSOC);
                    foreach ($getOffices as $office):
                ?>
                    <option value="<?php echo $office['id']; ?>" <?php if (isset($_GET['office']) && $_GET['office'] == $office['id']) echo 'selected'; ?>><?php echo $office['office_name']; ?></option>
                <?php endforeach; ?>
            </select>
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
    <div class="table-responsiv">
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
                    $whereClause = "WHERE 1=1 ";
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
                    $query = "SELECT p.*, u.username, u.fullname, o.office_name FROM leave_permissions p 
                              JOIN users u ON p.user_id = u.id 
                              JOIN offices o ON u.office_id = o.id 
                              $whereClause
                              ORDER BY p.created_at DESC";
                              $no = 1;
                    $pagination= makePagination($con, $query, 10);
                    foreach ($pagination['data'] as $row){
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['username'] ?></td>
                    <td><?= $row['office_name'] ?></td>
                    <td>
                        <?= date('d-m-Y', strtotime($row['start_date_leave'])) ?> to <?= date('d-m-Y', strtotime($row['end_date_leave'])) ?>
                    </td>
                    <td>
                        <?= $row['description'] ?>
                    </td>
                    <td>
                        <table>
                            <thead>
                                <?php 
                                    $getApproval = querySecure($con, "SELECT a.*, r.role_name  FROM leave_permission_approvals a INNER JOIN roles r ON r.id = a.role_id WHERE leave_permission_id = ?", [$row['id']], 's')->fetch_all(MYSQLI_ASSOC);
                                    foreach ($getApproval as $approval){
                                ?>

                                    <tr class="py-1">
                                        <th><?= $approval['role_name'] ?></th>
                                        <th><span class="badge bg-danger"><?= $approval['status'] ?></span></th>
                                    </tr>
                                <?php }?>
                            </thead>
                        </table>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <br>
    <!-- Pagination -->
    <?= showPagination($pagination['total_pages'], $pagination['current_page']); ?>
</div>
