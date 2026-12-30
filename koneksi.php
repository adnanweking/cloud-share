<?php
// Konfigurasi database: pakai environment variable (Railway) bila tersedia,
// fallback ke setting lokal (XAMPP) untuk development.
$host   = getenv('MYSQLHOST') ?: (getenv('DB_HOST') ?: 'localhost');
$port   = (int) (getenv('MYSQLPORT') ?: (getenv('DB_PORT') ?: 3306));
$user   = getenv('MYSQLUSER') ?: (getenv('DB_USER') ?: 'root');
$pass   = getenv('MYSQLPASSWORD') ?: (getenv('DB_PASS') ?: '');
$dbname = getenv('MYSQLDATABASE') ?: (getenv('DB_NAME') ?: 'cloud_share');

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Koneksi database gagal: " . $conn->connect_error]));
}

$conn->set_charset("utf8mb4");

// Pastikan tabel ada (berguna untuk deploy baru, mis. di Railway)
$conn->query("CREATE TABLE IF NOT EXISTS `users` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `username`      VARCHAR(50)  NOT NULL UNIQUE,
    `email`         VARCHAR(100) NOT NULL UNIQUE,
    `password`      VARCHAR(255) NOT NULL,
    `storage_limit` BIGINT DEFAULT 524288000,
    `created_at`    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS `files` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`     INT DEFAULT 0,
    `file_name`   VARCHAR(255) NOT NULL,
    `stored_name` VARCHAR(255) NOT NULL,
    `file_size`   VARCHAR(50)  NOT NULL,
    `file_type`   VARCHAR(100) NOT NULL,
    `uploaded_at` TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
