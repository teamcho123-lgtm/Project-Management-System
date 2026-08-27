<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['users']) || empty($_SESSION['users'])) {
    header("Location: ./auth/login_register.php");
    exit();
}
