<?php
// dashboard/checkout.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

$user_id = $_SESSION['user_id'];
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total_cart_amount = 0;

if (empty($cart_items)) {
    $_SESSION['message'] = 'Your cart is empty. Please add items before checking out.';
    $_SESSION['message_type'] = 'info';
    redirect(BASE_URL . 'dashboard/cart.php');
}

// Calculate total amount
foreach ($cart_items as $item) {
    $total_cart_amount += $item['price'] * $item['quantity'];
}

// Fetch user's default address (if available)
$pdo = connect_db();
$stmt = $pdo->prepare("SELECT address FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();
$shipping_address = $user_data['address'] ?? '';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = sanitize_input($_POST['shipping_address']);

    if (empty($shipping_address)) {
        $errors[] = 'Shipping address is required.';
    }

    if (empty($errors)) {
        // Create the order in the database
        $order_id = create_order($user_id, $total_cart_amount, $shipping_address, $cart_items);

        if ($order_id) {
            // Clear the cart after successful order
            unset($_SESSION['cart']);
            $_SESSION['message'] = 'Your order #'.$order_id.' has been placed successfully!';
            $_SESSION['message_type'] = 'success';
            redirect(BASE_URL . 'dashboard/order_status.php?order_id=' . $order_id);
        } else {
            $errors[] = 'Failed to place order. Please try again.';
        }
    }
}

include '../includes/header.php';
?>

<div class="form-container">
    <h1 class="text-center mb-40">Checkout</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <h3>Order Summary</h3>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                    <td>KSh <?php echo number_format($item['price'], 2); ?></td>
                    <td>KSh <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right"><strong>Total Amount:</strong></td>
                <td><strong>KSh <?php echo number_format($total_cart_amount, 2); ?></strong></td>
            </tr>
        </tfoot>
    </table>

    <h3 class="mt-40">Shipping Information</h3>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        <div class="form-group">
            <label for="shipping_address">Delivery Address:</label>
            <textarea id="shipping_address" name="shipping_address" required rows="4"><?php echo htmlspecialchars($shipping_address); ?></textarea>
        </div>

        <div class="form-group text-center">
            <button type="submit" class="btn btn-primary">Place Order</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>