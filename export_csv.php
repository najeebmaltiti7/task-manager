<?php
require_once __DIR__ . '/db.php';

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';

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
$sql .= ' ORDER BY id ASC';

$stmt = $mysqli->prepare($sql);
if ($stmt && $types !== '') {
	$stmt->bind_param($types, ...$params);
}
if (!$stmt) {
	die('Query prepare error');
}
$stmt->execute();
$res = $stmt->get_result();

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


