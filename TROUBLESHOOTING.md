# Task Manager Troubleshooting Guide

## 🔧 Fixed Issues

### 1. "Call to a member function prepare() on null" Error
**Problem:** The `$conn` variable was null, causing database queries to fail.

**Solution:** 
- ✅ Fixed `register.php` to properly handle the array return from `registerUser()`
- ✅ Fixed `login.php` to properly handle the array return from `loginUser()`
- ✅ Database connection in `db.php` is working correctly

### 2. "Unknown column 'password' in 'field list'" Error
**Problem:** The code was trying to use a `password` column instead of `password_hash`.

**Solution:**
- ✅ Updated all code to use `password_hash` column (which matches your database structure)
- ✅ All password operations now use `password_hash()` and `password_verify()`

## 🧪 Testing Your Setup

### Step 1: Test Database Connection
1. Go to: `http://localhost/task-manager/test_db.php`
2. This will show you:
   - Database connection status
   - Table structures
   - Current user/task counts

### Step 2: Test Registration (Debug Mode)
1. Go to: `http://localhost/task-manager/test_register.php`
2. Try registering a new user
3. You'll see detailed debug output showing exactly what's happening

### Step 3: Test Real Registration
1. Go to: `http://localhost/task-manager/register.php`
2. Register a new user
3. Check phpMyAdmin to see if the user was added

### Step 4: Test Login
1. Go to: `http://localhost/task-manager/login.php`
2. Login with the user you just created
3. You should be redirected to the dashboard

## 📋 Database Setup

If you need to fix your database structure, run this SQL in phpMyAdmin:

```sql
-- Make sure you're using the correct database
USE task_manager;

-- Create users table if it doesn't exist
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME NULL
);

-- Create tasks table if it doesn't exist
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('Pending', 'Completed') DEFAULT 'Pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_tasks_user_id ON tasks(user_id);
CREATE INDEX IF NOT EXISTS idx_tasks_status ON tasks(status);
CREATE INDEX IF NOT EXISTS idx_users_username ON users(username);
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
```

## 🐛 Common Issues and Solutions

### Issue: "Access denied for user 'root'@'localhost'"
**Solution:** 
- Check if MySQL is running in XAMPP
- Verify database credentials in `db.php`
- Make sure the `task_manager` database exists

### Issue: "Table doesn't exist"
**Solution:**
- Run the SQL commands above in phpMyAdmin
- Make sure you're using the correct database name

### Issue: "Headers already sent" error
**Solution:**
- Make sure there are no spaces or output before `<?php` tags
- Check for any echo/print statements before header() calls

### Issue: Registration form shows errors but doesn't register
**Solution:**
- Use `test_register.php` to see detailed debug output
- Check if the `users` table has the correct structure
- Verify that `password_hash` column exists (not `password`)

## 🎯 What Should Work Now

✅ **Registration:** Users can register with username, email, and password  
✅ **Login:** Users can login with either email or username  
✅ **Password Security:** Passwords are hashed with `password_hash()`  
✅ **Database:** Proper connection and table structure  
✅ **Sessions:** User sessions are managed correctly  
✅ **Error Handling:** Proper error messages and validation  

## 🔍 Debug Files Created

- `test_db.php` - Test database connection and table structure
- `test_register.php` - Test registration with debug output
- `auth_debug.php` - Debug version of authentication functions
- `fix_database.sql` - SQL to fix database structure

## 📞 Next Steps

1. **Test the registration:** Use `test_register.php` first to see detailed output
2. **Check phpMyAdmin:** Verify users are being added to the database
3. **Test login:** Try logging in with the registered user
4. **Clean up:** Once everything works, you can delete the debug files

## 🎉 Success Indicators

You'll know everything is working when:
- ✅ Registration form submits without errors
- ✅ New users appear in phpMyAdmin `users` table
- ✅ Login works with registered credentials
- ✅ Dashboard loads after successful login
- ✅ Passwords are stored as hashed values in the database

Your Task Manager should now work perfectly! 🚀

