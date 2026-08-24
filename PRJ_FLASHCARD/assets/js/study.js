/*
==================================================
MODULE: HỌC FLASHCARD

FILE: study.js

MỤC ĐÍCH:
- Hiển thị từng Card
- Xem đáp án
- Đánh dấu Biết / Chưa biết
- Đếm correct / wrong
- Tính phần trăm cuối phiên

DỮ LIỆU NHẬN TỪ PHP:
- studyCards
- studySetId

LƯU Ý:
- File này CHƯA lưu kết quả vào database
- BƯỚC 11 Progress sẽ xử lý việc lưu
==================================================
*/


// Card hiện tại đang học.
let currentIndex = 0;


// Số câu người dùng đánh dấu "Biết".
let correct = 0;


// Số câu "Chưa biết".
let wrong = 0;


// Lấy các phần tử HTML.
const progressText =
    document.getElementById("study-progress");

const questionText =
    document.getElementById("study-question");

const answerText =
    document.getElementById("study-answer");

const answerArea =
    document.getElementById("answer-area");

const showAnswerBtn =
    document.getElementById("show-answer-btn");

const resultButtons =
    document.getElementById("result-buttons");

const correctBtn =
    document.getElementById("correct-btn");

const wrongBtn =
    document.getElementById("wrong-btn");

const studyResult =
    document.getElementById("study-result");


// ==================================================
// HÀM: showCard()
//
// Hiển thị Card tại vị trí currentIndex.
// ==================================================
function showCard() {

    const card = studyCards[currentIndex];


    questionText.innerText =
        card.question;


    answerText.innerText =
        card.answer;


    progressText.innerText =
        "Câu "
        + (currentIndex + 1)
        + " / "
        + studyCards.length;


    // Mỗi câu mới:
    // ẩn đáp án trước.
    answerArea.style.display = "none";


    // Hiện lại nút Xem đáp án.
    showAnswerBtn.style.display = "inline-block";


    // Ẩn nút Biết / Chưa biết.
    resultButtons.style.display = "none";
}


// ==================================================
// Khi bấm "Xem đáp án"
// ==================================================
showAnswerBtn.addEventListener(
    "click",
    function () {

        answerArea.style.display = "block";

        showAnswerBtn.style.display = "none";

        resultButtons.style.display = "block";
    }
);


// ==================================================
// Khi người dùng bấm "Biết"
// ==================================================
correctBtn.addEventListener(
    "click",
    function () {

        correct++;

        nextCard();
    }
);


// ==================================================
// Khi bấm "Chưa biết"
// ==================================================
wrongBtn.addEventListener(
    "click",
    function () {

        wrong++;

        nextCard();
    }
);


// ==================================================
// HÀM: nextCard()
//
// Chuyển sang Card tiếp theo.
// Nếu hết Card -> hiện kết quả.
// ==================================================
function nextCard() {

    currentIndex++;


    if (currentIndex < studyCards.length) {

        showCard();

    } else {

        finishStudy();
    }
}


// ==================================================
// HÀM: finishStudy()
//
// Hiển thị kết quả cuối phiên.
// ==================================================
function finishStudy() {

    const total = studyCards.length;

    const percent = Math.round(
        (correct / total) * 100
    );


    // Ẩn khu vực học.
    document.querySelector(
        ".study-card"
    ).style.display = "none";


    showAnswerBtn.style.display = "none";

    resultButtons.style.display = "none";

    progressText.style.display = "none";


    // Hiện kết quả.
    studyResult.style.display = "block";


    document.getElementById(
        "total-result"
    ).innerText = total;


    document.getElementById(
        "correct-result"
    ).innerText = correct;


    document.getElementById(
        "wrong-result"
    ).innerText = wrong;


    document.getElementById(
        "percent-result"
    ).innerText = percent;

    saveStudyResult(total);

    /*
    BƯỚC 11:
    Sau này tại đây chúng ta sẽ gửi:

    set_id
    total
    correct
    wrong

    sang progress/save_result.php.
    */
}


// Khi trang vừa load,
// hiển thị Card đầu tiên.
showCard();

// ==================================================
// HÀM: saveStudyResult()
//
// Mục đích:
// - Nếu đã login:
//   gửi kết quả sang progress/save_result.php
//
// - Nếu là Guest:
//   không lưu database
// ==================================================
function saveStudyResult(total) {

    const saveMessage =
        document.getElementById("save-message");


    /*
    Guest vẫn được học.

    Nhưng vì không có user_id,
    hệ thống không thể lưu lịch sử cá nhân.
    */
    if (!studyIsLoggedIn) {

        saveMessage.innerHTML =
            'Bạn đang học với tư cách Guest. '
            + '<a href="/PRJ_FLASHCARD/auth/login.php">'
            + 'Đăng nhập'
            + '</a>'
            + ' để lưu tiến độ.';

        return;
    }


    /*
    FormData dùng để tạo dữ liệu POST.

    Dữ liệu gửi:
    - set_id
    - total
    - correct
    - wrong
    */
    const formData = new FormData();

    formData.append(
        "set_id",
        studySetId
    );

    formData.append(
        "total",
        total
    );

    formData.append(
        "correct",
        correct
    );

    formData.append(
        "wrong",
        wrong
    );


    saveMessage.innerText =
        "Đang lưu kết quả...";


    /*
    Gửi dữ liệu sang PHP
    mà không reload trang.
    */
    fetch(
        "/PRJ_FLASHCARD/progress/save_result.php",
        {
            method: "POST",
            body: formData
        }
    )

    .then(response => response.json())

    .then(data => {

        if (data.success) {

            saveMessage.innerText =
                "Đã lưu kết quả học.";

        } else {

            saveMessage.innerText =
                data.message;
        }

    })

    .catch(error => {

        console.error(error);

        saveMessage.innerText =
            "Có lỗi khi lưu kết quả học.";
    });
}