<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
    <link rel="stylesheet" href="assets/index.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css_style/add_project.css">
    <script src="assets/js/dropdown.js" defer></script>
    <link rel="stylesheet" href="assets/css_style/header.css">
    <style>

    </style>
</head>

<body>

    <nav class="top-navbar">
        <div class="nav-left">
            <div class="logo">
                <i class="fa-solid fa-layer-group"></i> Project Management System
            </div>
        </div>

        <div class="nav-right">
            <div class="nav-title"><a href="index.php">Trang Chủ</a></div>
            <div class="nav-title""><a href=" index.php?page=profile_detail">Thông tin cá nhân</a></div>
            <div class=" nav-title""><a href=" auth/logout.php">Đăng xuất</a></div>
            <div class="user-menu" id="userAvatar">
                <img src="assets/imageSource/name.png" width="45px" id="userAvatar">
                <div class="dropdown" id="userDropdown">
                    <a href="index.php">Trang Chủ</a>
                    <a href="index.php?page=profile_detail">Thông tin cá nhân</a>
                    <a href="auth/logout.php">Đăng xuất</a>
                </div>
            </div>
        </div>
    </nav>
    <main class="main-content">