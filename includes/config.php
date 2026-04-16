<?php
// =====================================================
// Application Configuration
// VULNERABILITY: Sensitive data in config file
// =====================================================

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // VULN: Default/empty password
define('DB_NAME', 'vuln_shop');

// Application Settings
define('APP_NAME', 'Vkart');
define('APP_URL', '');  // Changed to '' for root deployment
define('APP_VERSION', '1.0.0');

// Upload Settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB

// Session Settings - VULN: Weak session configuration
ini_set('session.cookie_httponly', 0);  // VULN: Cookies accessible via JavaScript
ini_set('session.use_only_cookies', 1);

// Error Reporting - VULN: Verbose errors in production
error_reporting(E_ALL);
ini_set('display_errors', 1);  // VULN: Shows detailed error messages

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: Format price in Indian Rupees
function formatINR($amount) {
    $amount = floatval($amount);
    $decimal = round($amount - floor($amount), 2);
    $amount = floor($amount);
    $amount_str = strval($amount);
    $len = strlen($amount_str);
    if ($len <= 3) {
        $formatted = $amount_str;
    } else {
        $last3 = substr($amount_str, -3);
        $remaining = substr($amount_str, 0, $len - 3);
        $formatted = '';
        $remaining_len = strlen($remaining);
        for ($i = $remaining_len; $i > 0; $i -= 2) {
            $start = max(0, $i - 2);
            $chunk = substr($remaining, $start, $i - $start);
            $formatted = $formatted ? $formatted . ',' . $chunk : $chunk;
        }
        $formatted = $formatted . ',' . $last3;
    }
    return '₹' . $formatted;
}
?>
