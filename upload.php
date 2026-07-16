<?php
session_start();
header('Content-Type: application/json');
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized."]);
    exit;
}

$user_id = intval($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Metode request tidak valid."]);
    exit;
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    $errCode = $_FILES['file']['error'] ?? -1;
    $messages = [
        UPLOAD_ERR_INI_SIZE   => 'Ukuran file melebihi batas server.',
        UPLOAD_ERR_FORM_SIZE  => 'Ukuran file melebihi batas form.',
        UPLOAD_ERR_PARTIAL    => 'File hanya terupload sebagian.',
        UPLOAD_ERR_NO_FILE    => 'Tidak ada file yang diunggah.',
        UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara server tidak ditemukan.',
        UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk.',
    ];
    echo json_encode(["status" => "error", "message" => $messages[$errCode] ?? "Gagal mengupload file."]);
    exit;
}

$file      = $_FILES['file'];
$file_name = basename($file['name']);
$file_size = $file['size'];
$file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
$allowed   = ['jpg','jpeg','png','gif','webp','svg','pdf','doc','docx','xls','xlsx',
              'ppt','pptx','txt','csv','zip','rar','7z','mp3','mp4','avi','mkv',
              'php','html','css','js','json','xml','sql','py','java','c','cpp'];

if (!in_array($file_ext, $allowed)) {
    echo json_encode(["status" => "error", "message" => "Tipe file '.{$file_ext}' tidak diizinkan."]);
    exit;
}

if ($file_size > 50 * 1024 * 1024) {
    echo json_encode(["status" => "error", "message" => "Ukuran file maksimal 50 MB."]);
    exit;
}

$check = $conn->prepare("SELECT storage_limit FROM users WHERE id = ?");
$check->bind_param("i", $user_id);
$check->execute();
$urow = $check->get_result()->fetch_assoc();
$check->close();
$storage_limit = intval($urow['storage_limit']);

$used_stmt = $conn->prepare("SELECT file_size FROM files WHERE user_id = ?");
$used_stmt->bind_param("i", $user_id);
$used_stmt->execute();
$used_res = $used_stmt->get_result();
$used_bytes = 0;
$file_size_units = ['B'=>1,'KB'=>1024,'MB'=>1048576,'GB'=>1073741824];
while ($fr = $used_res->fetch_assoc()) {
    $s = trim($fr['file_size']);
    foreach ($file_size_units as $unit => $mult) {
        if (substr($s, -strlen($unit)) === $unit) {
            $used_bytes += floatval($s) * $mult;
            break;
        }
    }
}
$used_stmt->close();

if (($used_bytes + $file_size) > $storage_limit) {
    $remain = max(0, $storage_limit - $used_bytes);
    echo json_encode(["status" => "error", "message" => "Kapasitas tidak cukup. Sisa: " . number_format($remain/1048576, 2) . " MB"]);
    exit;
}

function format_size($bytes) {
    if ($bytes >= 1073741824) return round($bytes / 1073741824, 2) . ' GB';
    if ($bytes >= 1048576)    return round($bytes / 1048576, 2) . ' MB';
    if ($bytes >= 1024)       return round($bytes / 1024, 2) . ' KB';
    return $bytes . ' B';
}

$stored_name = time() . '_' . bin2hex(random_bytes(8)) . '.' . $file_ext;
$upload_dir  = __DIR__ . '/uploads/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$destination = $upload_dir . $stored_name;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan file ke server."]);
    exit;
}

$readable_size = format_size($file_size);
$stmt = $conn->prepare("INSERT INTO files (user_id, file_name, stored_name, file_size, file_type) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $user_id, $file_name, $stored_name, $readable_size, $file_ext);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(["status" => "success", "message" => "File berhasil diunggah!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan data ke database."]);
}

$stmt->close();
$conn->close();
