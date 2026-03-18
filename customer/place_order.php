<?php
include 'auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit();
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$customer_name = trim($_POST['customer_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($customer_name === '' || $email === '' || $phone === '' || $address === '') {
    $_SESSION['checkout_error'] = 'Please fill in all fields.';
    header('Location: checkout.php');
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['checkout_error'] = 'Please enter a valid email address.';
    header('Location: checkout.php');
    exit();
}

$check_user = $conn->prepare("SELECT id FROM users WHERE id = ? LIMIT 1");
$check_user->bind_param("i", $user_id);
$check_user->execute();
$user_result = $check_user->get_result();

if ($user_result->num_rows !== 1) {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['login_error'] = 'Your account session is invalid. Please login again.';
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header('Location: login.php');
    exit();
}
$check_user->close();

$total_amount = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_amount += ((float)$item['price']) * ((int)$item['quantity']);
}

$conn->begin_transaction();

try {
    $order_stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, email, phone, address, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
    $order_stmt->bind_param("issssd", $user_id, $customer_name, $email, $phone, $address, $total_amount);

    if (!$order_stmt->execute()) {
        throw new Exception($order_stmt->error);
    }

    $order_id = $conn->insert_id;
    $order_stmt->close();

    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
    $stock_stmt = $conn->prepare("SELECT name, stock FROM products WHERE id = ? LIMIT 1");
    $update_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

    foreach ($_SESSION['cart'] as $item) {
        $product_id = (int) $item['id'];
        $product_name = $item['name'];
        $price = (float) $item['price'];
        $quantity = (int) $item['quantity'];
        $subtotal = $price * $quantity;

        $stock_stmt->bind_param("i", $product_id);
        $stock_stmt->execute();
        $stock_result = $stock_stmt->get_result();

        if ($stock_result->num_rows !== 1) {
            throw new Exception("Product not found: " . $product_name);
        }

        $product = $stock_result->fetch_assoc();

        if ((int)$product['stock'] < $quantity) {
            throw new Exception("Not enough stock for product: " . $product['name']);
        }

        $item_stmt->bind_param("iisdid", $order_id, $product_id, $product_name, $price, $quantity, $subtotal);
        if (!$item_stmt->execute()) {
            throw new Exception($item_stmt->error);
        }

        $update_stmt->bind_param("iii", $quantity, $product_id, $quantity);
        if (!$update_stmt->execute() || $update_stmt->affected_rows === 0) {
            throw new Exception("Failed to update stock for: " . $product_name);
        }
    }

    $item_stmt->close();
    $stock_stmt->close();
    $update_stmt->close();

    $conn->commit();
    $_SESSION['cart'] = [];
    unset($_SESSION['checkout_error']);
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['checkout_error'] = "Order failed: " . $e->getMessage();
    header('Location: checkout.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="auth-box">
        <h2>Order Placed Successfully</h2>
        <p>Your order has been saved successfully.</p>
        <a class="btn" href="index.php">Back to Website</a>
    </div>
</div>
</body>
</html>