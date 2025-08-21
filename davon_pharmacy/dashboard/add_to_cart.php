<?php
// dashboard/add_to_cart.php

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php'; // For sanitize_input, set_message, redirect
require_once '../includes/auth_check.php'; // Ensure user is logged in

if (!isset($_SESSION['user_id'])) {
    set_message("You must be logged in to add items to your cart.", "error");
    redirect(BASE_URL . 'public/login.php');
}

if (!isset($_GET['drug_id']) || !is_numeric($_GET['drug_id'])) {
    set_message("Invalid drug selected.", "error");
    redirect(BASE_URL . 'public/products.php');
}

$drug_id = (int)$_GET['drug_id'];

// Get the drug details to add to cart
$pdo_connection = connect_db(); // Get PDO object
$stmt = $pdo_connection->prepare("SELECT drug_id, name, price, stock_quantity FROM drugs WHERE drug_id = ?");
$stmt->execute([$drug_id]);
$drug = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$drug) {
    set_message("Drug not found.", "error");
    redirect(BASE_URL . 'public/products.php');
}

if ($drug['stock_quantity'] <= 0) {
    set_message("This drug is currently out of stock.", "error");
    redirect(BASE_URL . 'public/products.php');
}

// Initialize cart in session if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add or update item in cart
if (isset($_SESSION['cart'][$drug_id])) {
    // If already in cart, increment quantity
    $_SESSION['cart'][$drug_id]['quantity']++;
} else {
    // Add new item to cart
    $_SESSION['cart'][$drug_id] = [
        'drug_id' => $drug['drug_id'],
        'name' => $drug['name'],
        'price' => $drug['price'],
        'quantity' => 1,
        // You might want to add image_url here too from drug details if needed in cart display
    ];
}

set_message(htmlspecialchars($drug['name']) . " added to cart!", "success");
redirect(BASE_URL . 'dashboard/cart.php'); // Redirect to the cart page
?>