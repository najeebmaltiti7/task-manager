<?php
// test_register.php - Test registration with debug output
require_once 'auth_debug.php';

echo "<h1>Test Registration with Debug Output</h1>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    echo "<h3>Form Data Received:</h3>";
    echo "Username: $username<br>";
    echo "Email: $email<br>";
    echo "Password: [hidden]<br>";
    echo "Confirm Password: [hidden]<br><br>";
    
    // Basic validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        echo "❌ Please fill in all fields!<br>";
    } elseif ($password !== $confirm_password) {
        echo "❌ Passwords do not match!<br>";
    } elseif (strlen($password) < 6) {
        echo "❌ Password must be at least 6 characters long!<br>";
    } else {
        echo "<h3>Calling registerUser function:</h3>";
        $result = registerUser($username, $email, $password);
        
        echo "<h3>Registration Result:</h3>";
        if ($result['success']) {
            echo "✅ Registration successful!<br>";
            echo "User ID: " . $result['user_id'] . "<br>";
            echo "<br><a href='login.php'>Go to Login</a>";
        } else {
            echo "❌ Registration failed:<br>";
            foreach ($result['errors'] as $error) {
                echo "- $error<br>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Registration</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { padding: 8px; width: 300px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required
                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
        </div>
        
        <button type="submit">Test Registration</button>
    </form>
    
    <br><br>
    <a href="test_db.php">Test Database Connection</a> | 
    <a href="register.php">Go to Real Registration</a>
</body>
</html>

