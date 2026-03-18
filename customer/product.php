<?php
include 'config.php';
include 'header.php';

if (!isset($_GET['id'])) {
    echo "<p>Product not found.</p>";
    include 'footer.php';
    exit();
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>Product not found.</p>";
    include 'footer.php';
    exit();
}

$product = $result->fetch_assoc();
$stmt->close();
?>

<div class="card" style="max-width:800px; margin:30px auto;">
    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
    <p><strong>Brand:</strong> <?php echo htmlspecialchars($product['brand']); ?></p>
    <p><strong>Price:</strong> $<?php echo number_format($product['price'], 2); ?></p>
    <p><strong>Stock:</strong> <?php echo (int)$product['stock']; ?></p>
    <p><?php echo htmlspecialchars($product['description']); ?></p>

    <form action="add_to_cart.php" method="POST">
        <input type="hidden" name="id" value="<?php echo (int)$product['id']; ?>">
        <label>Quantity</label>
        <input type="number" name="quantity" value="1" min="1" max="<?php echo (int)$product['stock']; ?>" required>
        <button type="submit" class="btn">Add to Cart</button>
    </form>
</div>

<?php include 'footer.php'; ?>