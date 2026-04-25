<?php
/**
 * Simple Configuration for TimeTracker Pro
 */

// Prevent direct access
defined('APP_ROOT') or define('APP_ROOT', dirname(__DIR__, 2));

// Application settings
define('APP_NAME', 'TimeTracker Pro');
define('APP_URL', 'http://localhost:8080');
define('DB_PATH', APP_ROOT . '/data/timetracker.db');

// Timezone
date_default_timezone_set('Europe/Madrid');

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load models
require_once APP_ROOT . '/src/models/User.php';
require_once APP_ROOT . '/src/models/TimeEntry.php';
require_once APP_ROOT . '/src/models/BreakTime.php';

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Get base URL
 */
function base_url($path = '') {
    return APP_URL . '/' . ltrim($path, '/');
}

/**
 * Get asset URL
 */
function asset($path = '') {
    return base_url($path);
}

/**
 * Get page URL
 */
function page_url($path = '') {
    return base_url($path);
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Get JSON response
 */
function json_response($data, $status_code = 200) {
    http_response_code($status_code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Get current user ID from session
 */
function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] !== null;
}

/**
 * Check if current user is admin
 */
function is_admin() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 2;
}

/**
 * Require login
 */
function require_login() {
    if (!is_logged_in()) {
        redirect(page_url('login.php'));
    }
}

/**
 * Require admin
 */
function require_admin() {
    require_login();
    if (!is_admin()) {
        redirect(page_url('dashboard.php'));
    }
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Escape HTML output
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Format minutes to hours:minutes
 */
function format_minutes($minutes) {
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;
    return sprintf('%d:%02d', $hours, $mins);
}

/**
 * Format time for display
 */
function format_time($time) {
    return date('H:i', strtotime($time));
}

/**
 * Format date for display
 */
function format_date($date) {
    return date('d/m/Y', strtotime($date));
}

/**
 * Format datetime for display
 */
function format_datetime($datetime) {
    return date('d/m/Y H:i', strtotime($datetime));
}