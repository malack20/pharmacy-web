<?php
// public/logout.php
require_once '../includes/config.php'; // Ensures session is started
require_once '../includes/functions.php'; // For redirect()

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the homepage or login page
$_SESSION['message'] = 'You have been logged out successfully.';
$_SESSION['message_type'] = 'success';
redirect(BASE_URL);
?>