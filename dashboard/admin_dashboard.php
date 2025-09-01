<?php
session_start();
require_once('../config/db.php');
require_once('send_mail.php');

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch stats
$stats_sql = "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status='In Progress' THEN 1 ELSE 0 END) AS in_progress,
                SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN status='Canceled' THEN 1 ELSE 0 END) AS cancelled,
                SUM(CASE WHEN assigned_staff_id IS NULL THEN 1 ELSE 0 END) AS unassigned
              FROM requests";
$stats = $conn->query($stats_sql)->fetch_assoc();

// Fetch unassigned requests
$requests_sql = "SELECT r.*, u.name AS user_name FROM requests r 
                 JOIN users u ON r.user_id = u.id 
                 ORDER BY r.created_at DESC";
$all_requests = $conn->query($requests_sql)->fetch_all(MYSQLI_ASSOC);

// Fetch staff with availability status
$staff_sql = "SELECT id, name,
                (SELECT COUNT(*) FROM requests WHERE assigned_staff_id = u.id AND status IN ('Pending','In Progress')) AS active_tasks
              FROM users u WHERE role = 'staff'";
$staff = $conn->query($staff_sql)->fetch_all(MYSQLI_ASSOC);

$critical_requests = array_filter($all_requests, function($req) {
    return strtolower($req['predicted_priority'] ?? '') === 'critical';
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>REG Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <style>
    .badge-available { background-color: #198754; color: #fff; font-size: 0.75rem; }
    .badge-unavailable { background-color: #dc3545; color: #fff; font-size: 0.75rem; }
    .card-request { box-shadow: 0 3px 6px rgba(0,0,0,0.1); margin-bottom: 1rem; }
    .alert-priority { padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; display: inline-block; }
    .critical { background-color: #dc3545; color: white; }
    .medium { background-color: #198754; color: white; }
    .low { background-color: #ffc107; color: black; }
    .status-badge { padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; }
    .pending { background-color: #6c757d; color: white; }
    .in_progress { background-color: #0df073ff; color: white; }
    .completed { background-color: #198754ff; color: white; }
    .cancelled { background-color: #35dcceff; color: white; }
  </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
      <i class="bi bi-speedometer2"></i> Admin Dashboard
    </a>
    <div class="d-flex ms-auto align-items-center">
      <div class="dropdown">
        <a class="btn btn-light position-relative" id="notifBell" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-bell-fill"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notifCount">0</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 300px;" id="notifList">
          <li class="dropdown-header fw-bold">Latest Requests</li>
          <li><hr class="dropdown-divider"></li>
          <li class="text-muted px-3">No new requests</li>
        </ul>
      </div>
      <span class="text-white me-3 ms-3">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?? 'Admin' ?></span>
      <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">
        <i class="bi bi-box-arrow-right me-1"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="bi bi-lightning-charge text-warning"></i> REG Request Admin Dashboard</h3>
    <a href="reports.php" class="btn btn-outline-dark btn-sm">
      <i class="bi bi-bar-chart-line"></i> View Full Report
    </a>
  </div>

  <div class="row text-center mb-4">
    <?php foreach ([ 'Total' => 'total', 'Pending' => 'pending', 'In Progress' => 'in_progress', 'Completed' => 'completed', 'Cancelled' => 'cancelled', 'Unassigned' => 'unassigned'] as $label => $key): ?>
      <div class="col">
        <div class="border rounded py-2 bg-white">
          <strong><?= $label ?>:</strong><br><?= $stats[$key] ?? 0 ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (!empty($critical_requests)): ?>
    <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i>
      <strong>Attention:</strong> There are <?= count($critical_requests) ?> critical request(s) that need immediate action!
      <ul class="mb-0 ms-3">
        <?php foreach ($critical_requests as $req): ?>
          <li>
            <a href="#request-<?= $req['id'] ?>" class="text-danger fw-bold">
              Request #<?= $req['id'] ?> (<?= htmlspecialchars($req['category']) ?>)
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <h5><i class="bi bi-clipboard-check"></i> All Recent Requests</h5>
  <?php foreach ($all_requests as $req):
    $priority = strtolower($req['predicted_priority'] ?? 'low');
    $priority_class = match($priority) {
        'critical' => 'critical',
        'medium' => 'medium',
        default => 'low'
    };
    $status_class = match($req['status']) {
        'Pending' => 'pending',
        'In Progress' => 'in_progress',
        'Completed' => 'completed',
        'Canceled' => 'cancelled',
        default => 'pending'
    };
  ?>
    <div class="card card-request" id="request-<?= $req['id'] ?>">
      <div class="card-body">
        <h6 class="card-title d-flex justify-content-between align-items-center">
          Request #<?= $req['id'] ?> 
          <span>
            <span class="alert-priority <?= $priority_class ?>"><?= ucfirst($priority) ?></span>
            <span class="ms-2 status-badge <?= $status_class ?>"><?= htmlspecialchars($req['status']) ?></span>
          </span>
        </h6>
        <p class="mb-1"><strong><?= htmlspecialchars($req['user_name']) ?></strong> • <?= $req['category'] ?></p>
        <p class="mb-1 text-muted small"><?= $req['created_at'] ?> • <?= htmlspecialchars($req['description']) ?></p>
        <?php if (!empty($req['assigned_staff_id'])): ?>
          <p class="mb-1 text-info small">
            <i class="bi bi-person-badge"></i> Assigned Staff ID: <?= $req['assigned_staff_id'] ?>
          </p>
        <?php endif; ?>

        <div class="row">
          <div class="col-md-8">
            <select class="form-select assign-select2" data-request-id="<?= $req['id'] ?>">
              <option value="">-- Select Staff --</option>
              <?php foreach ($staff as $member): 
                $is_available = ($member['active_tasks'] ?? 0) == 0;
                $color = $is_available ? 'style="color:green;"' : 'style="color:red;"';
                $status = $is_available ? '🟩 Available' : '🟥 Unavailable';
              ?>
                <option value="<?= $member['id'] ?>" <?= $color ?> data-available="<?= $is_available ? '1' : '0' ?>">
                  <?= htmlspecialchars($member['name']) ?> <?= $status ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <button class="btn btn-primary assign-btn" data-request-id="<?= $req['id'] ?>">
              Assign
            </button>
          </div>
        </div>
        <div class="mt-2 small" id="status-msg-<?= $req['id'] ?>"></div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function getPriorityClass(priority) {
  switch (priority.toLowerCase()) {
    case 'critical': return 'critical';
    case 'medium': return 'medium';
    case 'low': return 'low';
    default: return 'low';
  }
}

document.querySelectorAll('.assign-btn').forEach(button => {
  button.addEventListener('click', function () {
    const requestId = this.dataset.requestId;
    const select = document.querySelector(`select[data-request-id='${requestId}']`);
    const staffId = select.value;
    const selectedOption = select.options[select.selectedIndex];
    const isAvailable = selectedOption.getAttribute('data-available') === '1';

    if (!staffId) {
      alert('Please select a staff member.');
      return;
    }
    if (!isAvailable) {
      alert('This staff member is unavailable and cannot be assigned.');
      return;
    }

    fetch('assign_request_ajax.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ request_id: requestId, staff_id: staffId })
    })
    .then(res => res.json())
    .then(data => {
      const msg = document.getElementById(`status-msg-${requestId}`);
      if (data.success) {
        msg.textContent = "Assigned successfully and email sent.";
        msg.className = "text-success";
        setTimeout(() => location.reload(), 1500);
      } else {
        msg.textContent = "Error: " + data.error;
        msg.className = "text-danger";
      }
    });
  });
});

function loadNotifications() {
  fetch('fetch_notifications.php')
    .then(res => res.json())
    .then(data => {
      const notifCount = document.getElementById('notifCount');
      const notifList = document.getElementById('notifList');
      notifCount.textContent = data.count;

      let html = '<li class="dropdown-header fw-bold">Latest Requests</li><li><hr class="dropdown-divider"></li>';
      if (data.count === 0) {
        html += '<li class="text-muted px-3">No new requests</li>';
      } else {
        data.items.forEach(item => {
          html += `<li>
            <a href="#request-${item.id}" class="dropdown-item">
              <span class="fw-bold text-${item.priority.toLowerCase() === 'critical' ? 'danger' : 'primary'}">#${item.id}</span>
              <span class="ms-2">${item.category}</span>
              <span class="badge bg-${item.priority.toLowerCase() === 'critical' ? 'danger' : 'secondary'} ms-2">${item.priority}</span>
              <span class="text-muted ms-2 small">${item.created_at}</span>
            </a>
          </li>`;
        });
      }
      notifList.innerHTML = html;
    });
}

// Load notifications on page load and every 30 seconds
loadNotifications();
setInterval(loadNotifications, 30000);

$(document).ready(function() {
  $('.assign-select2').select2({
    width: '100%',
    dropdownParent: $('.container')
  });
});
</script>
</body>
</html>
