<h1><i class="bi bi-house-door"></i> Danh sách dự án của bạn</h1><br>
<div class='back'><a href='index.php'>🔙 Quay lại</a></div>
<main class='main-content item-page'>

    <?php
    include 'auth/session.php';
    include './config/database.php';

    $userId = '';
    foreach ($_SESSION['users'] as $key => $value) {
        $userId = $value['userid'];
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
    function createProject()
    {
        return " <div class='project-card'>
                    <div class='project-box' style='cursor:pointer;' onclick=\"window.location='index.php?page=project_add'\">
            
                    <div class='project-img' >
                        <img src='assets/imageSource/addproject.png' style='height:275px'>
                    </div>

                    <div class='project-content'>
                        <h2>Thêm dự án mới</h2>
                        <div class='project-desc'>Tạo dự án mới cho bạn</div>

                            <a href='index.php?page=project_add' class='project-read'>
                                <i class='bi bi-plus-square'></i> Thêm dự án
                            </a>
                        </div>
                    </div>
                </div>";
    }
    $sqlProject = "SELECT projects.*, users.username as username, users.role as role 
                    FROM projects
                    INNER JOIN users ON projects.owner_id = users.id
                    WHERE users.id = $userId
                ";
    $resultProject = mysqli_query($conn, $sqlProject);

    $project = [];
    while ($row = mysqli_fetch_assoc($resultProject)) {
        $project[] = $row;
    }

    include './includes/update_status_project.php';


    foreach ($project as $p) {
        if ($p['owner_id'] == $userId) {
            echo showProject($p);
        }
    }

    echo createProject();
    ?>
    </div>
</main>