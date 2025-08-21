<?php
// public/products.php
require_once '../includes/config.php';
require_once '../includes/db.php'; // This now provides functions like connect_db()
require_once '../includes/functions.php';

// Include the header for consistent site layout and styling
include '../includes/header.php';

// Connect to the database and assign the PDO object to a variable
// This is the crucial change!
$pdo_connection = connect_db(); // Call the function to get the PDO object

// Fetch all drugs from the database using the obtained PDO object
// You might want to add pagination or filtering later
$stmt = $pdo_connection->prepare("SELECT * FROM drugs ORDER BY name ASC");
$stmt->execute();
$drugs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="products-page">
    <h1 class="text-center mb-40">All Our Medications</h1>

    <?php if (empty($drugs)): ?>
        <p class="text-center">No medications found at the moment. Please check back later!</p>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($drugs as $drug): ?>
                <div class="product-card">
                    <img src="<?php echo BASE_URL; ?>public/images/product_images/<?php echo htmlspecialchars($drug['image_url'] ?: 'default_drug.jpg'); ?>" alt="<?php echo htmlspecialchars($drug['name']); ?>">
                    <h3><?php echo htmlspecialchars($drug['name']); ?></h3>
                    <p><?php echo htmlspecialchars($drug['description']); ?></p>
                    <div class="price">KSh <?php echo number_format($drug['price'], 2); ?></div>
                    <div class="actions">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="<?php echo BASE_URL; ?>dashboard/add_to_cart.php?drug_id=<?php echo $drug['drug_id']; ?>" class="btn btn-primary">Add to Cart</a>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>public/login.php" class="btn btn-secondary">Log In to Order</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
// Include the footer
include '../includes/footer.php';
?>