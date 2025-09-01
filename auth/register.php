<?php
session_start();
require_once('../includes/Security.php');

// Configure secure session
Security::secureSession();

// Check if already logged in
if (isset($_SESSION["user_id"])) {
    header("Location: ../dashboard/user_home.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once('../config/db.php');
    
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    
    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        // Check if email already exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = 'Email already exists.';
        } else {
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("ssss", $name, $email, $hashed_password, $role);
            
            if ($insert_stmt->execute()) {
                $success = 'Registration successful! Redirecting to login...';
                // Redirect after 2 seconds
                header("refresh:2;url=login.php?role=" . $role);
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register | REG Request System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .register-container {
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(13,110,253,0.08);
            padding: 2.5rem 2rem;
            max-width: 500px;
            width: 100%;
        }
        .navbar {
            background: #0d6efd !important;
            box-shadow: 0 2px 8px rgba(13,110,253,0.08);
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #e9ecef;
            padding: 12px 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.25);
        }
        .btn-main {
            background: linear-gradient(90deg, #0d6efd 60%, #0dcaf0 100%);
            color: #fff;
            border: none;
            font-weight: 600;
            border-radius: 8px;
            padding: 12px 24px;
            transition: background 0.2s, box-shadow 0.2s;
        }
        .btn-main:hover {
            background: linear-gradient(90deg, #0dcaf0 60%, #0d6efd 100%);
            color: #fff;
            box-shadow: 0 4px 16px rgba(13,110,253,0.13);
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
        .password-strength {
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="../home.php">
            <i class="bi bi-lightning-charge"></i>REG Request System
        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="../home.php">
                <i class="bi bi-house me-1"></i>Home
            </a>
        </div>
    </div>
</nav>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="register-container">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary mb-2">
                <i class="bi bi-person-plus"></i> Create Account
            </h2>
            <p class="text-secondary mb-0">Join our system today!</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="" id="registerForm">
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">
                    <i class="bi bi-person me-2"></i>Full Name <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                    <i class="bi bi-envelope me-2"></i>Email <span class="text-danger">*</span>
                </label>
                <input type="email" class="form-control" id="email" name="email" 
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                    <i class="bi bi-lock me-2"></i>Password <span class="text-danger">*</span>
                </label>
                <input type="password" class="form-control" id="password" name="password" minlength="6" required>
                <div class="password-strength text-muted">
                    <small>Password must be at least 6 characters.</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="confirm_password" class="form-label fw-semibold">
                    <i class="bi bi-lock-fill me-2"></i>Confirm Password <span class="text-danger">*</span>
                </label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6" required>
            </div>

            <div class="mb-4">
                <label for="role" class="form-label fw-semibold">
                    <i class="bi bi-person-badge me-2"></i>Role <span class="text-danger">*</span>
                </label>
                <select class="form-select" id="role" name="role" required>
                    <option value="user" <?= ($_POST['role'] ?? 'user') === 'user' ? 'selected' : '' ?>>
                        Customer
                    </option>
                    <option value="staff" <?= ($_POST['role'] ?? '') === 'staff' ? 'selected' : '' ?>>
                        Staff
                    </option>
                    <option value="admin" <?= ($_POST['role'] ?? '') === 'admin' ? 'selected' : '' ?>>
                        Admin
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-main w-100 mb-3">
                <i class="bi bi-person-plus me-2"></i>Register
            </button>

            <div class="text-center">
                <p class="text-secondary mb-0">
                    Already have an account? 
                    <a href="login.php" class="text-primary fw-semibold text-decoration-none">Login here</a>
                </p>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Password confirmation validation
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match.');
        return false;
    }
});
</script>
</body>
</html>
