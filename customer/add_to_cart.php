<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

if ($quantity < 1) {
    $quantity = 1;
}

$stmt = $conn->prepare("SELECT id, name, price, stock, image FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: index.php");
    exit();
}

$product = $result->fetch_assoc();
$stmt->close();

if ((int)$product['stock'] <= 0) {
    header("Location: index.php");
    exit();
}

if ($quantity > (int)$product['stock']) {
    $quantity = (int)$product['stock'];
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['quantity'] += $quantity;

    if ($_SESSION['cart'][$id]['quantity'] > (int)$product['stock']) {
        $_SESSION['cart'][$id]['quantity'] = (int)$product['stock'];
    }
} else {
    $_SESSION['cart'][$id] = [
        'id' => (int)$product['id'],
        'name' => $product['name'],
        'price' => (float)$product['price'],
        'image' => $product['image'],
        'quantity' => $quantity
    ];
}

header("Location: cart.php");
exit();
?>