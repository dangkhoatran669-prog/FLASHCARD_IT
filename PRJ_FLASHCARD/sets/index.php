<?php

/*
==================================================
MODULE: QUẢN LÝ BỘ FLASHCARD
OWNER: Nguyễn Quốc Huy

FILE: index.php

MỤC ĐÍCH:
- Hiển thị danh sách các bộ Flashcard công khai
- Guest vẫn được phép truy cập
- Chỉ hiển thị bộ thẻ:
    visibility = public
    status = approved

SỬ DỤNG:
- config/database.php
- sets/functions.php
- includes/header.php
- includes/footer.php

QUYỀN TRUY CẬP:
- Guest : ĐƯỢC xem
- User  : ĐƯỢC xem
- Admin : ĐƯỢC xem

LƯU Ý:
- KHÔNG gọi requireLogin() trong file này
- Vì đây là nội dung công khai
==================================================
*/


// 1. Kết nối database chung.
require_once __DIR__ . "/../config/database.php";

/** @var mysqli $conn */
require_once __DIR__ . "/../config/auth.php";

// 2. Gọi các hàm của module Sets.
require_once __DIR__ . "/functions.php";


/*
/*
3. Nhận Search và Filter từ URL.

Ví dụ:

index.php?keyword=js&subject=Lập trình web
*/
$keyword = trim($_GET["keyword"] ?? "");

$subject = trim($_GET["subject"] ?? "");


// 4. Lấy danh sách bộ Flashcard phù hợp.
$sets = getFilteredPublicSets(
    $conn,
    $keyword,
    $subject
);


// 5. Lấy danh sách subject cho ô Filter.
$subjects = getPublicSubjects($conn);

// 4. Sau khi xử lý PHP xong mới hiển thị giao diện.
include __DIR__ . "/../includes/header.php";

?>

<h1>Bộ Flashcard công khai</h1>

<p>
    Khám phá các bộ Flashcard được chia sẻ bởi cộng đồng.
</p>

<!--
==================================================
BƯỚC 9.5: SEARCH + FILTER

Guest vẫn sử dụng được.
Dùng GET vì chỉ đang tìm/xem dữ liệu.
==================================================
-->

<form
    action="index.php"
    method="GET"
>

    <!-- Tìm kiếm -->
    <input
        type="text"
        name="keyword"
        placeholder="Tìm bộ Flashcard..."
        value="<?php echo htmlspecialchars($keyword); ?>"
    >


    <!-- Lọc theo chủ đề -->
    <select name="subject">

        <option value="">
            Tất cả chủ đề
        </option>


        <?php while ($subjectRow = mysqli_fetch_assoc($subjects)): ?>

            <option
                value="<?php echo htmlspecialchars($subjectRow["subject"]); ?>"

                <?php
                if ($subject == $subjectRow["subject"]) {
                    echo "selected";
                }
                ?>
            >

                <?php
                echo htmlspecialchars(
                    $subjectRow["subject"]
                );
                ?>

            </option>

        <?php endwhile; ?>

    </select>


    <button type="submit">
        Tìm kiếm
    </button>


    <?php if ($keyword != "" || $subject != ""): ?>

        <a href="index.php">
            Xóa bộ lọc
        </a>

    <?php endif; ?>

</form>

<?php if (isLoggedIn()): ?>

    <!--
    TEST B.2:
    Chỉ người đã đăng nhập mới thấy chức năng tạo bộ thẻ.
    Guest vẫn xem Public Sets nhưng không tạo được.
    -->
    <p>
        <a href="/PRJ_FLASHCARD/sets/create.php">
            Tạo bộ Flashcard
        </a>
    </p>

<?php endif; ?>

<?php if ($keyword != ""): ?>

    <p>
        Kết quả tìm kiếm cho:
        <strong>
            <?php echo htmlspecialchars($keyword); ?>
        </strong>
    </p>

<?php endif; ?>

<?php if (mysqli_num_rows($sets) > 0): ?>

    <?php while ($set = mysqli_fetch_assoc($sets)): ?>

        <div class="flashcard-set">

            <h2>
                <?php echo htmlspecialchars($set["title"]); ?>
            </h2>

            <p>
                Môn học:
                <?php echo htmlspecialchars($set["subject"]); ?>
            </p>

            <p>
                <?php echo htmlspecialchars($set["description"]); ?>
            </p>

            <a href="detail.php?id=<?php echo $set["id"]; ?>">
                Xem bộ thẻ
            </a>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>Hiện chưa có bộ Flashcard công khai nào.</p>

<?php endif; ?>



<?php

include __DIR__ . "/../includes/footer.php";

?>
