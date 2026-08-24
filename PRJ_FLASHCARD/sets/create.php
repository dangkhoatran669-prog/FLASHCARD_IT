<?php

/*
==================================================
MODULE: QUẢN LÝ BỘ FLASHCARD
OWNER: Nguyễn Quốc Huy

FILE: create.php

MỤC ĐÍCH:
- Hiển thị form tạo bộ Flashcard mới
- Chỉ người đã đăng nhập mới được sử dụng
- Gửi dữ liệu sang process_create.php bằng POST

DỮ LIỆU GỬI ĐI:
- title
- subject
- description
- visibility

QUYỀN TRUY CẬP:
- Guest : KHÔNG được vào
- User  : ĐƯỢC vào
- Admin : ĐƯỢC vào

LUỒNG:
Người dùng bấm "Tạo bộ thẻ"
        ↓
create.php
        ↓
requireLogin()
        ↓
Nếu chưa login -> login.php
Nếu đã login  -> hiển thị form
        ↓
POST
        ↓
process_create.php

LƯU Ý:
- File này chỉ hiển thị form
- Không INSERT database trực tiếp ở đây
- status KHÔNG cho người dùng tự chọn
==================================================
*/


// 1. Gọi hệ thống Session và kiểm tra đăng nhập.
require_once __DIR__ . "/../config/auth.php";


// 2. Chức năng tạo bộ thẻ yêu cầu phải đăng nhập.
requireLogin();


// 3. Sau khi kiểm tra quyền mới hiển thị giao diện.
include __DIR__ . "/../includes/header.php";

?>

<h1>Tạo bộ Flashcard</h1>

<form action="process_create.php" method="POST">

    <div>
        <label for="title">
            Tên bộ Flashcard
        </label>

        <input
            type="text"
            id="title"
            name="title"
            required
        >
    </div>


    <div>
        <label for="subject">
            Môn học / Chủ đề
        </label>

        <input
            type="text"
            id="subject"
            name="subject"
        >
    </div>


    <div>
        <label for="description">
            Mô tả
        </label>

        <textarea
            id="description"
            name="description"
            rows="5"
        ></textarea>
    </div>


    <div>
        <label for="visibility">
            Quyền riêng tư
        </label>

        <select
            id="visibility"
            name="visibility"
            required
        >
            <option value="private">
                Riêng tư
            </option>

            <option value="public">
                Công khai
            </option>
        </select>
    </div>


    <button type="submit">
        Tạo bộ thẻ
    </button>

</form>


<p>
    <a href="index.php">
        Quay lại danh sách bộ thẻ
    </a>
</p>


<?php

include __DIR__ . "/../includes/footer.php";

?>