<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart.php");
    exit();
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($id <= 0) {
    header("Location: cart.php");
    exit();
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($quantity < 1) {
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

$stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1 && isset($_SESSION['cart'][$id])) {
    $product = $result->fetch_assoc();

    if ($quantity > (int)$product['stock']) {
        $quantity = (int)$product['stock'];
    }

    $_SESSION['cart'][$id]['quantity'] = $quantity;
}

$stmt->close();

header("Location: cart.php");
exit();
?>