# Task Manager Setup Guide

## 🚀 Quick Setup Instructions

### 1. Database Setup
1. Open **phpMyAdmin** in your browser (http://localhost/phpmyadmin)
2. Create a database called `task_manager` if you haven't already
3. Run the SQL from `create_tasks_table.sql` in phpMyAdmin:
   ```sql
   USE task_manager;
   
   CREATE TABLE IF NOT EXISTS tasks (
       id INT AUTO_INCREMENT PRIMARY KEY,
       user_id INT NOT NULL,
       title VARCHAR(255) NOT NULL,
       description TEXT,
       status ENUM('Pending', 'Completed') DEFAULT 'Pending',
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
       FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
   );
   
   CREATE INDEX idx_tasks_user_id ON tasks(user_id);
   CREATE INDEX idx_tasks_status ON tasks(status);
   ```

### 2. Test Your Application
1. Open your browser and go to: `http://localhost/task-manager`
2. You should be redirected to the login page
3. Click "Register here" to create your first account
4. After registration, login with your new account
5. You'll see the dashboard - try adding some tasks!

## 📁 File Structure
```
task-manager/
├── auth.php              # Database connection & auth functions
├── index.php             # Main entry point (redirects)
├── login.php             # Login page
├── register.php          # Registration page
├── dashboard.php         # Main dashboard after login
├── add_task.php          # Add new tasks
├── view_tasks.php        # View all tasks
├── logout.php            # Logout functionality
├── create_tasks_table.sql # Database setup
└── SETUP_GUIDE.md        # This file
```

## 🔧 Features Included

### ✅ Authentication System
- User registration with validation
- Secure login with password hashing
- Session management
- Logout functionality

### ✅ Task Management
- Add new tasks with title, description, and status
- View all your tasks in a beautiful grid layout
- Mark tasks as pending or completed
- Delete tasks
- Task statistics (total, pending, completed)

### ✅ User Experience
- Responsive design that works on mobile
- Beautiful gradient backgrounds
- Clean, modern interface
- Success/error messages
- Form validation

## 🎯 How to Use

### For New Users:
1. Go to `http://localhost/task-manager`
2. Click "Register here"
3. Fill out the registration form
4. Login with your new account
5. Start adding tasks!

### For Existing Users:
1. Go to `http://localhost/task-manager`
2. Login with your email and password
3. Use the dashboard to manage your tasks

## 🔒 Security Features
- Passwords are securely hashed using PHP's `password_hash()`
- SQL injection protection with prepared statements
- XSS protection with HTML escaping
- Users can only see and manage their own tasks
- Session-based authentication

## 🐛 Troubleshooting

### "Call to a member function prepare() on null"
- Make sure your database credentials in `auth.php` are correct
- Ensure the `task_manager` database exists
- Check that MySQL is running in XAMPP

### "Table 'task_manager.users' doesn't exist"
- Make sure you've created the `users` table in phpMyAdmin
- Verify the table has the correct structure (id, username, email, password, created_at)

### "Table 'task_manager.tasks' doesn't exist"
- Run the SQL from `create_tasks_table.sql` in phpMyAdmin

### Pages not loading
- Make sure XAMPP Apache is running
- Check that files are in the correct folder: `C:\xampp\htdocs\task-manager\`
- Try accessing `http://localhost/task-manager` directly

## 🎨 Customization Ideas

### Easy Customizations:
- Change colors in the CSS (search for `#667eea` and `#764ba2`)
- Modify the logo text in headers
- Add more task status options (In Progress, On Hold, etc.)
- Change the date format in task listings

### Advanced Features You Could Add:
- Task categories/tags
- Due dates for tasks
- File attachments
- Task search and filtering
- Email notifications
- User profiles
- Task sharing between users

## 📚 Learning Resources

This project teaches you:
- PHP basics (variables, functions, arrays)
- MySQL database operations (SELECT, INSERT, UPDATE, DELETE)
- HTML forms and form handling
- CSS styling and responsive design
- Session management
- Security best practices
- File organization

## 🎉 Congratulations!

You now have a fully functional Task Manager application with user authentication! This is a great foundation for learning web development with PHP and MySQL.

Happy coding! 🚀

