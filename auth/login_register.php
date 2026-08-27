<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

include_once '../config/database.php';

//Hàm kiểm tra rỗng
function notEmpty(...$input)
{
    foreach ($input as $i) {
        if (trim($i) === '') {
            return false;
        }
    }
    return true;
}

$userLogin = '';
$passLogin = '';
$mess = '';

if (isset($_POST['btnLogin'])) {
    $userLogin = trim($_POST['userLogin'] ?? '');
    $passLogin = md5(trim($_POST['passLogin'] ?? ''));

    if (!notEmpty($userLogin, $passLogin)) {
        $mess = "Không được để trống!";
    } else {
        $sqlUsers = "SELECT * FROM `users`";
        $sqlUsersResult = mysqli_query($conn, $sqlUsers);

        if ($sqlUsersResult && mysqli_num_rows($sqlUsersResult) > 0) {
            while ($rowUser = mysqli_fetch_assoc($sqlUsersResult)) {
                if ($userLogin === $rowUser['username'] && $passLogin === $rowUser['password']) {

                    $_SESSION['users'][$userLogin] = [
                        'userid' => $rowUser['id'],
                        'user' => $rowUser['username'],
                        'role' => $rowUser['role'],
                    ];
                    $hanh_dong = "Đăng nhập thành công";
                    $sqlLog = "INSERT INTO lich_su (username, hanh_dong) VALUES ('$userLogin', '$hanh_dong')";
                    mysqli_query($conn, $sqlLog);
                    header('Location: ../index.php');
                    exit();
                    break;
                } else {
                    $mess = 'Sai tài khoản hoặc mật khẩu!';
                }
            }
        }
    }
}


//Xứ lý đăng nhập
$registerMess = [];
$tb = '';
$hoten = '';
$rUser = '';
$rPass = '';
$raPass = '';
$email = '';

