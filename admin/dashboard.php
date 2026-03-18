<?php
include __DIR__ . '/../customer/config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
<?php include 'admin_header.php'; ?>


<div class="container">
    <div class="card admin-card">
        
        <h2>Welcome Admin</h2>
        <p style="font-size: 18px; margin-top: 10px;">Hello, <?php echo htmlspecialchars($_SESSION['admin']); ?></p>
    </div>
</div>

</body>
</html>