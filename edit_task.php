<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// Require user to be logged in
requireLogin();

// AJAX toggle status handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_status') {
	$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
	if ($id > 0) {
		$stmt = $conn->prepare("SELECT status FROM tasks WHERE id = ? AND user_id = ?");
		$stmt->bind_param('ii', $id, $_SESSION['user_id']);
		$stmt->execute();
		$res = $stmt->get_result();
		if ($res && $res->num_rows === 1) {
			$row = $res->fetch_assoc();
			$newStatus = $row['status'] === 'Completed' ? 'Pending' : 'Completed';
			$updateStmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
			$updateStmt->bind_param('sii', $newStatus, $id, $_SESSION['user_id']);
			$updateStmt->execute();
			header('Content-Type: application/json');
			echo json_encode(['ok' => true, 'status' => $newStatus]);
			exit;
		}
	}
	header('Content-Type: application/json');
	echo json_encode(['ok' => false]);
	exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
	header('Location: index.php');
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$title = isset($_POST['title']) ? trim($_POST['title']) : '';
	$description = isset($_POST['description']) ? trim($_POST['description']) : null;
	$status = isset($_POST['status']) && in_array($_POST['status'], ['Pending','Completed']) ? $_POST['status'] : 'Pending';

	$errors = [];
	if ($title === '') { $errors[] = 'Title is required.'; }

	if (empty($errors)) {
		$stmt = $conn->prepare("UPDATE tasks SET title = ?, description = ?, status = ? WHERE id = ? AND user_id = ?");
		$stmt->bind_param('sssii', $title, $description, $status, $id, $_SESSION['user_id']);
		$stmt->execute();
		header('Location: index.php');
		exit;
	}
}

$task = null;
$stmt = $conn->prepare("SELECT id, title, description, status FROM tasks WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
if ($res && $res->num_rows === 1) {
	$task = $res->fetch_assoc();
} else {
	header('Location: index.php');
	exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit Task</title>
	<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<div class="container" style="max-width: 720px;">
	<a href="index.php" class="btn btn-outline-secondary">← Back</a>
	<h3 style="margin: 12px 0;">Edit Task</h3>
	<?php if (!empty($errors)): ?>
		<div class="text-muted" style="color:#dc3545;">
			<ul>
				<?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
	<form method="post" class="stack">
		<div>
			<label>Title</label>
			<input type="text" name="title" required value="<?php echo htmlspecialchars($task['title']); ?>">
		</div>
		<div>
			<label>Description</label>
			<textarea name="description" rows="4" placeholder="Optional"><?php echo htmlspecialchars((string)$task['description']); ?></textarea>
		</div>
		<div>
			<label>Status</label>
			<select name="status">
				<option value="Pending" <?php echo $task['status']==='Pending'?'selected':''; ?>>Pending</option>
				<option value="Completed" <?php echo $task['status']==='Completed'?'selected':''; ?>>Completed</option>
			</select>
		</div>
		<div>
			<button class="btn btn-primary" type="submit">Save</button>
			<a class="btn btn-outline-secondary" href="index.php">Cancel</a>
		</div>
	</form>
</div>
</body>
</html>


