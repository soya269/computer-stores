<?php
include "admin_auth.php";

$product_result = $conn->query("SELECT COUNT(*) AS total_products FROM products");
$product_data = $product_result->fetch_assoc();

$order_result = $conn->query("SELECT COUNT(*) AS total_orders FROM orders");
$order_data = $order_result->fetch_assoc();

$user_result = $conn->query("SELECT COUNT(*) AS total_users FROM users");
$user_data = $user_result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- cache breaker -->
    <link rel="stylesheet" href="admin_style.css?v=2">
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
        <h2 class="welcome-title">Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?></h2>
        <p class="welcome-text">This is the Computer Store Admin Dashboard.</p>

        <div class="stats">
            <div class="stat-box">
                <h3>Total Products</h3>
                <p><?php echo $product_data['total_products']; ?></p>
            </div>

            <div class="stat-box">
                <h3>Total Orders</h3>
                <p><?php echo $order_data['total_orders']; ?></p>
            </div>

            <div class="stat-box">
                <h3>Total Users</h3>
                <p><?php echo $user_data['total_users']; ?></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>