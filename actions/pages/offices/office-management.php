<?php

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['addData'])) {
        $id = generate_uuid();
        $office_name = sani($_POST['office_name']);
        $office_telp = sani($_POST['office_telp']);
        $office_email = sani($_POST['office_email']);
        $office_address = sani($_POST['office_address']);
        $query = "INSERT INTO offices (id, office_name, office_telp, office_email, office_address) VALUES (?, ?, ?, ?, ?)";
        $params = [$id, $office_name, $office_telp, $office_email, $office_address];
        $types = 'sssss';
        $insertResult = executeSecure($con, $query, $params, $types);

        $_SESSION['message'] = 'Data berhasil ditambahkan!';
        $_SESSION['message_type'] = 'success';
        // if ($insertResult) {
        // } else {
        //     $_SESSION['message'] = 'Terjadi kesalahan saat menambahkan data.';
        //     $_SESSION['message_type'] = 'error';
        // }
        echo "
            <script>
                window.location.href = '../?hal=offices_office-management';
            </script>
        ";
    }

    if (isset($_POST['updateData'])) {
        $id = sani($_POST['id']);
        $office_name = sani($_POST['office_name']);
        $office_telp = sani($_POST['office_telp']);
        $office_email = sani($_POST['office_email']);
        $office_address = sani($_POST['office_address']);
        $query = "UPDATE offices SET office_name = ?, office_telp = ?, office_email = ?, office_address = ? WHERE id = ?";
        $params = [$office_name, $office_telp, $office_email, $office_address, $id];
        $types = 'sssss';
        $updateResult = executeSecure($con, $query, $params, $types);

        $_SESSION['message'] = 'Data berhasil diperbarui!';
        $_SESSION['message_type'] = 'success';
        // if ($updateResult) {
        // } else {
        //     $_SESSION['message'] = 'Terjadi kesalahan saat memperbarui data.';
        //     $_SESSION['message_type'] = 'error';
        // }
        echo "
            <script>
                window.location.href = '../?hal=offices_office-management';
            </script>
        ";
    }
    exit;
} elseif (isset($_GET['delete'])) {
    $id = sani($_GET['delete']);

    // Hapus data
    $deleteResult = executeSecure($con, "DELETE FROM offices WHERE id = ?", [$id], 's');

    $_SESSION['message'] = 'Data berhasil dihapus!';
    $_SESSION['message_type'] = 'success';
    // if ($deleteResult) {
    // } else {
    //     $_SESSION['message'] = 'Terjadi kesalahan saat menghapus data.';
    //     $_SESSION['message_type'] = 'error';
    // }
    echo "
            <script>
                window.location.href = '../?hal=offices_office-management';
            </script>
        ";
    exit;
} else {
    // If accessed directly, redirect to homepage
    header('Location: ../../index.php');
    exit;
}
