<h1><i class="bi bi-house-door"></i> Danh sách dự án đang diễn ra</h1><br>
<div class='back'><a href='index.php'>🔙 Quay lại</a></div>
<main class='main-content item-page'>
    <?php
    include 'auth/session.php';
    include './config/database.php';

    foreach ($_SESSION['users'] as $key => $value) {
        $userName = $value['user'];
        $userId = $value['userid'];
        $userRole = $value['role'];
    }

    function showProject($project)
    {
        return "  <div class='project-card'>
                    <div class='project-box'>
                        <div class='project-img' style='display:flex; justify-content:center;'>
                             <video id='thumbnail' style='width:200px;'  autoplay loop muted playsinline src='assets/imageSource/5.mp4'autoplay loop muted playsinline ></video>
                        </div>

                        <div class='project-content'>
                            <h2>{$project['name']}</h2>
                            <div class='project-desc'>{$project['description']}</div>

                            <div class='project-content-user'>
                                <div class='blog-name'>{$project['username']}</div>
                                <div class='blog-status'>{$project['status']}</div>
                                <div class='blog-time'>{$project['progress']} member</div>

                                <div class='blog-time-start'>Ngày bắt đầu: {$project['start_date']}</div>
                                <div class='blog-time-end'>Ngày kết thúc: {$project['end_date']}</div>
                            </div>

                            <a href='index.php?page=project_detail&id={$project['id']}'  class='project-read'>
                                <i class='bi bi-book'></i> Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>";
    }

    $sqlProjectHp = "SELECT DISTINCT p.*, u.username, u.role
                    FROM projects p
                    JOIN users u 
                    ON p.owner_id = u.id
                    JOIN project_members pm 
                    ON pm.project_id = p.id
                    WHERE p.status = 'Đang chạy'  AND pm.user_id = {$userId}; ";
    $resultProjectHp = mysqli_query($conn, $sqlProjectHp);

    $projects = [];
    while ($row = mysqli_fetch_assoc($resultProjectHp)) {
        $projects[] = $row;
    }

    include './includes/update_status_project.php';

    if (empty($projects)) {
        echo "<p>Hiện tại không có dự án nào!</p>";
    } else {
        foreach ($projects as $project) {
            echo showProject($project);
        }
    }
    ?>
</main>