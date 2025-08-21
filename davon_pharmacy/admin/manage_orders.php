<?php
// admin/manage_orders.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

// Check if user is admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    $_SESSION['message'] = 'Access denied. You do not have administrator privileges.';
    $_SESSION['message_type'] = 'error';
    redirect(BASE_URL . 'dashboard/index.php');
}

$success_message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = sanitize_input($_POST['status']);

    // Validate status against allowed ENUM values in your DB schema
    $allowed_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    if (!in_array($new_status, $allowed_statuses)) {
        $errors[] = 'Invalid status selected.';
    } else {
        if (update_order_status($order_id, $new_status)) {
            $success_message = 'Order #' . $order_id . ' status updated to ' . htmlspecialchars($new_status) . '.';
        } else {
            $errors[] = 'Failed to update order status for #' . $order_id . '.';
        }
    }
}

$all_orders = get_all_orders(); // Fetch all orders for admin
?>

<?php include '../includes/header.php'; ?>

<h1 class="text-center mb-40">Manage Customer Orders</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($success_message): ?>
    <div class="alert alert-success"><?php echo $success_message; ?></div>
<?php endif; ?>

<?php if (!empty($all_orders)): ?>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Order Date</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Shipping Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($all_orders as $order): ?>
            <tr>
                <td>#<?php echo htmlspecialchars($order['order_id']); ?></td>
                <td><?php echo htmlspecialchars($order['username']); ?></td>
                <td><?php echo date('M d, Y H:i A', strtotime($order['order_date'])); ?></td>
                <td>KSh <?php echo number_format($order['total_amount'], 2); ?></td>
                <td>
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" style="display: inline-flex; align-items: center;">
                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                        <select name="status" style="margin-right: 5px;">
                            <option value="pending" <?php echo ($order['status'] == 'pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="processing" <?php echo ($order['status'] == 'processing' ? 'selected' : ''); ?>>Processing</option>
                            <option value="shipped" <?php echo ($order['status'] == 'shipped' ? 'selected' : ''); ?>>Shipped</option>
                            <option value="delivered" <?php echo ($order['status'] == 'delivered' ? 'selected' : ''); ?>>Delivered</option>
                            <option value="cancelled" <?php echo ($order['status'] == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_order_status" class="btn btn-sm">Update</button>
                    </form>
                </td>
                <td><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></td>
                <td>
                    <a href="<?php echo BASE_URL; ?>dashboard/order_status.php?order_id=<?php echo $order['order_id']; ?>" class="btn btn-sm">View Details</a>
                    </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="text-center">No orders found.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>