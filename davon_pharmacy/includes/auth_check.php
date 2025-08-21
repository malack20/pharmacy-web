<?php
// includes/auth_check.php
require_once 'config.php'; // Ensure session is started and constants are available
require_once 'functions.php'; // For redirect() function

// If user is not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = 'You must be logged in to access this page.';
    $_SESSION['message_type'] = 'error';
    redirect(BASE_URL . 'login.php');
}

// Optional: You can add checks for specific user types here if needed for certain pages
// For example, if a page is only for admins:
// if (basename($_SERVER['PHP_SELF']) == 'admin_only_page.php' && $_SESSION['user_type'] !== 'admin') {
//     $_SESSION['message'] = 'Access denied. You do not have permission to view this page.';
//     $_SESSION['message_type'] = 'error';
//     redirect(BASE_URL . 'dashboard/index.php'); // Or some other appropriate page
// }
?>