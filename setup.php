<?php
// Database setup script for Task Manager with Authentication
require_once __DIR__ . '/db.php';

$setupComplete = false;
$errors = [];
$messages = [];

// Check if users table exists
$checkUsers = $mysqli->query("SHOW TABLES LIKE 'users'");
$usersTableExists = $checkUsers && $checkUsers->num_rows > 0;

// Check if tasks table has user_id column
$checkUserColumn = false;
if ($usersTableExists) {
    $checkUserColumnQuery = $mysqli->query("SHOW COLUMNS FROM tasks LIKE 'user_id'");
    $checkUserColumn = $checkUserColumnQuery && $checkUserColumnQuery->num_rows > 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup'])) {
    try {
        $mysqli->begin_transaction();
        
        // Create users table if it doesn't exist
        if (!$usersTableExists) {
            $createUsersTable = "
                CREATE TABLE users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) NOT NULL UNIQUE,
                    email VARCHAR(100) NOT NULL UNIQUE,
                    password_hash VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    last_login TIMESTAMP NULL
                )";
            
            if (!$mysqli->query($createUsersTable)) {
                throw new Exception("Failed to create users table: " . $mysqli->error);
            }
            
            // Create indexes
            $mysqli->query("CREATE INDEX idx_users_username ON users(username)");
            $mysqli->query("CREATE INDEX idx_users_email ON users(email)");
            
            $messages[] = "Users table created successfully.";
        }
        
        // Add user_id column to tasks table if it doesn't exist
        if (!$checkUserColumn) {
            $addUserColumn = "ALTER TABLE tasks ADD COLUMN user_id INT NOT NULL DEFAULT 1";
            if (!$mysqli->query($addUserColumn)) {
                throw new Exception("Failed to add user_id column: " . $mysqli->error);
            }
            
            // Add foreign key constraint
            $addForeignKey = "ALTER TABLE tasks ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE";
            if (!$mysqli->query($addForeignKey)) {
                // Foreign key might fail if there are existing tasks, that's okay
                $messages[] = "Note: Could not add foreign key constraint (existing tasks may prevent this).";
            }
            
            // Create index
            $mysqli->query("CREATE INDEX idx_tasks_user_id ON tasks(user_id)");
            
            $messages[] = "User ID column added to tasks table.";
        }
        
        // Create default admin user if no users exist
        $userCount = $mysqli->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
        if ($userCount == 0) {
            $adminPassword = 'admin123';
            $passwordHash = password_hash($adminPassword, PASSWORD_DEFAULT);
            
            $stmt = $mysqli->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            $stmt->bind_param('sss', 'admin', 'admin@taskmanager.com', $passwordHash);
            
            if (!$stmt->execute()) {
                throw new Exception("Failed to create admin user: " . $stmt->error);
            }
            
            $messages[] = "Default admin user created (username: admin, password: admin123).";
        }
        
        $mysqli->commit();
        $setupComplete = true;
        
    } catch (Exception $e) {
        $mysqli->rollback();
        $errors[] = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Task Manager</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .setup-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2rem;
        }
        .setup-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 2rem;
            width: 100%;
            max-width: 600px;
        }
        .setup-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .setup-header h1 {
            color: #333;
            margin: 0 0 0.5rem 0;
            font-size: 1.8rem;
        }
        .setup-header p {
            color: #666;
            margin: 0;
        }
        .status-item {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            margin: 0.5rem 0;
            border-radius: 8px;
            border: 1px solid #e1e5e9;
        }
        .status-ok {
            background: #d1edff;
            border-color: #bee5eb;
            color: #0c5460;
        }
        .status-warning {
            background: #fff3cd;
            border-color: #ffeaa7;
            color: #856404;
        }
        .status-error {
            background: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        .btn-setup {
            width: 100%;
            padding: 12px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 1rem;
        }
        .btn-setup:hover {
            background: #157347;
        }
        .btn-setup:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background: #d1edff;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .alert ul {
            margin: 0;
            padding-left: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-card">
            <div class="setup-header">
                <h1>Task Manager Setup</h1>
                <p>Configure your database for user authentication</p>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($messages)): ?>
                <div class="alert alert-success">
                    <ul>
                        <?php foreach ($messages as $message): ?>
                            <li><?php echo htmlspecialchars($message); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <h3>Database Status</h3>
            
            <div class="status-item <?php echo $usersTableExists ? 'status-ok' : 'status-warning'; ?>">
                <span style="margin-right: 0.5rem;">
                    <?php echo $usersTableExists ? '✓' : '⚠'; ?>
                </span>
                <span>
                    <?php if ($usersTableExists): ?>
                        Users table exists
                    <?php else: ?>
                        Users table needs to be created
                    <?php endif; ?>
                </span>
            </div>
            
            <div class="status-item <?php echo $checkUserColumn ? 'status-ok' : 'status-warning'; ?>">
                <span style="margin-right: 0.5rem;">
                    <?php echo $checkUserColumn ? '✓' : '⚠'; ?>
                </span>
                <span>
                    <?php if ($checkUserColumn): ?>
                        Tasks table has user_id column
                    <?php else: ?>
                        Tasks table needs user_id column
                    <?php endif; ?>
                </span>
            </div>
            
            <?php if ($setupComplete): ?>
                <div class="alert alert-success">
                    <strong>Setup Complete!</strong><br>
                    Your Task Manager is ready to use with authentication.
                    <br><br>
                    <a href="login.php" style="color: #0c5460; font-weight: 600;">Go to Login Page →</a>
                </div>
            <?php elseif (!$usersTableExists || !$checkUserColumn): ?>
                <form method="POST">
                    <p>Click the button below to set up the database for user authentication:</p>
                    <button type="submit" name="setup" class="btn-setup">
                        Set Up Database
                    </button>
                </form>
            <?php else: ?>
                <div class="alert alert-success">
                    <strong>Database is already set up!</strong><br>
                    Your Task Manager is ready to use.
                    <br><br>
                    <a href="login.php" style="color: #0c5460; font-weight: 600;">Go to Login Page →</a>
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #e1e5e9;">
                <h4>Default Admin Account</h4>
                <p style="margin: 0.5rem 0; color: #666;">
                    <strong>Username:</strong> admin<br>
                    <strong>Password:</strong> admin123<br>
                    <strong>Email:</strong> admin@taskmanager.com
                </p>
                <p style="font-size: 0.875rem; color: #999;">
                    Please change the admin password after first login!
                </p>
            </div>
        </div>
    </div>
</body>
</html>

