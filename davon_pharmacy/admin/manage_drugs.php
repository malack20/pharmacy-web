<?php
// admin/manage_drugs.php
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

$action = $_GET['action'] ?? 'list'; // 'list', 'add', 'edit', 'delete'
$drug_id = isset($_GET['drug_id']) ? (int)$_GET['drug_id'] : 0;
$drug_data = [];
$errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock_quantity = (int)($_POST['stock_quantity'] ?? 0);
    $category = sanitize_input($_POST['category'] ?? '');
    $current_image_url = sanitize_input($_POST['current_image_url'] ?? ''); // For edit mode

    // Handle image upload
    $image_url = $current_image_url;
    if (isset($_FILES['drug_image']) && $_FILES['drug_image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['drug_image']['tmp_name'];
        $file_name = $_FILES['drug_image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $max_file_size = 2 * 1024 * 1024; // 2MB

        if (!in_array($file_ext, $allowed_extensions)) {
            $errors[] = 'Invalid image file type. Only JPG, JPEG, PNG, GIF are allowed.';
        }
        if ($_FILES['drug_image']['size'] > $max_file_size) {
            $errors[] = 'Image file size exceeds 2MB limit.';
        }

        if (empty($errors)) {
            // Correct server path to the product images directory
            $server_upload_dir = __DIR__ . '/../public/images/product_images/';
            if (!is_dir($server_upload_dir)) {
                mkdir($server_upload_dir, 0777, true);
            }

            // Generate a unique filename including the extension
            $new_image_name = uniqid('drug_') . '.' . $file_ext;
            $upload_path = $server_upload_dir . $new_image_name;

            if (move_uploaded_file($file_tmp_path, $upload_path)) {
                // CORRECTED: Save ONLY the filename (e.g., drug_xyz.jpg) to the database.
                // The 'public/images/product_images/' part will be added during display.
                $image_url = $new_image_name; 
            } else {
                $errors[] = 'Failed to upload image.';
            }
        }
    }

    if (empty($errors)) {
        if ($_POST['form_action'] === 'add') {
            if (add_drug($name, $description, $price, $stock_quantity, $image_url, $category)) {
                $success_message = 'Drug added successfully!';
                redirect(BASE_URL . 'admin/manage_drugs.php');
            } else {
                $errors[] = 'Failed to add drug.';
            }
        } elseif ($_POST['form_action'] === 'edit') {
            $edit_drug_id = (int)$_POST['drug_id'];
            if (update_drug($edit_drug_id, $name, $description, $price, $stock_quantity, $image_url, $category)) {
                $success_message = 'Drug updated successfully!';
                redirect(BASE_URL . 'admin/manage_drugs.php');
            } else {
                $errors[] = 'Failed to update drug.';
            }
        }
    }
} elseif ($action === 'edit' && $drug_id > 0) {
    $drug_data = get_drug_by_id($drug_id);
    if (!$drug_data) {
        $_SESSION['message'] = 'Drug not found.';
        $_SESSION['message_type'] = 'error';
        redirect(BASE_URL . 'admin/manage_drugs.php');
    }
} elseif ($action === 'delete' && $drug_id > 0) {
    if (delete_drug($drug_id)) {
        $_SESSION['message'] = 'Drug deleted successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to delete drug.';
        $_SESSION['message_type'] = 'error';
    }
    redirect(BASE_URL . 'admin/manage_drugs.php');
}

$all_drugs = get_all_drugs();

include '../includes/header.php';
?>

<h1 class="text-center mb-40">Manage Drugs</h1>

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

<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="form-container">
        <h2 class="text-center mb-20"><?php echo ($action === 'add' ? 'Add New Drug' : 'Edit Drug'); ?></h2>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="form_action" value="<?php echo $action; ?>">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="drug_id" value="<?php echo htmlspecialchars($drug_data['drug_id']); ?>">
                <input type="hidden" name="current_image_url" value="<?php echo htmlspecialchars($drug_data['image_url']); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="name">Drug Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($drug_data['name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($drug_data['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="price">Price (KSh):</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($drug_data['price'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="stock_quantity">Stock Quantity:</label>
                <input type="number" id="stock_quantity" name="stock_quantity" min="0" value="<?php echo htmlspecialchars($drug_data['stock_quantity'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="category">Category:</label>
                <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($drug_data['category'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="drug_image">Drug Image:</label>
                <input type="file" id="drug_image" name="drug_image" accept=".jpg,.jpeg,.png,.gif">
                <?php if ($action === 'edit' && $drug_data['image_url']): ?>
                    <small>Current Image: 
                        <img src="<?php echo BASE_URL; ?>public/images/product_images/<?php echo htmlspecialchars($drug_data['image_url']); ?>" alt="Current Drug Image" style="width: 80px; height: 80px; object-fit: contain; vertical-align: middle; margin-left: 10px;">
                    </small>
                <?php endif; ?>
                <small>Max 2MB. Leave blank to keep current image (if editing).</small>
            </div>
            <div class="form-group text-center">
                <button type="submit" class="btn btn-primary"><?php echo ($action === 'add' ? 'Add Drug' : 'Update Drug'); ?></button>
                <a href="<?php echo BASE_URL; ?>admin/manage_drugs.php" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="text-center mb-20">
        <a href="<?php echo BASE_URL; ?>admin/manage_drugs.php?action=add" class="btn btn-primary">Add New Drug</a>
    </div>

    <h2 class="text-center mb-20">All Drugs</h2>
    <?php if (!empty($all_drugs)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($all_drugs as $drug): ?>
                <tr>
                    <td><?php echo htmlspecialchars($drug['drug_id']); ?></td>
                    <td>
                        <img src="<?php echo BASE_URL; ?>public/images/product_images/<?php echo htmlspecialchars($drug['image_url'] ?: 'default_drug.jpg'); ?>" alt="<?php echo htmlspecialchars($drug['name']); ?>" style="width: 50px; height: 50px; object-fit: contain;">
                    </td>
                    <td><?php echo htmlspecialchars($drug['name']); ?></td>
                    <td>KSh <?php echo number_format($drug['price'], 2); ?></td>
                    <td><?php echo htmlspecialchars($drug['stock_quantity']); ?></td>
                    <td><?php echo htmlspecialchars($drug['category']); ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>admin/manage_drugs.php?action=edit&drug_id=<?php echo $drug['drug_id']; ?>" class="btn btn-sm">Edit</a>
                        <a href="<?php echo BASE_URL; ?>admin/manage_drugs.php?action=delete&drug_id=<?php echo $drug['drug_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this drug?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">No drugs found. Add some using the button above.</p>
    <?php endif; ?>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>