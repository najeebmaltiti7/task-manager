<?php
// Database connection settings
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'taskdb';

$mysqli = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
	die('Failed to connect to MySQL: ' . $mysqli->connect_error);
}

// Ensure proper charset
$mysqli->set_charset('utf8mb4');

// Helper: safely get request value
function req($key, $default = null) {
	return isset($_REQUEST[$key]) ? $_REQUEST[$key] : $default;
}

?>


