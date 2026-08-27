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

$sqlDone = "UPDATE `project_tasks` 
            SET `status`='done', 
                `done_by`= '{$user}',
                `doing_by`= NULL
            WHERE id = {$taskId} AND doing_by = '{$user}'";
$resultDone = mysqli_query($conn, $sqlDone);
if ($resultDone) {
    echo "<script>alert('Chúc mừng bạn đã hoàn thành nhiệm vụ! Cám ơn vì đã đóng góp cho dự án.);</script>";
}
header("Location: ../index.php?page=project_task&id={$postId}&task_id={$taskId}");
exit();
// echo "<script>setTimeout(() => window.location='../index.php?page=project_task&id={$postId}&task_id={$taskId}', 1);</script>";
