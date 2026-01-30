<?php

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['addData'])) {
        $id = generate_uuid();
        $user_id = $_SESSION['admin']['id']; // From session
        $office_id = $_SESSION['admin']['office_id']; // From session
        $start_date_leave = sani($_POST['start_date_leave']);
        $end_date_leave = sani($_POST['end_date_leave']);
        $description = sani($_POST['description']);

        // Validation: end date must be after or equal to start date
        if (strtotime($end_date_leave) < strtotime($start_date_leave)) {
            $_SESSION['message'] = 'Tanggal akhir tidak boleh lebih kecil dari tanggal awal!';
            $_SESSION['message_type'] = 'danger';
            echo "
                <script>
                    window.location.href = '../?hal=users_leave-permission';
                </script>
            ";
            exit;
        }

        $getDataFlows = querySecure($con, "SELECT * FROM approval_flows WHERE id LIKE ?", [sani($_POST['approval_flow_id'])], 's')->fetch_assoc();
        $getDataFlowsDetail = querySecure($con, "SELECT * FROM approval_flow_details WHERE approval_flow_id = ?", [$getDataFlows['id']], 's');
        if(mysqli_num_rows($getDataFlowsDetail) > 0) {
            while ($flow = mysqli_fetch_assoc($getDataFlowsDetail)) {
                $approvalId = generate_uuid();
                $flowId = $flow['id'];
                $approvalQuery = "INSERT INTO `leave_permission_approvals`(`id`, `leave_permission_id`, `approval_flow_id`, `approval_flow_detail_id`, `step_order`, `role_id`, `office_id`, `status`, `description`) VALUES (?,?,?,?,?,?,?,?,?)";
                $approvalParams = [$approvalId, $id, $getDataFlows['id'], $flowId, $flow['step_order'], $flow['role_id'], $office_id, 'Pending', ''];
                $approvalTypes = 'sssssssss';
                executeSecure($con, $approvalQuery, $approvalParams, $approvalTypes);
            }
            $query = "INSERT INTO leave_permissions (id, user_id, office_id, approval_flow_id, type, start_date_leave, end_date_leave, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $params = [$id, $user_id, $office_id, $getDataFlows['id'], sani('Cuti'), $start_date_leave, $end_date_leave, $description];
            $types = 'ssssssss';
            $insertResult = executeSecure($con, $query, $params, $types);

            $_SESSION['message'] = 'Pengajuan cuti berhasil ditambahkan!';
            $_SESSION['message_type'] = 'success';
        }else{
            $_SESSION['message'] = 'Flow persetujuan tidak ditemukan. Silakan hubungi administrator.';
            $_SESSION['message_type'] = 'danger';
        }

        // if ($insertResult) {
        // } else {
        //     $_SESSION['message'] = 'Terjadi kesalahan saat menambahkan data.';
        //     $_SESSION['message_type'] = 'error';
        // }
        echo "
            <script>
                window.location.href = '../?hal=users_leave-permission';
            </script>
        ";
    }
    exit;
} elseif (isset($_GET['delete'])) {
    $id = sani($_GET['delete']);

    // Check if the leave belongs to current user
    $checkQuery = querySecure($con, "SELECT user_id FROM leave_permissions WHERE id = ?", [$id], 's');
    $checkData = mysqli_fetch_assoc($checkQuery);
    
    if ($checkData['user_id'] !== $_SESSION['admin']['id']) {
        $_SESSION['message'] = 'Anda tidak memiliki akses untuk menghapus data ini!';
        $_SESSION['message_type'] = 'error';
        echo "
            <script>
                window.location.href = '../?hal=users_leave-permission';
            </script>
        ";
        exit;
    }

    // Delete data
    $deleteResult = executeSecure($con, "DELETE FROM leave_permissions WHERE id = ?", [$id], 's');

    $deleteApprovalsResult = executeSecure($con, "DELETE FROM leave_permission_approvals WHERE leave_permission_id = ?", [$id], 's');

    $_SESSION['message'] = 'Pengajuan cuti berhasil dihapus!';
    $_SESSION['message_type'] = 'success';
    // if ($deleteResult && $deleteApprovalsResult) {
    // } else {
    //     $_SESSION['message'] = 'Terjadi kesalahan saat menghapus data.';
    //     $_SESSION['message_type'] = 'error';
    // }
    echo "
            <script>
                window.location.href = '../?hal=users_leave-permission';
            </script>
        ";
    exit;
} else {
    // If accessed directly, redirect to homepage
    header('Location: ../../index.php');
    exit;
}
