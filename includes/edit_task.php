<?php
include '../auth/session.php';
include '../config/database.php';

if (isset($_GET['id'])) {
    $postId = mysqli_escape_string($conn, $_GET['id']);
}
if (isset($_GET['task_id'])) {
    $taskId = mysqli_escape_string($conn, $_GET['task_id']);
}

$mess = '';
$link = "project_task&id=" . $postId . "&task_id=" . $taskId;

$userId = '';
foreach ($_SESSION['users'] as $key => $value) {
    $userId = $value['userid'];
}

$sql = "SELECT * FROM project_tasks WHERE id = {$taskId}";
$result = mysqli_query($conn, $sql);
$task = mysqli_fetch_assoc($result);

$title = $task['title'];
$description = $task['description'];
$status = $task['status'];

if (isset($_POST['btnsave'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $status = $_POST['status'] ?? '';

    $sqlEditTask = "  UPDATE `project_tasks` 
                        SET `title`='{$title}',`description`='{$description}' ,`status`='{$status}'
                        WHERE id = {$taskId}";
    $resultEditTask  = mysqli_query($conn, $sqlEditTask);
    if ($resultEditTask) {
        $mess = 'Đã sửa thành công !';
    }
}
include 'task_form.php';
