<?php
// fix_database.php - Automatically fix database structure
require_once 'db.php';

echo "<h2>Database Fix Script</h2>";

// Test connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
} else {
    echo "✅ Database connection successful!<br><br>";
}

// Check if tasks table exists
$result = $conn->query("SHOW TABLES LIKE 'tasks'");
if ($result->num_rows == 0) {
    echo "❌ Tasks table doesn't exist. Creating it...<br>";
    
    // Create tasks table
    $sql = "CREATE TABLE tasks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL DEFAULT 1,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        status ENUM('Pending', 'Completed') DEFAULT 'Pending',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "✅ Tasks table created successfully!<br>";
    } else {
        echo "❌ Error creating tasks table: " . $conn->error . "<br>";
    }
} else {
    echo "✅ Tasks table exists.<br>";
    
    // Check if user_id column exists
    $result = $conn->query("SHOW COLUMNS FROM tasks LIKE 'user_id'");
    if ($result->num_rows == 0) {
        echo "❌ user_id column doesn't exist. Adding it...<br>";
        
        // Add user_id column
        $sql = "ALTER TABLE tasks ADD COLUMN user_id INT NOT NULL DEFAULT 1";
        if ($conn->query($sql) === TRUE) {
            echo "✅ user_id column added successfully!<br>";
        } else {
            echo "❌ Error adding user_id column: " . $conn->error . "<br>";
        }
    } else {
        echo "✅ user_id column exists.<br>";
    }
}

// Check if foreign key constraint exists
$result = $conn->query("SELECT * FROM information_schema.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = 'task_manager' 
    AND TABLE_NAME = 'tasks' 
    AND COLUMN_NAME = 'user_id' 
    AND CONSTRAINT_NAME != 'PRIMARY'");

if ($result->num_rows == 0) {
    echo "❌ Foreign key constraint doesn't exist. Adding it...<br>";
    
    // Add foreign key constraint
    $sql = "ALTER TABLE tasks ADD CONSTRAINT fk_tasks_user_id 
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE";
    
    if ($conn->query($sql) === TRUE) {
        echo "✅ Foreign key constraint added successfully!<br>";
    } else {
        echo "❌ Error adding foreign key constraint: " . $conn->error . "<br>";
    }
} else {
    echo "✅ Foreign key constraint exists.<br>";
}

// Show final table structure
echo "<br><h3>Final Tasks Table Structure:</h3>";
$result = $conn->query("DESCRIBE tasks");
if ($result) {
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<br><a href='add_task.php'>Test Add Task</a> | <a href='view_tasks.php'>Test View Tasks</a> | <a href='dashboard.php'>Dashboard</a>";
?>

