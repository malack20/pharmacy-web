<<?php
// admin/manage_users.php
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

$all_users = get_all_users(); // Fetch all users for admin

include '../includes/header.php';
?>

<h1 class="text-center mb-40">Manage System Users</h1>

<?php if (!empty($all_users)): ?>
    <table>
        <thead>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>User Type</th>
                <th>Registration Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($all_users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['user_id']); ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><span class="user-type-<?php echo strtolower($user['user_type']); ?>"><?php echo htmlspecialchars(ucfirst($user['user_type'])); ?></span></td>
                <td><?php echo date('M d, Y H:i A', strtotime($user['created_at'])); ?></td>
                <td>
                    <a href="#" class="btn btn-sm" disabled>Edit</a>
                    <a href="#" class="btn btn-danger btn-sm" disabled>Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="text-center">No users found in the system.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>?php echo 'Manage Users'; ?>