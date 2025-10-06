-- Fix tasks table to add user_id column
-- Run this in phpMyAdmin

USE task_manager;

-- First, let's see what the current tasks table looks like
-- (This will show you the current structure)

-- Add user_id column to tasks table
ALTER TABLE tasks ADD COLUMN user_id INT NOT NULL DEFAULT 1;

-- Add foreign key constraint (this links tasks to users)
ALTER TABLE tasks ADD CONSTRAINT fk_tasks_user_id 
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

-- Create index for better performance
CREATE INDEX idx_tasks_user_id ON tasks(user_id);

-- Update any existing tasks to belong to the first user (if you have any)
-- UPDATE tasks SET user_id = 1 WHERE user_id = 0 OR user_id IS NULL;

