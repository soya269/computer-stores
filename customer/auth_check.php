<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header('Location: login.php');
    exit();
}

$user_id = (int) $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, full_name, email FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_unset();
    session_destroy();

    session_start();
    $_SESSION['redirect_after_login'] = 'checkout.php';
    $_SESSION['login_error'] = 'Your account session is invalid. Please login again.';
    header('Location: login.php');
    exit();
}

$user = $result->fetch_assoc();
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['user_name'] = $user['full_name'];
$_SESSION['user_email'] = $user['email'];

$stmt->close();
?>