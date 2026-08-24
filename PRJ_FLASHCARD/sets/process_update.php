<?php

/*
==================================================
MODULE: QUẢN LÝ BỘ FLASHCARD
OWNER: Nguyễn Quốc Huy

FILE: process_update.php

MỤC ĐÍCH:
- Nhận dữ liệu từ edit.php
- Yêu cầu người dùng phải đăng nhập
- Kiểm tra bộ thẻ có thuộc người đang đăng nhập không
- Cập nhật dữ liệu vào flashcard_sets

NHẬN DỮ LIỆU:
- set_id
- title
- subject
- description
- visibility

KHÔNG NHẬN:
- user_id
- status

Vì:
- user_id lấy từ Session
- status do hệ thống quyết định

LUỒNG:
edit.php
    ↓ POST
process_update.php
    ↓
requireLogin()
    ↓
kiểm tra owner
    ↓
xác định status
    ↓
updateFlashcardSet()
    ↓
flashcard_sets
==================================================
*/


// 1. Kiểm tra đăng nhập.
require_once __DIR__ . "/../config/auth.php";

requireLogin();


// 2. Kết nối database.
require_once __DIR__ . "/../config/database.php";

/** @var mysqli $conn */


// 3. Gọi functions của Sets.
require_once __DIR__ . "/functions.php";


// 4. Chỉ xử lý POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 5. Lấy user đang đăng nhập.
    $userId = $_SESSION["user_id"];


    // 6. Lấy dữ liệu từ form.
    $setId = intval($_POST["set_id"] ?? 0);

    $title = trim($_POST["title"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $visibility = $_POST["visibility"] ?? "";


    // 7. Kiểm tra dữ liệu cơ bản.
    if ($setId <= 0) {
        die("ID bộ Flashcard không hợp lệ.");
    }

    if ($title == "") {
        die("Tên bộ Flashcard không được để trống.");
    }

    if (
        $visibility != "private"
        &&
        $visibility != "public"
    ) {
        die("Quyền riêng tư không hợp lệ.");
    }


    /*
    8. Lấy bộ thẻ hiện tại để kiểm tra owner.
    */
    $set = getSetById(
        $conn,
        $setId
    );

    if ($set == null) {
        die("Không tìm thấy bộ Flashcard.");
    }


    // User chỉ được sửa bộ của mình.
    if ($set["user_id"] != $userId) {
        die("Bạn không có quyền sửa bộ Flashcard này.");
    }


    /*
    9. Xác định status mới.

    Nếu chuyển sang public:
    -> phải pending lại để Admin duyệt.

    Nếu private:
    -> approved ngay.
    */
    if ($visibility == "public") {

        $status = "pending";

    } else {

        $status = "approved";
    }


    // 10. Cập nhật database.
    $result = updateFlashcardSet(
        $conn,
        $setId,
        $userId,
        $title,
        $subject,
        $description,
        $visibility,
        $status
    );


    if (!$result) {
        die("Cập nhật bộ Flashcard thất bại.");
    }


    // 11. Thành công -> quay về trang chi tiết.
    header(
        "Location: /PRJ_FLASHCARD/sets/detail.php?id=" . $setId
    );

    exit();
}