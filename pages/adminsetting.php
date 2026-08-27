<?php
include 'auth/session.php';
include './config/database.php';
// include './includes/main_task.php';

foreach ($_SESSION['users'] as $key => $value) {
    $userName = $value['user'];
    $userId = $value['userid'];
    $userRole = $value['role'];
}
function renderTask($task)
{
    $showstatus = "<p>⚙️ <strong>Status:</strong> {$task['task_status']}</p>";
    $showView = "
        <a href='index.php?page=project_task&id={$task['project_id']}&task_id={$task['task_id']}'>
            Chi tiết
        </a>";

    $showOption = "<a href='index.php?page=adminsetting&duyet={$task['task_id']}' style='background-color: #b0f7b0;'>
                    Duyệt
                    </a>

                <a href='index.php?page=adminsetting&tuchoi={$task['task_id']}'style='background-color: #ffb2b2;'>
                    Từ chối
                </a>
                ";

    return "<div class='list'>
                <h4>{$task['task_title']}</h4>
                <!-- Task description -->
                <div class='content-list'>
                    <p>{$task['task_description']}</p>
                </div>

                <hr>

                <div class='list-status'>
                    <p>📌 <strong>Project:</strong> {$task['project_name']}</p>
                    <p>📅 {$task['created_at']}</p>
                    <p>👤 {$task['assigned_user']}</p>
                    <p>🧑‍💻 {$task['doing_by']} {$task['done_by']}</p>
                    {$showstatus}
                </div>

                <!-- ACTION -->
                <div class='action'>
                    {$showView}
                    <div class='action-right'>{$showOption}</div>
                </div>
            </div>
        ";
}
function renderform($users)
{
    $options = '';
    $optionsRole = '';

    foreach ($users as $user) {
        $id = (int)$user['id'];
        $username = htmlspecialchars($user['username']);

        $options .= "<option value='{$id}'>{$username}</option>";
    }

    return "<div class='back'>
                <a href='index.php'>🔙 Quay lại</a>
            </div>
            <div class='two-columns'>
                <div class='project-form'>
                <h2 class='form-header'>Cấp quyền </h2>
                <form method='post'>
                    <div class='form-group'>
                        <label>Tên đăng nhập</label>
                        <select name='user_id' required>
                            {$options}
                        </select>
                    </div>
                    <div class='form-group'>
                        <label>Vai trò</label>
                        <select name='role' required>
                            <option value='owner'>Owner</option>
                            <option value='moderator'>Moderator</option>
                            <option value='contributor'>Contributor</option>
                            <option value='observer'>Observer</option>
                        </select>
                    </div>
                    <button name='btn' type='submit' class='btn-submit'>
                        Cấp quyền Tài Khoản
                    </button>
                    <div class='mess'></div>
                </form></div>";
}
function renderlistuser($row)
{
    return "<div class='user-list'>
                <div class='user-item'>
                <strong>{$row['username']}</strong>
                <span class='role'>{$row['role']}</span>
                </div>
            </div>
        ";
}

//cấp quyền
if (isset($_POST['btn'])) {
    $userId = (int)$_POST['user_id'];
    $selectRole = $_POST['role'];

    $sqlUpdateRole = "UPDATE `users` SET `role`='{$selectRole}' WHERE id = {$userId}";
    $resultUpdateRole = mysqli_query($conn, $sqlUpdateRole);
    if ($resultUpdateRole) {
        echo "<script>alert('Đã cấp quyền thành công!');</script>";
        echo "<script>setTimeout(() => window.location='index.php?page=adminsetting', 1);</script>";
    }
}

$users = [];
$sqlUser = "SELECT * FROM users";
$resultUser = mysqli_query($conn, $sqlUser);
while ($row = mysqli_fetch_assoc($resultUser)) {
    $users[] = $row;
}

echo renderform($users);

echo "<div class='project-form'><h2 class='form-header'> Tài Khoản Đã Có</h2>";

foreach ($users as $user) {
    echo renderlistuser($user);
}

echo "</div>";
include 'includes/footer.php';
echo "<main class='main-content'><h3 style='margin-left: 20px;'>Bài viết chờ xử lý</h2>";

$sqlTarks = "SELECT 
        pt.id AS task_id,
        pt.title AS task_title,
        pt.description AS task_description,
        pt.status AS task_status,
        pt.assign_to,
        pt.created_at,
        pt.doing_by AS doing_by,
        pt.done_by AS done_by,

        p.id AS project_id,
        p.name AS project_name,

        u.full_name AS assigned_user
        FROM project_tasks pt
        JOIN projects p ON pt.project_id = p.id
        LEFT JOIN users u ON pt.assign_to = u.id
        ORDER BY p.id ASC, pt.id ASC

            ";
$resultTarks = mysqli_query($conn, $sqlTarks);

if ($resultTarks && mysqli_num_rows($resultTarks) > 0) {

    while ($task = mysqli_fetch_assoc($resultTarks)) {
        if ($task['task_status'] === "rejected" || $task['task_status'] === "approved") {
            echo renderTask($task);
        }
    }
}
//Xu ly Duyet bI VIET
if (isset($_GET['duyet'])) {
    $idConfirm = (int)$_GET['duyet'];

    $sqlConfirm = "UPDATE `project_tasks` SET `status`='todo' WHERE id = {$idConfirm}";
    $resultConfirm = mysqli_query($conn, $sqlConfirm);
    if ($resultConfirm) {
        echo "<script>alert('Đã duyệt thành công!');</script>";
        echo "<script>setTimeout(() => window.location='index.php?page=adminsetting', 1);</script>";
    }
}

if (isset($_GET['tuchoi'])) {
    $idRefuse = (int)$_GET['tuchoi'];

    $sqlRefuse  = "UPDATE `project_tasks` SET `status`='rejected' WHERE id = {$idRefuse}";
    $resultRefuse  = mysqli_query($conn, $sqlRefuse);
    if ($resultRefuse) {
        echo "<script>alert('Đã từ chối thành công!');</script>";
        echo "<script>setTimeout(() => window.location='index.php?page=adminsetting', 1);</script>";
    }
}

?>
</main>