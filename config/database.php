<?php
$conn = mysqli_connect('localhost', 'root', '', 'K73_nhom10');
if (!$conn) {
    die("Không thể kết nối với cơ sở dữ liệu: " . mysqli_connect_error());
    exit();
}

//Goi API thời gian
date_default_timezone_set('Asia/Ho_Chi_Minh');
