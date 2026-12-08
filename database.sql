-- CƠ SỞ DỮ LIỆU: HỆ THỐNG QUẢN LÝ VÀ THỐNG KÊ KẾT QUẢ HỌC TẬP
-- Sinh viên: Lưu Hoàng Việt - MSSV: 2311553420 - Lớp: 23DTH2A

CREATE DATABASE IF NOT EXISTS `student_performance_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `student_performance_db`;


-- 1. Bảng SUBJECTS (Danh mục môn học)
CREATE TABLE `subjects` (
  `subject_id` INT NOT NULL AUTO_INCREMENT,
  `subject_code` VARCHAR(10) NOT NULL,
  `subject_name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`subject_id`),
  UNIQUE KEY `uk_subject_code` (`subject_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bảng STUDENT_RECORDS (Thông tin bản ghi học tập)
CREATE TABLE `student_records` (
  `record_id` BIGINT NOT NULL AUTO_INCREMENT,
  `record_code` VARCHAR(20) NOT NULL,
  `full_name` VARCHAR(150) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `subject_id` INT NOT NULL,
  `school` CHAR(2) NOT NULL,
  `sex` CHAR(1) NOT NULL,
  `age` TINYINT NOT NULL,
  `address` CHAR(1) DEFAULT 'U',
  `studytime` TINYINT DEFAULT 2,
  `absences` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`record_id`),
  CONSTRAINT `fk_records_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng GRADES (Điểm giai đoạn G1, G2 và cuối kỳ G3)
CREATE TABLE `grades` (
  `grade_id` BIGINT NOT NULL AUTO_INCREMENT,
  `record_id` BIGINT NOT NULL,
  `G1` DECIMAL(4,1) NOT NULL,
  `G2` DECIMAL(4,1) NOT NULL,
  `G3` DECIMAL(4,1) NOT NULL,
  PRIMARY KEY (`grade_id`),
  UNIQUE KEY `uk_grades_record` (`record_id`),
  CONSTRAINT `fk_grades_record` FOREIGN KEY (`record_id`) REFERENCES `student_records` (`record_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu khởi tạo
INSERT IGNORE INTO `subjects` (`subject_id`, `subject_code`, `subject_name`) VALUES
(1, 'MAT', 'Toán'),
(2, 'POR', 'Tiếng Bồ Đào Nha');

INSERT IGNORE INTO `student_records` (`record_id`, `record_code`, `subject_id`, `school`, `sex`, `age`, `address`, `studytime`, `absences`) VALUES
(1, 'HS001', 1, 'GP', 'F', 17, 'U', 2, 4),
(2, 'HS002', 1, 'GP', 'M', 16, 'U', 3, 2),
(3, 'HS003', 2, 'MS', 'F', 18, 'R', 2, 6),
(4, 'HS004', 1, 'GP', 'M', 17, 'U', 4, 0),
(5, 'HS005', 2, 'MS', 'F', 16, 'U', 2, 2),
(6, 'HS006', 1, 'MS', 'M', 19, 'R', 1, 12),
(7, 'HS007', 2, 'GP', 'F', 17, 'U', 3, 2),
(8, 'HS008', 1, 'MS', 'M', 18, 'R', 2, 8),
(9, 'HS009', 2, 'GP', 'F', 16, 'U', 3, 0),
(10, 'HS010', 1, 'GP', 'M', 17, 'U', 2, 4),
(11, 'HS011', 2, 'MS', 'F', 18, 'U', 4, 0),
(12, 'HS012', 1, 'MS', 'M', 16, 'R', 1, 10);

INSERT IGNORE INTO `grades` (`record_id`, `G1`, `G2`, `G3`) VALUES
(1, 10.0, 11.0, 12.0),
(2, 14.0, 13.0, 15.0),
(3, 8.0, 10.0, 11.0),
(4, 16.0, 17.0, 18.0),
(5, 12.0, 12.0, 13.0),
(6, 6.0, 8.0, 9.0),
(7, 15.0, 14.0, 16.0),
(8, 9.0, 9.0, 10.0),
(9, 13.0, 15.0, 15.0),
(10, 11.0, 12.0, 12.0),
(11, 17.0, 16.0, 18.0),
(12, 7.0, 9.0, 8.0);

-- 4. Đơn khiếu nại và báo cáo của học sinh
CREATE TABLE IF NOT EXISTS `complaints` (
  `complaint_id` BIGINT NOT NULL AUTO_INCREMENT,
  `record_code` VARCHAR(20) NOT NULL,
  `complaint_type` VARCHAR(60) NOT NULL,
  `title` VARCHAR(180) NOT NULL,
  `body` TEXT NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'Chờ xử lý',
  `admin_reply` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`complaint_id`),
  KEY `idx_complaints_record_code` (`record_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
