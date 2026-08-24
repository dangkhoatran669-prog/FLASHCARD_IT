<?php

/*
==================================================
MODULE: XÁC THỰC NGƯỜI DÙNG
OWNER: Nguyễn Ngọc Huy

FILE: register.php

MỤC ĐÍCH:
- Hiển thị form đăng ký tài khoản
- Nhận thông tin từ người dùng
- Gửi dữ liệu sang process_register.php bằng POST

DỮ LIỆU GỬI ĐI:
- name
- email
- password
- confirm_password

KHÔNG XỬ LÝ DATABASE TẠI FILE NÀY.

LUỒNG:
register.php
    ↓ POST
process_register.php
    ↓
functions.php
    ↓
MySQL
==================================================
*/

include "../includes/header.php";

?>

<h1>Đăng ký tài khoản</h1>

<form action="process_register.php" method="POST">

    <div>
        <label for="name">Họ và tên</label>
        <input
            type="text"
            id="name"
            name="name"
            required
        >
    </div>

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

    <div>
        <label for="confirm_password">
            Xác nhận mật khẩu
        </label>

        <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            required
        >
    </div>

    <button type="submit">
        Đăng ký
    </button>

</form>

<p>
    Đã có tài khoản?
    <a href="login.php">Đăng nhập</a>
</p>

<?php

include "../includes/footer.php";

?>