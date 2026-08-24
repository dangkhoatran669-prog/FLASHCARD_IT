<?php

/*
==================================================
MODULE: QUẢN LÝ BỘ FLASHCARD
OWNER: Nguyễn Quốc Huy

FILE: process_delete.php

MỤC ĐÍCH:
- Nhận set_id từ detail.php
- Yêu cầu người dùng đăng nhập
- Kiểm tra quyền sở hữu
- Xóa bộ Flashcard khỏi database

NHẬN DỮ LIỆU:
- method: POST
- set_id

USER_ID:
- KHÔNG lấy từ form
- Lấy từ Session

LUỒNG:
detail.php
    ↓
bấm "Xóa bộ thẻ"
    ↓ POST
process_delete.php
    ↓
requireLogin()
    ↓
kiểm tra owner
    ↓
deleteFlashcardSet()
    ↓
DELETE flashcard_sets
    ↓
sets/index.php
==================================================
*/


// 1. Yêu cầu đăng nhập.
require_once __DIR__ . "/../config/auth.php";

requireLogin();


// 2. Kết nối database.
require_once __DIR__ . "/../config/database.php";

/** @var mysqli $conn */


// 3. Gọi functions của Sets.
require_once __DIR__ . "/functions.php";


// 4. Chỉ xử lý POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 5. Lấy thông tin cần thiết.
    $setId = intval($_POST["set_id"] ?? 0);

    $userId = $_SESSION["user_id"];


    if ($setId <= 0) {
        die("ID bộ Flashcard không hợp lệ.");
    }


    // 6. Kiểm tra bộ thẻ có tồn tại không.
    $set = getSetById(
        $conn,
        $setId
    );

    if ($set == null) {
        die("Không tìm thấy bộ Flashcard.");
    }


    // 7. Kiểm tra chủ sở hữu.
    if ($set["user_id"] != $userId) {
        die("Bạn không có quyền xóa bộ Flashcard này.");
    }


    // 8. Xóa bộ thẻ.
    $result = deleteFlashcardSet(
        $conn,
        $setId,
        $userId
    );


    if (!$result) {
        die("Xóa bộ Flashcard thất bại.");
    }


    // 9. Xóa thành công -> quay về danh sách.
    header(
        "Location: /PRJ_FLASHCARD/sets/index.php"
    );

    exit();
}