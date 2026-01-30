<?php

/**
 * Upload base64 image menggunakan prinsip upload_file.php
 * 
 * @param string $base64Data Data base64 dari kamera
 * @param string $targetDir Direktori tujuan
 * @param string $prefix Prefix nama file
 * @return array Result upload
 */
function uploadBase64Image($base64Data, $targetDir = '../assets/images/foto_presences/', $prefix = 'presences')
{
    // Extract base64 data
    if (!preg_match('/^data:image\/(\w+);base64,/', $base64Data, $type)) {
        return [
            'success' => false,
            'message' => 'Format base64 tidak valid',
            'file_path' => null
        ];
    }

    $base64Data = substr($base64Data, strpos($base64Data, ',') + 1);
    $type = strtolower($type[1]); // jpg, png, gif, webp

    // Decode base64
    $base64Data = str_replace(' ', '+', $base64Data);
    $imageData = base64_decode($base64Data);

    if ($imageData === false) {
        return [
            'success' => false,
            'message' => 'Gagal decode base64',
            'file_path' => null
        ];
    }

    // Create directory if not exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    // Generate unique filename
    $uniqueId = date('YmdHis') . '_' . bin2hex(random_bytes(4));
    $filename = $prefix . '_' . $uniqueId . '.' . $type;
    $filepath = $targetDir . $filename;

    // Create image from string untuk kompresi
    $image = imagecreatefromstring($imageData);

    if ($image === false) {
        // Jika gagal buat image, simpan langsung
        if (!file_put_contents($filepath, $imageData)) {
            return [
                'success' => false,
                'message' => 'Gagal menyimpan file',
                'file_path' => null
            ];
        }
    } else {
        // Dapatkan dimensi gambar
        $width = imagesx($image);
        $height = imagesy($image);

        // Resize jika terlalu besar (max 1500px untuk presences)
        $maxDimension = 1500;
        if ($width > $maxDimension || $height > $maxDimension) {
            $ratio = min($maxDimension / $width, $maxDimension / $height);
            $newWidth = round($width * $ratio);
            $newHeight = round($height * $ratio);

            $resized = imagecreatetruecolor($newWidth, $newHeight);

            // Preserve transparency untuk PNG
            if ($type == 'png') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
                imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
            }

            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resized;
        }

        // Simpan dengan kompresi
        $saved = false;
        switch ($type) {
            case 'jpg':
            case 'jpeg':
                $saved = imagejpeg($image, $filepath, 85);
                break;
            case 'png':
                $saved = imagepng($image, $filepath, 6);
                break;
            case 'gif':
                $saved = imagegif($image, $filepath);
                break;
            case 'webp':
                if (function_exists('imagewebp')) {
                    $saved = imagewebp($image, $filepath, 85);
                }
                break;
        }

        imagedestroy($image);

        if (!$saved) {
            return [
                'success' => false,
                'message' => 'Gagal menyimpan gambar',
                'file_path' => null
            ];
        }
    }

    return [
        'success' => true,
        'message' => 'Foto presences berhasil diupload dan dikompres',
        'file_path' => $filepath
    ];
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['addData'])) {
        $id = generate_uuid();
        $user_id = sani($_POST['user_id']);
        $jam_kerja_id = sani($_POST['jam_kerja_id']);
        $jam_kerja = sani($_POST['jam_kerja']);
        $jam_check = sani($_POST['jam_check']);
        $tipe = sani($_POST['tipe']);
        $office_id = sani($_POST['office_id']);
        $lat = sani($_POST['lat']);
        $long = sani($_POST['long']);

        // Handle base64 photo upload menggunakan function
        $foto_path = '';
        if (isset($_POST['foto_base64']) && !empty($_POST['foto_base64'])) {
            $uploadResult = uploadBase64Image(
                $_POST['foto_base64'],
                '../assets/images/foto_presences/',
                'presences_' . $user_id
            );

            if ($uploadResult['success']) {
                $foto_path = str_replace('../', '', $uploadResult['file_path']);
            } else {
                $_SESSION['message'] = 'Gagal upload foto: ' . $uploadResult['message'];
                $_SESSION['message_type'] = 'danger';
                echo "<script>window.location.href = '../?hal=users_presences';</script>";
                exit;
            }
        }

        $getJamKerjaQuery = "SELECT time_start, time_end FROM working_times WHERE id = ?";
        $jamKerjaParams = [$jam_kerja_id];
        $jamKerjaTypes = 's';
        $jamKerjaResult = querySecure($con, $getJamKerjaQuery, $jamKerjaParams, $jamKerjaTypes);
        if ($jamKerjaResult && mysqli_num_rows($jamKerjaResult) > 0) {
            $jamKerjaRow = mysqli_fetch_assoc($jamKerjaResult);
            if ($tipe == 'Datang') {
                $jam_kerja = $jamKerjaRow['time_start'];
            } else {
                $jam_kerja = $jamKerjaRow['time_end'];
            }
        }

        $query = "INSERT INTO presences (id, user_id, working_time_id, working_time, time_check, tipe, office_id, photo, lat, `long`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $params = [$id, $user_id, $jam_kerja_id, $jam_kerja, $jam_check, $tipe, $office_id, $foto_path, $lat, $long];
        $types = 'ssssssssss';
        $insertResult = executeSecure($con, $query, $params, $types);

        $_SESSION['message'] = 'presences berhasil disimpan!';
        $_SESSION['message_type'] = 'success';
        if ($insertResult) {
        } else {
            // $_SESSION['message'] = 'Terjadi kesalahan saat menyimpan presences.';
            // $_SESSION['message_type'] = 'danger';
        }
        echo "
            <script>
                window.location.href = '../?hal=users_presences&riwayatUser';
            </script>
        ";
    }
    exit;
} else {
    // If accessed directly, redirect to homepage
    header('Location: ../../index.php');
    exit;
}
