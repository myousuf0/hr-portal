-- =====================================================================
-- HR PORTAL - DATABASE SCHEMA + SEED DATA (MySQL 8 / MariaDB)
-- =====================================================================
CREATE DATABASE IF NOT EXISTS `hr_portal`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `hr_portal`;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `activity_logs`,`notifications`,`documents`,`sales`,`payslips`,`payroll`,
 `announcements`,`attendance`,`leave_balance`,`leaves`,`holidays`,`departments`,`roles`,
 `password_resets`,`sessions`,`users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `roles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL UNIQUE, `label` VARCHAR(50) NOT NULL,
  `permissions_json` JSON NULL, `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)) ENGINE=InnoDB;

CREATE TABLE `departments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL, `head_id` INT UNSIGNED NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`)) ENGINE=InnoDB;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `employee_id` VARCHAR(30) NULL UNIQUE, `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL UNIQUE, `password` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin','boss','hr','employee') NOT NULL DEFAULT 'employee',
  `department_id` INT UNSIGNED NULL, `designation` VARCHAR(100) NULL, `manager_id` INT UNSIGNED NULL,
  `joining_date` DATE NULL, `dob` DATE NULL, `gender` ENUM('male','female','other') NULL,
  `phone` VARCHAR(30) NULL, `address` VARCHAR(255) NULL, `profile_pic` VARCHAR(255) NULL,
  `status` ENUM('Active','Probation','Resigned','Terminated') NOT NULL DEFAULT 'Active',
  `salary` DECIMAL(12,2) NULL, `last_login_at` DATETIME NULL, `remember_token` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`), KEY `idx_department` (`department_id`), KEY `idx_role` (`role`), KEY `idx_dob` (`dob`)) ENGINE=InnoDB;

CREATE TABLE `holidays` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `name` VARCHAR(120) NOT NULL, `date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`),
  UNIQUE KEY `uq_holiday_date` (`date`)) ENGINE=InnoDB;

CREATE TABLE `leaves` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `user_id` INT UNSIGNED NOT NULL,
  `type` ENUM('sick','annual','casual') NOT NULL, `from_date` DATE NOT NULL, `to_date` DATE NOT NULL,
  `days` DECIMAL(5,1) NOT NULL, `reason` TEXT NULL, `attachment` VARCHAR(255) NULL,
  `status` ENUM('pending','hr_approved','boss_pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `approved_by` INT UNSIGNED NULL, `hr_note` VARCHAR(255) NULL, `boss_note` VARCHAR(255) NULL,
  `reviewed_at` DATETIME NULL, `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`), KEY `idx_user` (`user_id`), KEY `idx_status` (`status`)) ENGINE=InnoDB;

CREATE TABLE `leave_balance` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `user_id` INT UNSIGNED NOT NULL, `year` INT NOT NULL,
  `sick_total` INT NOT NULL DEFAULT 10, `sick_used` INT NOT NULL DEFAULT 0,
  `annual_total` INT NOT NULL DEFAULT 10, `annual_used` INT NOT NULL DEFAULT 0,
  `casual_total` INT NOT NULL DEFAULT 10, `casual_used` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`), UNIQUE KEY `uq_user_year` (`user_id`,`year`)) ENGINE=InnoDB;

