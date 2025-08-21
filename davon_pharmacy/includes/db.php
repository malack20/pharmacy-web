<?php
// includes/db.php
require_once 'config.php'; // Include database configuration

/**
 * Establishes a database connection using PDO.
 * @return PDO A PDO database connection object.
 */
function connect_db() {
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // In a real application, log this error securely and show a user-friendly message
        die('Database connection failed: ' . $e->getMessage());
    }
}

/**
 * Fetches all drugs from the database.
 * @return array An array of drug data.
 */
function get_all_drugs() {
    $pdo = connect_db();
    $stmt = $pdo->query("SELECT drug_id, name, description, price, stock_quantity, image_url, category FROM drugs WHERE stock_quantity > 0 ORDER BY name ASC");
    return $stmt->fetchAll();
}

/**
 * Fetches a single drug by ID.
 * @param int $drug_id The ID of the drug.
 * @return array|false Drug data or false if not found.
 */
function get_drug_by_id($drug_id) {
    $pdo = connect_db();
    $stmt = $pdo->prepare("SELECT drug_id, name, description, price, stock_quantity, image_url, category FROM drugs WHERE drug_id = ?");
    $stmt->execute([$drug_id]);
    return $stmt->fetch();
}

/**
 * Creates a new user in the database.
 * @param string $username
 * @param string $password_hash Hashed password.
 * @param string $email
 * @param string $user_type 'customer' or 'admin'.
 * @return int|false The ID of the new user or false on failure.
 */
function create_user($username, $password_hash, $email, $phone, $address, $user_type = 'customer') {
    $pdo = connect_db();
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, email, phone, address, user_type) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$username, $password_hash, $email, $phone, $address, $user_type]);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        // Log error (e.g., duplicate username/email)
        error_log("User creation failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Finds a user by username.
 * @param string $username
 * @return array|false User data or false if not found.
 */
function find_user_by_username($username) {
    $pdo = connect_db();
    $stmt = $pdo->prepare("SELECT user_id, username, password_hash, email, user_type FROM users WHERE username = ?");
    $stmt->execute([$username]);
    return $stmt->fetch();
}

// Add more database functions as needed for orders, prescriptions, reminders, etc.
// Example: Add a function to create an order
function create_order($userId, $totalAmount, $shippingAddress, $items) {
    $pdo = connect_db();
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $totalAmount, $shippingAddress]);
        $orderId = $pdo->lastInsertId();

        foreach ($items as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, drug_id, quantity, price_at_order) VALUES (?, ?, ?, ?)");
            // CORRECTED LINE: Changed $item['price_at_order'] to $item['price']
            $stmt->execute([$orderId, $item['drug_id'], $item['quantity'], $item['price']]);

            // Optionally, update stock quantity
            $stmt = $pdo->prepare("UPDATE drugs SET stock_quantity = stock_quantity - ? WHERE drug_id = ? AND stock_quantity >= ?");
            $stmt->execute([$item['quantity'], $item['drug_id'], $item['quantity']]);
        }

        $pdo->commit();
        return $orderId;
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Order creation failed: " . $e->getMessage());
        return false;
    }
}

// Example: Get user orders
function get_user_orders($userId) {
    $pdo = connect_db();
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Example: Get order items for a specific order
function get_order_items($orderId) {
    $pdo = connect_db();
    $stmt = $pdo->prepare("SELECT oi.*, d.name AS drug_name FROM order_items oi JOIN drugs d ON oi.drug_id = d.drug_id WHERE oi.order_id = ?");
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}


// Function to save a prescription
function save_prescription($userId, $imagePath, $notes = null) {
    $pdo = connect_db();
    try {
        $stmt = $pdo->prepare("INSERT INTO prescriptions (user_id, image_path, notes) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $imagePath, $notes]);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Prescription upload failed: " . $e->getMessage());
        return false;
    }
}

// Function to get user prescriptions
function get_user_prescriptions($userId) {
    $pdo = connect_db();
    $stmt = $pdo->prepare("SELECT * FROM prescriptions WHERE user_id = ? ORDER BY upload_date DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Function to add a reminder
function add_reminder($userId, $drugName, $dosageInstruction, $periodStart, $periodEnd, $notes = null) {
    $pdo = connect_db();
    try {
        $stmt = $pdo->prepare("INSERT INTO reminders (user_id, drug_name, dosage_instruction, period_start, period_end, notes) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $drugName, $dosageInstruction, $periodStart, $periodEnd, $notes]);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Add reminder failed: " . $e->getMessage());
        return false;
    }
}

// Function to get user reminders
function get_user_reminders($userId) {
    $pdo = connect_db();
    $stmt = $pdo->prepare("SELECT * FROM reminders WHERE user_id = ? AND is_active = TRUE ORDER BY period_end DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Admin functions (stubs for now, will implement fully in admin section)
function get_all_users() {
    $pdo = connect_db();
    $stmt = $pdo->query("SELECT user_id, username, email, user_type, created_at FROM users ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

function get_all_orders() {
    $pdo = connect_db();
    $stmt = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.user_id ORDER BY order_date DESC");
    return $stmt->fetchAll();
}

function update_order_status($orderId, $status) {
    $pdo = connect_db();
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    return $stmt->execute([$status, $orderId]);
}

function add_drug($name, $description, $price, $stock, $imageUrl, $category) {
    $pdo = connect_db();
    $stmt = $pdo->prepare("INSERT INTO drugs (name, description, price, stock_quantity, image_url, category) VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$name, $description, $price, $stock, $imageUrl, $category]);
}

function update_drug($drugId, $name, $description, $price, $stock, $imageUrl, $category) {
    $pdo = connect_db();
    $stmt = $pdo->prepare("UPDATE drugs SET name = ?, description = ?, price = ?, stock_quantity = ?, image_url = ?, category = ? WHERE drug_id = ?");
    return $stmt->execute([$name, $description, $price, $stock, $imageUrl, $category, $drugId]);
}

function delete_drug($drugId) {
    $pdo = connect_db();
    $stmt = $pdo->prepare("DELETE FROM drugs WHERE drug_id = ?");
    return $stmt->execute([$drugId]);
}

?>