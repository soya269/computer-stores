<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'header.php';
include 'slider.php';
?>

<h2 style="margin-top:30px;">All Products</h2>

<div class="products-grid">
<?php
$result = $conn->query("SELECT * FROM products WHERE is_viral = 0 ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
?>
    <div class="card">
        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <p><?php echo htmlspecialchars($row['brand']); ?></p>
        <p class="price">$<?php echo number_format($row['price'], 2); ?></p>

        <div class="card-actions">
            <a class="btn" href="product.php?id=<?php echo (int)$row['id']; ?>">View Details</a>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn">Add to Cart</button>
            </form>
        </div>
    </div>
<?php } ?>
</div>

<?php include 'footer.php'; ?>