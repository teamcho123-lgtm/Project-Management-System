<?php
include 'auth/session.php';
include 'includes/header.php';
// print_r($_SESSION['users']);

foreach ($_SESSION['users'] as $key => $value) {
    $userName = $value['user'];
    $userId = $value['userid'];
    $userRole = $value['role'];
}

// Xác định trang cần load
$page = $_GET['page'] ?? 'home';  // mặc định trang chủ

switch ($page) {
    case 'my_project':
        include 'pages/my_project.php';
        break;

    case 'project_detail':
        include 'pages/project_detail.php';
        break;

    case 'project_task':
        include 'pages/project_task.php';
        break;

    case 'project_add':
        include 'pages/project_add.php';
        break;

    case 'happening_project':
        include 'pages/happening_project.php';
        break;

    case 'involved_project':
        include 'pages/involved_project.php';
        break;

    case 'adminsetting':
        include 'pages/adminsetting.php';
        break;

    case 'profile_detail':
        include 'pages/profile_detail.php';
        break;

    default:
        include 'pages/main.php';   // giao diện home mặc định
        break;
}


include 'includes/footer.php';
include 'includes/main_history.php';
