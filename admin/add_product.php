<?php
include __DIR__ . '/../customer/config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $brand = trim($_POST['brand']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];
    $description = trim($_POST['description']);
    $is_viral = isset($_POST['is_viral']) ? 1 : 0;

    $image = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_dir = __DIR__ . '/../customer/uploads/';
        $target_file = $target_dir . $image_name;

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = 'uploads/' . $image_name;
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, brand, price, image, description, stock, is_viral) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdssii", $name, $brand, $price, $image, $description, $stock, $is_viral);

    if ($stmt->execute()) {
        header("Location: products.php");
        exit;
    } else {
        $error = "Failed to add product.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
<div class="admin-navbar">
    <div class="nav-container">
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
        <a href="add_product.php" class="active">Add Product</a>
        <a href="orders.php">View Orders</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card admin-card" style="max-width:800px;">
        <h2>Add Product</h2>

        <?php if (isset($error)): ?>
            <p style="color:red; margin-bottom:15px;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <label>Product Name</label>
            <input type="text" name="name" required>

            <label>Brand</label>
            <input type="text" name="brand" required>

            <label>Price</label>
            <input type="number" step="0.01" name="price" required>

            <label>Stock</label>
            <input type="number" name="stock" required>

            <label>Description</label>
            <textarea name="description" rows="5" required></textarea>

            <label>Product Image</label>
            <input type="file" name="image" accept="image/*" required>

            <label style="display:flex; align-items:center; gap:10px; margin-top:10px;">
                <input type="checkbox" name="is_viral" value="1">
                Trending Product
            </label>

            <button type="submit" name="add_product" class="btn" style="margin-top:20px;">Add Product</button>
        </form>
    </div>
</div>

</body>
</html>