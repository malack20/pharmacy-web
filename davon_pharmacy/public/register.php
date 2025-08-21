<?php
// public/register.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    redirect(BASE_URL . 'dashboard/');
}

$username = $email = $phone = $address = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    // CORRECTED: Changed $_input to $_POST for phone and address
    $phone = sanitize_input($_POST['phone']);
    $address = sanitize_input($_POST['address']);
    $password = $_POST['password']; // Don't sanitize password before hashing
    $confirm_password = $_POST['confirm_password'];

    // Basic validation
    if (empty($username)) { $errors[] = 'Username is required.'; }
    if (empty($email)) { $errors[] = 'Email is required.'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Invalid email format.'; }
    // You might also want to add validation for phone and address if they are critical
    // if (empty($phone)) { $errors[] = 'Phone number is required.'; } // If optional, remove
    // if (empty($address)) { $errors[] = 'Delivery address is required.'; } // If optional, remove

    if (empty($password)) { $errors[] = 'Password is required.'; }
    if (strlen($password) < 6) { $errors[] = 'Password must be at least 6 characters long.'; }
    if ($password !== $confirm_password) { $errors[] = 'Passwords do not match.'; }

    // Check if username or email already exists
    if (find_user_by_username($username)) {
        $errors[] = 'Username already taken.';
    }
    // You'd also want to check if email exists in a more robust way
    // For simplicity, we'll skip direct email check here, but consider it.

    if (empty($errors)) {
        $password_hash = hash_password($password); // Hash the password
        $user_id = create_user($username, $password_hash, $email, $phone, $address, 'customer');

        if ($user_id) {
            set_message('Registration successful! You can now log in.', 'success'); // Using set_message from functions.php
            // CORRECTED: Added 'public/' to the login redirect URL
            redirect(BASE_URL . 'public/login.php');
        } else {
            $errors[] = 'Registration failed. Please try again or contact support.';
            // Detailed error for development: $errors[] = 'Registration failed: ' . error_get_last()['message'];
        }
    }
}

include '../includes/header.php';
?>

<div class="form-container">
    <h2 class="text-center mb-20">Register for Davon Pharmacy</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number (Optional):</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
        </div>
        <div class="form-group">
            <label for="address">Delivery Address (Optional):</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars($address); ?></textarea>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <div class="form-group text-center">
            <button type="submit" class="btn">Register</button>
        </div>
    </form>
    <p class="text-center mt-20">Already have an account?
        <a href="<?php echo BASE_URL; ?>public/login.php">Login here</a>
    </p>
</div>

<?php include '../includes/footer.php'; ?>