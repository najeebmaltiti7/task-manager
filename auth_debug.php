<?php
// auth_debug.php - Debug version of auth.php with error reporting
require_once 'db.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Test database connection
if (!$conn) {
    die("❌ Database connection is null!");
}

if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

echo "✅ Database connection is working!<br>";

/**
 * Register a new user (with debug output)
 */
function registerUser($username, $email, $password) {
    global $conn;
    
    echo "🔍 Debug: Starting registration for username: $username, email: $email<br>";
    
    $errors = [];

    // Validate username
    if (empty($username) || strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters long';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username can only contain letters, numbers, and underscores';
    }

    // Validate email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address';
    }

    // Validate password
    if (empty($password) || strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long';
    }

    if (!empty($errors)) {
        echo "🔍 Debug: Validation errors: " . implode(", ", $errors) . "<br>";
        return ['success' => false, 'errors' => $errors];
    }

    echo "🔍 Debug: Validation passed<br>";

    // Check if username already exists
    echo "🔍 Debug: Checking if username exists...<br>";
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    if (!$stmt) {
        echo "❌ Debug: Error preparing username check: " . $conn->error . "<br>";
        return ['success' => false, 'errors' => ['Database error']];
    }
    
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $errors[] = 'Username already exists';
    }

    // Check if email already exists
    echo "🔍 Debug: Checking if email exists...<br>";
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if (!$stmt) {
        echo "❌ Debug: Error preparing email check: " . $conn->error . "<br>";
        return ['success' => false, 'errors' => ['Database error']];
    }
    
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $errors[] = 'Email already exists';
    }

    if (!empty($errors)) {
        echo "🔍 Debug: Duplicate check errors: " . implode(", ", $errors) . "<br>";
        return ['success' => false, 'errors' => $errors];
    }

    echo "🔍 Debug: No duplicates found<br>";

    // Create user
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    echo "🔍 Debug: Password hashed successfully<br>";
    
    $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
    if (!$stmt) {
        echo "❌ Debug: Error preparing insert: " . $conn->error . "<br>";
        return ['success' => false, 'errors' => ['Database error']];
    }
    
    $stmt->bind_param('sss', $username, $email, $passwordHash);
    
    if ($stmt->execute()) {
        $userId = $conn->insert_id;
        echo "✅ Debug: User created successfully with ID: $userId<br>";
        
        // Auto-login after registration
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        
        return ['success' => true, 'user_id' => $userId];
    } else {
        echo "❌ Debug: Error executing insert: " . $stmt->error . "<br>";
        return ['success' => false, 'errors' => ['Registration failed. Please try again.']];
    }
}

/**
 * Login user (with debug output)
 */
function loginUser($usernameOrEmail, $password) {
    global $conn;
    
    echo "🔍 Debug: Starting login for: $usernameOrEmail<br>";

    $field = filter_var($usernameOrEmail, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
    echo "🔍 Debug: Using field: $field<br>";
    
    $stmt = $conn->prepare("SELECT id, username, email, password_hash FROM users WHERE $field = ?");
    if (!$stmt) {
        echo "❌ Debug: Error preparing login query: " . $conn->error . "<br>";
        return ['success' => false, 'error' => 'Database error'];
    }
    
    $stmt->bind_param('s', $usernameOrEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        echo "🔍 Debug: User found in database<br>";

        if (password_verify($password, $user['password_hash'])) {
            echo "✅ Debug: Password verified successfully<br>";
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            return ['success' => true, 'user' => $user];
        } else {
            echo "❌ Debug: Password verification failed<br>";
        }
    } else {
        echo "❌ Debug: No user found with $field: $usernameOrEmail<br>";
    }

    return ['success' => false, 'error' => 'Invalid username/email or password'];
}
?>

