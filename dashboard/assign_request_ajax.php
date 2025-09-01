<?php
session_start();
require_once('../config/db.php');
require_once('../includes/log_request_action.php');
require_once('send_mail.php');

header('Content-Type: application/json');

// Check if user is admin
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$request_id = intval($data['request_id'] ?? 0);
$staff_id = intval($data['staff_id'] ?? 0);

if (!$request_id || !$staff_id) {
    echo json_encode(['success' => false, 'error' => 'Invalid request or staff ID.']);
    exit;
}

// Verify that the staff member exists and has staff role
$staff_check = $conn->prepare("SELECT id, email, name FROM users WHERE id = ? AND role = 'staff'");
$staff_check->bind_param("i", $staff_id);
$staff_check->execute();
$staff_result = $staff_check->get_result();

if ($staff_result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid staff member selected.']);
    exit;
}

$staff = $staff_result->fetch_assoc();

// Verify that the request exists
$request_check = $conn->prepare("SELECT id, category, description, title FROM requests WHERE id = ?");
$request_check->bind_param("i", $request_id);
$request_check->execute();
$request_result = $request_check->get_result();

if ($request_result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Request not found.']);
    exit;
}

$request = $request_result->fetch_assoc();

// Assign the request to the staff
$stmt = $conn->prepare("UPDATE requests SET assigned_staff_id = ?, status = 'In Progress' WHERE id = ?");
$stmt->bind_param("ii", $staff_id, $request_id);

if ($stmt->execute()) {
    // Log the request assignment action
    log_request_action($conn, $request_id, $staff_id, "Assigned to staff", "Staff: " . $staff['name']);

    // Compose and send email
    $to = $staff['email'];
    $subject = "New Request Assigned: #" . $request_id;
    $message = "<html><body>";
    $message .= "<h2>New Request Assignment</h2>";
    $message .= "<p>Hello " . htmlspecialchars($staff['name']) . ",</p>";
    $message .= "<p>You have been assigned a new request. Here are the details:</p>";
    $message .= "<ul>";
    $message .= "<li><strong>Request ID:</strong> #" . $request_id . "</li>";
    $message .= "<li><strong>Title:</strong> " . htmlspecialchars($request['title'] ?? 'N/A') . "</li>";
    $message .= "<li><strong>Category:</strong> " . htmlspecialchars($request['category']) . "</li>";
    $message .= "<li><strong>Description:</strong> " . htmlspecialchars($request['description']) . "</li>";
    $message .= "</ul>";
    $message .= "<p>Please log in to your dashboard to review and work on this request.</p>";
    $message .= "<p>Best regards,<br>REG Admin Team</p>";
    $message .= "</body></html>";

    $mail_sent = send_mail($to, $staff['name'], $subject, $message);

    if ($mail_sent) {
        echo json_encode(['success' => true, 'message' => 'Request assigned successfully and email sent to staff member.']);
    } else {
        echo json_encode(['success' => true, 'message' => 'Request assigned successfully, but email failed to send.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to assign request. Please try again.']);
}
?>
