<?php

/*
==================================================
MODULE: XÁC THỰC NGƯỜI DÙNG
OWNER: Nguyễn Ngọc Huy

FILE: logout.php

MỤC ĐÍCH:
- Đăng xuất người dùng
- Xóa dữ liệu Session hiện tại
- Chuyển người dùng về trang đăng nhập

SỬ DỤNG:
- config/auth.php

SESSION BỊ XÓA:
- $_SESSION['user_id']
- $_SESSION['user_name']
- $_SESSION['role']

LUỒNG:
Người dùng bấm Đăng xuất
        ↓
logout.php
        ↓
xóa Session
        ↓
login.php
==================================================
*/


// Khởi động Session chung của project.
require_once __DIR__ . "/../config/auth.php";


// Xóa toàn bộ dữ liệu đang nằm trong Session.
$_SESSION = [];


// Hủy Session hiện tại.
session_destroy();


// Sau khi đăng xuất, quay về trang Login.
header("Location: /PRJ_FLASHCARD/auth/login.php");

exit();