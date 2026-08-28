<?php

/*
==================================================
MODULE: NGƯỜI DÙNG & ADMIN

FILE: admin/user_detail.php

MỤC ĐÍCH:
- Admin xem chi tiết một user
- Có thể xóa tài khoản user thường
==================================================
*/

require_once __DIR__ . "/../../config/auth.php";
requireAdmin();

require_once __DIR__ . "/../../config/database.php";

/** @var mysqli $conn */

require_once __DIR__ . "/../functions.php";


$userId = intval($_GET["id"] ?? 0);

if ($userId <= 0) {
    die("ID người dùng không hợp lệ.");
}


$user = getUserById(
    $conn,
    $userId
);

if ($user == null) {
    die("Không tìm thấy người dùng.");
}


include __DIR__ . "/../../includes/header.php";

?>

<div class="container">

    <div class="card">

        <div class="page-header">

            <h1 class="page-title">
                Chi tiết người dùng
            </h1>

            <a
                href="users.php"
                class="btn btn-secondary"
            >
                Quay lại danh sách
            </a>

        </div>


        <div class="profile-info">

            <div class="profile-row">
                <div class="profile-label">
                    ID
                </div>

                <div>
                    <?php echo $user["id"]; ?>
                </div>
            </div>


            <div class="profile-row">
                <div class="profile-label">
                    Họ tên
                </div>

                <div>
                    <?php echo htmlspecialchars($user["name"]); ?>
                </div>
            </div>


            <div class="profile-row">
                <div class="profile-label">
                    Email
                </div>

                <div>
                    <?php echo htmlspecialchars($user["email"]); ?>
                </div>
            </div>


            <div class="profile-row">
                <div class="profile-label">
                    Vai trò
                </div>

                <div>
                    <span class="role-badge">
                        <?php echo htmlspecialchars($user["role"]); ?>
                    </span>
                </div>
            </div>


            <div class="profile-row">
                <div class="profile-label">
                    Sở thích
                </div>

                <div>
                    <?php echo htmlspecialchars($user["interests"] ?? ""); ?>
                </div>
            </div>


            <div class="profile-row">
                <div class="profile-label">
                    Theme
                </div>

                <div>
                    <?php echo htmlspecialchars($user["theme"]); ?>
                </div>
            </div>


            <div class="profile-row">
                <div class="profile-label">
                    Ngày tạo
                </div>

                <div>
                    <?php echo htmlspecialchars($user["created_at"]); ?>
                </div>
            </div>

        </div>


        <?php if ($user["role"] != "admin"): ?>

            <div class="danger-zone">

                <h2>
                    Xóa tài khoản
                </h2>

                <p>
                    Hành động này sẽ xóa tài khoản người dùng.
                </p>


                <form
                    action="process_delete_user.php"
                    method="POST"
                    onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này không?');"
                >

                    <input
                        type="hidden"
                        name="user_id"
                        value="<?php echo $user["id"]; ?>"
                    >

                    <button
                        type="submit"
                        class="btn btn-danger"
                    >
                        Xóa người dùng
                    </button>

                </form>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php

include __DIR__ . "/../../includes/footer.php";

?>