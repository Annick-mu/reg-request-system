<?php
/**
 * Database Initialization Script
 * 
 * Creates database and tables if they don't exist
 * This file should be run once during initial setup
 * 
 * @version 1.0
 */

// Load database configuration
require_once('db.php');

// Flag to track successful operations
$success = true;
$messages = [];

/**
 * Create database tables if they don't exist
 */
function initializeDatabase() {
    global $conn, $success, $messages;

    try {
        // Create users table
        $usersTable = "CREATE TABLE IF NOT EXISTS `users` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(100) NOT NULL,
            `email` VARCHAR(100) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `role` ENUM('admin', 'staff', 'user') NOT NULL DEFAULT 'user',
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

        if ($conn->query($usersTable) === TRUE) {
            $messages[] = "Users table created or already exists.";
        } else {
            $success = false;
            $messages[] = "Error creating users table: " . $conn->error;
        }

        // Create requests table
        $requestsTable = "CREATE TABLE IF NOT EXISTS `requests` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `user_id` INT(11) NOT NULL,
            `title` VARCHAR(255) NOT NULL,
            `description` TEXT NOT NULL,
            `category` VARCHAR(100) NOT NULL,
            `district` VARCHAR(100) DEFAULT NULL,
            `sector` VARCHAR(100) DEFAULT NULL,
            `phone_number` VARCHAR(20) DEFAULT NULL,
            `priority` INT(1) DEFAULT NULL,
            `predicted_priority` INT(1) DEFAULT NULL,
            `status` ENUM('pending', 'in_progress', 'completed', 'rejected') NOT NULL DEFAULT 'pending',
            `assigned_to` INT(11) DEFAULT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `user_id` (`user_id`),
            KEY `assigned_to` (`assigned_to`),
            CONSTRAINT `fk_request_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_request_staff` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

        if ($conn->query($requestsTable) === TRUE) {
            $messages[] = "Requests table created or already exists.";
        } else {
            $success = false;
            $messages[] = "Error creating requests table: " . $conn->error;
        }

        // Create request_logs table
        $logsTable = "CREATE TABLE IF NOT EXISTS `request_logs` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `request_id` INT,
            `staff_id` INT NULL,
            `action` VARCHAR(255),
            `log_time` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `notes` TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

        if ($conn->query($logsTable) === TRUE) {
            $messages[] = "Request logs table created or already exists.";
        } else {
            $success = false;
            $messages[] = "Error creating request logs table: " . $conn->error;
        }

        // Create a default admin user if none exists
        $checkAdmin = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
        $adminExists = $checkAdmin->fetch_assoc()['count'] > 0;

        if (!$adminExists) {
            $adminName = "Administrator";
            $adminEmail = "admin@example.com";
            $adminPassword = password_hash("admin123", PASSWORD_DEFAULT); // Change this later
            $adminRole = "admin";

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $adminName, $adminEmail, $adminPassword, $adminRole);

            if ($stmt->execute()) {
                $messages[] = "Default admin user created. Email: admin@example.com, Password: admin123";
                $messages[] = "IMPORTANT: Change admin password immediately after first login!";
            } else {
                $success = false;
                $messages[] = "Error creating admin user: " . $stmt->error;
            }
        }

    } catch (Exception $e) {
        $success = false;
        $messages[] = "Database initialization error: " . $e->getMessage();
    }
}

// Run initialization
initializeDatabase();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Initialization</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 { color: #333; }
        .success {
            color: green;
            padding: 10px;
            background-color: #e8f5e9;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .error {
            color: red;
            padding: 10px;
            background-color: #ffebee;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        ul { padding-left: 20px; }
        .btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Database Initialization</h1>

        <?php if ($success): ?>
            <div class="success">
                <h3>Database setup completed successfully!</h3>
            </div>
        <?php else: ?>
            <div class="error">
                <h3>Database setup encountered errors!</h3>
            </div>
        <?php endif; ?>

        <h3>Setup Messages:</h3>
        <ul>
            <?php foreach ($messages as $message): ?>
                <li><?php echo htmlspecialchars($message); ?></li>
            <?php endforeach; ?>
        </ul>

        <a href="../auth/login.php" class="btn">Go to Login Page</a>
    </div>
</body>
</html>
