<?php
include 'config.php';
include 'header.php';
include 'slider.php';
?>

<h2 style="margin-top:30px;">All Products</h2>

<div class="products-grid">
<?php
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");

if ($result && $result->num_rows > 0):
    while ($row = $result->fetch_assoc()) {
?>
    <div class="card">
        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <p><?php echo htmlspecialchars($row['brand']); ?></p>
        <p class="price">$<?php echo number_format((float)$row['price'], 2); ?></p>

        <div class="card-actions">
            <a class="btn" href="product.php?id=<?php echo (int)$row['id']; ?>">View Details</a>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn">Add to Cart</button>
            </form>
        </div>
    </div>
<?php
    }
else:
?>
    <p>No products found.</p>
<?php endif; ?>
</div>

<?php include 'footer.php'; ?>