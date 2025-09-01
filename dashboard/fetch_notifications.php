<?php
session_start();
require_once('../config/db.php');

header('Content-Type: application/json');

// Fetch latest 5 unassigned or critical requests
$sql = "SELECT r.id, r.category, r.status, r.predicted_priority, r.created_at
        FROM requests r
        WHERE r.status = 'pending' OR r.assigned_staff_id IS NULL OR r.predicted_priority = 'Critical'
        ORDER BY r.created_at DESC
        LIMIT 5";
$result = $conn->query($sql);

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = [
        'id' => $row['id'],
        'category' => $row['category'],
        'status' => $row['status'],
        'priority' => $row['predicted_priority'],
        'created_at' => $row['created_at']
    ];
}

echo json_encode([
    'count' => count($notifications),
    'items' => $notifications
]);
?>
