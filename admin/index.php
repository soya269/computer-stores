<?php
include __DIR__ . '/../customer/config.php';

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit;