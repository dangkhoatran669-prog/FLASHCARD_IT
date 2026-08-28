<?php

/*
==================================================
MODULE: NGƯỜI DÙNG & ADMIN
OWNER: Trần Đăng Khoa

FILE: admin/dashboard.php

MỤC ĐÍCH:
- Hiển thị Dashboard dành riêng cho Admin
- Chỉ tài khoản có role = admin mới được truy cập

SỬ DỤNG:
- config/auth.php
- includes/header.php
- includes/footer.php

SESSION SỬ DỤNG:
- $_SESSION['user_id']
- $_SESSION['user_name']
- $_SESSION['role']

QUYỀN TRUY CẬP:
- Guest  : KHÔNG được vào
- User   : KHÔNG được vào
- Admin  : ĐƯỢC vào

LUỒNG:
Truy cập Admin Dashboard
        ↓
requireAdmin()
        ↓
Đã login chưa?
   ↓
Có role = admin?
   ↓
Có -> cho vào
Không -> dashboard.php
==================================================
*/


require_once __DIR__ . "/../../config/auth.php";
requireAdmin();

require_once __DIR__ . "/../../config/database.php";

/** @var mysqli $conn */

require_once __DIR__ . "/../functions.php";


$statistics = getAdminStatistics($conn);


include __DIR__ . "/../../includes/header.php";

?>

<div class="container">

    <div class="card">

        <h1 class="page-title">
            Admin Dashboard
        </h1>

        <p class="admin-welcome">
            Xin chào Admin,
            <strong>
                <?php
                echo htmlspecialchars(
                    $_SESSION["user_name"]
                );
                ?>
            </strong>
        </p>


        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-number">
                    <?php echo $statistics["total_users"]; ?>
                </div>

                <div class="stat-label">
                    Tổng người dùng
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-number">
                    <?php echo $statistics["total_sets"]; ?>
                </div>

                <div class="stat-label">
                    Tổng bộ Flashcard
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-number">
                    <?php echo $statistics["pending_sets"]; ?>
                </div>

                <div class="stat-label">
                    Bộ đang chờ duyệt
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-number">
                    <?php echo $statistics["study_sessions"]; ?>
                </div>

                <div class="stat-label">
                    Tổng phiên học
                </div>

            </div>

        </div>


        <div class="admin-actions">

            <a
                href="users.php"
                class="btn"
            >
                Quản lý người dùng
            </a>

            <a
                href="pending_sets.php"
                class="btn btn-secondary"
            >
                Duyệt bộ Flashcard
            </a>

        </div>

    </div>

</div>
<?php

include __DIR__ . "/../../includes/footer.php";

?>