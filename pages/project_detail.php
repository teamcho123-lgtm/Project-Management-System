
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'auth/session.php';
include './config/database.php';
include './includes/main_project_detail.php';

$id = '';
if (isset($_GET['id'])) {
    $id = mysqli_escape_string($conn, $_GET['id']);
}

$userId = '';
foreach ($_SESSION['users'] as $key => $value) {
    $userName = $value['user'];
    $userId = $value['userid'];
    $userRole = $value['role'];
}
// echo $userRole;
$isOwner = ($userRole == "owner");
$isModerator = ($userRole == "moderator");
$isContributor = ($userRole == "contributor");
$isObserver = ($userRole == "observer");

$sqlProjectMembers = "SELECT pm.id AS pm_id,
                            pm.project_id AS projectid,
                            pm.user_id,

                            u.full_name AS user_name,
                            u.role AS role,
                            u.username AS name,
                            u.email,

                            p.name AS project_name,
                            p.owner_id AS pownerid 
                        FROM project_members as pm
                        JOIN projects as p on p.id = pm.project_id
                        JOIN users as u on u.id = pm.user_id
                        WHERE pm.project_id = {$id}
";
$resultProjectMembers = mysqli_query($conn, $sqlProjectMembers);
$members = [];
while ($rowPM = mysqli_fetch_assoc($resultProjectMembers)) {
    $members[] = $rowPM;
}

$sqlTarks = "SELECT pt.id AS task_id,
                    pt.project_id AS projecttaskid,
                    pt.title AS task_title,
                    pt.description AS tark_description,
                    pt.status as tarkstatus,
                    pt.done_by AS done_by,
                    pt.doing_by AS doing_by,
                    pt.assign_to,
                    pt.created_at AS tark_created,

                    u.full_name AS assigned_user,

                    p.name AS project_name,
                    p.id AS projectid
            FROM project_tasks AS pt
            JOIN users AS u ON pt.assign_to = u.id
            JOIN projects AS p ON pt.project_id = p.id
            WHERE p.id = {$id}
            ";
$resultTarks = mysqli_query($conn, $sqlTarks);
$tasks = [];
while ($row = mysqli_fetch_assoc($resultTarks)) {
    $tasks[] = $row;
}

$sqlProject = "SELECT * FROM projects WHERE id = {$id}";
$resultProject = mysqli_query($conn, $sqlProject);
$projects = [];
while ($rowProject = mysqli_fetch_assoc($resultProject)) {
    $projects[] = $rowProject;
}

function renderTaskHeader($title, $id, $isOwner, $isModerator, $buttonText = "")
{
    $but = '';
    if ($title == 'Việc cần làm') {
        if ($isOwner || $isModerator) {
            $but = "<a href='includes/add_task.php?id={$id}' class='btn edit-btn'><i class='fa-solid fa-pen'></i> {$buttonText}</a>";
        }
    }
    return "
    <main class='main-content'>
        <div class='back'><a href='index.php'>🔙 Quay lại</a></div>
        <div class='project-header'>
            <div class='project-info'>
                <h2 class='project-title'>{$title}</h2>
            </div>

            <div class='project-actions'>
                {$but}
            </div>
        </div>
    ";
}
function renderTask($task, $id, $isOwner, $isModerator, $isContributor, $isObserver)
{
    if ($isOwner || $isModerator) {
        $showView = "<div><a href='index.php?page=project_task&id={$id}&task_id={$task['task_id']}'>Chi tiết</a";
        $showOption = " <a href='includes/edit_task.php?id={$id}&task_id={$task['task_id']}' style='background-color: #eef3a8ff;'>Sửa</a>
                        <a href='includes/edit_task.php?id={$id}&task_id={$task['task_id']}'
                        onclick=\"return confirm('Xóa thật không?');\"
                        style='background-color: #fa4f1bff;'>Xóa</a>";
    } else if ($isContributor || $isObserver) {
        $showView = "<div><a href='index.php?page=project_task&id={$id}&task_id={$task['task_id']}'>Chi tiết</a";
        $showOption = "";
    }

    return "
        <div class='list'>
            <h4>{$task['task_title']}</h3>

            <div class='content-list'>
                <p>{$task['tark_description']}</p>
            </div>

            <hr>

            <div class='list-status'>
                <p>📅 {$task['tark_created']}</p>
                <p>👤 {$task['assigned_user']}</p>
                <p>🧑‍💻 {$task['doing_by']}{$task['done_by']}</p>
            </div>

            <div class='action'>
                {$showView}
                <div>{$showOption}</div>
            </div>
        </div>";
}
function members($member)
{
    return "<div class='member-tag owner'>
            {$member['name']} - {$member['role']}
            </div>";
}
function showoptitle($title, $deadline, $postId)
{
    return "<div class='modal-edit' id='editModal'>
                <div class='modal-content'>
                    <h3 class='modal-title'>Chỉnh sửa tiêu đề dự án</h3>
                    <form method='POST'>
                    <input name='newtitle' type='text' id='editTitle' class='modal-input' value='{$title}'>
                    <br>
                    <input type='date' name='project_deadline' class='modal-input' value='{$deadline}' >
                    <div class='modal-actions'>
                        <a class='modal-btn modal-cancel' id='cancelBtn'>Hủy</a>
                        <button class='modal-btn modal-save' name='btnsave'>Lưu</button>
                    </div>
                    </form>
                </div>
            </div>";
}
function title($project, $id, $isOwner, $isModerator, $isContributor, $isObserver)
{
    if ($isOwner) {
        $showOption = " <button class='btn edit-btn' id='editbtn'><i class='fa-solid fa-pen'></i> Điều chỉnh</button>
                    <a class='btn delete-btn' onclick=\"return confirm('Xóa thật không?');\" href='includes/delete_project.php?id={$id}'><i class='fa-solid fa-trash'></i> Hủy dự án</a>";
    } else if ($isContributor || $isObserver || $isModerator) {
        $showOption = "";
    }

    return "<div class='project-header'>
                <div class='project-info'>
                    <h2 class='project-title'>{$project['name']}</h2>
                    <div class='project-meta'>
                        <span class='deadline'>📅 Deadline: {$project['end_date']}</span>
                    </div>
                </div>
                <div class='project-actions'>{$showOption}</div>
            </div>";
}

