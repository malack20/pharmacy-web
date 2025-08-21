<?php
// dashboard/index.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php'; // Ensures user is logged in

// Fetch user-specific data, e.g., recent orders or reminders
$user_id = $_SESSION['user_id'];
$recent_orders = get_user_orders($user_id); // Assuming this function exists in db.php
$reminders = get_user_reminders($user_id); // Assuming this function exists in db.php
?>

<?php include '../includes/header.php'; ?>

    <h1 class="text-center mb-40">Welcome to Your Davon Pharmacy Dashboard, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>

    <section class="dashboard-overview">
        <h2>Your Quick Links</h2>
        <div class="product-grid"> <div class="product-card">
                <h3><a href="<?php echo BASE_URL; ?>products.php">Shop Now</a></h3>
                <p>Browse our wide range of medications and health products.</p>
            </div>
            <div class="product-card">
                <h3><a href="<?php echo BASE_URL; ?>dashboard/cart.php">View Cart</a></h3>
                <p>Check your selected items before proceeding to checkout.</p>
            </div>
            <div class="product-card">
                <h3><a href="<?php echo BASE_URL; ?>dashboard/orders.php">Order History</a></h3>
                <p>Review your past purchases and track their status.</p>
            </div>
            <div class="product-card">
                <h3><a href="<?php echo BASE_URL; ?>dashboard/upload_prescription.php">Upload Prescription</a></h3>
                <p>Securely submit your prescriptions for processing.</p>
            </div>
            <div class="product-card">
                <h3><a href="<?php echo BASE_URL; ?>dashboard/reminders.php">Medication Reminders</a></h3>
                <p>Set up and manage your dosage reminders.</p>
            </div>
            </div>
    </section>

    <hr>

    <section class="recent-orders mt-40">
        <h2>Your Recent Orders</h2>
        <?php if (!empty($recent_orders)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Order Date</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($order['order_id']); ?></td>
                        <td><?php echo date('M d, Y H:i A', strtotime($order['order_date'])); ?></td>
                        <td>KSh <?php echo number_format($order['total_amount'], 2); ?></td>
                        <td><span class="status-<?php echo strtolower($order['status']); ?>"><?php echo htmlspecialchars(ucfirst($order['status'])); ?></span></td>
                        <td><a href="<?php echo BASE_URL; ?>dashboard/order_status.php?order_id=<?php echo $order['order_id']; ?>" class="btn btn-sm">Details</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You haven't placed any orders yet. <a href="<?php echo BASE_URL; ?>products.php">Start shopping!</a></p>
        <?php endif; ?>
    </section>

    <hr>

    <section class="upcoming-reminders mt-40 mb-40">
        <h2>Your Medication Reminders</h2>
        <?php if (!empty($reminders)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Drug Name</th>
                        <th>Dosage</th>
                        <th>Period</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reminders as $reminder): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reminder['drug_name']); ?></td>
                        <td><?php echo htmlspecialchars($reminder['dosage_instruction']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($reminder['period_start'])) . ' to ' . date('M d, Y', strtotime($reminder['period_end'])); ?></td>
                        <td><?php echo htmlspecialchars($reminder['notes']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You have no active medication reminders. <a href="<?php echo BASE_URL; ?>dashboard/reminders.php">Set one now!</a></p>
        <?php endif; ?>
    </section>

<?php include '../includes/footer.php'; ?>