<?php

/*
==================================================
MODULE: NGƯỜI DÙNG & ADMIN

FILE: admin/process_delete_user.php

MỤC ĐÍCH:
- Admin xóa user thường
- Không cho Admin tự xóa mình
==================================================
*/

require_once __DIR__ . "/../../config/auth.php";
requireAdmin();

require_once __DIR__ . "/../../config/database.php";

/** @var mysqli $conn */

require_once __DIR__ . "/../functions.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userId = intval(
        $_POST["user_id"] ?? 0
    );


    if ($userId <= 0) {
        die("ID người dùng không hợp lệ.");
    }


    // Không được xóa chính tài khoản đang đăng nhập.
    if ($userId == $_SESSION["user_id"]) {
        die("Bạn không thể tự xóa tài khoản của mình.");
    }


    $user = getUserById(
        $conn,
        $userId
    );


    if ($user == null) {
        die("Không tìm thấy người dùng.");
    }


    if ($user["role"] == "admin") {
        die("Không thể xóa tài khoản Admin.");
    }


    $result = deleteUser(
        $conn,
        $userId
    );


    if (!$result) {
        die("Xóa người dùng thất bại.");
    }


    header(
        "Location: /PRJ_FLASHCARD/user_admin/admin/users.php"
    );

    exit();
}