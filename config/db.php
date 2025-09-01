<?php
/**
 * Database Connection File
 * 
 * Establishes a secure connection to the MySQL database
 * 
 * @version 2.0
 * @author —
 */

// Define database connection constants directly
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'reg_system');

/**
 * Create a mysqli database connection
 * 
 * @return mysqli Database connection object
 */
function getDbConnection() {
    try {
        // Create connection
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Check connection
        if ($conn->connect_error) {
            error_log("Database connection failed: " . $conn->connect_error);
            die("Database connection failed. Please try again later.");
        }

        // Set charset to utf8mb4 for better character support
        $conn->set_charset("utf8mb4");
        
        return $conn;
    } catch (Exception $e) {
        error_log("Database exception: " . $e->getMessage());
        die("A database error occurred. Please try again later.");
    }
}

// Get database connection
$conn = getDbConnection();

/**
 * Execute a query with prepared statement
 * 
 * @param string $sql SQL query with placeholders
 * @param string $types Parameter types ('s' for string, 'i' for integer, etc.)
 * @param array $params Array of parameters to bind
 * @return mysqli_result|bool Result object or boolean
 */
function executeQuery($sql, $types = '', $params = []) {
    global $conn;

    try {
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            error_log("Query preparation failed: " . $conn->error);
            return false;
        }

        // Bind parameters if there are any
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        // Execute statement
        if (!$stmt->execute()) {
            error_log("Query execution failed: " . $stmt->error);
            return false;
        }

        // Get result for SELECT queries
        $result = $stmt->get_result();
        $stmt->close();

        return $result ? $result : true;
    } catch (Exception $e) {
        error_log("Database query exception: " . $e->getMessage());
        return false;
    }
}

/**
 * Sanitize database input
 * 
 * @param string $input Input to sanitize
 * @return string Sanitized input
 */
function sanitizeDbInput($input) {
    global $conn;
    return $conn->real_escape_string($input);
}

/**
 * Get last insert ID
 * 
 * @return int Last insert ID
 */
function getLastInsertId() {
    global $conn;
    return $conn->insert_id;
}

/**
 * Get affected rows
 * 
 * @return int Number of affected rows
 */
function getAffectedRows() {
    global $conn;
    return $conn->affected_rows;
}
?>
