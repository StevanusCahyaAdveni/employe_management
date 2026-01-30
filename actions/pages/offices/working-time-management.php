<?php

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['addData'])) {
        $id = generate_uuid();
        $working_time_name = sani($_POST['working_time_name']);
        $time_start = sani($_POST['time_start']);
        $time_end = sani($_POST['time_end']);

        // Convert office_ids array to JSON
        $office_ids_array = isset($_POST['office_ids']) && is_array($_POST['office_ids']) ? $_POST['office_ids'] : [];
        $office_ids = json_encode($office_ids_array);

        $query = "INSERT INTO working_times (id, working_time_name, time_start, time_end, office_ids) VALUES (?, ?, ?, ?, ?)";
        $params = [$id, $working_time_name, $time_start, $time_end, $office_ids];
        $types = 'sssss';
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
                window.location.href = '../?hal=offices_working-time-management';
            </script>
        ";
    }

    if (isset($_POST['updateData'])) {
        $id = sani($_POST['id']);
        $working_time_name = sani($_POST['working_time_name']);
        $time_start = sani($_POST['time_start']);
        $time_end = sani($_POST['time_end']);

        // Convert office_ids array to JSON
        $office_ids_array = isset($_POST['office_ids']) && is_array($_POST['office_ids']) ? $_POST['office_ids'] : [];
        $office_ids = json_encode($office_ids_array);

        $query = "UPDATE working_times SET working_time_name = ?, time_start = ?, time_end = ?, office_ids = ? WHERE id = ?";
        $params = [$working_time_name, $time_start, $time_end, $office_ids, $id];
        $types = 'sssss';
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
                window.location.href = '../?hal=offices_working-time-management';
            </script>
        ";
    }

    if (isset($_POST['updateOffices'])) {
        $id = sani($_POST['id']);

        // Convert office_ids array to JSON
        $office_ids_array = isset($_POST['office_ids']) && is_array($_POST['office_ids']) ? $_POST['office_ids'] : [];
        $office_ids = json_encode($office_ids_array);

        $query = "UPDATE working_times SET office_ids = ? WHERE id = ?";
        $params = [$office_ids, $id];
        $types = 'ss';
        $updateResult = executeSecure($con, $query, $params, $types);

        if ($updateResult) {
            $_SESSION['message'] = 'Kantor berhasil diperbarui!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Terjadi kesalahan saat memperbarui kantor.';
            $_SESSION['message_type'] = 'error';
        }
        echo "
            <script>
                window.location.href = '../?hal=offices_working-time-management';
            </script>
        ";
    }
    exit;
} elseif (isset($_GET['delete'])) {
    $id = sani($_GET['delete']);

    // Hapus data
    $deleteResult = executeSecure($con, "DELETE FROM working_times WHERE id = ?", [$id], 's');

    if ($deleteResult) {
        $_SESSION['message'] = 'Data berhasil dihapus!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Terjadi kesalahan saat menghapus data.';
        $_SESSION['message_type'] = 'error';
    }
    echo "
            <script>
                window.location.href = '../?hal=offices_working-time-management';
            </script>
        ";
    exit;
} else {
    // If accessed directly, redirect to homepage
    header('Location: ../../index.php');
    exit;
}
