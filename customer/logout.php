<?php
include 'config.php';

unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['cart']);

session_destroy();

header("Location: login.php");
exit();
?>