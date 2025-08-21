<?php
// dashboard/cart.php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total_cart_amount = 0;

// Handle adding/removing items from cart (simple logic for demonstration)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart']) && isset($_POST['drug_id'])) {
        $drug_id = (int)$_POST['drug_id'];
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        $drug = get_drug_by_id($drug_id);
        if ($drug && $drug['stock_quantity'] >= $quantity && $quantity > 0) {
            if (isset($_SESSION['cart'][$drug_id])) {
                $_SESSION['cart'][$drug_id]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$drug_id] = [
                    'drug_id' => $drug['drug_id'],
                    'name' => $drug['name'],
                    'price' => $drug['price'],
                    'image_url' => $drug['image_url'],
                    'quantity' => $quantity
                ];
            }
            set_message(htmlspecialchars($drug['name']) . ' added to cart!', 'success');
            redirect(BASE_URL . 'dashboard/cart.php'); // Redirect to prevent resubmission
        } else {
            set_message('Could not add item to cart. Invalid quantity or out of stock.', 'error');
        }
    } elseif (isset($_POST['remove_from_cart']) && isset($_POST['drug_id'])) {
        $drug_id = (int)$_POST['drug_id'];
        if (isset($_SESSION['cart'][$drug_id])) {
            unset($_SESSION['cart'][$drug_id]);
            set_message('Item removed from cart.', 'success');
            redirect(BASE_URL . 'dashboard/cart.php');
        }
    } elseif (isset($_POST['update_quantity']) && isset($_POST['drug_id']) && isset($_POST['quantity'])) {
        $drug_id = (int)$_POST['drug_id'];
        $new_quantity = (int)$_POST['quantity'];
        if (isset($_SESSION['cart'][$drug_id])) {
            $drug = get_drug_by_id($drug_id);
            if ($drug && $drug['stock_quantity'] >= $new_quantity && $new_quantity > 0) {
                $_SESSION['cart'][$drug_id]['quantity'] = $new_quantity;
                set_message('Cart quantity updated.', 'success');
            } else {
                set_message('Cannot update quantity. Not enough stock or invalid quantity.', 'error');
            }
            redirect(BASE_URL . 'dashboard/cart.php');
        }
    }
}

// Recalculate total after any cart operations
foreach ($cart_items as $item) {
    $total_cart_amount += $item['price'] * $item['quantity'];
}

$_SESSION['cart'] = $cart_items; // Update session cart in case it was modified
?>

<?php include '../includes/header.php'; ?>

    <h1 class="text-center mb-40">Your Shopping Cart</h1>

    <?php if (!empty($cart_items)): ?>
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $drug_id => $item): ?>
                <tr>
                    <td>
                        <img src="<?php echo BASE_URL; ?>public/images/product_images/<?php echo htmlspecialchars($item['image_url'] ?: 'default_drug.jpg'); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 50px; height: 50px; object-fit: contain;">
                    </td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td>KSh <?php echo number_format($item['price'], 2); ?></td>
                    <td>
                        <form action="" method="POST" style="display: inline-flex; align-items: center;">
                            <input type="hidden" name="drug_id" value="<?php echo $drug_id; ?>">
                            <input type="number" name="quantity" value="<?php echo htmlspecialchars($item['quantity']); ?>" min="1" max="<?php echo htmlspecialchars(get_drug_by_id($drug_id)['stock_quantity']); ?>" style="width: 60px; margin-right: 5px;">
                            <button type="submit" name="update_quantity" class="btn btn-sm">Update</button>
                        </form>
                    </td>
                    <td>KSh <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    <td>
                        <form action="" method="POST">
                            <input type="hidden" name="drug_id" value="<?php echo $drug_id; ?>">
                            <button type="submit" name="remove_from_cart" class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-right"><strong>Total:</strong></td>
                    <td colspan="2"><strong>KSh <?php echo number_format($total_cart_amount, 2); ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <div class="cart-actions text-center mt-40">
            <a href="<?php echo BASE_URL; ?>public/products.php" class="btn">Continue Shopping</a>
            <a href="<?php echo BASE_URL; ?>dashboard/checkout.php" class="btn btn-primary">Proceed to Checkout</a>
        </div>
    <?php else: ?>
        <p class="text-center">Your cart is empty.
            <a href="<?php echo BASE_URL; ?>public/products.php">Start adding some drugs!</a>
        </p>
    <?php endif; ?>

<?php include '../includes/footer.php'; ?>