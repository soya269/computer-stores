<?php
include 'config.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];

    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }

    header("Location: cart.php");
    exit();
}

include 'header.php';
?>

<h2 style="margin-top:20px;">Shopping Cart</h2>

<?php if (empty($_SESSION['cart'])): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
<table>
    <tr>
        <th>Image</th>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Action</th>
    </tr>

    <?php $total = 0; ?>
    <?php foreach ($_SESSION['cart'] as $item): ?>
        <?php
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
        <tr>
            <td>
                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width:80px;height:70px;object-fit:cover;border-radius:8px;">
            </td>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td>$<?php echo number_format($item['price'], 2); ?></td>
            <td>
                <form action="update_cart.php" method="POST" style="display:flex; gap:8px; justify-content:center; align-items:center; background:transparent; padding:0; margin:0;">
                    <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                    <input type="number" name="quantity" value="<?php echo (int)$item['quantity']; ?>" min="1" class="qty-input">
                    <button type="submit" class="btn">Update</button>
                </form>
            </td>
            <td>$<?php echo number_format($subtotal, 2); ?></td>
            <td>
                <a class="btn btn-danger" href="cart.php?remove=<?php echo (int)$item['id']; ?>" onclick="return confirm('Remove this item from cart?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>

    <tr>
        <th colspan="4">Total</th>
        <th colspan="2">$<?php echo number_format($total, 2); ?></th>
    </tr>
</table>

<a class="btn" href="checkout.php">Proceed to Checkout</a>
<?php endif; ?>

<?php include 'footer.php'; ?>