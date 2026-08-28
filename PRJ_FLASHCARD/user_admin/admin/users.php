<?php

/*
==================================================
MODULE: NGƯỜI DÙNG & ADMIN

FILE: admin/users.php

MỤC ĐÍCH:
- Admin xem danh sách tài khoản

QUYỀN:
- Chỉ Admin
==================================================
*/

require_once __DIR__ . "/../../config/auth.php";
requireAdmin();

require_once __DIR__ . "/../../config/database.php";

/** @var mysqli $conn */

require_once __DIR__ . "/../functions.php";

$users = getAllUsers($conn);

include __DIR__ . "/../../includes/header.php";

?>
<div class="container">

    <div class="card">

        <div class="page-header">

            <h1 class="page-title">
                Quản lý người dùng
            </h1>

            <a
                href="dashboard.php"
                class="btn btn-secondary"
            >
                Quay lại Dashboard
            </a>

        </div>


        <div class="table-wrapper">

            <table class="data-table">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>

                </thead>


                <tbody>

                    <?php while ($user = mysqli_fetch_assoc($users)): ?>

                        <tr>

                            <td>
                                <?php echo $user["id"]; ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $user["name"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $user["email"]
                                );
                                ?>
                            </td>


                            <td>

                                <span class="role-badge">

                                    <?php
                                    echo htmlspecialchars(
                                        $user["role"]
                                    );
                                    ?>

                                </span>

                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $user["created_at"]
                                );
                                ?>
                            </td>


                            <td>

                                <a
                                    href="user_detail.php?id=<?php echo $user["id"]; ?>"
                                    class="btn btn-small"
                                >
                                    Xem
                                </a>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
<?php

include __DIR__ . "/../../includes/footer.php";

?>