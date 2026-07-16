<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized.");
}

$user_id = intval($_SESSION['user_id']);

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID file tidak valid.");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT file_name, stored_name FROM files WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("File tidak ditemukan.");
}

$row  = $result->fetch_assoc();
$path = __DIR__ . '/uploads/' . $row['stored_name'];

if (!file_exists($path)) {
    die("File fisik tidak ditemukan di server.");
}

$stmt->close();
$conn->close();

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $row['file_name'] . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($path));
readfile($path);
exit;
