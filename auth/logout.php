<?php
include '../config/database.php';
session_start();
foreach ($_SESSION['users'] as $key => $value) {
    $userName = $value['user'];
    $userId = $value['userid'];
    $userRole = $value['role'];
}

$sql = "INSERT INTO `lich_su`(`username`, `hanh_dong`) 
        VALUES ('{$userName}','Đăng xuất')";
$result = mysqli_query($conn, $sql);
if ($result) {
    session_destroy();
    session_unset();
    header('Location: login_register.php');
    exit();
}
