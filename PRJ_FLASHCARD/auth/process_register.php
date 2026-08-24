<?php

/*
==================================================
MODULE: XÁC THỰC NGƯỜI DÙNG
OWNER: Nguyễn Ngọc Huy

FILE: process_register.php

MỤC ĐÍCH:
- Nhận dữ liệu từ form register.php
- Kiểm tra dữ liệu người dùng nhập
- Kiểm tra email đã tồn tại hay chưa
- Nếu hợp lệ: tạo tài khoản mới trong bảng users
- Sau khi thành công: chuyển sang trang login.php

NHẬN DỮ LIỆU TỪ:
- auth/register.php
- method: POST

DỮ LIỆU NHẬN:
- name
- email
- password
- confirm_password

SỬ DỤNG:
- config/database.php
- auth/functions.php
- bảng users

LUỒNG:
register.php
    ↓ POST
process_register.php
    ↓
getUserByEmail()
    ↓
registerUser()
    ↓
users
==================================================
*/


// 1. Kết nối database.
require_once __DIR__ . "/../config/database.php";


// 2. Gọi các hàm của module Auth.
require_once __DIR__ . "/functions.php";


// 3. Chỉ xử lý khi form được gửi bằng POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 4. Lấy dữ liệu từ form.
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];


    // 5. Kiểm tra dữ liệu có bị bỏ trống không.
    if (
        $name == "" ||
        $email == "" ||
        $password == "" ||
        $confirmPassword == ""
    ) {
        die("Vui lòng nhập đầy đủ thông tin.");
    }


    // 6. Kiểm tra hai mật khẩu có giống nhau không.
    if ($password != $confirmPassword) {
        die("Mật khẩu xác nhận không khớp.");
    }


    // 7. Kiểm tra email đã tồn tại trong database chưa.
    $existingUser = getUserByEmail($conn, $email);

    if ($existingUser != null) {
        die("Email này đã được đăng ký.");
    }


    // 8. Nếu dữ liệu hợp lệ thì tạo tài khoản.
    $result = registerUser(
        $conn,
        $name,
        $email,
        $password
    );


    // 9. Kiểm tra kết quả đăng ký.
    if ($result) {

        // Đăng ký thành công -> chuyển sang trang đăng nhập.
        header("Location: login.php");

        exit();

    } else {

        die("Đăng ký thất bại.");

    }
}