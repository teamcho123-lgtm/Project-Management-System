    <main class="main-content">
        <h1><i class="bi bi-house-door"></i> Lịch sử Đăng nhập của tôi</h1>
        <?php
        $userNameEsc = mysqli_real_escape_string($conn, $userName);
        function renderhistory($row)
        {
            return "<div class='user-list'>
                <div class='user-item'>
                <strong>{$row['hanh_dong']}</strong>
                <span class='role'>{$row['ngay_gio']}</span>
                </div>
            </div>
        ";
        }
        $sqlShowhistory = "SELECT * 
                            FROM lich_su 
                            WHERE username = '$userNameEsc'
                            ORDER BY ngay_gio DESC LIMIT 5
";
        $resultShowhistory = mysqli_query($conn, $sqlShowhistory);
        while ($row = mysqli_fetch_assoc($resultShowhistory)) {
            echo renderhistory($row);
        } ?>
        <hr>
    </main>