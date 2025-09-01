<?php
session_start();
require_once('../config/db.php');
require_once('../includes/log_request_action.php');
require_once('../includes/Security.php');

// Configure secure session
Security::secureSession();

// Check if already logged in
if (isset($_SESSION["user_id"]) && isset($_SESSION["role"])) {
    switch ($_SESSION["role"]) {
        case 'admin':
            header("Location: ../dashboard/admin_dashboard.php");
            break;
        case 'staff':
            header("Location: ../dashboard/staff_dashboard.php");
            break;
        default:
            header("Location: ../dashboard/user_home.php");
            break;
    }
    exit;
}


$error = '';
$role = $_GET['role'] ?? 'user';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if (empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } else {
        $sql = "SELECT id, name, email, password, role FROM users WHERE email = ? AND role = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION["user_id"] = $user['id'];
                $_SESSION["user_name"] = $user['name'];
                $_SESSION["user_email"] = $user['email'];
                $_SESSION["role"] = $user['role'];
                
                // Log the action
                log_request_action($conn, null, $_SESSION['user_id'], "Staff logged in");
                
                // Redirect based on role
                switch ($user['role']) {
                    case 'admin':
                        header("Location: ../dashboard/admin_dashboard.php");
                        break;
                    case 'staff':
                        header("Location: ../dashboard/staff_dashboard.php");
                        break;
                    default:
                        header("Location: ../dashboard/user_home.php");
                        break;
                }
                exit;
            } else {
                $error = 'Invalid credentials.';
            }
        } else {
            $error = 'Invalid credentials.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | REG Request System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-container {
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(13,110,253,0.08);
            padding: 2.5rem 2rem;
            max-width: 450px;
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
        .role-badge {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }
        .alert {
            border-radius: 8px;
            border: none;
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
    <div class="login-container">
        <div class="text-center mb-4">
            <div class="role-badge">
                <i class="bi bi-person-circle me-2"></i>
                <?= ucfirst($role) ?> Login
            </div>
            <h2 class="fw-bold text-primary mb-2">Welcome Back</h2>
            <p class="text-secondary mb-0">Sign in to continue</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                    <i class="bi bi-envelope me-2"></i>Email
                </label>
                <input type="email" class="form-control" id="email" name="email" 
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
    <label for="password" class="form-label fw-semibold">
        <i class="bi bi-lock me-2"></i>Password
    </label>
    <div class="input-group">
        <input type="password" class="form-control" id="password" name="password" required>
        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
            <i class="bi bi-eye-slash" id="toggleIcon"></i>
        </button>
    </div>
</div>


            <div class="mb-4">
                <label for="role" class="form-label fw-semibold">
                    <i class="bi bi-person-badge me-2"></i>Role
                </label>
                <select class="form-select" id="role" name="role" required>
                    <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>Customer</option>
                    <option value="staff" <?= $role === 'staff' ? 'selected' : '' ?>>Staff</option>
                    <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>

            <button type="submit" class="btn btn-main w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>

            <div class="text-center">
                <p class="text-secondary mb-0">
                    Don't have an account? 
                    <a href="register.php" class="text-primary fw-semibold text-decoration-none">
                        Register here
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById("togglePassword").addEventListener("click", function () {
    const passwordField = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");
    
    if (passwordField.type === "password") {
        passwordField.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    } else {
        passwordField.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    }
});
</script>

</body>
</html>
