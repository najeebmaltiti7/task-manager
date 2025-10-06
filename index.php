<?php
require_once __DIR__ . '/db.php';

// Filters and search
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';

// Counts
$counts = [
	'total' => 0,
	'completed' => 0,
	'pending' => 0
];

$res = $mysqli->query("SELECT 
	SUM(1) AS total,
	SUM(status = 'Completed') AS completed,
	SUM(status = 'Pending') AS pending
	FROM tasks");
if ($res) {
	$row = $res->fetch_assoc();
	$counts['total'] = (int)$row['total'];
	$counts['completed'] = (int)$row['completed'];
	$counts['pending'] = (int)$row['pending'];
	$res->free();
}

// Build query for list
$where = [];
$params = [];
$types = '';
if ($search !== '') {
	$where[] = "(title LIKE CONCAT('%', ?, '%') OR description LIKE CONCAT('%', ?, '%'))";
	$params[] = $search; $params[] = $search; $types .= 'ss';
}
if ($statusFilter === 'Pending' || $statusFilter === 'Completed') {
	$where[] = "status = ?";
	$params[] = $statusFilter; $types .= 's';
}

$sql = "SELECT id, title, description, status, created_at FROM tasks";
if (count($where) > 0) {
	$sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= " ORDER BY status = 'Pending' DESC, created_at DESC";

$stmt = $mysqli->prepare($sql);
if ($stmt && $types !== '') {
	$stmt->bind_param($types, ...$params);
}
if ($stmt) {
	$stmt->execute();
	$list = $stmt->get_result();
} else {
	$list = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Task Manager</title>
	<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header class="app-header">
	<div class="container"><div class="brand">Task Manager</div></div>
</header>

<div class="container">
    <div class="actions-bar" style="margin-bottom:12px;">
        <a href="add_task.php" class="btn btn-primary">+ Add Task</a>
        <form method="get" role="search">
            <input type="text" name="q" placeholder="Search tasks" value="<?php echo htmlspecialchars($search); ?>">
            <select name="status">
                <option value="">All</option>
                <option value="Pending" <?php echo $statusFilter==='Pending'?'selected':''; ?>>Pending</option>
                <option value="Completed" <?php echo $statusFilter==='Completed'?'selected':''; ?>>Completed</option>
            </select>
            <button class="btn btn-outline-secondary" type="submit">Filter</button>
            <?php $qs = http_build_query(['q'=>$search,'status'=>$statusFilter]); ?>
            <a class="btn btn-outline-success" href="export_csv.php<?php echo $qs?('?' . $qs):''; ?>">Export CSV</a>
            <a class="btn btn-outline-primary" href="print_view.php<?php echo $qs?('?' . $qs):''; ?>" target="_blank">Print</a>
        </form>
    </div>

	<div class="cards" style="margin-bottom:12px;">
		<div class="card"><div class="card-body"><div class="text-muted" style="margin-bottom:4px;">Total</div><div class="display-6"><?php echo $counts['total']; ?></div></div></div>
		<div class="card"><div class="card-body"><div class="text-muted" style="margin-bottom:4px;">Pending</div><div class="display-6 text-warning"><?php echo $counts['pending']; ?></div></div></div>
		<div class="card"><div class="card-body"><div class="text-muted" style="margin-bottom:4px;">Completed</div><div class="display-6 text-success"><?php echo $counts['completed']; ?></div></div></div>
	</div>

	<div class="card">
		<div class="card-header d-flex align-items-center justify-content-between">
			<strong>Tasks</strong>
			<small class="text-muted">Click status to toggle</small>
		</div>
		<div class="table-wrap">
			<table>
				<thead>
					<tr>
						<th>Status</th>
						<th>Title</th>
						<th>Description</th>
						<th>Created</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
				<?php if ($list && $list->num_rows > 0): ?>
					<?php while ($t = $list->fetch_assoc()): ?>
					<tr>
						<td><span class="badge <?php echo $t['status']==='Completed'?'badge-success':'badge-pending'; ?> toggle-status-badge" data-id="<?php echo (int)$t['id']; ?>" data-status="<?php echo $t['status']; ?>"><?php echo htmlspecialchars($t['status']); ?></span></td>
						<td><strong><?php echo htmlspecialchars($t['title']); ?></strong></td>
						<td class="text-truncate" style="max-width: 420px;">&nbsp;<?php echo htmlspecialchars((string)$t['description']); ?></td>
						<td><?php echo htmlspecialchars($t['created_at']); ?></td>
						<td class="text-end">
							<a class="btn btn-sm btn-outline-primary" href="edit_task.php?id=<?php echo (int)$t['id']; ?>">Edit</a>
							<a class="btn btn-sm btn-outline-danger" href="delete_task.php?id=<?php echo (int)$t['id']; ?>" onclick="return confirm('Delete this task?');">Delete</a>
						</td>
					</tr>
					<?php endwhile; ?>
				<?php else: ?>
					<tr><td colspan="5" class="text-center text-muted" style="padding:24px;">No tasks found.</td></tr>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>