if (isset($_POST['btnregis'])) {
    $hoten = $_POST['hoten'] ?? '';
    $rUser = trim($_POST['ruser'] ?? '');
    $rawPass = trim($_POST['rpass'] ?? '');
    $rawRePass = trim($_POST['rapass'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'];

    $rPass = md5($rawPass);
    $raPass = md5($rawRePass);

    // Kiểm tra rỗng
    if (!notEmpty($hoten, $rUser, $rawPass, $rawRePass, $email)) {
        $registerMess[] = "Không được để trống!";
    }

    //Kiểm tra họ và tên
    if (!preg_match('/^[a-zA-ZÀ-ỹ\s]+$/u', $hoten)) {
        $registerMess[] = "Họ tên không hợp lệ!";
    }

    //Xử lý khi trùng tên đăng nhập
    $sql = "SELECT * FROM users";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            if ($rUser === $row['username']) {
                $registerMess[] = "Tài khoản đã tồn tại!";
            }
        }
    }

    //Kiểm tra trùng mật khẩu nhập lại
    if ($rPass !== $raPass) {
        $registerMess[] = "Mật khẩu nhập lại phải trùng với mật khẩu nhập trước đó!";
    }

    //Kiểm tra Email 
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $registerMess[] = "Email không hợp lệ!";
    }

    if (empty($registerMess)) {
        $sqlAddUser = " INSERT INTO `users`(`full_name`, `username`, `email`, `password`, `role`) 
                        VALUES ('{$hoten}','{$rUser}','{$email}','{$rPass}','{$role}')";

        $resultSqlAddUser = mysqli_query($conn, $sqlAddUser);

        if ($resultSqlAddUser) {
            $tb = "Đăng ký thành công!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css_style/login_register.css?v=<?= date('YmdHis') ?>">

    <title>Login</title>
</head>

<body>
    <div class="container">
        <div class="card" id="card">
            <div class="card-login">
                <form method="POST" action="">
                    <h1>Login</h1>
                    <img src="../assets/imageSource/logo.png" class="logo">

                    <label>Tài khoản</label>
                    <img src="../assets/imageSource/user.png" class="user-icon">
                    <input type="text" name="userLogin" placeholder="Nhập tài khoản...">

                    <img src="../assets/imageSource/pass.png" class="pass-icon">
                    <img src="../assets/imageSource/view.png" class="pass-view">
                    <img src="../assets/imageSource/hide.png" class="pass-hide">
                    <label>Mật khẩu</label>
                    <input type="password" id="passLogin" name="passLogin" placeholder="Nhập mật khẩu...">

                    <button name="btnLogin">Đăng nhập</button>
                    <div id="tblogin">
                        <?php echo $mess; ?>
                    </div>

                    <div class="remember">
                        <input id="rememberpass" type="checkbox">
                        <p>Ghi nhớ mật khẩu</p>
                    </div>

                    <a id="loginFlip">Bạn chưa có Tài khoản? Đăng ký.</a>
                </form>
            </div>

            <div class="card-register">
                <form method="POST" action="">
                    <h1>Regiser</h1>

                    <img src="../assets/imageSource/logo.png" class="logo">
                    <img src="../assets/imageSource/user.png" class="icon-name">

                    <label>Nhập Họ và tên</label>
                    <input type="text" name="hoten" placeholder="Nhập Họ và Tên..." required>
                    <img src="../assets/imageSource/user.png" class="icon-user">

                    <label>Nhập Tài khoản</label>
                    <input type="text" name="ruser" placeholder="Nhập tài khoản..." required>
                    <img src="../assets/imageSource/pass.png" class="icon-pass">

                    <label>Nhập Mật khẩu</label>
                    <input type="text" name="rpass" placeholder="Nhập mật khẩu..." required>
                    <img src="../assets/imageSource/pass.png" class="icon-passagain">

                    <label>Nhập lại mật khẩu</label>
                    <input type="text" name="rapass" placeholder="Nhập lại mật khẩu..." required>
                    <img src="../assets/imageSource/mail.png" class="icon-email">

                    <label>Nhâp Email</label>
                    <input type="text" name="email" placeholder="Nhập Email..." required>

                    <label>Chọn Quyền</label>

                    <div class="select-box">
                        <img src="../assets/imageSource/admin.png" class="icon-select">
                        <select name="role" required class="select-auth">
                            <option value="owner">Chủ sở hữu</option>
                            <option value="moderator">Người điều hành</option>
                            <option value="contributor">Người Đóng Góp</option>
                            <option value="observer">Người Quan Sát</option>
                        </select>
                    </div>

                    <div id="regiserTb1">
                        <?php
                        foreach ($registerMess as $key => $value) {
                            echo $value . '<br>';
                        }
                        ?>
                    </div>
                    <div id="tb"><?php if (empty($registerMess)) echo $tb; ?></div>

                    <button id="btnregis" name="btnregis">Đăng ký</button>

                    <a id="registerFlip">Bạn đã có Tài khoản? Đăng nhập.</a>
                </form>

            </div>
        </div>
    </div>

    <script>
        // Xử lý xoay đổi giữa login và register
        const card = document.getElementById('card');
        const login = document.getElementById('loginFlip');
        const register = document.getElementById('registerFlip');

        // Khi load trang → đọc lại trạng thái
        if (localStorage.getItem('cardFlip') === 'true') {
            card.classList.add('flip');
        } else {
            card.classList.remove('flip');
        }

        // Nhấn qua REGISTER
        register.addEventListener('click', (e) => {
            e.preventDefault();
            card.classList.remove('flip');
            localStorage.setItem('cardFlip', 'false');
        });

        // Nhấn qua LOGIN
        login.addEventListener('click', (e) => {
            e.preventDefault();
            card.classList.add('flip');
            localStorage.setItem('cardFlip', 'true');
        });

        // bặt tắt hiện mật khẩu
        const input = document.getElementById('passLogin');
        const view = document.querySelector('.pass-view');
        const hide = document.querySelector('.pass-hide');
        const eye = [view, hide];

        eye.forEach(item => {
            item.addEventListener('click', () => {

                if (input.type === 'password') {
                    input.type = 'text';
                    view.style.display = 'block';
                    hide.style.display = 'none';
                } else {
                    input.type = 'password';
                    view.style.display = 'none';
                    hide.style.display = 'block';
                }

            });
        });
    </script>
</body>

</html>