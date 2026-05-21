<?php
/**
 * API: Fetch unread notifications (JSON)
 */
require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['unread' => 0, 'notifications' => []]);
    exit;
}

$db  = getDB();
$uid = $_SESSION['user_id'];

$countStmt = $db->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
$countStmt->execute([$uid]);
$unread = $countStmt->fetchColumn();

$stmt = $db->prepare(
    'SELECT id, title, message, type, is_read, created_at FROM notifications
     WHERE user_id = ? ORDER BY created_at DESC LIMIT 10'
);
$stmt->execute([$uid]);
$notifs = $stmt->fetchAll();

foreach ($notifs as &$n) {
    $n['time_ago'] = timeAgo($n['created_at']);
}

echo json_encode(['unread' => (int)$unread, 'notifications' => $notifs]);
