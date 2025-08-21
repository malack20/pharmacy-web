<?php
// admin/index.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php'; // Check if logged in

// Check if user is admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    $_SESSION['message'] = 'Access denied. You do not have administrator privileges.';
    $_SESSION['message_type'] = 'error';
    redirect(BASE_URL . 'dashboard/index.php'); // Redirect to user dashboard or homepage
}

// Fetch some admin-specific data (counts, recent activities, etc.)
$pdo = connect_db();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_drugs = $pdo->query("SELECT COUNT(*) FROM drugs")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$pending_prescriptions = $pdo->query("SELECT COUNT(*) FROM prescriptions WHERE status = 'pending'")->fetchColumn();

include '../includes/header.php';
?>

    <h1 class="text-center mb-40">Welcome to the Davon Pharmacy Admin Panel, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>

    <section class="admin-dashboard-overview">
        <h2>At a Glance</h2>
        <div class="product-grid"> <div class="product-card">
                <h3>Total Users</h3>
                <p class="stat-number"><?php echo htmlspecialchars($total_users); ?></p>
                <a href="<?php echo BASE_URL; ?>admin/manage_users.php" class="btn btn-sm">Manage Users</a>
            </div>
            <div class="product-card">
                <h3>Total Drugs</h3>
                <p class="stat-number"><?php echo htmlspecialchars($total_drugs); ?></p>
                <a href="<?php echo BASE_URL; ?>admin/manage_drugs.php" class="btn btn-sm">Manage Drugs</a>
            </div>
            <div class="product-card">
                <h3>Pending Orders</h3>
                <p class="stat-number"><?php echo htmlspecialchars($pending_orders); ?></p>
                <a href="<?php echo BASE_URL; ?>admin/manage_orders.php?status=pending" class="btn btn-sm">View Orders</a>
            </div>
            <div class="product-card">
                <h3>Pending Prescriptions</h3>
                <p class="stat-number"><?php echo htmlspecialchars($pending_prescriptions); ?></p>
                <a href="<?php echo BASE_URL; ?>admin/manage_prescriptions.php" class="btn btn-sm">Review Prescriptions</a>
                </div>
        </div>
    </section>

    <hr>

    <section class="admin-quick-actions mt-40 mb-40">
        <h2>Quick Admin Actions</h2>
        <div class="product-grid">
            <div class="product-card">
                <h3><a href="<?php echo BASE_URL; ?>admin/manage_drugs.php?action=add">Add New Drug</a></h3>
                <p>Quickly add a new medication to your inventory.</p>
            </div>
            <div class="product-card">
                <h3><a href="<?php echo BASE_URL; ?>admin/manage_orders.php">Manage Orders</a></h3>
                <p>Process, update, and track all customer orders.</p>
            </div>
            <div class="product-card">
                <h3><a href="<?php echo BASE_URL; ?>admin/manage_users.php">Manage Users</a></h3>
                <p>View and manage customer accounts.</p>
            </div>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>