<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../auth/session.php';
include '../config/database.php';
// include '../auth/session.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css_style/project_user_setting.css">
    <title>Document</title>
</head>

<body>
    <?php
    $mess = '';
    $messdelete = '';
    if (isset($_GET['id'])) {
        $postId = mysqli_escape_string($conn, $_GET['id']);
    }

    function showSetting($title, $a, $mess)
    {
        return "<main class='main-content'>
        <div class='user-manager-wrapper'>

            <div class='card-panel'>
                <h3 class='panel-title'>{$title}</h3>

                <form method='POST' action='' class='user-form'>
                    <div class='form-group'>
                        <label>Tên đăng nhập</label>
                        <input type='text' name='username' id='name' placeholder='Nhập tên đăng nhập...' required>
                    </div>

                   <button type='submit' name='btn{$a}' class='btn-create'>
                        Xác nhận
                    </button>

                    <div class='msg-success'>
                        <i class='bi bi-check-circle-fill'></i> {$mess}
                    </div>
                </form>
            </div>
        </div>
    </main>";
    }
    function showUsers($title, $user, $postId)
    {
        return "<main class='main-content'><div class='user-manager-wrapper'><div class='card-panel'>
                <h3 class='panel-title'>{$title}</h3>
                <div>{$user}</div>
                <a href='../index.php?page=project_detail&id={$postId}' class='btn-create'>Quay lại</a>
            </div></div></main>
            ";
    }
    //SHOW
    $sqlProjectUser = " SELECT *, u.full_name AS name , u.username AS username FROM `project_members` AS pm
                    JOIN users AS u ON u.id = pm.user_id
                    WHERE pm.project_id = {$postId}";
    $resultProjectUser = mysqli_query($conn, $sqlProjectUser);
    $users = [];
    while ($rowUser = mysqli_fetch_assoc($resultProjectUser)) {
        $users[] = $rowUser;
    }
    $nameList = "";
    $userList = [];
    foreach ($users as $user) {
        $nameList .= "<div class='list-users'>• {$user['name']} - {$user['role']}</div>";
        $userList[] = $user['username'];
    }
    echo showUsers("Danh sách thành viên tham gia dự án", $nameList, $postId);

    //THEM
    $username = '';
    if (isset($_POST['btnadd'])) {
        $username = trim($_POST['username'] ?? '');

        $sqlUser = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($conn, $sqlUser);

        if (mysqli_num_rows($result) == 0) {
            $mess = "Username không tồn tại!";
        } else if (in_array($username, $userList)) {
            $mess = "Username tồn tại trong dự án!";
        } else {
            $user = mysqli_fetch_assoc($result); // Lấy thông tin user
            $userId = $user['id'];
            $userRole = $user['role'];

            $sqladd = " INSERT INTO `project_members`(`project_id`, `user_id`, `role`)
                        VALUES ('{$postId}','{$userId}','{$userRole}')";
            $resultAdd = mysqli_query($conn, $sqladd);

            if ($resultAdd) {
                $mess = "Thêm thành công!";
                $userList[] = $username;
                echo "<script>setTimeout(() => window.location='project_user_setting.php?id={$postId}', 1000);</script>";
            } else {
                $mess = "Lỗi khi thêm: " . mysqli_error($conn);
            }
        }
    }
    echo showSetting("Thêm người dùng vào dự án", "add", $mess);

    //XOA
    if (isset($_POST['btndelete'])) {
        $username = trim($_POST['username'] ?? '');

        $sqlUser = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($conn, $sqlUser);

        if (mysqli_num_rows($result) == 0) {
            $messdelete  = "Username không tồn tại!";
        } else if (!in_array($username, $userList)) {
            $messdelete  = "Username tồn tại trong dự án!";
        } else {
            $user = mysqli_fetch_assoc($result); // Lấy thông tin user
            $userId = $user['id'];
            $userRole = $user['role'];

            $sqlDelete =    "DELETE FROM `project_members` 
                            WHERE `project_id` = '{$postId}' AND `user_id` = '{$userId}'";
            $resultDelete = mysqli_query($conn, $sqlDelete);

            if ($resultDelete) {
                $messdelete  = "Xóa thành công!";

                echo "<script>setTimeout(() => window.location='project_user_setting.php?id={$postId}', 1000);</script>";
            } else {
                $messdelete  = "Lỗi khi xóa: " . mysqli_error($conn);
            }
        }
    }
    echo showSetting("Xóa người dùng vào dự án", "delete", $messdelete);
    ?>

</body>

</html>