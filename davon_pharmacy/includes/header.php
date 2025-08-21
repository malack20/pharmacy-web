<?php
// includes/header.php
require_once 'config.php'; // Ensures session is started and constants are available
require_once 'functions.php'; // Ensure functions like display_message() are available
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Your Health, Our Priority</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/style.css">
    <link rel="icon" href="<?php echo BASE_URL; ?>public/favicon.ico" type="image/x-icon">
    </head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <a href="<?php echo BASE_URL; ?>public/"><img src="<?php echo BASE_URL; ?>public/images/logo.png" alt="<?php echo SITE_NAME; ?> Logo"></a>
            </div>
            <nav>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>public/">Home</a></li>
                    <li><a href="<?php echo BASE_URL; ?>public/products.php">Drugs</a></li>
                    <?php if (isset($_SESSION['user_id'])): // User is logged in ?>
                        <li><a href="<?php echo BASE_URL; ?>dashboard/">Dashboard</a></li>
                        <li><a href="<?php echo BASE_URL; ?>dashboard/cart.php">Cart</a></li>
                        <li>
                            <div class="dropdown">
                                <button class="dropbtn">Orders</button>
                                <div class="dropdown-content">
                                    <a href="<?php echo BASE_URL; ?>dashboard/orders.php">Order History</a>
                                    <a href="<?php echo BASE_URL; ?>dashboard/order_status.php">Order Status</a>
                                </div>
                            </div>
                        </li>
                        <li><a href="<?php echo BASE_URL; ?>dashboard/upload_prescription.php">Prescription</a></li>
                        <li><a href="<?php echo BASE_URL; ?>dashboard/reminders.php">Reminders</a></li>
                        <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'): ?>
                            <li><a href="<?php echo BASE_URL; ?>admin/">Admin Panel</a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo BASE_URL; ?>dashboard/logout.php">Logout</a></li>
                    <?php else: // User is not logged in ?>
                        <li><a href="<?php echo BASE_URL; ?>public/login.php">Login</a></li>
                        <li><a href="<?php echo BASE_URL; ?>public/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="container">
            <?php display_message(); // Display any session messages ?>