CREATE DATABASE IF NOT EXISTS pweb_akademik CHARACTER SET utf8mb4;
USE pweb_akademik;

CREATE TABLE IF NOT EXISTS users (
  id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  address TEXT NOT NULL,
  -- Latihan 2: soft delete
  is_deleted TINYINT(1) NOT NULL DEFAULT 0,
  deleted_at DATETIME NULL
);

-- Jika tabel users sudah ada dari pertemuan sebelumnya, jalankan ini saja:
-- ALTER TABLE users
--   ADD COLUMN is_deleted TINYINT(1) NOT NULL DEFAULT 0,
--   ADD COLUMN deleted_at DATETIME NULL;
