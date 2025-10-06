<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// Require user to be logged in
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
	// Only allow deleting tasks that belong to the current user
	$stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
	$stmt->bind_param('ii', $id, $_SESSION['user_id']);
	$stmt->execute();
}

header('Location: index.php');
exit;


