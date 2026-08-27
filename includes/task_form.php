<?php
$task = $task ?? null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css_style/task_form.css">
    <title>Thêm Task công việc</title>
</head>

<body>
    <main class="main-container">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="bi bi-pencil-square"></i> Chỉnh sửa Task</h4>
                    </div>

                    <div class="card-body">
                        <form method='POST' action=''>

                            <div class="form-group">
                                <label>Tiêu đề <span class="required">*</span></label>
                                <input type="text" name="title" value="<?php echo $task['title']; ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Mô tả <span class="required">*</span></label>
                                <input type="text" name="description" value="<?php echo $task['description']; ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Tiến độ công việc<span class="required">*</span></label>
                                <select name="status">
                                    <option value="todo" <?php if (($task['status'] ?? '') == 'todo') echo 'selected'; ?>>ToDo</option>
                                    <option value="doing" <?php if (($task['status'] ?? '') == 'doing') echo 'selected'; ?>>Doing</option>
                                    <option value="done" <?php if (($task['status'] ?? '') == 'done') echo 'selected'; ?>>Done</option>
                                </select>
                            </div>

                            <div class="info-box">
                                <i class="bi bi-info-circle"></i>
                                Task sẽ được gửi đến admin để duyệt trước khi hiển thị công khai.
                            </div>

                            <div id="tb"><?php echo $mess; ?></div>

                            <button type="submit" name="btnsave" id="submit" class="btn primary">
                                <i class="bi bi-save"></i> Lưu thay đổi
                            </button>

                            <a href="../index.php?page=<?php echo $link; ?>" class="btn secondary">
                                <i class="bi bi-x-circle"></i> Hủy
                            </a>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>