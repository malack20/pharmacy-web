<?php
// dashboard/orders.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

$user_id = $_SESSION['user_id'];
$user_orders = get_user_orders($user_id);
?>

<?php include '../includes/header.php'; ?>

    <h1 class="text-center mb-40">Your Order History</h1>

    <?php if (!empty($user_orders)): ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Order Date</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($user_orders as $order): ?>
                <tr>
                    <td>#<?php echo htmlspecialchars($order['order_id']); ?></td>
                    <td><?php echo date('M d, Y H:i A', strtotime($order['order_date'])); ?></td>
                    <td>KSh <?php echo number_format($order['total_amount'], 2); ?></td>
                    <td><span class="status-<?php echo strtolower($order['status']); ?>"><?php echo htmlspecialchars(ucfirst($order['status'])); ?></span></td>
                    <td><a href="<?php echo BASE_URL; ?>dashboard/order_status.php?order_id=<?php echo $order['order_id']; ?>" class="btn btn-sm">View Details</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">You have not placed any orders yet.</p>
        <p class="text-center"><a href="<?php echo BASE_URL; ?>products.php" class="btn btn-primary">Start Shopping</a></p>
    <?php endif; ?>

<?php include '../includes/footer.php'; ?>