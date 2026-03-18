<?php
include __DIR__ . '/../customer/config.php';

unset($_SESSION['admin']);
unset($_SESSION['admin_id']);

header("Location: login.php");
exit;
?>