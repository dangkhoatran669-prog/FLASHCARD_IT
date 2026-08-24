<?php

/*
==================================================
MODULE: QUẢN LÝ BỘ FLASHCARD
OWNER: Nguyễn Quốc Huy

FILE: edit.php

MỤC ĐÍCH:
- Hiển thị form sửa thông tin một bộ Flashcard
- Chỉ chủ sở hữu bộ thẻ mới được sửa

NHẬN DỮ LIỆU:
- id của bộ Flashcard từ URL

Ví dụ:
edit.php?id=5

QUYỀN TRUY CẬP:
- Guest        : KHÔNG
- User khác    : KHÔNG
- Chủ sở hữu   : ĐƯỢC

LUỒNG:
detail.php
    ↓
edit.php?id=...
    ↓
requireLogin()
    ↓
getSetById()
    ↓
kiểm tra chủ sở hữu
    ↓
hiển thị form
    ↓
POST
    ↓
process_update.php

LƯU Ý:
- File này CHƯA UPDATE database
- Chỉ hiển thị dữ liệu hiện tại vào form
==================================================
*/


// 1. Khởi động Session và yêu cầu đăng nhập.
require_once __DIR__ . "/../config/auth.php";

requireLogin();


// 2. Kết nối database.
require_once __DIR__ . "/../config/database.php";

/** @var mysqli $conn */


// 3. Gọi functions của module Sets.
require_once __DIR__ . "/functions.php";


// 4. Lấy ID bộ Flashcard từ URL.
$setId = intval($_GET["id"] ?? 0);


if ($setId <= 0) {
    die("ID bộ Flashcard không hợp lệ.");
}


// 5. Lấy thông tin bộ Flashcard.
$set = getSetById(
    $conn,
    $setId
);


if ($set == null) {
    die("Không tìm thấy bộ Flashcard.");
}


/*
6. Kiểm tra chủ sở hữu.

user_id của bộ thẻ phải trùng với
user_id của người đang đăng nhập.
*/
if ($set["user_id"] != $_SESSION["user_id"]) {
    die("Bạn không có quyền sửa bộ Flashcard này.");
}


// 7. Sau khi kiểm tra quyền mới hiển thị giao diện.
include __DIR__ . "/../includes/header.php";

?>

<h1>Sửa bộ Flashcard</h1>


<form action="process_update.php" method="POST">

    <!--
    ID bộ thẻ không cho user sửa trực tiếp,
    nhưng cần gửi sang process_update.php.
    -->
    <input
        type="hidden"
        name="set_id"
        value="<?php echo $set["id"]; ?>"
    >


    <div>
        <label for="title">
            Tên bộ Flashcard
        </label>

        <input
            type="text"
            id="title"
            name="title"
            value="<?php echo htmlspecialchars($set["title"]); ?>"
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
            value="<?php echo htmlspecialchars($set["subject"]); ?>"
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
        ><?php echo htmlspecialchars($set["description"]); ?></textarea>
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

            <option
                value="private"
                <?php
                if ($set["visibility"] == "private") {
                    echo "selected";
                }
                ?>
            >
                Riêng tư
            </option>


            <option
                value="public"
                <?php
                if ($set["visibility"] == "public") {
                    echo "selected";
                }
                ?>
            >
                Công khai
            </option>

        </select>
    </div>


    <button type="submit">
        Lưu thay đổi
    </button>

</form>


<p>
    <a href="detail.php?id=<?php echo $set["id"]; ?>">
        Hủy và quay lại
    </a>
</p>


<?php

include __DIR__ . "/../includes/footer.php";

?>