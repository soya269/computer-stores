<?php
include "admin_auth.php";

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Orders</title>
    <link rel="stylesheet" href="admin_style.css?v=6">
</head>
<body>

<header>
    <div class="container nav">
        <!-- FIXED: always Admin Panel -->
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

        <!-- Page title goes here -->
        <h2 class="page-title">Customer Orders</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Total Amount</th>
                <th>Date</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo (int)$row['id']; ?></td>
                <td><?php echo (int)$row['user_id']; ?></td>
                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo htmlspecialchars($row['address']); ?></td>
                <td>$<?php echo number_format((float)$row['total_amount'], 2); ?></td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>

    </div>
</div>

</body>
</html>