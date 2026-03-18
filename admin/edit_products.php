<?php
include __DIR__ . '/../customer/config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: products.php");
    exit;
}

$product = $result->fetch_assoc();
$stmt->close();

if (isset($_POST['update_product'])) {
    $name = trim($_POST['name']);
    $brand = trim($_POST['brand']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];
    $description = trim($_POST['description']);
    $is_viral = isset($_POST['is_viral']) ? 1 : 0;
    $image = $product['image'];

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

    $update = $conn->prepare("UPDATE products SET name = ?, brand = ?, price = ?, image = ?, description = ?, stock = ?, is_viral = ? WHERE id = ?");
    $update->bind_param("ssdssiii", $name, $brand, $price, $image, $description, $stock, $is_viral, $id);

    if ($update->execute()) {
        header("Location: products.php");
        exit;
    } else {
        $error = "Failed to update product.";
    }

    $update->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<div class="admin-navbar">
    <div class="nav-container">
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php" class="active">Manage Products</a>
        <a href="add_product.php">Add Product</a>
        <a href="orders.php">View Orders</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card admin-card" style="max-width:800px;">
        <h2>Edit Product</h2>

        <?php if (isset($error)): ?>
            <p style="color:red; margin-bottom:15px;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <label>Product Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

            <label>Brand</label>
            <input type="text" name="brand" value="<?php echo htmlspecialchars($product['brand']); ?>" required>

            <label>Price</label>
            <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>

            <label>Stock</label>
            <input type="number" name="stock" value="<?php echo (int)$product['stock']; ?>" required>

            <label>Description</label>
            <textarea name="description" rows="5" required><?php echo htmlspecialchars($product['description']); ?></textarea>

            <label>Current Image</label><br>
            <?php if (!empty($product['image'])): ?>
                <img src="../customer/<?php echo htmlspecialchars($product['image']); ?>" alt="" style="width:120px; margin:10px 0; border-radius:8px;"><br>
            <?php endif; ?>

            <label>Change Image</label>
            <input type="file" name="image" accept="image/*">

            <label style="display:flex; align-items:center; gap:10px; margin-top:10px;">
                <input type="checkbox" name="is_viral" value="1" <?php echo $product['is_viral'] ? 'checked' : ''; ?>>
                Trending Product
            </label>

            <button type="submit" name="update_product" class="btn" style="margin-top:20px;">Update Product</button>
        </form>
    </div>
</div>

</body>
</html>