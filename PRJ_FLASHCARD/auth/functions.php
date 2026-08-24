<?php

/*
==================================================
MODULE: XÁC THỰC NGƯỜI DÙNG
OWNER: Nguyễn Ngọc Huy

FILE: functions.php

MỤC ĐÍCH:
- Chứa các hàm dùng chung trong module auth
- Tìm user theo email
- Tạo tài khoản mới
- Kiểm tra đăng nhập

SỬ DỤNG DATABASE:
- Bảng: users

LƯU Ý:
- Không viết giao diện HTML trong file này
- Không xử lý Profile
- Không quản lý Flashcard
==================================================
*/


/*
--------------------------------------------------
HÀM: getUserByEmail()

Mục đích:
Tìm một người dùng dựa vào email.

Input:
- $conn  : kết nối MySQL
- $email : email cần tìm

Output:
- Trả về thông tin user nếu tìm thấy
- Trả về null nếu không tìm thấy
--------------------------------------------------
*/
function getUserByEmail($conn, $email)
{
    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $user = mysqli_fetch_assoc($result);

    if ($user) {
        return $user;
    }

    return null;
}


/*
--------------------------------------------------
HÀM: registerUser()

Mục đích:
Tạo tài khoản mới trong bảng users.

Input:
- $conn
- $name
- $email
- $password

Output:
- true  : đăng ký thành công
- false : đăng ký thất bại
--------------------------------------------------
*/
function registerUser($conn, $name, $email, $password)
{
    // Mã hóa mật khẩu trước khi lưu database.
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "
        INSERT INTO users (name, email, password, role)
        VALUES (?, ?, ?, 'user')
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $name,
        $email,
        $passwordHash
    );

    return mysqli_stmt_execute($stmt);
}
/*
--------------------------------------------------
HÀM: loginUser()

Mục đích:
- Kiểm tra email có tồn tại hay không
- Kiểm tra mật khẩu người dùng nhập
- Nếu đúng thì trả về thông tin user

Input:
- $conn     : kết nối database
- $email    : email người dùng nhập
- $password : mật khẩu người dùng nhập

Output:
- Thông tin user nếu đăng nhập đúng
- null nếu email hoặc mật khẩu sai

LƯU Ý:
- Hàm này CHƯA tạo Session
- Session sẽ được tạo ở process_login.php
--------------------------------------------------
*/
function loginUser($conn, $email, $password)
{
    // Tìm user dựa vào email.
    // Tận dụng lại hàm getUserByEmail() đã viết phía trên.
    $user = getUserByEmail($conn, $email);

    // Nếu không tìm thấy email trong database.
    if ($user == null) {
        return null;
    }

    /*
    password_verify() so sánh:
    - mật khẩu người dùng vừa nhập
    - mật khẩu đã được hash trong database
    */
    $isCorrectPassword = password_verify(
        $password,
        $user["password"]
    );

    // Nếu mật khẩu không đúng.
    if (!$isCorrectPassword) {
        return null;
    }

    // Email và mật khẩu đều đúng.
    return $user;
}