//phần title 
foreach ($projects as $project) {
    echo title($project, $id, $isOwner, $isModerator, $isContributor, $isObserver);
    echo showoptitle($project['name'], $project['end_date'], $id);
}


//phần thành viên
echo "  <div class='project-header'>
        <div class='member-list'>
        <div class='member-title'>THÀNH VIÊN DỰ ÁN:</div>";
if ($resultProjectMembers && mysqli_num_rows($resultProjectMembers) > 0) {
    foreach ($members as $member) {
        if ($member['projectid'] === $id) {
            echo members($member);
        }
    }
}
//Nut dieu chinh
if ($isOwner) {
    echo " </div><div class='project-actions'>
        <a class='btn edit-btn' href='includes/project_user_setting.php?id={$id}'>
        <i class='fa-solid fa-pen'></i> Điều chỉnh thành viên</a>
        </div></div></main>";
} else if ($isContributor || $isObserver || $isModerator) {
    echo " </div><div class='project-actions'>
        </div></div></main>";
}


//Phan task
echo renderTaskHeader("Việc cần làm", $id, $isOwner, $isModerator, "+ Thêm");
echo "<div class='blog-list'>";
if ($resultTarks && mysqli_num_rows($resultTarks) > 0) {
    foreach ($tasks as $task) {
        if ($task['tarkstatus'] == 'todo' && $task['projecttaskid'] == $task['projectid']) {
            echo renderTask($task, $id, $isOwner, $isModerator, $isContributor, $isObserver);
        }
    }
}
echo "</div></main>";

echo renderTaskHeader("Đang thực hiện",  $isOwner, $isModerator, $id);
echo "<div class='blog-list'>";
foreach ($tasks as $task) {
    if ($task['tarkstatus'] == 'doing' && $task['projecttaskid'] == $task['projectid']) {
        echo renderTask($task, $id, $isOwner, $isModerator, $isContributor, $isObserver);
    }
}
echo "</div></main>";

echo renderTaskHeader("Đã hoàn thành", $isOwner, $isModerator, $id);
echo "<div class='blog-list'>";
foreach ($tasks as $task) {
    if ($task['tarkstatus'] == 'done' && $task['projecttaskid'] == $task['projectid']) {
        echo renderTask($task, $id, $isOwner, $isModerator, $isContributor, $isObserver);
    }
}

//SUA TEN DU AN
if (isset($_POST['btnsave'])) {
    $newtitle = trim($_POST['newtitle'] ?? '');
    $newDl = $_POST['project_deadline'];

    $updateSql = "UPDATE projects 
                    SET `name` = '{$newtitle}', `end_date` = '{$newDl}' WHERE id = {$id}";

    if (empty($newtitle)) {
        echo "<script>alert('Không được bỏ trống!');</script>";
    } else {
        if (mysqli_query($conn, $updateSql)) {
            echo "<script>alert('Cập nhật dự án thành công!');</script>";
            echo "<script>setTimeout(() => window.location='index.php?page=project_detail&id={$id}', 1);</script>";
        } else {
            echo "<script>alert('Cập nhật thất bại!');</script>";
        }
    }
}
