<?php
// dashboard/order_status.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

$order = null;
$order_items = [];

if ($order_id > 0) {
    $pdo = connect_db();
    // Fetch the order, ensuring it belongs to the current user
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();

    if ($order) {
        // Fetch items for this order
        $order_items = get_order_items($order_id);
    } else {
        $_SESSION['message'] = 'Order not found or you do not have permission to view it.';
        $_SESSION['message_type'] = 'error';
        redirect(BASE_URL . 'dashboard/orders.php');
    }
} else {
    $_SESSION['message'] = 'No order ID provided.';
    $_SESSION['message_type'] = 'error';
    redirect(BASE_URL . 'dashboard/orders.php');
}

include '../includes/header.php';
?>

<?php if ($order): ?>
    <h1 class="text-center mb-40">Order Details #<?php echo htmlspecialchars($order['order_id']); ?></h1>

    <div class="order-details-card form-container"> <p><strong>Order Date:</strong> <?php echo date('M d, Y H:i A', strtotime($order['order_date'])); ?></p>
        <p><strong>Status:</strong> <span class="status-<?php echo strtolower($order['status']); ?>"><?php echo htmlspecialchars(ucfirst($order['status'])); ?></span></p>
        <p><strong>Total Amount:</strong> KSh <?php echo number_format($order['total_amount'], 2); ?></p>
        <p><strong>Shipping Address:</strong> <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>

        <h3 class="mt-40">Items in this Order:</h3>
        <?php if (!empty($order_items)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price at Order</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['drug_name']); ?></td>
                            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td>KSh <?php echo number_format($item['price_at_order'], 2); ?></td>
                            <td>KSh <?php echo number_format($item['price_at_order'] * $item['quantity'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No items found for this order.</p>
        <?php endif; ?>

        <div class="text-center mt-40">
            <a href="<?php echo BASE_URL; ?>dashboard/orders.php" class="btn">Back to Order History</a>
        </div>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>