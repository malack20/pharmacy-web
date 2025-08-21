<?php
// dashboard/upload_prescription.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

$user_id = $_SESSION['user_id'];
$errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notes = sanitize_input($_POST['notes'] ?? '');

    // Handle file upload
    if (isset($_FILES['prescription_image']) && $_FILES['prescription_image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['prescription_image']['tmp_name'];
        $file_name = $_FILES['prescription_image']['name'];
        $file_size = $_FILES['prescription_image']['size'];
        $file_type = $_FILES['prescription_image']['type'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        $max_file_size = 5 * 1024 * 1024; // 5MB

        if (!in_array($file_ext, $allowed_extensions)) {
            $errors[] = 'Invalid file type. Only JPG, JPEG, PNG, GIF, and PDF files are allowed.';
        }
        if ($file_size > $max_file_size) {
            $errors[] = 'File size exceeds 5MB limit.';
        }

        if (empty($errors)) {
            // Create target directory if it doesn't exist
            if (!is_dir(PRESCRIPTION_UPLOAD_DIR)) {
                mkdir(PRESCRIPTION_UPLOAD_DIR, 0777, true); // Create recursively and set permissions
            }

            // Generate unique file name to prevent overwrites and security issues
            $new_file_name = uniqid('prescription_') . '.' . $file_ext;
            $upload_path = PRESCRIPTION_UPLOAD_DIR . $new_file_name;

            if (move_uploaded_file($file_tmp_path, $upload_path)) {
                // Save prescription info to database
                if (save_prescription($user_id, $new_file_name, $notes)) {
                    $success_message = 'Prescription uploaded successfully and awaiting review!';
                } else {
                    $errors[] = 'Failed to save prescription details to database.';
                    // Clean up uploaded file if DB save fails
                    unlink($upload_path);
                }
            } else {
                $errors[] = 'Failed to move uploaded file.';
            }
        }
    } else {
        $errors[] = 'Please select a file to upload or an upload error occurred.';
    }
}

$user_prescriptions = get_user_prescriptions($user_id);

include '../includes/header.php';
?>

<div class="form-container">
    <h1 class="text-center mb-40">Upload Your Prescription</h1>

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

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="prescription_image">Select Prescription Image/PDF:</label>
            <input type="file" id="prescription_image" name="prescription_image" accept=".jpg,.jpeg,.png,.gif,.pdf" required>
            <small>Max file size: 5MB. Allowed formats: JPG, PNG, GIF, PDF.</small>
        </div>
        <div class="form-group">
            <label for="notes">Notes for Pharmacist (Optional):</label>
            <textarea id="notes" name="notes" rows="4"></textarea>
        </div>
        <div class="form-group text-center">
            <button type="submit" class="btn btn-primary">Upload Prescription</button>
        </div>
    </form>
</div>

<hr>

<section class="uploaded-prescriptions mt-40 mb-40">
    <h2 class="text-center">Your Uploaded Prescriptions</h2>
    <?php if (!empty($user_prescriptions)): ?>
        <table>
            <thead>
                <tr>
                    <th>Upload Date</th>
                    <th>File</th>
                    <th>Status</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($user_prescriptions as $prescription): ?>
                <tr>
                    <td><?php echo date('M d, Y H:i A', strtotime($prescription['upload_date'])); ?></td>
                    <td><a href="<?php echo BASE_URL; ?>uploads/prescriptions/<?php echo htmlspecialchars($prescription['image_path']); ?>" target="_blank">View File</a></td>
                    <td><span class="status-<?php echo strtolower($prescription['status']); ?>"><?php echo htmlspecialchars(ucfirst($prescription['status'])); ?></span></td>
                    <td><?php echo htmlspecialchars($prescription['notes']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">You have not uploaded any prescriptions yet.</p>
    <?php endif; ?>
</section>

<?php include '../includes/footer.php'; ?>