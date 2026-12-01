-- Skema untuk instalasi baru.
-- Aman dijalankan pada database yang sudah memiliki tabel tasks karena memakai IF NOT EXISTS.
-- File ini tidak menghapus atau mengubah data yang sudah ada.
CREATE TABLE IF NOT EXISTS tasks (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    category VARCHAR(100) NULL,
    priority VARCHAR(50) NOT NULL DEFAULT 'Sedang',
    deadline DATE NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Belum Dikerjakan',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_tasks_deadline (deadline),
    INDEX idx_tasks_status (status),
    INDEX idx_tasks_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
