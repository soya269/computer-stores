<?php
include "admin_auth.php";

if (isset($_POST['save'])) {
    $name = trim($_POST['name']);
    $brand = trim($_POST['brand']);
    $price = $_POST['price'];
    $image = trim($_POST['image']);
    $description = trim($_POST['description']);
    $stock = (int)$_POST['stock'];
    $is_viral = isset($_POST['is_viral']) ? 1 : 0;

    $stmt = $conn->prepare("INSERT INTO products (name, brand, price, image, description, stock, is_viral) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdssii", $name, $brand, $price, $image, $description, $stock, $is_viral);

    if ($stmt->execute()) {
        header("Location: products.php");
        exit;
    } else {
        $error = "Failed to add product.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="admin_style.css?v=5">
</head>
<body>

<header>
    <div class="container nav">
        <h2 class="admin-title">Admin Panel</h2>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="products.php">Manage Products</a>
            <a href="add_product.php">Add Product</a>
            <a href="orders.php">Orders</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</header>

<div class="container">
    <div class="card">
        <h2 class="page-title">Add Product</h2>

        <?php if (isset($error)): ?>
            <p class="error-text"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Product Name</label>
            <input type="text" name="name" required>

            <label>Brand</label>
            <input type="text" name="brand" required>

            <label>Price</label>
            <input type="number" step="0.01" name="price" required>

            <label>Image URL</label>
            <input type="text" name="image" required>

            <label>Description</label>
            <textarea name="description" rows="5" required></textarea>

            <label>Stock</label>
            <input type="number" name="stock" required>

            <div class="form-check">
                <input type="checkbox" name="is_viral" id="is_viral">
                <label for="is_viral">Show in Slider</label>
            </div>

            <button type="submit" name="save" class="btn">Save Product</button>
        </form>
    </div>
</div>

</body>
</html>