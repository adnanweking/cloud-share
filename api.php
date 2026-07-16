<?php
session_start();
header('Content-Type: application/json');
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized."]);
    exit;
}

$user_id   = intval($_SESSION['user_id']);
$action    = $_GET['action'] ?? '';
$file_size_units = ['B'=>1,'KB'=>1024,'MB'=>1048576,'GB'=>1073741824,'TB'=>1099511627776];

function fbytes($b) {
    if ($b >= 1073741824) return round($b/1073741824,2).' GB';
    if ($b >= 1048576)    return round($b/1048576,2).' MB';
    if ($b >= 1024)       return round($b/1024,2).' KB';
    return $b.' B';
}

function parse_bytes($str) {
    global $file_size_units;
    $str = trim($str);
    foreach ($file_size_units as $unit => $mult) {
        if (substr($str, -strlen($unit)) === $unit) {
            return floatval($str) * $mult;
        }
    }
    return floatval($str);
}

if ($action === 'list') {
    $stmt = $conn->prepare("SELECT * FROM files WHERE user_id = ? ORDER BY uploaded_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $files = [];
    while ($row = $result->fetch_assoc()) {
        $files[] = $row;
    }
    $stmt->close();
    echo json_encode(["status" => "success", "files" => $files]);

} elseif ($action === 'stats') {
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM files WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $total = intval($row['total']);
    $stmt->close();

    $used_bytes = 0;
    $stmt2 = $conn->prepare("SELECT file_size FROM files WHERE user_id = ?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $res = $stmt2->get_result();
    while ($f = $res->fetch_assoc()) {
        $used_bytes += parse_bytes($f['file_size']);
    }
    $stmt2->close();

    $stmt3 = $conn->prepare("SELECT storage_limit FROM users WHERE id = ?");
    $stmt3->bind_param("i", $user_id);
    $stmt3->execute();
    $urow = $stmt3->get_result()->fetch_assoc();
    $storage_limit = intval($urow['storage_limit']);
    $stmt3->close();

    $pct = $storage_limit > 0 ? min(100, round(($used_bytes / $storage_limit) * 100, 1)) : 0;

    echo json_encode([
        "status"        => "success",
        "total"         => $total,
        "used"          => fbytes($used_bytes),
        "used_bytes"    => $used_bytes,
        "capacity"      => fbytes($storage_limit),
        "capacity_bytes"=> $storage_limit,
        "percentage"    => $pct
    ]);

} elseif ($action === 'set_limit') {
    $input = json_decode(file_get_contents('php://input'), true);
    $new_limit = intval($input['limit'] ?? 0);

    if ($new_limit < 1048576) {
        echo json_encode(["status" => "error", "message" => "Kapasitas minimal 1 MB."]);
        exit;
    }

    if ($new_limit > 107374182400) {
        echo json_encode(["status" => "error", "message" => "Kapasitas maksimal 100 GB."]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE users SET storage_limit = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_limit, $user_id);
    $stmt->execute();
    $stmt->close();

    echo json_encode(["status" => "success", "message" => "Kapasitas berhasil diperbarui.", "capacity" => fbytes($new_limit)]);

} else {
    echo json_encode(["status" => "error", "message" => "Aksi tidak dikenali."]);
}
$conn->close();
