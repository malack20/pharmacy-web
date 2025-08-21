<?php
// includes/functions.php

/**
 * Sanitizes input strings to prevent XSS attacks.
 * @param string $data The input string to sanitize.
 * @return string The sanitized string.
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Sets a session message to be displayed later.
 * @param string $message The message content.
 * @param string $type The type of message (e.g., 'success', 'error', 'info').
 */
function set_message($message, $type = 'info') {
    // Ensure session is started before setting messages
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}


/**
 * Redirects the user to a specified URL.
 * @param string $url The URL to redirect to.
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Displays a session message (e.g., success or error).
 */
function display_message() {
    // Ensure session is started to retrieve messages
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['message'])) {
        $message_type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'info'; // 'success', 'error', 'info'
        echo '<div class="alert alert-' . $message_type . '">' . $_SESSION['message'] . '</div>';
        unset($_SESSION['message']); // Clear the message after displaying
        unset($_SESSION['message_type']);
    }
}

// You can add more utility functions here, e.g., for password hashing/verification (though often done in auth logic)
// For password hashing:
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// For password verification:
function verify_password($password, $hashed_password) {
    return password_verify($password, $hashed_password);
}

?>