<?php
include '../auth/session.php';
include '../config/database.php';

if (isset($_GET['id'])) {
    $postId = mysqli_escape_string($conn, $_GET['id']);
}

$sqlDeleteProject = "DELETE FROM `projects` WHERE id = {$postId}";
$resultDeleteProject = mysqli_query($conn, $sqlDeleteProject);

if ($resultDeleteProject) {
    echo "<script>alert('Xóa Project thành công!');</script>";
    header("Location: ../index.php?page=my_project");
    exit();
}
echo $postId;
