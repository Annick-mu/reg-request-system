<?php
require_once('includes/Security.php');

Security::configureSessionSettings(); // Must be before session_start()

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

Security::secureSession();
require_once('config/db.php'); // This can be anywhere after session start
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | REG Request System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6735dcff 0%, #8361ffff 100%);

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
            box-shadow: 0 2px 8px rgba(13,110,253,0.08);
        }
        .role-card {
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(13,110,253,0.07);
            border: none;
            transition: transform 0.2s, box-shadow 0.2s;
            background: linear-gradient(135deg, #f8f9fa 60%, #e9ecef 100%);
        }
        .role-card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 8px 32px rgba(13,110,253,0.13);
        }
        .role-icon {
            font-size: 3.5rem;
            margin-bottom: 18px;
        }
        .footer {
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            padding: 1.5rem 0 0.5rem 0;
            margin-top: 3rem;
        }
        .btn-main {
            background: linear-gradient(90deg, #0d6efd 60%, #0dcaf0 100%);
            color: #fff;
            border: none;
            font-weight: 600;
            border-radius: 8px;
            transition: background 0.2s, box-shadow 0.2s;
        }
        .btn-main:hover {
            background: linear-gradient(90deg, #0dcaf0 60%, #0d6efd 100%);
            color: #fff;
            box-shadow: 0 4px 16px rgba(13,110,253,0.13);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
            <i class="bi bi-lightning-charge"></i>REG Request System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="home.php">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="about.php">
                        <i class="bi bi-info-circle me-1"></i>About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="contact.php">
                        <i class="bi bi-envelope me-1"></i>Contact
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container main-container">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-5 fw-bold text-primary mb-3">
                <i class="bi bi-lightning-charge"></i> Welcome to REG Request System
            </h1>
            <p class="lead text-secondary mb-0">Are you a...</p>
        </div>
    </div>
    <div class="row g-4 justify-content-center">
        <div class="col-md-4 col-12">
            <div class="card role-card text-center p-4 h-100">
                <div class="role-icon text-primary">
                    <i class="bi bi-person-circle"></i>
                </div>
                <h4 class="fw-bold mb-2 text-primary-emphasis">Customer</h4>
                <p class="text-muted mb-4">Submit and track your service requests</p>
                <a href="auth/login.php?role=user" class="btn btn-main btn-lg w-100">
                    <i class="bi bi-arrow-right me-2"></i>Customer Login
                </a>
            </div>
        </div>
        <div class="col-md-4 col-12">
            <div class="card role-card text-center p-4 h-100">
                <div class="role-icon text-success">
                    <i class="bi bi-tools"></i>
                </div>
                <h4 class="fw-bold mb-2 text-success-emphasis">Staff</h4>
                <p class="text-muted mb-4">Manage and process customer requests</p>
                <a href="auth/login.php?role=staff" class="btn btn-main btn-lg w-100">
                    <i class="bi bi-arrow-right me-2"></i>Staff Login
                </a>
            </div>
        </div>
        <div class="col-md-4 col-12">
            <div class="card role-card text-center p-4 h-100">
                <div class="role-icon text-danger">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h4 class="fw-bold mb-2 text-danger-emphasis">Administrator</h4>
                <p class="text-muted mb-4">System administration and oversight</p>
                <a href="auth/login.php?role=admin" class="btn btn-main btn-lg w-100">
                    <i class="bi bi-arrow-right me-2"></i>Admin Login
                </a>
            </div>
        </div>
    </div>
</div>

<footer class="footer text-center mt-5">
    <div class="container">
        <p class="mb-0 text-secondary">
            <i class="bi bi-lightning-charge text-primary me-2"></i>
            &copy; <?= date('Y') ?> REG Request System. All rights reserved.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
