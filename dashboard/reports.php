<?php
session_start();
require_once('../config/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php?role=admin");
    exit;
}

// Prepare data for charts
$category_data = [];
$cat_result = $conn->query("SELECT category, COUNT(*) as total FROM requests GROUP BY category");
while ($row = $cat_result->fetch_assoc()) {
    $category_data[$row['category']] = $row['total'];
}

$priority_data = [];
$pri_result = $conn->query("SELECT predicted_priority, COUNT(*) as total FROM requests GROUP BY predicted_priority");
while ($row = $pri_result->fetch_assoc()) {
    $label = $row['predicted_priority'] ?? 'Unknown';
    $priority_data[$label] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Reports | REG System</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        #priorityChartContainer {
            max-width: 400px;
            margin: auto;
        }
        #priorityChart {
            max-height: 300px;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📊 System Reports</h2>
        <a href="admin_dashboard.php" class="btn btn-outline-primary">← Back to Admin Dashboard</a>
    </div>

    <!-- Chart: Requests by Category -->
    <div class="mb-5">
        <h4>Requests per Category</h4>
        <canvas id="categoryChart" height="100"></canvas>
    </div>

    <!-- Chart: Requests by Predicted Priority -->
    <div class="mb-5" id="priorityChartContainer">
        <h4 class="text-center">Requests by Predicted Priority</h4>
        <canvas id="priorityChart"></canvas>
    </div>
</div>

<script>
    const categoryLabels = <?= json_encode(array_keys($category_data)) ?>;
    const categoryCounts = <?= json_encode(array_values($category_data)) ?>;
    const priorityLabels = <?= json_encode(array_keys($priority_data)) ?>;
    const priorityCounts = <?= json_encode(array_values($priority_data)) ?>;

    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: categoryLabels,
            datasets: [{
                label: 'Number of Requests',
                data: categoryCounts,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    new Chart(document.getElementById('priorityChart'), {
        type: 'doughnut',
        data: {
            labels: priorityLabels,
            datasets: [{
                data: priorityCounts,
                backgroundColor: ['#dc3545', '#ffc107', '#17a2b8', '#6c757d']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
</body>
</html>
