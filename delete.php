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

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['id']) || !is_numeric($input['id'])) {
    echo json_encode(["status" => "error", "message" => "ID file tidak valid."]);
    exit;
}

$id = intval($input['id']);

$stmt = $conn->prepare("SELECT stored_name FROM files WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "File tidak ditemukan."]);
    exit;
}

$row = $result->fetch_assoc();
$stmt->close();

$file_path = __DIR__ . '/uploads/' . $row['stored_name'];
if (file_exists($file_path)) {
    unlink($file_path);
}

$del = $conn->prepare("DELETE FROM files WHERE id = ? AND user_id = ?");
$del->bind_param("ii", $id, $user_id);
$del->execute();

if ($del->affected_rows > 0) {
    echo json_encode(["status" => "success", "message" => "File berhasil dihapus."]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menghapus data dari database."]);
}

$del->close();
$conn->close();
