SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 建立資料庫
CREATE DATABASE IF NOT EXISTS `edms_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `edms_db`;

-- 1. 部門表
CREATE TABLE `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dept_name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `departments` (`dept_name`) VALUES ('管理部'), ('業務部'), ('研發部'), ('財務部');

-- 2. 使用者表
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dept_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `real_name` varchar(50) NOT NULL,
  `role` enum('admin','manager','staff') NOT NULL DEFAULT 'staff',
  `theme_idx` int(2) DEFAULT 0 COMMENT '0-9 代表10種配色',
  `status` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 預設帳號 (密碼皆為 123456)
-- Admin
INSERT INTO `users` VALUES (1, 1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '系統管理員', 'admin', 0, 1);
-- Manager (業務經理)
INSERT INTO `users` VALUES (2, 2, 'manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '業務經理', 'manager', 1, 1);
-- Staff (業務專員)
INSERT INTO `users` VALUES (3, 2, 'staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '王小明', 'staff', 2, 1);

-- 3. 檔案表
CREATE TABLE `files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `dept_id` int(11) NOT NULL,
  `ori_name` varchar(255) NOT NULL,
  `sys_name` varchar(255) NOT NULL,
  `file_size` int(11) NOT NULL,
  `file_type` varchar(100) NOT NULL,
  `note` text,
  `is_deleted` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. 系統設定
CREATE TABLE `settings` (
  `k` varchar(50) NOT NULL,
  `v` text,
  PRIMARY KEY (`k`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` VALUES ('site_logo', 'default.png');
SET FOREIGN_KEY_CHECKS = 1;