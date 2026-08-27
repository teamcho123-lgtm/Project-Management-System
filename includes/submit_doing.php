<?php
include '../auth/session.php';
include '../config/database.php';

if (isset($_GET['id'])) {
    $postId = mysqli_escape_string($conn, $_GET['id']);
}
if (isset($_GET['task_id'])) {
    $taskId = mysqli_escape_string($conn, $_GET['task_id']);
}

foreach ($_SESSION['users'] as $key => $value) {
    $userId = $value['userid'];
    $user = $value['user'];
}

echo $taskId;

$sqlDoing = "UPDATE `project_tasks` 
            SET `status`='doing' , `doing_by`= '{$user}'
            WHERE id = {$taskId}";
$resultDoing = mysqli_query($conn, $sqlDoing);
if ($resultDoing) {
    echo "<script>alert('Bạn đã xác nhận nhiệm vụ của mình! Chúc bạn thành công!');</script>";
}
header("Location: ../index.php?page=project_task&id={$postId}&task_id={$taskId}");
exit();
// echo "<script>setTimeout(() => window.location='../index.php?page=project_task&id={$postId}&task_id={$taskId}', 1);</script>";
