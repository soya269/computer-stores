<?php
include "admin_auth.php";

if (!isset($_GET['id'])) {
    die("Product ID missing");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: products.php");
    exit;
} else {
    echo "Failed to delete product.";
}
?>