CREATE TABLE `attendance` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `user_id` INT UNSIGNED NOT NULL, `date` DATE NOT NULL,
  `check_in` TIME NULL, `check_out` TIME NULL,
  `status` ENUM('present','late','half_day','wfh','absent','leave','holiday') NOT NULL DEFAULT 'present',
  `remarks` VARCHAR(255) NULL, `ip_address` VARCHAR(45) NULL, `marked_by` INT UNSIGNED NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_date` (`user_id`,`date`)) ENGINE=InnoDB;

CREATE TABLE `announcements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `title` VARCHAR(180) NOT NULL, `body` TEXT NOT NULL,
  `posted_by` INT UNSIGNED NOT NULL,
  `target_role` ENUM('all','super_admin','boss','hr','employee') NOT NULL DEFAULT 'all',
  `department_id` INT UNSIGNED NULL, `attachment` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`), KEY `idx_target` (`target_role`)) ENGINE=InnoDB;

CREATE TABLE `documents` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `user_id` INT UNSIGNED NOT NULL,
  `type` VARCHAR(60) NOT NULL, `file_path` VARCHAR(255) NOT NULL, `file_name` VARCHAR(180) NULL,
  `verified` TINYINT(1) NOT NULL DEFAULT 0, `verified_by` INT UNSIGNED NULL,
  `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`), KEY `idx_user` (`user_id`)) ENGINE=InnoDB;

CREATE TABLE `payroll` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `user_id` INT UNSIGNED NOT NULL,
  `month` TINYINT NOT NULL, `year` INT NOT NULL, `basic` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `allowances` DECIMAL(12,2) NOT NULL DEFAULT 0, `deductions` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `net_salary` DECIMAL(12,2) NOT NULL DEFAULT 0, `status` ENUM('draft','paid') NOT NULL DEFAULT 'draft',
  `generated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_month_year` (`user_id`,`month`,`year`)) ENGINE=InnoDB;

CREATE TABLE `payslips` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `payroll_id` INT UNSIGNED NOT NULL,
  `file_path` VARCHAR(255) NULL, `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)) ENGINE=InnoDB;

CREATE TABLE `sales` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `user_id` INT UNSIGNED NOT NULL,
  `month` TINYINT NOT NULL, `year` INT NOT NULL,
  `dollar_amount` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `commission_rate` DECIMAL(5,2) NOT NULL DEFAULT 0,
  `commission_earned` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sales_user_month` (`user_id`,`month`,`year`)) ENGINE=InnoDB;

CREATE TABLE `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `user_id` INT UNSIGNED NULL,
  `action` VARCHAR(160) NOT NULL, `detail` VARCHAR(500) NULL, `ip` VARCHAR(45) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`), KEY `idx_user` (`user_id`)) ENGINE=InnoDB;

CREATE TABLE `password_resets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `email` VARCHAR(160) NOT NULL,
  `token` VARCHAR(255) NOT NULL, `expires_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`),
  KEY `idx_email` (`email`), KEY `idx_token` (`token`)) ENGINE=InnoDB;

CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `key` VARCHAR(100) NOT NULL UNIQUE,
  `value` TEXT NULL, `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)) ENGINE=InnoDB;

CREATE TABLE `sessions` (
  `id` VARCHAR(64) NOT NULL, `user_id` INT UNSIGNED NOT NULL, `expires_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`), KEY `idx_user` (`user_id`)) ENGINE=InnoDB;

CREATE TABLE `notifications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `user_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(180) NOT NULL, `message` VARCHAR(500) NULL, `link` VARCHAR(255) NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0, `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`), KEY `idx_user_read` (`user_id`,`is_read`)) ENGINE=InnoDB;

ALTER TABLE `users` ADD CONSTRAINT `fk_users_dept` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL;
ALTER TABLE `leaves` ADD CONSTRAINT `fk_leaves_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE;
ALTER TABLE `leave_balance` ADD CONSTRAINT `fk_balance_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE;
ALTER TABLE `attendance` ADD CONSTRAINT `fk_att_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE;
ALTER TABLE `announcements` ADD CONSTRAINT `fk_ann_posted` FOREIGN KEY (`posted_by`) REFERENCES `users`(`id`) ON DELETE CASCADE;
ALTER TABLE `notifications` ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE;
ALTER TABLE `documents` ADD CONSTRAINT `fk_doc_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE;
ALTER TABLE `payroll` ADD CONSTRAINT `fk_pay_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE;
ALTER TABLE `payslips` ADD CONSTRAINT `fk_payslip_payroll` FOREIGN KEY (`payroll_id`) REFERENCES `payroll`(`id`) ON DELETE CASCADE;
ALTER TABLE `sales` ADD CONSTRAINT `fk_sales_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE;