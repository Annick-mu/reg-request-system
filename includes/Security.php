<?php
/**
 * Security Utilities
 * 
 * Provides security functions for CSRF protection, input validation,
 * session security, and other security measures
 */
class Security {

    /**
     * Configure session settings (must be called BEFORE session_start())
     */
    public static function configureSessionSettings() {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) ? '1' : '0');
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_samesite', 'Strict');
    }

    /**
     * Generate CSRF token
     */
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verify CSRF token
     */
    public static function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Validate and sanitize input
     */
    public static function sanitizeInput($input, $type = 'string', $options = []) {
        if (is_array($input)) {
            return array_map(function($item) use ($type, $options) {
                return self::sanitizeInput($item, $type, $options);
            }, $input);
        }

        switch ($type) {
            case 'email':
                $input = filter_var(trim($input), FILTER_SANITIZE_EMAIL);
                return filter_var($input, FILTER_VALIDATE_EMAIL) ? $input : '';
            case 'int':
                return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
            case 'float':
                return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            case 'url':
                $input = filter_var(trim($input), FILTER_SANITIZE_URL);
                return filter_var($input, FILTER_VALIDATE_URL) ? $input : '';
            case 'string':
            default:
                $input = trim($input);
                $input = stripslashes($input);
                $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
                if (isset($options['max_length']) && strlen($input) > $options['max_length']) {
                    $input = substr($input, 0, $options['max_length']);
                }
                return $input;
        }
    }

    /**
     * Validate input against rules
     */
    public static function validateInput($input, $rules) {
        $errors = [];

        foreach ($rules as $field => $rule) {
            $value = $input[$field] ?? '';

            if (!empty($rule['required']) && empty($value)) {
                $errors[$field] = "The {$field} field is required.";
                continue;
            }

            if (!empty($value)) {
                if (!empty($rule['min_length']) && strlen($value) < $rule['min_length']) {
                    $errors[$field] = "The {$field} must be at least {$rule['min_length']} characters.";
                }

                if (!empty($rule['max_length']) && strlen($value) > $rule['max_length']) {
                    $errors[$field] = "The {$field} must not exceed {$rule['max_length']} characters.";
                }

                if (!empty($rule['pattern']) && !preg_match($rule['pattern'], $value)) {
                    $errors[$field] = "The {$field} format is invalid.";
                }

                if (!empty($rule['email']) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "The {$field} must be a valid email address.";
                }

                if (!empty($rule['url']) && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $errors[$field] = "The {$field} must be a valid URL.";
                }
            }
        }

        return $errors;
    }

    /**
     * Secure session regeneration
     */
    public static function secureSession() {
        if (!isset($_SESSION['last_regeneration'])) {
            $_SESSION['last_regeneration'] = time();
        } elseif (time() - $_SESSION['last_regeneration'] > 300) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }

    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    /**
     * Check if user has specific role
     */
    public static function hasRole($role) {
        return self::isAuthenticated() && $_SESSION['role'] === $role;
    }

    /**
     * Check if user has any of the specified roles
     */
    public static function hasAnyRole($roles) {
        if (!self::isAuthenticated()) return false;
        return in_array($_SESSION['role'], (array) $roles);
    }

    /**
     * Require authentication
     */
    public static function requireAuth() {
        if (!self::isAuthenticated()) {
            header('Location: ../auth/login.php');
            exit();
        }
    }

    /**
     * Require specific role
     */
    public static function requireRole($role) {
        self::requireAuth();
        if (!self::hasRole($role)) {
            http_response_code(403);
            die('Access denied. Insufficient permissions.');
        }
    }

    /**
     * Require any of the specified roles
     */
    public static function requireAnyRole($roles) {
        self::requireAuth();
        if (!self::hasAnyRole($roles)) {
            http_response_code(403);
            die('Access denied. Insufficient permissions.');
        }
    }

    /**
     * Generate secure password hash
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Verify password
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    /**
     * Generate random string
     */
    public static function generateRandomString($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }

    /**
     * Log security event
     */
    public static function logSecurityEvent($event, $details = []) {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_id' => $_SESSION['user_id'] ?? 'guest',
            'event' => $event,
            'details' => $details
        ];
        error_log('SECURITY: ' . json_encode($logEntry));
    }
}
