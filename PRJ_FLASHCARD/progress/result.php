<?php

/*
==================================================
MODULE: KẾT QUẢ & TIẾN ĐỘ

FILE: result.php

MỤC ĐÍCH:
- Trang kết quả / điều hướng sau phiên học
- Kết quả trực tiếp hiện tại được hiển thị
  tại cards/study.php
==================================================
*/

require_once __DIR__ . "/../config/auth.php";

requireLogin();

include __DIR__ . "/../includes/header.php";

?>

<h1>Kết quả học tập</h1>

<p>
    <a href="history.php">
        Xem lịch sử học
    </a>
</p>

<p>
    <a href="statistics.php">
        Xem thống kê
    </a>
</p>

<?php

include __DIR__ . "/../includes/footer.php";

?>