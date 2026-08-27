<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth/session.php';
include './config/database.php';
include './includes/main_task.php';

$userId = '';
foreach ($_SESSION['users'] as $key => $value) {
    $userName = $value['user'];
    $userId = $value['userid'];
    $userRole = $value['role'];
}

//Phan quyen
$isOwner = ($userRole == "owner");
$isModerator = ($userRole == "moderator");
$isContributor = ($userRole == "contributor");
$isObserver = ($userRole == "observer");

$taskId = '';
$postId  = '';
$comment = '';
$mess = '';
if (isset($_GET['task_id'])) {
    $taskId = mysqli_escape_string($conn, $_GET['task_id']);
}
if (isset($_GET['id'])) {
    $postId = mysqli_escape_string($conn, $_GET['id']);
}

foreach ($_SESSION['users'] as $key => $value) {
    $userId = $value['userid'];
}

function showtask($task, $postId, $taskId, $isOwner, $isModerator, $isContributor, $isObserver)
{
    $isDoing = ($task['status'] === 'doing');
    $isDone = ($task['status'] === 'done');
    $isApproved = ($task['status'] === 'approved');
    $isRejected = ($task['status'] === 'rejected');
    $showStatus = "";

    // Giao diện nút hành động tùy theo trạng thái
    if ($isDoing) {
        $actionButton = "
            <a href='includes/submit_done.php?id={$postId}&task_id={$taskId}'
               onclick=\"return confirm('Bạn xác nhận đã hoàn thành task này?')\"
               class='btn btn-blue btn-sm'>
                <i class=\"bi bi-check2-circle\"></i> Xác nhận hoàn thành
            </a>
        ";
        $by = "{$task['status']} by {$task['doing_by']}";
    } else if ($isDone) {
        $actionButton = "
            <a class='btn btn-pink btn-sm'>
                🎉 Đã hoàn thành
            </a>
        ";
        $by = "{$task['status']} by {$task['done_by']}";
    } else {
        if ($isApproved) {
            $showStatus = "<div class='blog-status'>Đang duyệt</div>";
        } else if ($isRejected) {
            $showStatus = "<div class='blog-status'>Bị từ chối</div>";
        }
        $actionButton = "
            <a href='includes/submit_doing.php?id={$postId}&task_id={$taskId}'
               onclick=\"return confirm('Bạn có chắc chắn chọn Task này không?')\"
               class='btn btn-green btn-sm'>
                <i class='bi bi-check-circle'></i> Thực hiện 
            </a>
        ";
        $by = "{$task['status']}";
    }
    //Phân quyền
    if ($isOwner || $isModerator) {
        $showOption = "<div class='actions'>

                        {$actionButton}

                        <a href='includes/edit_task.php?id={$postId}&task_id={$taskId}' class='btn btn-yellow btn-sm'>
                            <i class='bi bi-pencil-fill'></i> Sửa
                        </a>

                        <a href='includes/delete_task.php?id={$postId}&task_id={$taskId}' class='btn btn-red btn-sm'
                            onclick=\"return confirm('Xóa thật không?');\">
                            <i class='bi bi-trash-fill'></i> Xóa
                        </a>
                    </div>";
    } else if ($isObserver || $isContributor) {
        $showOption = "";
    }

    return "<div class='blog'>
                <div class='blog-content'>
                    <h2>{$task['title']}</h2>

                    <div class='blog-content-user'>
                        <div class='blog-name'>
                            <i class='bi bi-person-fill'></i> {$task['name']}
                        </div>
                        <div class='blog-time'>
                            <i class='bi bi-calendar-event'></i> {$by}
                        </div>
                        {$showStatus}
                    </div>

                    <hr>

                    <div class='blog-content-text'>{$task['description']}</div>
                </div>

                <div class='top-actions'>
                    <a href='index.php?page=project_detail&id={$postId}' class='backk'>
                        <i class='bi bi-arrow-left'></i> Quay lại
                    </a>
                    {$showOption}
                </div>
            </div>";
}
function commentheader($mess, $isOwner, $isModerator, $isContributor, $isObserver)
{
    if ($isOwner || $isModerator || $isContributor) {
        $showOption = " <form method='POST' action='' class='comment-form'>
                            <textarea name='content' id='comment-text' placeholder='Chia sẻ suy nghĩ của bạn...'
                                required></textarea>
                            <button type='submit' name='add_comment'>
                                <i class='bi bi-send'></i> Gửi bình luận
                            </button>
                            <div>{$mess}</div>
                        </form>";
    } else if ($isObserver) {
        $showOption = "";
    }

    return "</main><div class='main-content' style='height: auto;'>
        <div class='my-comment-section'>

            <div class='section-title'>
                <i class='bi bi-chat-dots'></i> Bình luận
            </div>
            {$showOption}
            
        <div class='divider'></div>";
}
function showcomment($comment, $userId,  $postId, $taskId, $isOwner, $isModerator, $isContributor, $isObserver)
{
    if ($isOwner || $isModerator || $isContributor) {
        if ($isContributor && $userId !== $comment['user_id']) {
            $showDelete = "";
        } else {
            $showDelete = " <a href=\"?page=project_task&id={$postId}&task_id={$taskId}&delete_comment={$comment['id']}\" onclick=\"return confirm('Xóa?')\" class='btn-delete'>
                                <i class='bi bi-trash'></i> Xóa
                        </a>";
        }
    } else if ($isObserver) {
        $showDelete = "";
    }
    return "<div class='comment-list'>

                <div class='cmt-item'>
                    <div class='cmt-avatar'>
                         <span>" .  strtoupper($comment['username'][0]) . "</span>
                    </div>

                    <div class='cmt-content'>
                        <div class='cmt-header'>
                            <div class='user-info'>
                                <strong>{$comment['username']}</strong>
                                <span class='time'>{$comment['created_at']}</span>
                            </div>

                            {$showDelete}
                        </div>

                        <div class='cmt-text'>{$comment['content']}</div>
                        
                    </div>
                </div>
            </div>";
}

