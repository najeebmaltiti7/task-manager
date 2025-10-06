-- Create database and table for Task Manager
CREATE DATABASE IF NOT EXISTS taskdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taskdb;

DROP TABLE IF EXISTS tasks;
CREATE TABLE tasks (
	id INT AUTO_INCREMENT PRIMARY KEY,
	title VARCHAR(255) NOT NULL,
	description TEXT NULL,
	status ENUM('Pending','Completed') NOT NULL DEFAULT 'Pending',
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Helpful indexes
CREATE INDEX idx_tasks_status ON tasks(status);
CREATE INDEX idx_tasks_created ON tasks(created_at);

-- Example data
INSERT INTO tasks (title, description, status) VALUES
('Prepare project brief', 'Outline goals and scope', 'Pending'),
('Design wireframes', 'Create Figma wireframes for dashboard', 'Pending'),
('Database setup', 'Provision MySQL and run schema', 'Completed');


