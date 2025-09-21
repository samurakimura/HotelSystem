<?php
// Start the session on any page that needs session-based logic
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if a user is logged in. If not, redirects to the login page.
 */
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /HotelSystem/login.php");
        exit();
    }
}

/**
 * Checks if the logged-in user has one of the allowed roles.
 * @param array $allowed_roles An array of role strings that are allowed access.
 */
function require_role($allowed_roles) {
    require_login(); // Ensure user is logged in first
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
        // You can create a dedicated 'access-denied.php' page for a better user experience
        echo "<div style='text-align:center; margin-top: 50px;'><h1>Access Denied</h1><p>You do not have permission to view this page.</p><a href='/HotelSystem/admin/dashboard.php'>Go to Dashboard</a></div>";
        exit();
    }
}

/**
 * Checks if a user is currently logged in.
 * @return bool True if logged in, false otherwise.
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Sanitizes input data to prevent XSS.
 * @param string $data The input data.
 * @return string The sanitized data.
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>