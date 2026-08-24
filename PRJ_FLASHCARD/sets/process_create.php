<?php

/*
==================================================
MODULE: QUẢN LÝ BỘ FLASHCARD
OWNER: Nguyễn Quốc Huy

FILE: process_create.php

MỤC ĐÍCH:
- Nhận dữ liệu từ create.php
- Kiểm tra người dùng đã đăng nhập
- Lấy user_id từ Session
- Xác định status dựa vào visibility
- Gọi createFlashcardSet()
- Lưu bộ Flashcard vào database

NHẬN DỮ LIỆU TỪ:
- sets/create.php
- method: POST

DỮ LIỆU NHẬN:
- title
- subject
- description
- visibility

KHÔNG NHẬN:
- user_id
- status

Vì:
- user_id lấy từ Session
- status do hệ thống tự xác định

LUỒNG:
create.php
    ↓ POST
process_create.php
    ↓
requireLogin()
    ↓
lấy $_SESSION['user_id']
    ↓
xác định status
    ↓
createFlashcardSet()
    ↓
flashcard_sets
==================================================
*/


// 1. Kết nối database.
require_once __DIR__ . "/../config/database.php";

/** @var mysqli $conn */


// 2. Khởi động Session và kiểm tra đăng nhập.
require_once __DIR__ . "/../config/auth.php";

requireLogin();


// 3. Gọi các hàm của module Sets.
require_once __DIR__ . "/functions.php";


// 4. Chỉ xử lý dữ liệu được gửi bằng POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 5. Lấy ID người đang đăng nhập từ Session.
    $userId = $_SESSION["user_id"];


    // 6. Lấy dữ liệu từ form.
    $title = trim($_POST["title"]);
    $subject = trim($_POST["subject"]);
    $description = trim($_POST["description"]);
    $visibility = $_POST["visibility"];


    // 7. Tên bộ Flashcard không được để trống.
    if ($title == "") {
        die("Vui lòng nhập tên bộ Flashcard.");
    }


    /*
    8. Chỉ chấp nhận đúng 2 giá trị visibility.

    Không tin hoàn toàn dữ liệu gửi từ form,
    vì người dùng có thể sửa request thủ công.
    */
    if (
        $visibility != "private" &&
        $visibility != "public"
    ) {
        die("Quyền riêng tư không hợp lệ.");
    }


    /*
    9. Xác định trạng thái của bộ thẻ.

    PRIVATE:
    - Không cần Admin duyệt
    - status = approved

    PUBLIC:
    - Phải chờ Admin duyệt
    - status = pending
    */
    if ($visibility == "public") {

        $status = "pending";

    } else {

        $status = "approved";
    }


    // 10. Gọi hàm tạo bộ Flashcard.
    $result = createFlashcardSet(
        $conn,
        $userId,
        $title,
        $subject,
        $description,
        $visibility,
        $status
    );


    // 11. Kiểm tra kết quả.
    if ($result) {

        header(
            "Location: /PRJ_FLASHCARD/sets/index.php"
        );

        exit();

    } else {

        die("Tạo bộ Flashcard thất bại.");
    }
}