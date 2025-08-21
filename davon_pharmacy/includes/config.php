<?php
// includes/config.php

// Database configuration for Davon Pharmacy
define('DB_HOST', 'localhost'); // Usually 'localhost' for XAMPP
define('DB_USER', 'root');     // Default XAMPP username
define('DB_PASS', '');         // Default XAMPP password (often empty)
define('DB_NAME', 'davon');    // Your database name

// Site constants
define('SITE_NAME', 'Davon Pharmacy');
// *** IMPORTANT CHANGE FOR REDIRECTS ***
// This BASE_URL now points to the main project folder, not 'public/'
define('BASE_URL', 'http://localhost/davon_pharmacy/');
define('UPLOAD_DIR', '../uploads/'); // Directory for uploads, outside public access
define('PRESCRIPTION_UPLOAD_DIR', UPLOAD_DIR . 'prescriptions/');

// Error reporting (for development, turn off or log errors in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start a session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>