# Quick Fix Guide for Task Manager

## 🚨 Issues Fixed

### 1. "Unknown column 'user_id' in 'field list'" Error
**Problem:** The `tasks` table was missing the `user_id` column.

**Solution:** 
- ✅ Created `fix_database.php` to automatically add the missing column
- ✅ Created `fix_tasks_table.sql` for manual database fixes

### 2. "Profile Not Found" Error  
**Problem:** The `profile.php` page was missing.

**Solution:**
- ✅ Created complete `profile.php` page with user profile management

## 🔧 How to Fix Everything

### Step 1: Fix Database Structure
1. Go to: `http://localhost/task-manager/fix_database.php`
2. This will automatically:
   - Add `user_id` column to tasks table
   - Add foreign key constraints
   - Show you the final table structure

**OR** manually run this SQL in phpMyAdmin:
```sql
USE task_manager;
ALTER TABLE tasks ADD COLUMN user_id INT NOT NULL DEFAULT 1;
ALTER TABLE tasks ADD CONSTRAINT fk_tasks_user_id 
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;
```

### Step 2: Test Everything
1. **Add Task:** Go to `http://localhost/task-manager/add_task.php`
2. **View Tasks:** Go to `http://localhost/task-manager/view_tasks.php`
3. **Profile:** Go to `http://localhost/task-manager/profile.php`

## ✅ What Should Work Now

- ✅ **Add Task** - Users can add tasks that are linked to their account
- ✅ **View Tasks** - Users can see only their own tasks
- ✅ **Profile Page** - Users can view and update their profile
- ✅ **User Isolation** - Each user only sees their own tasks
- ✅ **Database Integrity** - Proper foreign key relationships

## 🗄️ Database Structure After Fix

### Users Table:
- `id` (Primary Key)
- `username` (Unique)
- `email` (Unique) 
- `password_hash`
- `created_at`
- `last_login`

### Tasks Table:
- `id` (Primary Key)
- `user_id` (Foreign Key → users.id)
- `title`
- `description`
- `status` (Pending/Completed)
- `created_at`
- `updated_at`

## 🎯 Next Steps

1. **Run the fix:** Go to `fix_database.php`
2. **Test add task:** Try adding a new task
3. **Test view tasks:** Check that your tasks appear
4. **Test profile:** Update your profile information
5. **Clean up:** Delete debug files once everything works

Your Task Manager should now work perfectly with proper user isolation! 🚀

