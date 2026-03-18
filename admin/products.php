<?php
include __DIR__ . '/../customer/config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<?php include 'admin_header.php'; ?>

<div class="container">
    <div class="card admin-card">
        <h2>Manage Products</h2>

        <a href="add_product.php" class="btn add-btn">Add New Product</a>

        <table class="admin-table">
            <tr>
                <th style="width:70px;">ID</th>
                <th>Name</th>
                <th style="width:160px;">Brand</th>
                <th style="width:170px;">Price</th>
                <th style="width:120px;">Stock</th>
                <th style="width:220px;">Action</th>
            </tr>

            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['brand']); ?></td>
                        <td>$<?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo (int)$row['stock']; ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="edit_product.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm">Edit</a>
                                <a href="delete_product.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No products found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>