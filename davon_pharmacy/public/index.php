<?php
// public/index.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Fetch some drugs to display on the homepage
$drugs = get_all_drugs(); // Get all available drugs
// You might want to limit this or fetch specific "featured" drugs
$featured_drugs = array_slice($drugs, 0, 8); // Example: show first 8 drugs
?>

<?php include '../includes/header.php'; ?>

    <section class="hero-section text-center">
        <h1>Your Health, Our Priority</h1>
        <p>Reliable medications delivered to your doorstep. Davon Pharmacy is here for you.</p>
        <a href="<?php echo BASE_URL; ?>public/products.php" class="btn btn-primary">Browse Medications</a>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <p class="mt-20">Already a customer?
                <a href="<?php echo BASE_URL; ?>public/login.php" class="btn">Log In to Order</a>
            </p>
        <?php endif; ?>
    </section>

    <hr>

    <section class="featured-products mt-40 mb-40">
        <h2 class="text-center">Featured Drugs</h2>
        <?php if (!empty($featured_drugs)): ?>
            <div class="product-grid">
                <?php foreach ($featured_drugs as $drug): ?>
                    <div class="product-card">
                        <img src="<?php echo BASE_URL; ?>public/images/product_images/<?php echo htmlspecialchars($drug['image_url'] ?: 'default_drug.jpg'); ?>" alt="<?php echo htmlspecialchars($drug['name']); ?>">
                        <h3><?php echo htmlspecialchars($drug['name']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($drug['description'], 0, 70)) . (strlen($drug['description']) > 70 ? '...' : ''); ?></p>
                        <div class="price">KSh <?php echo number_format($drug['price'], 2); ?></div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="#" class="btn add-to-cart-btn" data-drug-id="<?php echo $drug['drug_id']; ?>">Add to Cart</a>
                            <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>public/login.php?redirect=products.php" class="btn">Log In to Order</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-center">No drugs available at the moment. Please check back later!</p>
        <?php endif; ?>
        <p class="text-center mt-40">
            <a href="<?php echo BASE_URL; ?>public/products.php" class="btn">View All Drugs</a>
        </p>
    </section>

    <hr>

    <section class="key-services mt-40 mb-40">
        <h2 class="text-center">Our Key Services</h2>
        <div class="service-grid product-grid">
            <div class="product-card">
                <h3>Order Online</h3>
                <p>Browse and order your prescriptions and over-the-counter medications with ease from anywhere.</p>
                <a href="<?php echo BASE_URL; ?>public/products.php" class="btn btn-success">Shop Now</a>
            </div>
            <div class="product-card">
                <h3>Upload Prescriptions</h3>
                <p>Securely upload your doctor's prescriptions for quick review and timely delivery.</p>
                <a href="<?php echo BASE_URL; ?>dashboard/upload_prescription.php" class="btn">Upload Now</a>
            </div>
            <div class="product-card">
                <h3>Medication Reminders</h3>
                <p>Set up simple, personalized reminders to help you never miss a dose again.</p>
                <a href="<?php echo BASE_URL; ?>dashboard/reminders.php" class="btn">Set Reminders</a>
            </div>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>