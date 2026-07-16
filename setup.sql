-- ============================================
-- Local Cloud Sharing - Database Setup
-- ============================================

CREATE DATABASE IF NOT EXISTS `cloud_share`;
USE `cloud_share`;

DROP TABLE IF EXISTS `files`;

CREATE TABLE `files` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`     INT DEFAULT 0,
    `file_name`   VARCHAR(255) NOT NULL,
    `stored_name` VARCHAR(255) NOT NULL,
    `file_size`   VARCHAR(50)  NOT NULL,
    `file_type`   VARCHAR(100) NOT NULL,
    `uploaded_at` TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `username`      VARCHAR(50)  NOT NULL UNIQUE,
    `email`         VARCHAR(100) NOT NULL UNIQUE,
    `password`      VARCHAR(255) NOT NULL,
    `storage_limit` BIGINT DEFAULT 524288000,
    `created_at`    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
