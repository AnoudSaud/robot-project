-- server_php/schema.sql
CREATE DATABASE IF NOT EXISTS robot_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE robot_db;

CREATE TABLE IF NOT EXISTS poses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pose_data VARCHAR(255) NOT NULL,
  status TINYINT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO poses (pose_data, status) VALUES ('10, 25, 30, 45', 1);
