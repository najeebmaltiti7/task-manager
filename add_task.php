<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$title = isset($_POST['title']) ? trim($_POST['title']) : '';
	$description = isset($_POST['description']) ? trim($_POST['description']) : null;

	$errors = [];
	if ($title === '') { $errors[] = 'Title is required.'; }

	if (empty($errors)) {
		$stmt = $mysqli->prepare("INSERT INTO tasks (title, description, status) VALUES (?, ?, 'Pending')");
		$stmt->bind_param('ss', $title, $description);
		$stmt->execute();
		header('Location: index.php');
		exit;
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Add Task</title>
	<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<div class="container" style="max-width: 720px;">
	<a href="index.php" class="btn btn-outline-secondary">← Back</a>
	<h3 style="margin: 12px 0;">Add Task</h3>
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
			<input type="text" name="title" required>
		</div>
		<div>
			<label>Description</label>
			<textarea name="description" rows="4" placeholder="Optional"></textarea>
		</div>
		<div>
			<button class="btn btn-primary" type="submit">Save</button>
			<a class="btn btn-outline-secondary" href="index.php">Cancel</a>
		</div>
	</form>
</div>
</body>
</html>


