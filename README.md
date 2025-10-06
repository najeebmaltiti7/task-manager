# Task Manager with Authentication

This is a complete PHP task management system with user authentication, built on top of the existing task manager application.

## Features

### Authentication System
- **User Registration**: Create new accounts with username, email, and password
- **User Login**: Secure login with username/email and password
- **Password Security**: Passwords are hashed using PHP's `password_hash()` function
- **Session Management**: Secure session handling with automatic logout
- **User-Specific Tasks**: Each user can only see and manage their own tasks

### Security Features
- SQL injection protection with prepared statements
- XSS protection with HTML escaping
- Password hashing and verification
- User session validation
- Access control on all pages

## Installation & Setup

### 1. Database Setup
Run the setup script to configure your database:
```
http://your-domain/task-manager/setup.php
```

This will:
- Create the `users` table
- Add `user_id` column to the `tasks` table
- Create necessary indexes and foreign keys
- Create a default admin user

### 2. Default Admin Account
After setup, you can login with:
- **Username**: `admin`
- **Password**: `admin123`
- **Email**: `admin@taskmanager.com`

**⚠️ Important**: Change the admin password after first login!

### 3. File Structure
```
task-manager/
├── auth.php              # Authentication helper functions
├── login.php             # User login page
├── register.php          # User registration page
├── logout.php            # Logout handler
├── setup.php             # Database setup script
├── redirect.php          # Root directory redirect
├── index.php             # Main dashboard (protected)
├── add_task.php          # Add task (protected)
├── edit_task.php         # Edit task (protected)
├── delete_task.php       # Delete task (protected)
├── export_csv.php        # Export tasks (protected)
├── print_view.php        # Print view (protected)
├── db.php                # Database connection
├── sql/
│   ├── task_table.sql    # Original task table
│   └── users_table.sql   # Users table schema
└── assets/
    ├── css/styles.css    # Styling
    └── js/app.js         # JavaScript functionality
```

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);
```

### Updated Tasks Table
```sql
ALTER TABLE tasks ADD COLUMN user_id INT NOT NULL DEFAULT 1;
ALTER TABLE tasks ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;
```

## Usage

### For Users
1. **Registration**: Visit `/register.php` to create a new account
2. **Login**: Visit `/login.php` to sign in
3. **Dashboard**: After login, access the main task dashboard at `/index.php`
4. **Task Management**: Add, edit, delete, and manage your personal tasks
5. **Export/Print**: Export your tasks to CSV or print them
6. **Logout**: Click the logout button in the header

### For Administrators
- Use the default admin account to access all features
- Users can only see and manage their own tasks
- All existing functionality is preserved with user isolation

## Security Considerations

### Password Requirements
- Minimum 6 characters
- Validated on both client and server side
- Stored as secure hashes using `password_hash()`

### Username Requirements
- Minimum 3 characters
- Only letters, numbers, and underscores allowed
- Must be unique

### Email Requirements
- Must be a valid email format
- Must be unique

### Session Security
- Sessions are managed securely
- Automatic logout on session expiry
- CSRF protection through form validation

## API/Function Reference

### Authentication Functions (auth.php)

#### `loginUser($usernameOrEmail, $password)`
Logs in a user with username/email and password.
- Returns: `['success' => bool, 'user' => array|'error' => string]`

#### `registerUser($username, $email, $password)`
Registers a new user account.
- Returns: `['success' => bool, 'user_id' => int|'errors' => array]`

#### `isLoggedIn()`
Checks if current user is logged in.
- Returns: `boolean`

#### `getCurrentUser()`
Gets current logged-in user data.
- Returns: `array|null`

#### `logoutUser()`
Logs out the current user.

#### `requireLogin()`
Redirects to login page if user is not logged in.

#### `redirectIfLoggedIn()`
Redirects to dashboard if user is already logged in.

## Migration from Original System

The authentication system is designed to be backward compatible:

1. **Existing Tasks**: All existing tasks are assigned to the default admin user (user_id = 1)
2. **No Data Loss**: Original functionality is preserved
3. **Gradual Migration**: Users can be added gradually without affecting existing data

## Troubleshooting

### Common Issues

1. **"Failed to connect to MySQL"**
   - Check database credentials in `db.php`
   - Ensure MySQL server is running

2. **"Users table doesn't exist"**
   - Run the setup script at `/setup.php`

3. **"Access denied" errors**
   - Ensure user is logged in
   - Check session configuration

4. **Tasks not showing**
   - Verify user_id column exists in tasks table
   - Run setup script to update database schema

### Database Connection
Update `db.php` with your database credentials:
```php
$DB_HOST = 'localhost';
$DB_USER = 'your_username';
$DB_PASS = 'your_password';
$DB_NAME = 'taskdb';
```

## Development Notes

- All database queries use prepared statements for security
- HTML output is escaped using `h()` function to prevent XSS
- Session management follows PHP best practices
- The system is designed to be easily extensible

## License

This authentication system extends the original task manager and maintains the same license terms.

