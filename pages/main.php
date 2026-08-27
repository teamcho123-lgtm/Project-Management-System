<h1><i class="bi bi-house-door"></i> Trang chủ - Danh sách Dự án</h1>
<hr>


<?php
include 'auth/session.php';
include './config/database.php';

foreach ($_SESSION['users'] as $key => $value) {
    $userName = $value['user'];
    $userId = $value['userid'];
    $userRole = $value['role'];
}

echo "<p>Chào bạn <span id='username-display' style='color:rgb(50, 127, 243); font-weight: bold;'>{$userName}.</span></p>";

function showmenuproject($title, $content, $page, $video)
{
    return "
    <!-- DỰ ÁN CỦA TÔI -->
        <div id='blogContainer'>
            <div class='blog'>
                <div class='blog-image'>
                    <video id='thumbnail'src='assets/imageSource/{$video}'autoplay loop muted playsinline ></video>
                </div>
                <div class='blog-content' id='title'>
                    <h2>{$title}</h2>

                    <div class='blog-content-text' id='content'>{$content}</div>

                    <a href='index.php?page={$page}' class='blog-read'>
                        <i class='bi bi-book'></i> Xem thêm
                    </a>
                </div>
            </div>
        </div>";
}

echo showmenuproject("Dự án đang diễn ra", "Các dự án đang ở trạng thái hoạt động", "happening_project", "3.mp4");

if ($userRole === "owner") {
    echo showmenuproject("Dự án đã được tạo", "Bao gồm tất cả dự án trên hệ thống", "involved_project", "2.mp4");
}
if ($userRole === "owner") {

    echo showmenuproject("Dự án của tôi", "Bao gồm tất cả dự án mà bạn là chủ sở hữu", "my_project", "1.mp4");

    echo "<a href='index.php?page=adminsetting' class='blog-read' style='display:flex; justify-content: center; margin:60px;'>
                        <i class='bi bi-book'></i> Setting
                    </a>";
}
?>