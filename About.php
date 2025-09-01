<?php
session_start();
require_once('config/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About | REG Request System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('assets/background.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }
        .container {
           // background-color: rgba(255, 255, 255, 0);//
            border-radius: 5px;
            padding: 15px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="home.php">
            <i class="bi bi-lightning-charge"></i>REG Request System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Section -->
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="mb-4">About REG Request System</h1>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title">Our Mission</h2>
                    <p class="card-text">
                        The REG Request System is designed to streamline and automate the process of handling service 
                        requests for Rwanda Energy Group (REG). Our mission is to provide a user-friendly platform 
                        that connects customers with REG staff efficiently, reducing wait times and improving 
                        overall service delivery.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title">Key Features</h2>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Automated request submission and tracking</li>
                        <li class="list-group-item">AI-powered request categorization and prioritization</li>
                        <li class="list-group-item">Real-time status updates for customers</li>
                        <li class="list-group-item">Efficient staff assignment and management</li>
                        <li class="list-group-item">Comprehensive reporting and analytics</li>
                        <li class="list-group-item">Multi-language support (coming soon)</li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">Our Team</h2>
                    <p class="card-text">
                        Our dedicated team of developers, customer service representatives, and technical staff 
                        work together to ensure that the REG Request System meets the needs of both customers 
                        and staff. We are committed to continuous improvement and innovation in service delivery.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-light text-center py-3 mt-5">
    &copy; <?= date('Y') ?> REG Request System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
