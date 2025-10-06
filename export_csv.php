<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

// Require user to be logged in
requireLogin();

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';

$where = ['user_id = ?'];
$params = [$_SESSION['user_id']];
$types = 'i';

if ($search !== '') {
	$where[] = "(title LIKE CONCAT('%', ?, '%') OR description LIKE CONCAT('%', ?, '%'))";
	$params[] = $search; $params[] = $search; $types .= 'ss';
}
if ($statusFilter === 'Pending' || $statusFilter === 'Completed') {
	$where[] = "status = ?";
	$params[] = $statusFilter; $types .= 's';
}

$sql = "SELECT id, title, description, status, created_at FROM tasks WHERE " . implode(' AND ', $where);
$sql .= ' ORDER BY id ASC';

$stmt = $conn->prepare($sql);
if ($stmt) {
	$stmt->bind_param($types, ...$params);
	$stmt->execute();
	$res = $stmt->get_result();
} else {
	die('Query prepare error');
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=tasks_export_' . date('Y-m-d_H-i-s') . '.csv');

$out = fopen('php://output', 'w');
// BOM for Excel compatibility
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['ID', 'Title', 'Description', 'Status', 'Created At']);
while ($row = $res->fetch_assoc()) {
	fputcsv($out, [
		$row['id'],
		$row['title'],
		$row['description'],
		$row['status'],
		$row['created_at']
	]);
}
fclose($out);
exit;