$sqlTask = "SELECT pt.*, u.full_name AS name FROM `project_tasks` AS pt
            JOIN users AS u ON u.id = pt.assign_to
            WHERE pt.id = {$taskId}
";
$resultTark = mysqli_query($conn, $sqlTask);

$tasks = [];
while ($row = mysqli_fetch_assoc($resultTark)) {
    $tasks[] = $row;
}

$sqlComment = "SELECT tc.* , u.username AS username FROM task_comments AS tc
                JOIN users AS u ON tc.user_id = u.id
                WHERE task_id = {$taskId}";
$resultComment = mysqli_query($conn, $sqlComment);

$comments = [];
while ($rowComment = mysqli_fetch_assoc($resultComment)) {
    $comments[] = $rowComment;
}

foreach ($tasks as $task) {
    echo showtask($task, $postId, $taskId, $isOwner, $isModerator, $isContributor, $isObserver);
}
echo commentheader($mess, $isOwner, $isModerator, $isContributor, $isObserver);
foreach ($comments as $comment) {
    echo showcomment($comment, $userId,  $postId, $taskId, $isOwner, $isModerator, $isContributor, $isObserver);
}

echo   "</div></div></div>";

//Xoa comment
if (isset($_GET['delete_comment'])) {
    $idComment = mysqli_escape_string($conn, $_GET['delete_comment']);

    $sqlDeleteComment = "DELETE FROM `task_comments` WHERE id = {$idComment}";
    $resultDeleteComment = mysqli_query($conn, $sqlDeleteComment);

    if ($resultDeleteComment) {
        echo "<script>alert('Xóa comment thành công!');</script>";
        echo "<script>setTimeout(() => window.location='index.php?page=project_task&id={$postId}&task_id={$taskId}', 1);</script>";
    }
}
//Them comment
if (isset($_POST['add_comment'])) {
    $comment = trim($_POST['content'] ?? '');

    if (empty($comment)) {
        $mess = "Vui lòng không để trống!";
        return;
    }

    $sqlInsertComment  = "INSERT INTO `task_comments`(`task_id`, `user_id`, `content`) 
                            VALUES ('{$taskId}','{$userId}','{$comment}') ";
    $resultInsertComment = mysqli_query($conn, $sqlInsertComment);

    if ($resultInsertComment) {
        echo "<script>alert('Them comment thành công!');</script>";
        echo "<script>setTimeout(() => window.location='index.php?page=project_task&id={$postId}&task_id={$taskId}', 1);</script>";
    }
}
