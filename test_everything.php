<?php
// test_everything.php - Test all functionality
require_once 'auth.php';

echo "<h1>🧪 Complete Task Manager Test</h1>";

// Test 1: Database Connection
echo "<h2>1. Database Connection Test</h2>";
if ($conn && !$conn->connect_error) {
    echo "✅ Database connection successful!<br>";
} else {
    echo "❌ Database connection failed!<br>";
    exit;
}

// Test 2: Check if user is logged in
echo "<h2>2. User Login Test</h2>";
if (isset($_SESSION['user_id'])) {
    echo "✅ User is logged in!<br>";
    echo "User ID: " . $_SESSION['user_id'] . "<br>";
    echo "Username: " . $_SESSION['username'] . "<br>";
} else {
    echo "❌ User is not logged in!<br>";
    echo "<a href='login.php'>Please login first</a><br>";
    exit;
}

// Test 3: Check tasks table structure
echo "<h2>3. Tasks Table Structure Test</h2>";
$result = $conn->query("DESCRIBE tasks");
if ($result) {
    echo "✅ Tasks table exists!<br>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row['Field'] . "</td><td>" . $row['Type'] . "</td></tr>";
    }
    echo "</table>";
    
    // Check if user_id column exists
    $has_user_id = false;
    $result->data_seek(0);
    while ($row = $result->fetch_assoc()) {
        if ($row['Field'] === 'user_id') {
            $has_user_id = true;
            break;
        }
    }
    
    if ($has_user_id) {
        echo "✅ user_id column exists!<br>";
    } else {
        echo "❌ user_id column missing! <a href='fix_database.php'>Fix Database</a><br>";
    }
} else {
    echo "❌ Tasks table doesn't exist! <a href='fix_database.php'>Fix Database</a><br>";
}

// Test 4: Test adding a task
echo "<h2>4. Add Task Test</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_add_task'])) {
    $title = "Test Task " . date('Y-m-d H:i:s');
    $description = "This is a test task created automatically.";
    $user_id = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, status) VALUES (?, ?, ?, 'Pending')");
    $stmt->bind_param('iss', $user_id, $title, $description);
    
    if ($stmt->execute()) {
        echo "✅ Test task added successfully!<br>";
        echo "Task ID: " . $conn->insert_id . "<br>";
    } else {
        echo "❌ Error adding test task: " . $stmt->error . "<br>";
    }
} else {
    echo "<form method='POST'>";
    echo "<button type='submit' name='test_add_task'>Add Test Task</button>";
    echo "</form>";
}

// Test 5: Test viewing tasks
echo "<h2>5. View Tasks Test</h2>";
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM tasks WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$count = $result->fetch_assoc()['count'];

echo "✅ You have $count task(s) in the database.<br>";

if ($count > 0) {
    echo "<a href='view_tasks.php'>View Your Tasks</a><br>";
} else {
    echo "Add some tasks to test the view functionality.<br>";
}

// Test 6: Test all pages
echo "<h2>6. Page Links Test</h2>";
echo "<ul>";
echo "<li><a href='dashboard.php'>Dashboard</a></li>";
echo "<li><a href='add_task.php'>Add Task</a></li>";
echo "<li><a href='view_tasks.php'>View Tasks</a></li>";
echo "<li><a href='profile.php'>Profile</a></li>";
echo "<li><a href='logout.php'>Logout</a></li>";
echo "</ul>";

echo "<h2>🎉 Test Complete!</h2>";
echo "<p>If all tests show ✅, your Task Manager is working perfectly!</p>";
?>

