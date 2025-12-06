<?php
$upload_dir = __DIR__ . '/static/uploads/';
$api_url = 'http://127.0.0.1:5000/predict'; 
$allowed_types = ['image/jpeg', 'image/png'];
$max_size = 5 * 1024 * 1024;

if (isset($_FILES['skin_image']) && $_FILES['skin_image']['error'] == 0) {
    
    if ($_FILES['skin_image']['size'] > $max_size) {
        header('Location: index.php?error=Ukuran file terlalu besar. Maks 5MB.');
        exit;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($_FILES['skin_image']['tmp_name']);
    if (!in_array($mime_type, $allowed_types)) {
        header('Location: index.php?error=Format file tidak valid. Hanya JPG atau PNG.');
        exit;
    }

    $file_extension = pathinfo($_FILES['skin_image']['name'], PATHINFO_EXTENSION);
    $tmp_filename = 'upload_' . time() . '_' . uniqid() . '.' . $file_extension;
    $tmp_filepath = $upload_dir . $tmp_filename;

    if (!move_uploaded_file($_FILES['skin_image']['tmp_name'], $tmp_filepath)) {
        header('Location: index.php?error=Gagal menyimpan file sementara.');
        exit;
    }

    $post_data = json_encode(['image_path' => $tmp_filepath]);

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30); 

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        if (file_exists($tmp_filepath)) {
            unlink($tmp_filepath);
        }
        header('Location: index.php?error=' . urlencode('Error API: ' . $error));
        exit;
    }

    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $result = json_decode($response, true);

    if ($http_code == 200 && isset($result['prediction'])) {
        $relative_image_path = 'static/uploads/' . $tmp_filename;
        header('Location: results.php?disease=' . urlencode($result['prediction']) . '&image=' . urlencode($relative_image_path));
        exit;
    }

    if (file_exists($tmp_filepath)) {
        unlink($tmp_filepath);
    }

    $error_msg = 'Gagal terhubung ke server AI. (Code: ' . $http_code . ')';
    header('Location: index.php?error=' . urlencode($error_msg));
    exit;

} else {
    header('Location: index.php?error=Tidak ada file yang diunggah atau terjadi error.');
    exit;
}
?>