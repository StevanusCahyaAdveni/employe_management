<?php

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['addData'])) {
        $id = generate_uuid();
        $approval_flow_id = sani($_POST['approval_flow_id']);
        $step_order = sani($_POST['step_order']);
        $role_id = sani($_POST['role_id']);

        $query = "INSERT INTO approval_flow_details (id, approval_flow_id, step_order, role_id) VALUES (?, ?, ?, ?)";
        $params = [$id, $approval_flow_id, $step_order, $role_id];
        $types = 'ssss';
        $insertResult = executeSecure($con, $query, $params, $types);

        $_SESSION['message'] = 'Step persetujuan berhasil ditambahkan!';
        $_SESSION['message_type'] = 'success';
        if ($insertResult) {
        } else {
            // $_SESSION['message'] = 'Terjadi kesalahan saat menambahkan data.';
            // $_SESSION['message_type'] = 'error';
        }
        echo "
            <script>
                window.location.href = '../?hal=offices_approval-flow-detail&detail=" . $approval_flow_id . "';
            </script>
        ";
    }

    if (isset($_POST['updateData'])) {
        $id = sani($_POST['id']);
        $approval_flow_id = sani($_POST['approval_flow_id']);
        $step_order = sani($_POST['step_order']);
        $role_id = sani($_POST['role_id']);

        $query = "UPDATE approval_flow_details SET step_order = ?, role_id = ? WHERE id = ?";
        $params = [$step_order, $role_id, $id];
        $types = 'sss';
        $updateResult = executeSecure($con, $query, $params, $types);

        $_SESSION['message'] = 'Step persetujuan berhasil diperbarui!';
        $_SESSION['message_type'] = 'success';
        echo "
            <script>
                window.location.href = '../?hal=offices_approval-flow-detail&detail=" . $approval_flow_id . "';
            </script>
        ";
    }
    exit;
} elseif (isset($_GET['delete'])) {
    $id = sani($_GET['delete']);
    $flowId = sani($_GET['flowId']);

    // Hapus data
    $deleteResult = executeSecure($con, "DELETE FROM approval_flow_details WHERE id = ?", [$id], 's');

    if ($deleteResult) {
        $_SESSION['message'] = 'Step persetujuan berhasil dihapus!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Terjadi kesalahan saat menghapus data.';
        $_SESSION['message_type'] = 'error';
    }
    echo "
            <script>
                window.location.href = '../?hal=offices_approval-flow-detail&detail=" . $flowId . "';
            </script>
        ";
    exit;
} else {
    // If accessed directly, redirect to homepage
    header('Location: ../../index.php');
    exit;
}
