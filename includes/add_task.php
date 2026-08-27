<?php
include '../auth/session.php';
include '../config/database.php';


if (isset($_GET['id'])) {
    $postId = mysqli_escape_string($conn, $_GET['id']);
}

$userId = '';
foreach ($_SESSION['users'] as $key => $value) {
    $userId = $value['userid'];
}

$link = "project_detail&id=" . $postId;

$task['title'] = '';
$task['description'] = '';

$title = '';
$description = '';
$content = '';
$mess = '';

if (isset($_POST['btnsave'])) {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $content = $_POST['content'] ?? '';
    $status = $_POST['status'];

    $sqlInsertTask = "  INSERT INTO `project_tasks`(`project_id`, `title`, 
                                `description`,`assign_to`, `status`) 
                        VALUES ('{$postId}','{$title}','{$description}','{$userId}','{$status}')";
    $resultInsertTask = mysqli_query($conn, $sqlInsertTask);
    if ($resultInsertTask) {
        $mess = 'Đã gửi thành công !';
    }
}
include 'task_form.php';
