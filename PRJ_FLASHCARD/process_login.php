<?php

/*
==================================================
MODULE: XÁC THỰC NGƯỜI DÙNG
OWNER: Nguyễn Ngọc Huy

FILE: process_login.php

MỤC ĐÍCH:
- Nhận email và password từ login.php
- Kiểm tra tài khoản bằng loginUser()
- Nếu đăng nhập đúng: tạo Session
- Chuyển người dùng đến Dashboard phù hợp

NHẬN DỮ LIỆU TỪ:
- auth/login.php
- method: POST

DỮ LIỆU NHẬN:
- email
- password

SỬ DỤNG:
- config/database.php
- config/auth.php
- auth/functions.php
- bảng users

SESSION TẠO RA:
- $_SESSION['user_id']
- $_SESSION['user_name']
- $_SESSION['role']

LUỒNG:
login.php
    ↓ POST
process_login.php
    ↓
loginUser()
    ↓
users
    ↓
tạo Session
    ↓
dashboard
==================================================
*/


// 1. Kết nối database chung của project.
require_once __DIR__ . "/../config/database.php";

/** @var mysqli $conn */


// 2. Khởi động Session và sử dụng các hàm bảo vệ chung.
require_once __DIR__ . "/../config/auth.php";


// 3. Gọi các hàm riêng của module Auth.
require_once __DIR__ . "/functions.php";


// 4. Chỉ xử lý khi form gửi dữ liệu bằng POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 5. Lấy dữ liệu từ form login.php.
    $email = trim($_POST["email"]);
    $password = $_POST["password"];


    // 6. Kiểm tra người dùng có bỏ trống hay không.
    if ($email == "" || $password == "") {
        die("Vui lòng nhập đầy đủ email và mật khẩu.");
    }


    // 7. Kiểm tra tài khoản trong database.
    $user = loginUser(
        $conn,
        $email,
        $password
    );


    // 8. Nếu loginUser() trả về null
    // => email hoặc mật khẩu không đúng.
    if ($user == null) {
        die("Email hoặc mật khẩu không đúng.");
    }


    /*
    9. Đăng nhập thành công.

    Tạo 3 Session chung để các module khác
    biết người nào đang đăng nhập.
    */
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["user_name"] = $user["name"];
    $_SESSION["role"] = $user["role"];
    $_SESSION["theme"] = $user["theme"] ?? "light";


    /*
    10. Chuyển trang dựa theo role.

    admin -> trang quản trị
    user  -> dashboard người dùng
    */
    if ($_SESSION["role"] == "admin") {

        header(
            "Location: /PRJ_FLASHCARD/user_admin/admin/dashboard.php"
        );

    } else {

        header(
            "Location: /PRJ_FLASHCARD/dashboard.php"
        );
    }

    exit();
}