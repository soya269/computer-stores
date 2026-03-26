<?php
include "admin_auth.php";

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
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
        <div class="page-header">
            <h2 class="page-title">Manage Products</h2>
            <a href="add_product.php" class="btn">Add New Product</a>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Brand</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Slider</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo (int)$row['id']; ?></td>
                <td>
                    <img class="product-thumb" src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                </td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['brand']); ?></td>
                <td>$<?php echo number_format((float)$row['price'], 2); ?></td>
                <td><?php echo (int)$row['stock']; ?></td>
                <td><?php echo $row['is_viral'] ? 'Yes' : 'No'; ?></td>
                <td>
                    <a class="btn btn-secondary" href="edit_products.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                    <a class="btn btn-danger" href="delete_product.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

</body>
</html>