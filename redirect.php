<?php
// Simple redirect to handle root directory access
require_once __DIR__ . '/auth.php';

// If user is logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

// Otherwise, redirect to login
header('Location: login.php');
exit;
?>

