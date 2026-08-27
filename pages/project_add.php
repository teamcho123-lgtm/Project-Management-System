<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth/session.php';
include './config/database.php';
// include '../includes/main_add_project.php';

$userId = '';
// print_r($_SESSION['users']);
foreach ($_SESSION['users'] as $key => $value) {
    $userName = $value['user'];
    $userId = $value['userid'];
    $userRole = $value['role'];
}

$mess = "";
$errors = "";
$newTitle = '';
$newDescription = '';
// $newCD = '';
// $newED = '';
$newUser1 = '';
$newUser2 = '';
$newUser3 = '';

function addproject($mess)
{
    return " <div class='form-container'>
                <div class='back'><a href='index.php?page=my_project'>🔙 Quay lại</a></div>
                <h2>💡 Tạo Dự Án Mới</h2>
            
            <form method='POST'>

                <div class='form-group'>
                    <label for='p-name'>Tên dự án</label>
                    <input type='text' id='p-name' name='title' placeholder='Nhập tên dự án của bạn... ' required>
                </div>

                <div class='form-group'>
                    <label for='p-desc'>Mô tả dự án</label>
                    <textarea id='p-desc' rows='4' name='description' placeholder='Mô tả mục tiêu, yêu cầu...' required></textarea>
                </div>

                <div class='form-group row-date'>
                    <div class='col-half'>
                        <label>Ngày bắt đầu</label>
                        <input type='date' name='start_date'>
                    </div>
                    <div class='col-half'>
                        <label>Ngày kết thúc</label>
                        <input type='date' name='end_date'>
                    </div>
                </div>

                <div class='form-group'>
                    <label>Thành viên tham gia (3 người)</label>
                    <div class='members-section' >

                <div class='member-input'>
                    <input type='text' placeholder='Thành viên 1(Bạn)' name='name1' required>
                </div>

                <div class='member-input'>
                    <input type='text' placeholder='Thành viên 2' name='name2' required>
                </div>

                <div class='member-input'>
                    <input type='text' placeholder='Thành viên 3' name='name3' required>
                </div>
            </div>
        </div>

        <button type='submit' name='createproject' class='btn-submit'>Hoàn Tất & Tạo Mới</button>
        <div class='mess'>{$mess}</div>

    </form></div>";
}
function testusers($conn, $newUser1, $newUser2, $newUser3, &$errors)
{
    $listMembers = [$newUser1, $newUser2, $newUser3];
    $validMembers = [];

    foreach ($listMembers as $mem) {
        if ($mem == "") continue;

        $sqlCheckUser = "SELECT id FROM users WHERE username = '{$mem}' LIMIT 1";
        $resultCheck = mysqli_query($conn, $sqlCheckUser);

        if (mysqli_num_rows($resultCheck) > 0) {
            $rowUser = mysqli_fetch_assoc($resultCheck);
            $validMembers[] = $rowUser['id']; // Lưu user_id hợp lệ
        } else {
            $errors .=  "<p style='color:red';>" . "Thành viên <b>{$mem}</b> không tồn tại trong hệ thống!<br>";
        }
    }

    // Nếu có lỗi → trả về false
    if ($errors != "") return false;

    return $validMembers; // Trả về danh sách user_id hợp lệ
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

if (isset($_POST['createproject'])) {
    $newTitle = trim($_POST['title'] ?? '');
    $newDescription = trim($_POST['description'] ?? '');
    $newCD = $_POST['start_date'];
    $newED = $_POST['end_date'];
    $newUser1 = trim($_POST['name1'] ?? '');
    $newUser2 = trim($_POST['name2'] ?? '');
    $newUser3 = trim($_POST['name3'] ?? '');



    $validMembers = testusers($conn, $newUser1, $newUser2, $newUser3, $errors);

    if ($newTitle == "" || $newDescription == "") {
        $mess = "<p style='color:red';>" .   "Vui lòng nhập đầy đủ thông tin!";
    } else if ($validMembers  === false) {
        $mess = "<p style='color:red';>" .   $errors;
    } else if ($newUser1 !== $userName) {
        $mess = "<p style='color:red';>" .   "Thành viên 1 phải là người tạo nên dự án này";
    } else {
        if ($userRole === "owner") {
            $sqlInsert = "
            INSERT INTO projects (name, description, start_date, end_date, owner_id, status)
            VALUES ('{$newTitle}', '{$newDescription}', '{$newCD}', '{$newED}', '{$userId}', 'Đang chạy')
        ";
        } else {
            $sqlInsert = "
            INSERT INTO projects (name, description, start_date, end_date, owner_id, status)
            VALUES ('{$newTitle}', '{$newDescription}', '{$newCD}', '{$newED}', '{$userId}', 'Chờ duyệt' )
        ";
        }

        $result = mysqli_query($conn, $sqlInsert);

        if ($result) {

            $projectId = mysqli_insert_id($conn);

            foreach ($validMembers as $uid) {
                $sqlAddMember = "
                INSERT INTO project_members (project_id, user_id)
                VALUES ('{$projectId}', '{$uid}')
            ";
                mysqli_query($conn, $sqlAddMember);
            }

            $mess = "🎉 Tạo dự án và thêm thành viên thành công!";
        } else {
            $mess = "<p style='color:red';>" .  "Lỗi khi tạo dự án!";
        }
    }
}
echo addproject($mess);
$sqlShowUsers = "SELECT * FROM `users` ";
$resultShowUsers = mysqli_query($conn, $sqlShowUsers);
while ($row = mysqli_fetch_assoc($resultShowUsers)) {
    echo renderlistuser($row);
}
