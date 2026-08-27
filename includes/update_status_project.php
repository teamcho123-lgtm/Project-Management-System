<?php
//UPDATE SL THANH VIEN
$sqlAllProjects = "SELECT id FROM projects";
$resultAllProjects = mysqli_query($conn, $sqlAllProjects);
$projectIds = []; //Them tung id vao mang

while ($rowAllProject = mysqli_fetch_assoc($resultAllProjects)) {
    $projectId = $rowAllProject['id'];

    $projectIds[] = $rowAllProject['id'];

    $sqlProjectUser = "SELECT COUNT(*) AS member_count 
                       FROM project_members 
                       WHERE project_id = {$projectId}";
    $resultProjectUser = mysqli_query($conn, $sqlProjectUser);
    $rowUser = mysqli_fetch_assoc($resultProjectUser);
    $dem = $rowUser['member_count'];

    $sqlUpdateProject = "UPDATE projects 
                        SET progress = '{$dem}' 
                        WHERE id = {$projectId}";
    mysqli_query($conn, $sqlUpdateProject);
}

//UPDATE TRANG THAI DU AN
$now = new DateTime();

// print_r($projectIds);
foreach ($projectIds as $pid) {
    $sqlTimeEnd = "SELECT end_date FROM `projects` WHERE id = {$pid}";

    $resultTimeEnd = mysqli_query($conn, $sqlTimeEnd);
    $rowTimeEnd = mysqli_fetch_assoc($resultTimeEnd);
    $end = new DateTime($rowTimeEnd['end_date']);

    $sqlProjectTask = "SELECT COUNT(*) AS task_done 
                       FROM project_tasks 
                       WHERE project_id = {$pid} AND status = 'done'";

    $resultProjectTask = mysqli_query($conn, $sqlProjectTask);
    $rowProjectTask = mysqli_fetch_assoc($resultProjectTask);
    $taskDone = $rowProjectTask['task_done'];

    $sqlAllProjectTask = "SELECT COUNT(*) AS task
                            FROM project_tasks 
                            WHERE project_id = {$pid}";

    $resultAllProjectTask = mysqli_query($conn, $sqlAllProjectTask);
    $rowAllProjectTask = mysqli_fetch_assoc($resultAllProjectTask);
    $taskTotal = $rowAllProjectTask['task'];

    if ($taskTotal > 0 && $taskDone == $taskTotal) {
        $statusText = "Hoàn thành";
    } else if ($now > $end) {
        $statusText = "Hết hạn";
    } else {
        $statusText = "Đang chạy";
    }

    $sqlUpdate = "UPDATE projects SET status = '{$statusText}' WHERE id = {$pid}";
    $resultUpdate =  mysqli_query($conn, $sqlUpdate);
    $reload = true;
}
