<?php
function log_request_action($conn, $request_id, $staff_id, $action, $notes = '') {
    $stmt = $conn->prepare("INSERT INTO request_logs (request_id, staff_id, action, notes) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $request_id, $staff_id, $action, $notes);
    $stmt->execute();
    $stmt->close();
}