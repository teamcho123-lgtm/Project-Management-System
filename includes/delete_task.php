<?php
include '../auth/session.php';
include '../config/database.php';

if (isset($_GET['task_id'])) {
    $taskId = mysqli_escape_string($conn, $_GET['task_id']);
}
if (isset($_GET['id'])) {
    $postId = mysqli_escape_string($conn, $_GET['id']);
}

$sqlDeleteTask = "DELETE FROM `project_tasks` WHERE id = {$taskId}";
$resultDeleteTask = mysqli_query($conn, $sqlDeleteTask);

if ($resultDeleteTask) {
    echo "<script>alert('Xóa Task thành công!');</script>";
    header("Location: ../index.php?page=project_detail&id={$postId}");
    exit();
}
echo $taskId;
