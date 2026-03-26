<?php
include "admin_auth.php";

if (!isset($_GET['id'])) {
    die("Product ID missing");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found");
}

if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $brand = trim($_POST['brand']);
    $price = $_POST['price'];
    $image = trim($_POST['image']);
    $description = trim($_POST['description']);
    $stock = (int)$_POST['stock'];
    $is_viral = isset($_POST['is_viral']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE products SET name=?, brand=?, price=?, image=?, description=?, stock=?, is_viral=? WHERE id=?");
    $stmt->bind_param("ssdssiii", $name, $brand, $price, $image, $description, $stock, $is_viral, $id);

    if ($stmt->execute()) {
        header("Location: products.php");
        exit;
    } else {
        $error = "Failed to update product.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<header>
    <div class="container nav">
        <h2>Edit Product</h2>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="products.php">Manage Products</a>
            <a href="orders.php">Orders</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</header>

<div class="container">
    <div class="card">
        <?php if (isset($error)): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Product Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

            <label>Brand</label>
            <input type="text" name="brand" value="<?php echo htmlspecialchars($product['brand']); ?>" required>

            <label>Price</label>
            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>

            <label>Image URL</label>
            <input type="text" name="image" value="<?php echo htmlspecialchars($product['image']); ?>" required>

            <label>Description</label>
            <textarea name="description" rows="5" required><?php echo htmlspecialchars($product['description']); ?></textarea>

            <label>Stock</label>
            <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>

            <div class="form-check">
                <input type="checkbox" name="is_viral" id="is_viral" <?php echo $product['is_viral'] ? 'checked' : ''; ?>>
                <label for="is_viral">Show in Slider</label>
            </div>

            <button type="submit" name="update" class="btn">Update Product</button>
        </form>
    </div>
</div>

</body>
</html>