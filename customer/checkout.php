<?php
include 'auth_check.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$checkout_error = $_SESSION['checkout_error'] ?? '';
unset($_SESSION['checkout_error']);

include 'header.php';
?>

<h2 style="margin-top:20px;">Checkout</h2>

<?php if (!empty($checkout_error)): ?>
    <p style="color:red; margin:15px 0;"><?php echo htmlspecialchars($checkout_error); ?></p>
<?php endif; ?>

<?php if (empty($_SESSION['cart'])): ?>
    <p>Your cart is empty.</p>
    <a class="btn" href="index.php">Continue Shopping</a>
<?php else: ?>
    <?php
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    ?>

    <div class="card" style="max-width:800px; margin:20px auto; text-align:left;">
        <h3>Order Summary</h3>

        <table>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>

            <?php foreach ($_SESSION['cart'] as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                    <td><?php echo (int)$item['quantity']; ?></td>
                    <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
            <?php endforeach; ?>

            <tr>
                <th colspan="3">Total</th>
                <th>$<?php echo number_format($total, 2); ?></th>
            </tr>
        </table>

        <form action="place_order.php" method="POST">
            <label>Full Name</label>
            <input type="text" name="customer_name" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>" required>

            <label>Phone</label>
            <input type="text" name="phone" required>

            <label>Address</label>
            <textarea name="address" rows="4" required></textarea>

            <button type="submit" class="btn">Place Order</button>
        </form>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>