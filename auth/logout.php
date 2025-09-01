<?php
session_start();
require_once('../config/db.php');
require_once('../includes/log_request_action.php');

log_request_action($conn, null, $_SESSION['user_id'], "Staff logged out");

session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging Out | REG Request System</title>
    <meta http-equiv="refresh" content="2;url=login.php">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="text-center">
        <div class="alert alert-info shadow-lg rounded-3" role="alert">
            <h4 class="alert-heading">Logging you out...</h4>
            <p>Thank you for using REG Request System. Redirecting you to login page.</p>
            <hr>
            <p class="mb-0">If you are not redirected, <a href="login.php" class="alert-link">click here</a>.</p>
        </div>
    </div>
</body>
</html>
