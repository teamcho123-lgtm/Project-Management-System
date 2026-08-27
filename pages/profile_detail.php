<?php
include_once("auth/session.php");
include_once("config/database.php");
$section = $_GET['section'] ?? 'info';

foreach ($_SESSION['users'] as $key => $value) {
    $userName = $value['user'];
    $userId = $value['userid'];
    $userRole = $value['role'];
}
$sql = "SELECT * FROM users WHERE id = {$userId}";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<h1 class='page-title'>Thông tin hồ sơ</h1>

            <div class='blogContainer'>
                <div class='blog-image'>
                    <img class='thumbnail' src='assets/imageSource/default_avatar.jpg'></img>
                </div>
                <div class='blog-content' id='title'>
                    <div class='blog-content-text'>Họ và tên : {$row['full_name']}</div>
                    <div class='blog-content-text'>Tên đăng nhập : {$row['username']}</div>
                    <div class='blog-content-text'>Email : {$row['email']}</div>
                    <div class='blog-content-text'>Cấp độ quyền : {$row['role']}</div>
                </div>
            </div>
            <hr>
        <h1 class='page-title'>Thay đổi thông tin</h1>

        <form method='post' enctype='multipart/form-data' class='profile-form'>

            <label>Mật khẩu cũ</label>
            <input type='password' name='old_pass' placeholder='Nhập mật khẩu cũ'>

            <label>Mật khẩu mới</label>
            <input type='password' name='new_pass' placeholder='Nhập mật khẩu mới'>

            <label>Nhập lại mật khẩu mới</label>
            <input type='password' name='re_pass' placeholder='Nhập lại mật khẩu mới'>

            <button type='submit' name='btnSavepass' class='btn-submit'>Lưu thay đổi</button>
        </form>
            ";
}

if (isset($_POST['btnSavepass'])) {

    // 1. Lấy dữ liệu
    $old_pass = $_POST['old_pass'] ?? '';
    $new_pass = $_POST['new_pass'] ?? '';
    $re_pass  = $_POST['re_pass'] ?? '';

    // 2. Kiểm tra rỗng
    if ($old_pass === '' || $new_pass === '' || $re_pass === '') {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin');</script>";
        return;
    }

    // 3. Kiểm tra mật khẩu mới khớp
    if ($new_pass !== $re_pass) {
        echo "<script>alert('Mật khẩu mới không khớp');</script>";
        return;
    }

    // 4. Mã hóa
    $old_md5 = md5($old_pass);
    $new_md5 = md5($new_pass);

    // 5. Kiểm tra mật khẩu cũ
    $sql = "SELECT id FROM users 
            WHERE id = $userId 
            AND password = '$old_md5'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) !== 1) {
        echo "<script>alert('Mật khẩu cũ không đúng');</script>";
        return;
    }

    // 6. Cập nhật mật khẩu mới
    mysqli_query(
        $conn,
        "UPDATE users SET password = '$new_md5' WHERE id = $userId"
    );

    // 7. Thông báo + reload
    echo "<script>
        alert('Đổi mật khẩu thành công');
        window.location = 'index.php?page=profile_detail';
    </script>";
}
