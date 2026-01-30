<?php

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['addData'])) {
        $id = generate_uuid();
        $role_name = sani($_POST['role_name']);

        // Handle array dari Select2
        $role_akses_array = isset($_POST['role_akses']) ? $_POST['role_akses'] : [];
        $role_akses = json_encode(array_map('sani', $role_akses_array));

        $query = "INSERT INTO roles (id, role_name, role_akses) VALUES (?, ?, ?)";
        $params = [$id, $role_name, $role_akses];
        $types = 'sss';
        $insertResult = executeSecure($con, $query, $params, $types);

        if ($insertResult) {
            $_SESSION['message'] = 'Data berhasil ditambahkan!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Terjadi kesalahan saat menambahkan data.';
            $_SESSION['message_type'] = 'error';
        }
        echo "
            <script>
                window.location.href = '../?hal=users_role-management';
            </script>
        ";
    }

    if (isset($_POST['updateData'])) {
        $id = sani($_POST['id']);
        $role_name = sani($_POST['role_name']);

        // Handle array dari Select2
        $role_akses_array = isset($_POST['role_akses']) ? $_POST['role_akses'] : [];
        $role_akses = json_encode(array_map('sani', $role_akses_array));

        $query = "UPDATE roles SET role_name = ?, role_akses = ? WHERE id = ?";
        $params = [$role_name, $role_akses, $id];
        $types = 'sss';
        $updateResult = executeSecure($con, $query, $params, $types);

        if ($updateResult) {
            $_SESSION['message'] = 'Data berhasil diperbarui!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Terjadi kesalahan saat memperbarui data.';
            $_SESSION['message_type'] = 'error';
        }
        echo "
            <script>
                window.location.href = '../?hal=users_role-management';
            </script>
        ";
    }
    exit;
} elseif (isset($_GET['delete'])) {
    $id = sani($_GET['delete']);

    // Hapus data
    $deleteResult = executeSecure($con, "DELETE FROM roles WHERE id = ?", [$id], 's');

    if ($deleteResult) {
        $_SESSION['message'] = 'Data berhasil dihapus!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Terjadi kesalahan saat menghapus data.';
        $_SESSION['message_type'] = 'error';
    }
    echo "
            <script>
                window.location.href = '../?hal=users_role-management';
            </script>
        ";
    exit;
} else {
    // If accessed directly, redirect to homepage
    header('Location: ../../index.php');
    exit;
}
