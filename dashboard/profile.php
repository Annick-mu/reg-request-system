<?php
session_start();
require_once('../config/db.php');

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$message = '';
$error = '';

// Get user info
$user_sql = "SELECT * FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();

// Ensure 'created_at' fallback
$created_at = isset($user['created_at']) ? $user['created_at'] : null;

// Profile update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update_profile') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);

            if (empty($name) || empty($email)) {
                $error = 'All fields are required.';
            } else {
                $check_sql = "SELECT id FROM users WHERE email = ? AND id != ?";
                $check_stmt = $conn->prepare($check_sql);
                $check_stmt->bind_param("si", $email, $user_id);
                $check_stmt->execute();

                if ($check_stmt->get_result()->num_rows > 0) {
                    $error = 'Email already exists.';
                } else {
                    $update_sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("ssi", $name, $email, $user_id);

                    if ($update_stmt->execute()) {
                        $_SESSION["user_name"] = $name;
                        $_SESSION["user_email"] = $email;
                        $message = 'Profile updated successfully.';
                        $user['name'] = $name;
                        $user['email'] = $email;
                    } else {
                        $error = 'Failed to update profile.';
                    }
                }
            }
        } elseif ($_POST['action'] === 'change_password') {
            $current = $_POST['current_password'];
            $new = $_POST['new_password'];
            $confirm = $_POST['confirm_password'];

            if (empty($current) || empty($new) || empty($confirm)) {
                $error = 'All fields are required.';
            } elseif ($new !== $confirm) {
                $error = 'Passwords do not match.';
            } elseif (strlen($new) < 6) {
                $error = 'Password must be at least 6 characters.';
            } elseif (!password_verify($current, $user['password'])) {
                $error = 'Current password is incorrect.';
            } else {
                $hashed = password_hash($new, PASSWORD_DEFAULT);
                $pass_sql = "UPDATE users SET password = ? WHERE id = ?";
                $pass_stmt = $conn->prepare($pass_sql);
                $pass_stmt->bind_param("si", $hashed, $user_id);

                if ($pass_stmt->execute()) {
                    $message = 'Password changed successfully.';
                } else {
                    $error = 'Failed to change password.';
                }
            }
        }
    }
}

// Request statistics
$stats_sql = "SELECT 
                COUNT(*) AS total_requests,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed
              FROM requests WHERE user_id = ?";
$stats_stmt = $conn->prepare($stats_sql);
$stats_stmt->bind_param("i", $user_id);
$stats_stmt->execute();
$stats = $stats_stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profile | REG Request System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            min-height: 100vh;
        }
        .main-container {
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(13,110,253,0.08);
            padding: 2.5rem 2rem;
            margin-top: 3rem;
        }
        .navbar {
            background: #0d6efd !important;
        }
        .profile-card {
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(13,110,253,0.07);
            border: none;
            background: linear-gradient(135deg, #f8f9fa 60%, #e9ecef 100%);
        }
        .btn-main {
            background: linear-gradient(90deg, #0d6efd 60%, #0dcaf0 100%);
            color: #fff;
            border-radius: 8px;
        }
        .btn-main:hover {
            background: linear-gradient(90deg, #0dcaf0 60%, #0d6efd 100%);
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.25);
        }
        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            margin: 0 auto 1rem;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
            <i class="bi bi-lightning-charge"></i>REG Request System
        </a>
        <div class="navbar-nav ms-auto">
            <span class="navbar-text me-3">Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>!</span>
            <a class="btn btn-outline-light btn-sm" href="../auth/logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container main-container">
    <div class="row mb-4 text-center">
        <h2 class="fw-bold text-primary mb-1"><i class="bi bi-person-circle me-2"></i> Profile</h2>
        <p class="text-secondary">Manage your account settings</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= $message ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="row">
        <!-- Left: Profile Info & Password -->
        <div class="col-lg-8">
            <div class="card profile-card mb-4 p-4">
                <div class="text-center">
                    <div class="profile-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                    <h4 class="fw-bold"><?= htmlspecialchars($user['name']) ?></h4>
                    <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>
                    <span class="badge bg-primary"><?= ucfirst($user['role']) ?></span>
                </div>
                <hr>
                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <button class="btn btn-main" type="submit"><i class="bi bi-check-circle me-2"></i>Update Profile</button>
                </form>
            </div>

            <div class="card profile-card p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-lock me-2"></i>Change Password</h5>
                <form method="POST">
                    <input type="hidden" name="action" value="change_password">
                    <div class="mb-3"><input type="password" name="current_password" class="form-control" placeholder="Current Password" required></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><input type="password" name="new_password" class="form-control" placeholder="New Password" required></div>
                        <div class="col-md-6 mb-3"><input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required></div>
                    </div>
                    <button class="btn btn-main" type="submit"><i class="bi bi-key me-2"></i>Change Password</button>
                </form>
            </div>
        </div>

        <!-- Right: Stats & Details -->
        <div class="col-lg-4">
            <div class="card profile-card p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-graph-up me-2"></i>Your Statistics</h5>
                <div class="text-center">
                    <p>Total Requests: <strong><?= $stats['total_requests'] ?></strong></p>
                    <p>Pending: <strong><?= $stats['pending'] ?></strong></p>
                    <p>In Progress: <strong><?= $stats['in_progress'] ?></strong></p>
                    <p>Completed: <strong><?= $stats['completed'] ?></strong></p>
                </div>
            </div>

            <div class="card profile-card p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Account Details</h5>
                <p><small class="text-muted">Member Since</small><br><strong><?= $created_at ? date('M j, Y', strtotime($created_at)) : 'N/A' ?></strong></p>
                <p><small class="text-muted">Last Login</small><br><strong><?= $created_at ? date('M j, Y g:i A', strtotime($created_at)) : 'N/A' ?></strong></p>
                <p><small class="text-muted">Role</small><br><strong><?= ucfirst($user['role']) ?></strong></p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
