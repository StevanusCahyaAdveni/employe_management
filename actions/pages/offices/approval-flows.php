<?php

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['addData'])) {
        $id = generate_uuid();
        $flow_name = sani($_POST['flow_name']);
        $offices = isset($_POST['offices']) ? json_encode(array_map('sani', (array)$_POST['offices'])) : json_encode([]);
        $roles = isset($_POST['roles']) ? json_encode(array_map('sani', (array)$_POST['roles'])) : json_encode([]);
        $type = sani($_POST['type']);
        $query = "INSERT INTO approval_flows (id, flow_name, offices, roles, type) VALUES (?, ?, ?, ?, ?)";
        $params = [$id, $flow_name, $offices, $roles, $type];
        $types = 'sssss';
        $insertResult = executeSecure($con, $query, $params, $types);

        $_SESSION['message'] = 'Data berhasil ditambahkan!';
        $_SESSION['message_type'] = 'success';
        if ($insertResult) {
        } else {
            // $_SESSION['message'] = 'Terjadi kesalahan saat menambahkan data.';
            // $_SESSION['message_type'] = 'error';
        }
        echo "
            <script>
                window.location.href = '../?hal=offices_approval-flows';
            </script>
        ";
    }

    if (isset($_POST['updateData'])) {
        $id = sani($_POST['id']);
        $flow_name = sani($_POST['flow_name']);
        $offices = isset($_POST['offices']) ? json_encode(array_map('sani', (array)$_POST['offices'])) : json_encode([]);
        $roles = isset($_POST['roles']) ? json_encode(array_map('sani', (array)$_POST['roles'])) : json_encode([]);
        $type = sani($_POST['type']);
        $query = "UPDATE approval_flows SET flow_name = ?, offices = ?, roles = ?, type = ? WHERE id = ?";
        $params = [$flow_name, $offices, $roles, $type, $id];
        $types = 'sssss';
        $updateResult = executeSecure($con, $query, $params, $types);

        $_SESSION['message'] = 'Data berhasil diperbarui!';
        $_SESSION['message_type'] = 'success';
        echo "
            <script>
                window.location.href = '../?hal=offices_approval-flows';
            </script>
        ";
    }
    exit;
} elseif (isset($_GET['delete'])) {
    $id = sani($_GET['delete']);

    // Hapus data
    $deleteResult = executeSecure($con, "DELETE FROM approval_flows WHERE id = ?", [$id], 's');

    if ($deleteResult) {
        $_SESSION['message'] = 'Data berhasil dihapus!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Terjadi kesalahan saat menghapus data.';
        $_SESSION['message_type'] = 'error';
    }
    echo "
            <script>
                window.location.href = '../?hal=offices_approval-flows';
            </script>
        ";
    exit;
} else {
    // If accessed directly, redirect to homepage
    header('Location: ../../index.php');
    exit;
}
