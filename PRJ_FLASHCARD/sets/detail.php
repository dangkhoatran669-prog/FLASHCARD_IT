<?php

/*
==================================================
MODULE: QUẢN LÝ BỘ FLASHCARD

FILE: detail.php

MỤC ĐÍCH:
- Hiển thị chi tiết một bộ Flashcard
- Nhận ID bộ thẻ từ URL

Ví dụ:
detail.php?id=5

QUYỀN:
1. public + approved
   -> Guest/User/Admin đều xem được

2. private
   -> chỉ chủ sở hữu hoặc Admin xem được

3. public + pending/rejected
   -> chỉ chủ sở hữu hoặc Admin xem được

LƯU Ý:
- KHÔNG dùng requireLogin() cho toàn trang
- Vì bộ public đã approved phải cho Guest xem
==================================================
*/


// 1. Kết nối database.
require_once __DIR__ . "/../config/database.php";

/** @var mysqli $conn */


// 2. Khởi động Session để biết người đang truy cập là ai.
// KHÔNG gọi requireLogin() tại đây.
require_once __DIR__ . "/../config/auth.php";


// 3. Gọi functions của module Sets.
require_once __DIR__ . "/functions.php";


// 4. Lấy ID bộ Flashcard từ URL.
$setId = intval($_GET["id"] ?? 0);


// ID không hợp lệ.
if ($setId <= 0) {
    die("ID bộ Flashcard không hợp lệ.");
}


// 5. Tìm bộ Flashcard trong database.
$set = getSetById(
    $conn,
    $setId
);


// Không tìm thấy bộ thẻ.
if ($set == null) {
    die("Không tìm thấy bộ Flashcard.");
}


/*
6. Xác định quyền truy cập.
*/

// Bộ thẻ public và đã được duyệt.
$isPublicApproved =
    $set["visibility"] == "public"
    &&
    $set["status"] == "approved";


// Người đang đăng nhập có phải chủ bộ thẻ không?
$isOwner =
    isLoggedIn()
    &&
    $_SESSION["user_id"] == $set["user_id"];


// Có phải Admin không?
$isAdminUser = isAdmin();


/*
Nếu bộ thẻ KHÔNG phải public + approved
thì nó không còn là nội dung công khai.
*/
if (!$isPublicApproved) {

    // Guest muốn xem nội dung riêng -> yêu cầu login.
    if (!isLoggedIn()) {

        header(
            "Location: /PRJ_FLASHCARD/auth/login.php"
        );

        exit();
    }


    // Đã login nhưng không phải chủ sở hữu/Admin.
    if (!$isOwner && !$isAdminUser) {

        die("Bạn không có quyền xem bộ Flashcard này.");
    }
}


// 7. Sau khi kiểm tra quyền mới hiển thị HTML.
include __DIR__ . "/../includes/header.php";

?>

<h1>
    <?php echo htmlspecialchars($set["title"]); ?>
</h1>


<p>
    Người tạo:
    <strong>
        <?php echo htmlspecialchars($set["owner_name"]); ?>
    </strong>
</p>


<p>
    Chủ đề:
    <?php echo htmlspecialchars($set["subject"]); ?>
</p>


<p>
    Mô tả:
    <?php echo htmlspecialchars($set["description"]); ?>
</p>


<p>
    Quyền riêng tư:
    <?php echo htmlspecialchars($set["visibility"]); ?>
</p>


<p>
    Trạng thái:
    <?php echo htmlspecialchars($set["status"]); ?>
</p>


<p>
    <a href="/PRJ_FLASHCARD/sets/index.php">
        Quay lại danh sách bộ thẻ
    </a>
</p>
<?php if ($isOwner): ?>

    <p>
        <a href="edit.php?id=<?php echo $set["id"]; ?>">
            Sửa bộ thẻ
        </a>
    </p>


    <!--
    Chỉ chủ sở hữu mới nhìn thấy nút Xóa.

    Khi bấm:
    - gửi set_id bằng POST
    - process_delete.php sẽ kiểm tra quyền lại lần nữa
    -->
    <form
        action="process_delete.php"
        method="POST"
        onsubmit="return confirm('Bạn có chắc muốn xóa bộ Flashcard này không?');"
    >

        <input
            type="hidden"
            name="set_id"
            value="<?php echo $set["id"]; ?>"
        >

        <button type="submit">
            Xóa bộ thẻ
        </button>

    </form>

    <p>
        <a href="/PRJ_FLASHCARD/cards/index.php?set_id=<?php echo $set["id"]; ?>">
            Xem Flashcard
        </a>
    </p>    

<?php endif; ?>

<?php

include __DIR__ . "/../includes/footer.php";

?>