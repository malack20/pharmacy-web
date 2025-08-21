<?php
// dashboard/reminders.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

$user_id = $_SESSION['user_id'];
$errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $drug_name = sanitize_input($_POST['drug_name']);
    $dosage_instruction = sanitize_input($_POST['dosage_instruction']);
    $period_start = sanitize_input($_POST['period_start']);
    $period_end = sanitize_input($_POST['period_end']);
    $notes = sanitize_input($_POST['notes'] ?? '');

    if (empty($drug_name) || empty($dosage_instruction) || empty($period_start) || empty($period_end)) {
        $errors[] = 'All fields (Drug Name, Dosage, Start Date, End Date) are required.';
    } elseif (strtotime($period_start) > strtotime($period_end)) {
        $errors[] = 'Start date cannot be after end date.';
    }

    if (empty($errors)) {
        if (add_reminder($user_id, $drug_name, $dosage_instruction, $period_start, $period_end, $notes)) {
            $success_message = 'Medication reminder added successfully!';
        } else {
            $errors[] = 'Failed to add reminder. Please try again.';
        }
    }
}

$user_reminders = get_user_reminders($user_id);

include '../includes/header.php';
?>

<div class="form-container">
    <h1 class="text-center mb-40">Medication Reminders</h1>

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

    <h2 class="mb-20">Add New Reminder</h2>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        <div class="form-group">
            <label for="drug_name">Drug Name:</label>
            <input type="text" id="drug_name" name="drug_name" required>
        </div>
        <div class="form-group">
            <label for="dosage_instruction">Dosage & Frequency (e.g., "Twice a day", "Once daily after food"):</label>
            <input type="text" id="dosage_instruction" name="dosage_instruction" required>
        </div>
        <div class="form-group">
            <label for="period_start">Start Date:</label>
            <input type="date" id="period_start" name="period_start" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="form-group">
            <label for="period_end">End Date:</label>
            <input type="date" id="period_end" name="period_end" required>
        </div>
        <div class="form-group">
            <label for="notes">Additional Notes (Optional):</label>
            <textarea id="notes" name="notes" rows="3"></textarea>
        </div>
        <div class="form-group text-center">
            <button type="submit" class="btn btn-primary">Add Reminder</button>
        </div>
    </form>
</div>

<hr>

<section class="current-reminders mt-40 mb-40">
    <h2 class="text-center">Your Active Reminders</h2>
    <?php if (!empty($user_reminders)): ?>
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
                <?php foreach ($user_reminders as $reminder): ?>
                <tr>
                    <td><?php echo htmlspecialchars($reminder['drug_name']); ?></td>
                    <td><?php echo htmlspecialchars($reminder['dosage_instruction']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($reminder['period_start'])) . ' - ' . date('M d, Y', strtotime($reminder['period_end'])); ?></td>
                    <td><?php echo htmlspecialchars($reminder['notes']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">You have no active medication reminders set up. Use the form above to add one!</p>
    <?php endif; ?>
</section>

<?php include '../includes/footer.php'; ?>