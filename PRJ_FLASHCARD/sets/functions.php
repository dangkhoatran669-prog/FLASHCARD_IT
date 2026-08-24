<?php

/*
==================================================
MODULE: QUẢN LÝ BỘ FLASHCARD
OWNER: Nguyễn Quốc Huy

FILE: functions.php

MỤC ĐÍCH:
- Chứa các hàm xử lý liên quan đến bộ Flashcard
- Lấy danh sách bộ thẻ công khai
- Lấy bộ thẻ của người dùng
- Sau này chứa hàm tạo / sửa / xóa bộ thẻ

SỬ DỤNG DATABASE:
- Bảng: flashcard_sets

QUY TẮC QUYỀN:
- Guest được xem bộ thẻ PUBLIC đã được duyệt
- Muốn tạo / sửa / xóa phải đăng nhập
- User chỉ được sửa / xóa bộ thẻ của chính mình

LƯU Ý:
- File này KHÔNG chứa giao diện HTML
- Không CRUD từng câu hỏi Flashcard
  vì phần đó thuộc module cards/
==================================================
*/


/*
--------------------------------------------------
HÀM: getPublicSets()

Mục đích:
Lấy các bộ Flashcard:
- visibility = public
- status = approved

Input:
- $conn : kết nối database

Output:
- Danh sách các bộ Flashcard công khai
--------------------------------------------------
*/
function getPublicSets($conn)
{
    $sql = "
        SELECT *
        FROM flashcard_sets
        WHERE visibility = 'public'
        AND status = 'approved'
        ORDER BY created_at DESC
    ";

    $result = mysqli_query($conn, $sql);

    return $result;
}
/*
--------------------------------------------------
HÀM: createFlashcardSet()

Mục đích:
- Tạo một bộ Flashcard mới trong database

Input:
- $conn        : kết nối database
- $userId      : ID người tạo bộ thẻ
- $title       : tên bộ Flashcard
- $subject     : môn học / chủ đề
- $description : mô tả
- $visibility  : private hoặc public
- $status      : approved hoặc pending

Output:
- true  : tạo thành công
- false : tạo thất bại

LƯU Ý:
- user_id lấy từ Session, KHÔNG lấy từ form
- status do hệ thống quyết định,
  KHÔNG cho người dùng tự chọn
--------------------------------------------------
*/
function createFlashcardSet(
    $conn,
    $userId,
    $title,
    $subject,
    $description,
    $visibility,
    $status
) {
    $sql = "
        INSERT INTO flashcard_sets
        (
            user_id,
            title,
            subject,
            description,
            visibility,
            status
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isssss",
        $userId,
        $title,
        $subject,
        $description,
        $visibility,
        $status
    );

    return mysqli_stmt_execute($stmt);
}
/*
--------------------------------------------------
HÀM: getSetById()

Mục đích:
- Lấy thông tin một bộ Flashcard dựa theo ID
- Lấy thêm tên người tạo từ bảng users

Input:
- $conn  : kết nối database
- $setId : ID bộ Flashcard

Output:
- Mảng thông tin bộ thẻ nếu tìm thấy
- null nếu không tồn tại
--------------------------------------------------
*/
function getSetById($conn, $setId)
{
    $sql = "
        SELECT flashcard_sets.*, users.name AS owner_name
        FROM flashcard_sets

        JOIN users
        ON flashcard_sets.user_id = users.id

        WHERE flashcard_sets.id = ?

        LIMIT 1
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $setId
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $set = mysqli_fetch_assoc($result);

    if ($set) {
        return $set;
    }

    return null;
}
/*
--------------------------------------------------
HÀM: updateFlashcardSet()

Mục đích:
- Cập nhật thông tin một bộ Flashcard
- Chỉ cập nhật bộ thuộc đúng user đang đăng nhập

Input:
- $conn
- $setId
- $userId
- $title
- $subject
- $description
- $visibility
- $status

Output:
- true  : cập nhật thành công
- false : cập nhật thất bại

LƯU Ý:
- Có kiểm tra cả id và user_id trong SQL
- Không cho user sửa bộ thẻ của người khác
--------------------------------------------------
*/
function updateFlashcardSet(
    $conn,
    $setId,
    $userId,
    $title,
    $subject,
    $description,
    $visibility,
    $status
) {
    $sql = "
        UPDATE flashcard_sets

        SET
            title = ?,
            subject = ?,
            description = ?,
            visibility = ?,
            status = ?,
            updated_at = CURRENT_TIMESTAMP

        WHERE id = ?
        AND user_id = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssii",
        $title,
        $subject,
        $description,
        $visibility,
        $status,
        $setId,
        $userId
    );

    return mysqli_stmt_execute($stmt);
}
/*
--------------------------------------------------
HÀM: deleteFlashcardSet()

Mục đích:
- Xóa một bộ Flashcard khỏi database
- Chỉ xóa khi bộ thẻ thuộc đúng user đang đăng nhập

Input:
- $conn   : kết nối database
- $setId  : ID bộ Flashcard cần xóa
- $userId : ID người đang đăng nhập

Output:
- true  : xóa thành công
- false : không xóa được

LƯU Ý:
- Kiểm tra cả id và user_id ngay trong SQL
- User không thể xóa bộ của người khác
--------------------------------------------------
*/
function deleteFlashcardSet($conn, $setId, $userId)
{
    $sql = "
        DELETE FROM flashcard_sets
        WHERE id = ?
        AND user_id = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $setId,
        $userId
    );

    if (!mysqli_stmt_execute($stmt)) {
        return false;
    }

    return mysqli_stmt_affected_rows($stmt) > 0;
}
/*
--------------------------------------------------
HÀM: searchPublicSets()

Mục đích:
- Tìm kiếm các bộ Flashcard công khai
- Tìm theo:
    + title
    + subject
    + description

Điều kiện bắt buộc:
- visibility = public
- status = approved

Input:
- $conn    : kết nối database
- $keyword : từ khóa người dùng nhập

Output:
- Kết quả tìm kiếm từ database

LƯU Ý:
- Guest cũng được sử dụng chức năng này
- Không được để bộ pending/rejected xuất hiện
--------------------------------------------------
*/
function searchPublicSets($conn, $keyword)
{
    /*
    Thêm dấu % ở hai đầu.

    Ví dụ:
    keyword = "java"

    sẽ thành:
    %java%

    Nghĩa là tìm chuỗi có chứa từ "java".
    */
    $searchKeyword = "%" . $keyword . "%";


    $sql = "
        SELECT *
        FROM flashcard_sets

        WHERE visibility = 'public'
        AND status = 'approved'

        AND (
            title LIKE ?
            OR subject LIKE ?
            OR description LIKE ?
        )

        ORDER BY created_at DESC
    ";


    $stmt = mysqli_prepare(
        $conn,
        $sql
    );


    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $searchKeyword,
        $searchKeyword,
        $searchKeyword
    );


    mysqli_stmt_execute($stmt);


    return mysqli_stmt_get_result($stmt);
}
/*
--------------------------------------------------
HÀM: getPublicSubjects()

Mục đích:
- Lấy danh sách các subject đang có
  trong các bộ Flashcard công khai
- Dùng để tạo ô lọc trên sets/index.php

Điều kiện:
- visibility = public
- status = approved
- subject không rỗng

Output:
- Danh sách subject không bị trùng
--------------------------------------------------
*/
function getPublicSubjects($conn)
{
    $sql = "
        SELECT DISTINCT subject
        FROM flashcard_sets

        WHERE visibility = 'public'
        AND status = 'approved'
        AND subject IS NOT NULL
        AND subject != ''

        ORDER BY subject ASC
    ";

    return mysqli_query($conn, $sql);
}
/*
--------------------------------------------------
HÀM: getFilteredPublicSets()

Mục đích:
- Hiển thị bộ Flashcard public + approved
- Có thể tìm kiếm bằng keyword
- Có thể lọc theo subject
- Có thể dùng Search và Filter cùng lúc

Input:
- $conn
- $keyword
- $subject

Output:
- Danh sách Flashcard phù hợp
--------------------------------------------------
*/
function getFilteredPublicSets(
    $conn,
    $keyword,
    $subject
) {
    // Chuẩn bị keyword cho LIKE.
    $searchKeyword = "%" . $keyword . "%";

    $sql = "
        SELECT *
        FROM flashcard_sets

        WHERE visibility = 'public'
        AND status = 'approved'

        AND (
            ? = ''
            OR title LIKE ?
            OR subject LIKE ?
            OR description LIKE ?
        )

        AND (
            ? = ''
            OR subject = ?
        )

        ORDER BY created_at DESC
    ";

    $stmt = mysqli_prepare(
        $conn,
        $sql
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $keyword,
        $searchKeyword,
        $searchKeyword,
        $searchKeyword,
        $subject,
        $subject
    );

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}