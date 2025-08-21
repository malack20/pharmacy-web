<?php
// public/login.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    redirect(BASE_URL . 'dashboard/');
}

$username = $password = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password']; // Password not sanitized before hashing/verification

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $user = find_user_by_username($username);

        if ($user && verify_password($password, $user['password_hash'])) {
            // Login successful
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_type'] = $user['user_type'];

            $_SESSION['message'] = 'Welcome, ' . htmlspecialchars($user['username']) . '! You are now logged in.';
            $_SESSION['message_type'] = 'success';

            // Redirect based on user type or a 'redirect' query parameter
            if (isset($_GET['redirect'])) {
                redirect(BASE_URL . sanitize_input($_GET['redirect']));
            } elseif ($user['user_type'] === 'admin') {
                redirect(BASE_URL . 'admin/');
            } else {
                redirect(BASE_URL . 'dashboard/');
            }
        } else {
            $error = 'Invalid username or password.';
        }
    }
}

include '../includes/header.php';
?>

<div class="form-container">
    <h2 class="text-center mb-20">Login to Davon Pharmacy</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'] . (isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '')); ?>" method="POST">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group text-center">
            <button type="submit" class="btn">Login</button>
        </div>
    </form>
    <p class="text-center mt-20">Don't have an account? <a href="<?php echo BASE_URL; ?>register.php">Register here</a></p>
</div>

<?php include '../includes/footer.php'; ?>