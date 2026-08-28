<?php

/*
==================================================
MODULE: NGƯỜI DÙNG & ADMIN
OWNER: Trần Đăng Khoa

FILE: admin/pending_sets.php

MỤC ĐÍCH:
- Hiển thị các bộ Flashcard public đang chờ duyệt
- Cho Admin xem thông tin bộ thẻ
- Sau này có nút Duyệt / Từ chối

QUYỀN:
- Guest : KHÔNG
- User  : KHÔNG
- Admin : ĐƯỢC

SỬ DỤNG:
- config/auth.php
- config/database.php
- user_admin/functions.php

LUỒNG:
public + pending
        ↓
pending_sets.php
        ↓
Admin xem
        ↓
Duyệt / Từ chối
==================================================
*/


// 1. Kiểm tra quyền Admin.
require_once __DIR__ . "/../../config/auth.php";

requireAdmin();


// 2. Kết nối database.
require_once __DIR__ . "/../../config/database.php";

/** @var mysqli $conn */


// 3. Gọi các hàm của module User/Admin.
require_once __DIR__ . "/../functions.php";


// 4. Lấy danh sách bộ đang chờ duyệt.
$pendingSets = getPendingSets($conn);


// 5. Hiển thị giao diện.
include __DIR__ . "/../../includes/header.php";

?>

<div class="container">

    <div class="page-header">

        <h1 class="page-title">
            Bộ Flashcard chờ duyệt
        </h1>

        <a
            href="dashboard.php"
            class="btn btn-secondary"
        >
            Quay lại Dashboard
        </a>

    </div>


    <?php if (mysqli_num_rows($pendingSets) > 0): ?>


        <div class="pending-list">

            <?php while ($set = mysqli_fetch_assoc($pendingSets)): ?>

                <div class="card pending-card">

                    <div class="pending-card-header">

                        <h2 class="pending-title">
                            <?php echo htmlspecialchars($set["title"]); ?>
                        </h2>

                        <span class="status-badge">
                            <?php echo htmlspecialchars($set["status"]); ?>
                        </span>

                    </div>


                    <div class="profile-info">

                        <div class="profile-row">

                            <div class="profile-label">
                                Người tạo
                            </div>

                            <div>
                                <?php echo htmlspecialchars($set["owner_name"]); ?>
                            </div>

                        </div>


                        <div class="profile-row">

                            <div class="profile-label">
                                Chủ đề
                            </div>

                            <div>
                                <?php echo htmlspecialchars($set["subject"]); ?>
                            </div>

                        </div>


                        <div class="profile-row">

                            <div class="profile-label">
                                Mô tả
                            </div>

                            <div>
                                <?php echo htmlspecialchars($set["description"]); ?>
                            </div>

                        </div>

                    </div>


                    <div class="pending-actions">

                        <form
                            action="process_approve_set.php"
                            method="POST"
                        >

                            <input
                                type="hidden"
                                name="set_id"
                                value="<?php echo $set["id"]; ?>"
                            >

                            <button
                                type="submit"
                                class="btn btn-success"
                            >
                                Duyệt
                            </button>

                        </form>


                        <form
                            action="process_reject_set.php"
                            method="POST"
                            onsubmit="return confirm('Bạn có chắc muốn từ chối bộ Flashcard này không?');"
                        >

                            <input
                                type="hidden"
                                name="set_id"
                                value="<?php echo $set["id"]; ?>"
                            >

                            <button
                                type="submit"
                                class="btn btn-danger"
                            >
                                Từ chối
                            </button>

                        </form>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>


    <?php else: ?>

        <div class="card empty-state">

            <p>
                Không có bộ Flashcard nào đang chờ duyệt.
            </p>

        </div>

    <?php endif; ?>

</div>
<?php

include __DIR__ . "/../../includes/footer.php";

?>