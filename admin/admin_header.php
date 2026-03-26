<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<div class="admin-navbar">
    <div class="admin-nav-container">
        <a href="dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
        <a href="products.php" class="<?php echo $current_page === 'products.php' ? 'active' : ''; ?>">Manage Products</a>
        <a href="add_product.php" class="<?php echo $current_page === 'add_product.php' ? 'active' : ''; ?>">Add Product</a>
        <a href="orders.php" class="<?php echo $current_page === 'orders.php' ? 'active' : ''; ?>">View Orders</a>
        <a href="logout.php">Logout</a>
    </div>
</div>