<?php

/*
==================================================
MODULE: XÁC THỰC NGƯỜI DÙNG
OWNER: Nguyễn Ngọc Huy

FILE: login.php

MỤC ĐÍCH:
- Hiển thị form đăng nhập
- Nhận email và mật khẩu từ người dùng
- Gửi dữ liệu sang process_login.php bằng POST

DỮ LIỆU GỬI ĐI:
- email
- password

KHÔNG XỬ LÝ DATABASE TẠI FILE NÀY.

LUỒNG:
login.php
    ↓ POST
process_login.php
    ↓
functions.php
    ↓
users
    ↓
tạo Session
==================================================
*/

include "../includes/header.php";

?>

<h1>Đăng nhập</h1>

<form action="process_login.php" method="POST">

    <div>
        <label for="email">Email</label>

        <input
            type="email"
            id="email"
            name="email"
            required
        >
    </div>

    <div>
        <label for="password">Mật khẩu</label>

        <input
            type="password"
            id="password"
            name="password"
            required
        >
    </div>

    <button type="submit">
        Đăng nhập
    </button>

</form>

<p>
    <a href="forgot_password.php">
        Quên mật khẩu?
    </a>
</p>

<p>
    Chưa có tài khoản?
    <a href="register.php">
        Đăng ký
    </a>
</p>

<?php

include "../includes/footer.php";

?>