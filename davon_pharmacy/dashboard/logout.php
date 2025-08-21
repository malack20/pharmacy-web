<?php
// dashboard/logout.php

require_once '../includes/config.php'; // For BASE_URL and session_start if not already started
require_once '../includes/functions.php'; // For redirect() and set_message()

// Make sure a session is active before trying to destroy it
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Unset all of the session variables
$_SESSION = array();

// Destroy the session.
session_destroy();

// Redirect to the public homepage or login page with a success message
set_message("You have been logged out successfully.", "success");
redirect(BASE_URL . 'public/index.php'); // Or 'public/login.php' if you prefer
exit(); // Ensure script terminates after redirect
?>