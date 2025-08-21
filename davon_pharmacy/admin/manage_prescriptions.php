<?php
// admin/manage_prescriptions.php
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_prescription_status'])) {
    $prescription_id = (int)$_POST['prescription_id'];
    $new_status = sanitize_input($_POST['status']);
    $notes = sanitize_input($_POST['notes']);

    $pdo = connect_db();
    $stmt = $pdo->prepare("UPDATE prescriptions SET status = ?, notes = ? WHERE prescription_id = ?");
    if ($stmt->execute([$new_status, $notes, $prescription_id])) {
        $success_message = 'Prescription #' . $prescription_id . ' status updated to ' . htmlspecialchars($new_status) . '.';
    } else {
        $errors[] = 'Failed to update prescription status for #' . $prescription_id . '.';
    }
}

// Fetch all prescriptions, possibly filter by status
$filter_status = $_GET['status'] ?? 'all';
$pdo = connect_db();
$query = "SELECT p.*, u.username FROM prescriptions p JOIN users u ON p.user_id = u.user_id";
$params = [];

if ($filter_status !== 'all') {
    $query .= " WHERE p.status = ?";
    $params[] = $filter_status;
}
$query .= " ORDER BY p.upload_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$all_prescriptions = $stmt->fetchAll();

include '../includes/header.php';
?>

<h1 class="text-center mb-40">Manage Prescriptions</h1>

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

<div class="text-center mb-20">
    Filter by Status:
    <a href="<?php echo BASE_URL; ?>admin/manage_prescriptions.php?status=all" class="btn btn-sm <?php echo ($filter_status === 'all' ? 'btn-primary' : ''); ?>">All</a>
    <a href="<?php echo BASE_URL; ?>admin/manage_prescriptions.php?status=pending" class="btn btn-sm <?php echo ($filter_status === 'pending' ? 'btn-primary' : ''); ?>">Pending</a>
    <a href="<?php echo BASE_URL; ?>admin/manage_prescriptions.php?status=reviewed" class="btn btn-sm <?php echo ($filter_status === 'reviewed' ? 'btn-primary' : ''); ?>">Reviewed</a>
    <a href="<?php echo BASE_URL; ?>admin/manage_prescriptions.php?status=processed" class="btn btn-sm <?php echo ($filter_status === 'processed' ? 'btn-primary' : ''); ?>">Processed</a>
    <a href="<?php echo BASE_URL; ?>admin/manage_prescriptions.php?status=rejected" class="btn btn-sm <?php echo ($filter_status === 'rejected' ? 'btn-primary' : ''); ?>">Rejected</a>
</div>

<?php if (!empty($all_prescriptions)): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Upload Date</th>
                <th>File</th>
                <th>Status</th>
                <th>Admin Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($all_prescriptions as $prescription): ?>
            <tr>
                <td><?php echo htmlspecialchars($prescription['prescription_id']); ?></td>
                <td><?php echo htmlspecialchars($prescription['username']); ?></td>
                <td><?php echo date('M d, Y H:i A', strtotime($prescription['upload_date'])); ?></td>
                <td><a href="<?php echo BASE_URL; ?>uploads/prescriptions/<?php echo htmlspecialchars($prescription['image_path']); ?>" target="_blank">View File</a></td>
                <td>
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'] . '?status=' . $filter_status); ?>" method="POST">
                        <input type="hidden" name="prescription_id" value="<?php echo $prescription['prescription_id']; ?>">
                        <select name="status" style="margin-right: 5px;">
                            <option value="pending" <?php echo ($prescription['status'] == 'pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="reviewed" <?php echo ($prescription['status'] == 'reviewed' ? 'selected' : ''); ?>>Reviewed</option>
                            <option value="processed" <?php echo ($prescription['status'] == 'processed' ? 'selected' : ''); ?>>Processed</option>
                            <option value="rejected" <?php echo ($prescription['status'] == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                        </select>
                        <textarea name="notes" placeholder="Add admin notes" rows="1" style="width: 100%; margin-top: 5px;"><?php echo htmlspecialchars($prescription['notes']); ?></textarea>
                        <button type="submit" name="update_prescription_status" class="btn btn-sm" style="margin-top: 5px;">Update</button>
                    </form>
                </td>
                <td><?php echo htmlspecialchars($prescription['notes']); ?></td>
                <td>
                    <a href="<?php echo BASE_URL; ?>uploads/prescriptions/<?php echo htmlspecialchars($prescription['image_path']); ?>" target="_blank" class="btn btn-primary btn-sm">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="text-center">No prescriptions found with status '<?php echo htmlspecialchars($filter_status); ?>'.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>