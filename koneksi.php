<?php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "cloud_share";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Koneksi database gagal: " . $conn->connect_error]));
}

$conn->set_charset("utf8mb4");
