<?php 
// Handle POST from modal (new approval flow)
if(isset($_POST['submitApproval']) && isset($_POST['id']) && isset($_POST['action'])) {
    $id = sani($_POST['id']);
    $action = sani($_POST['action']);
    $description = sani($_POST['description'] ?? '');

    if($action == 'Approve' || $action == 'Reject') {
        $status = $action == 'Approve' ? 'Approve' : 'Reject';
        $query = "UPDATE leave_permission_approvals SET status = ?, description = ?, status_set_by = ?, status_set_at = ? WHERE id = ?";
        $params = [$status, $description, $_SESSION['admin']['id'], date('Y-m-d H:i:s'), $id];
        $types = 'ssssi';
        $updateResult = executeSecure($con, $query, $params, $types);

        $_SESSION['message'] = 'Pengajuan cuti telah ' . ($status === 'Approve' ? 'disetujui' : 'ditolak') . ' dengan berhasil!';
        $_SESSION['message_type'] = 'success';
        
        echo "
            <script>
                window.location.href = '../?hal=users_permission-list-office';
            </script>
        ";
    }
    exit;
}

// Handle GET request (legacy support)
if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = sani($_GET['id']);
    $action = sani($_GET['action']);

    if($action == 'Approve' || $action == 'Reject') {
        $status = $action == 'Approve' ? 'Approve' : 'Reject';
        $query = "UPDATE leave_permission_approvals SET status = ?, status_set_by = ?, status_set_at = ? WHERE id = ?";
        $params = [$status, $_SESSION['user_id'] ?? $_SESSION['admin']['id'], date('Y-m-d H:i:s'), $id];
        $types = 'sssi';
        $updateResult = executeSecure($con, $query, $params, $types);

        $_SESSION['message'] = 'Pengajuan cuti telah ' . ($status === 'Approve' ? 'disetujui' : 'ditolak') . ' dengan berhasil!';
        $_SESSION['message_type'] = 'success';
        
        echo "
            <script>
                window.location.href = '../?hal=users_permission-list-office';
            </script>
        ";
    }
    exit;
} else {
    // If accessed directly, redirect to homepage
    header('Location: ../../index.php');
    exit;
}
?>