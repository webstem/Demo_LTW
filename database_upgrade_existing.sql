USE student_performance_db;
-- Chạy đúng một lần nếu đã có CSDL cũ trước khi cập nhật mã nguồn.
ALTER TABLE student_records ADD COLUMN full_name VARCHAR(150) DEFAULT NULL;
ALTER TABLE student_records ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1;
CREATE TABLE IF NOT EXISTS complaints (
 complaint_id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY, record_code VARCHAR(20) NOT NULL,
 complaint_type VARCHAR(60) NOT NULL, title VARCHAR(180) NOT NULL, body TEXT NOT NULL,
 status VARCHAR(30) NOT NULL DEFAULT 'Chờ xử lý', admin_reply TEXT DEFAULT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME DEFAULT NULL,
 KEY idx_complaints_record_code(record_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
