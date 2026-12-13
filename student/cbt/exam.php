<?php

session_start();

require_once "../../config/database.php";

/*
|--------------------------------------------------------------------------
| PSFP STUDENT CBT - EXAM PAGE
|--------------------------------------------------------------------------
| File:
| student/cbt/exam.php
|
| Main responsibilities:
| - Load examination
| - Check student login
| - Prevent duplicate attempt
| - Load questions and options
| - Display one question at a time
| - Collect answers as:
|
|   answers[question_id] = A/B/C/D
|
| - Timer
| - Question navigation
| - Submit to submit.php
|--------------------------------------------------------------------------
*/


// =========================================================
// CHECK STUDENT LOGIN
// =========================================================

if (
    !isset($_SESSION['student_logged_in']) ||
    $_SESSION['student_logged_in'] !== true ||
    !isset($_SESSION['student_id'])
) {
    header("Location: ../login.php");
    exit;
}

$student_id = (int) $_SESSION['student_id'];


// =========================================================
// CHECK EXAM ID
// =========================================================

if (
    !isset($_GET['exam_id']) ||
    !is_numeric($_GET['exam_id'])
) {
    header("Location: ../dashboard.php");
    exit;
}

$exam_id = (int) $_GET['exam_id'];

if ($exam_id <= 0) {
    header("Location: ../dashboard.php");
    exit;
}


// =========================================================
// GET EXAM INFORMATION
// =========================================================

try {

    $stmt = $pdo->prepare("
        SELECT
            e.id,
            e.exam_title,
            e.subject_id,
            e.duration,
            e.total_marks,
            e.exam_date,
            e.status,
            s.subject_name
        FROM exams e

        LEFT JOIN subjects s
            ON e.subject_id = s.id

        WHERE e.id = ?

        LIMIT 1
    ");

    $stmt->execute([$exam_id]);

    $exam = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$exam) {
        die("Examination not found.");
    }

} catch (PDOException $e) {

    error_log(
        "CBT Exam Load Error: " .
        $e->getMessage()
    );

    die("Database Error. Unable to load examination.");
}


// =========================================================
// CHECK EXAM STATUS
// =========================================================

$status = strtolower(
    trim($exam['status'] ?? '')
);

if (
    !in_array(
        $status,
        ['open', 'active', 'published'],
        true
    )
) {
    die("This examination is currently not available.");
}


// =========================================================
// CHECK IF STUDENT ALREADY TOOK EXAM
// =========================================================

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            score,
            grade,
            taken_at
        FROM exam_results

        WHERE student_id = ?
        AND exam_id = ?

        ORDER BY id DESC

        LIMIT 1
    ");

    $stmt->execute([
        $student_id,
        $exam_id
    ]);

    $existing_result =
        $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing_result) {

        header(
            "Location: result.php?exam_id=" .
            $exam_id
        );

        exit;
    }

} catch (PDOException $e) {

    error_log(
        "CBT Existing Result Error: " .
        $e->getMessage()
    );

    die("Database Error.");
}


// =========================================================
// GET QUESTIONS + OPTIONS
// =========================================================

try {

    $stmt = $pdo->prepare("
        SELECT
            q.id AS question_id,
            q.question,

            o.option_a,
            o.option_b,
            o.option_c,
            o.option_d

        FROM exam_questions q

        INNER JOIN exam_options o
            ON o.question_id = q.id

        WHERE q.exam_id = ?

        ORDER BY q.id ASC
    ");

    $stmt->execute([$exam_id]);

    $questions =
        $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log(
        "CBT Questions Load Error: " .
        $e->getMessage()
    );

    die("Database Error. Unable to load questions.");
}


// =========================================================
// CHECK QUESTIONS
// =========================================================

if (count($questions) === 0) {

    die(
        "No questions have been added to this examination yet."
    );
}

$total_questions = count($questions);


// =========================================================
// EXAM DURATION
// =========================================================

$duration = (int) $exam['duration'];

if ($duration <= 0) {
    $duration = 30;
}

$duration_seconds = $duration * 60;

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= htmlspecialchars($exam['exam_title']) ?>
        - PSFP CBT
    </title>


    <!-- =====================================================
         BOOTSTRAP
    ====================================================== -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    >


    <!-- =====================================================
         FONT AWESOME
    ====================================================== -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            background: #f4f7f6;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            color: #222;
        }


        /* =====================================================
           TOP HEADER
        ====================================================== */

        .top-header {

            background: #087f46;

            color: white;

            padding: 16px 25px;

            position: sticky;

            top: 0;

            z-index: 1000;

            box-shadow:
                0 2px 8px
                rgba(0,0,0,.15);
        }


        .exam-title {

            font-size: 21px;

            font-weight: bold;
        }


        .exam-subtitle {

            font-size: 14px;

            opacity: .9;

            margin-top: 3px;
        }


        /* =====================================================
           TIMER
        ====================================================== */

        .timer-box {

            background: white;

            color: #087f46;

            padding: 10px 18px;

            border-radius: 8px;

            font-size: 20px;

            font-weight: bold;

            min-width: 130px;

            text-align: center;
        }


        .timer-warning {

            background: #dc3545;

            color: white;
        }


        /* =====================================================
           MAIN
        ====================================================== */

        .exam-container {

            max-width: 1100px;

            margin: 30px auto;

            padding: 0 15px;
        }


        /* =====================================================
           WARNING
        ====================================================== */

        .warning {

            background: #fff3cd;

            color: #856404;

            border: 1px solid #ffe69c;

            padding: 13px;

            border-radius: 7px;

            margin-bottom: 20px;
        }


        /* =====================================================
           QUESTION CARD
        ====================================================== */

        .question-card {

            background: white;

            border-radius: 12px;

            padding: 30px;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,.08);
        }


        .question-slide {

            display: none;
        }


        .question-slide.active {

            display: block;
        }


        .question-number {

            color: #087f46;

            font-weight: bold;

            font-size: 18px;
        }


        .question-text {

            font-size: 21px;

            font-weight: 600;

            margin-top: 15px;

            margin-bottom: 25px;

            line-height: 1.5;
        }


        /* =====================================================
           OPTIONS
        ====================================================== */

        .option-label {

            display: block;

            background: #f7f9f8;

            border: 2px solid #e1e5e3;

            border-radius: 8px;

            padding: 15px;

            margin-bottom: 12px;

            cursor: pointer;

            transition: .2s;
        }


        .option-label:hover {

            border-color: #087f46;

            background: #edf8f2;
        }


        .option-label:has(input:checked) {

            border-color: #087f46;

            background: #e5f6ed;
        }


        .option-label input {

            margin-right: 12px;
        }


        /* =====================================================
           NAVIGATION
        ====================================================== */

        .navigation {

            display: flex;

            justify-content: space-between;

            gap: 10px;

            margin-top: 25px;
        }


        /* =====================================================
           QUESTION NAVIGATION
        ====================================================== */

        .question-nav {

            background: white;

            border-radius: 12px;

            padding: 20px;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,.08);
        }


        .question-number-btn {

            width: 42px;

            height: 42px;

            margin: 4px;

            border-radius: 6px;

            border: 1px solid #ddd;

            background: #f5f5f5;

            cursor: pointer;

            font-weight: 600;
        }


        .question-number-btn.active {

            background: #087f46;

            color: white;

            border-color: #087f46;
        }


        .question-number-btn.answered {

            background: #198754;

            color: white;

            border-color: #198754;
        }


        /* =====================================================
           INFO
        ====================================================== */

        .info-item {

            padding: 12px;

            background: #f8f9fa;

            border-radius: 7px;

            margin-bottom: 10px;
        }


        .info-label {

            color: #777;

            font-size: 13px;
        }


        .info-value {

            font-weight: bold;
        }


        /* =====================================================
           MOBILE
        ====================================================== */

        @media (max-width: 768px) {

            .top-header {

                padding: 12px 15px;
            }


            .exam-title {

                font-size: 17px;
            }


            .exam-subtitle {

                font-size: 12px;
            }


            .timer-box {

                font-size: 16px;

                min-width: 105px;

                padding: 8px 10px;
            }


            .exam-container {

                margin-top: 20px;
            }


            .question-card {

                padding: 20px;
            }


            .question-text {

                font-size: 18px;
            }


            .navigation {

                flex-direction: column;
            }


            .navigation button {

                width: 100%;
            }

        }

    </style>

</head>


<body>


<!-- =========================================================
     TOP HEADER
========================================================== -->

<div class="top-header">

    <div class="container-fluid">

        <div
            class="d-flex
                   justify-content-between
                   align-items-center
                   gap-3"
        >

            <div>

                <div class="exam-title">

                    <i class="fas fa-flask"></i>

                    PSFP CBT Examination

                </div>


                <div class="exam-subtitle">

                    <?= htmlspecialchars(
                        $exam['exam_title']
                    ) ?>


                    <?php if (
                        !empty($exam['subject_name'])
                    ): ?>

                        |

                        <?= htmlspecialchars(
                            $exam['subject_name']
                        ) ?>

                    <?php endif; ?>

                </div>

            </div>


            <div
                class="timer-box"
                id="timerBox"
            >

                <i class="fas fa-clock"></i>

                <span id="timer">
                    00:00:00
                </span>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     MAIN CONTAINER
========================================================== -->

<div class="exam-container">


    <!-- WARNING -->

    <div class="warning">

        <i class="fas fa-exclamation-triangle"></i>

        <strong>Important:</strong>

        Do not refresh or close this page while taking
        the examination.

    </div>


    <div class="row g-4">


        <!-- =================================================
             QUESTIONS
        ================================================== -->

        <div class="col-lg-8">


            <form
                method="POST"
                action="submit.php"
                id="examForm"
                autocomplete="off"
            >


                <!-- EXAM ID -->

                <input
                    type="hidden"
                    name="exam_id"
                    value="<?= $exam_id ?>"
                >


                <?php foreach (
                    $questions as $index => $q
                ): ?>


                    <div
                        class="question-card question-slide
                        <?= $index === 0 ? 'active' : '' ?>"
                        data-question="<?= $index ?>"
                    >


                        <!-- QUESTION NUMBER -->

                        <div class="question-number">

                            Question
                            <?= $index + 1 ?>

                            of

                            <?= $total_questions ?>

                        </div>


                        <!-- QUESTION -->

                        <div class="question-text">

                            <?= nl2br(
                                htmlspecialchars(
                                    $q['question']
                                )
                            ) ?>

                        </div>


                        <!-- =================================================
                             OPTION A
                        ================================================== -->

                        <label class="option-label">

                            <input
                                type="radio"
                                name="answers[<?= (int)$q['question_id'] ?>]"
                                value="A"
                                class="answer-input"
                                data-question="<?= $index ?>"
                            >

                            <strong>A.</strong>

                            <?= htmlspecialchars(
                                $q['option_a']
                            ) ?>

                        </label>


                        <!-- =================================================
                             OPTION B
                        ================================================== -->

                        <label class="option-label">

                            <input
                                type="radio"
                                name="answers[<?= (int)$q['question_id'] ?>]"
                                value="B"
                                class="answer-input"
                                data-question="<?= $index ?>"
                            >

                            <strong>B.</strong>

                            <?= htmlspecialchars(
                                $q['option_b']
                            ) ?>

                        </label>


                        <!-- =================================================
                             OPTION C
                        ================================================== -->

                        <label class="option-label">

                            <input
                                type="radio"
                                name="answers[<?= (int)$q['question_id'] ?>]"
                                value="C"
                                class="answer-input"
                                data-question="<?= $index ?>"
                            >

                            <strong>C.</strong>

                            <?= htmlspecialchars(
                                $q['option_c']
                            ) ?>

                        </label>


                        <!-- =================================================
                             OPTION D
                        ================================================== -->

                        <label class="option-label">

                            <input
                                type="radio"
                                name="answers[<?= (int)$q['question_id'] ?>]"
                                value="D"
                                class="answer-input"
                                data-question="<?= $index ?>"
                            >

                            <strong>D.</strong>

                            <?= htmlspecialchars(
                                $q['option_d']
                            ) ?>

                        </label>


                        <!-- =================================================
                             NAVIGATION
                        ================================================== -->

                        <div class="navigation">


                            <?php if ($index > 0): ?>

                                <button
                                    type="button"
                                    class="btn btn-secondary previous-btn"
                                    onclick="previousQuestion()"
                                >

                                    <i class="fas fa-arrow-left"></i>

                                    Previous

                                </button>

                            <?php else: ?>

                                <button
                                    type="button"
                                    class="btn btn-secondary"
                                    disabled
                                >

                                    <i class="fas fa-arrow-left"></i>

                                    Previous

                                </button>

                            <?php endif; ?>


                            <?php if (
                                $index <
                                $total_questions - 1
                            ): ?>

                                <button
                                    type="button"
                                    class="btn btn-success next-btn"
                                    onclick="nextQuestion()"
                                >

                                    Next

                                    <i class="fas fa-arrow-right"></i>

                                </button>

                            <?php else: ?>

                                <button
                                    type="submit"
                                    class="btn btn-danger submit-btn"
                                    id="submitExamBtn"
                                >

                                    <i class="fas fa-paper-plane"></i>

                                    Submit Examination

                                </button>

                            <?php endif; ?>


                        </div>


                    </div>

                <?php endforeach; ?>


            </form>

        </div>


        <!-- =================================================
             SIDEBAR
        ================================================== -->

        <div class="col-lg-4">


            <!-- QUESTION NAVIGATION -->

            <div class="question-nav">


                <h5 class="mb-3">

                    <i class="fas fa-list"></i>

                    Questions

                </h5>


                <div>

                    <?php for (
                        $i = 0;
                        $i < $total_questions;
                        $i++
                    ): ?>

                        <button
                            type="button"
                            class="question-number-btn
                            <?= $i === 0 ? 'active' : '' ?>"
                            id="questionBtn<?= $i ?>"
                            onclick="showQuestion(<?= $i ?>)"
                        >

                            <?= $i + 1 ?>

                        </button>

                    <?php endfor; ?>

                </div>


                <hr>


                <div class="small text-muted mb-2">

                    <span
                        style="
                            display:inline-block;
                            width:15px;
                            height:15px;
                            background:#198754;
                            border-radius:3px;
                            margin-right:5px;
                        "
                    ></span>

                    Answered

                </div>


                <div class="small text-muted">

                    <span
                        style="
                            display:inline-block;
                            width:15px;
                            height:15px;
                            background:#f5f5f5;
                            border:1px solid #ddd;
                            border-radius:3px;
                            margin-right:5px;
                        "
                    ></span>

                    Not Answered

                </div>


            </div>


            <!-- =================================================
                 EXAM INFORMATION
            ================================================== -->

            <div class="question-nav mt-3">


                <h6>

                    <i class="fas fa-info-circle"></i>

                    Examination Information

                </h6>


                <hr>


                <div class="info-item">

                    <div class="info-label">
                        Examination
                    </div>

                    <div class="info-value">

                        <?= htmlspecialchars(
                            $exam['exam_title']
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <div class="info-label">
                        Subject
                    </div>

                    <div class="info-value">

                        <?= htmlspecialchars(
                            $exam['subject_name']
                            ?? 'N/A'
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <div class="info-label">
                        Questions
                    </div>

                    <div class="info-value">

                        <?= $total_questions ?>

                    </div>

                </div>


                <div class="info-item">

                    <div class="info-label">
                        Duration
                    </div>

                    <div class="info-value">

                        <?= $duration ?> minutes

                    </div>

                </div>


                <div class="info-item">

                    <div class="info-label">
                        Total Marks
                    </div>

                    <div class="info-value">

                        <?= htmlspecialchars(
                            $exam['total_marks']
                        ) ?>

                    </div>

                </div>


            </div>


        </div>


    </div>

</div>


<script>

/*
|--------------------------------------------------------------------------
| QUESTION VARIABLES
|--------------------------------------------------------------------------
*/

let currentQuestion = 0;

const totalQuestions =
    <?= $total_questions ?>;

const questions =
    document.querySelectorAll(
        '.question-slide'
    );

const buttons =
    document.querySelectorAll(
        '.question-number-btn'
    );


/*
|--------------------------------------------------------------------------
| SHOW QUESTION
|--------------------------------------------------------------------------
*/

function showQuestion(index) {

    if (
        index < 0 ||
        index >= totalQuestions
    ) {
        return;
    }


    questions.forEach(
        function(question) {

            question.classList.remove(
                'active'
            );

        }
    );


    buttons.forEach(
        function(button) {

            button.classList.remove(
                'active'
            );

        }
    );


    questions[index]
        .classList.add('active');


    buttons[index]
        .classList.add('active');


    currentQuestion = index;

}


/*
|--------------------------------------------------------------------------
| NEXT QUESTION
|--------------------------------------------------------------------------
*/

function nextQuestion() {

    if (
        currentQuestion <
        totalQuestions - 1
    ) {

        showQuestion(
            currentQuestion + 1
        );

    }

}


/*
|--------------------------------------------------------------------------
| PREVIOUS QUESTION
|--------------------------------------------------------------------------
*/

function previousQuestion() {

    if (
        currentQuestion > 0
    ) {

        showQuestion(
            currentQuestion - 1
        );

    }

}


/*
|--------------------------------------------------------------------------
| MARK ANSWERED QUESTIONS
|--------------------------------------------------------------------------
*/

document
    .querySelectorAll(
        '.answer-input'
    )
    .forEach(
        function(input) {

            input.addEventListener(
                'change',
                function() {

                    const questionIndex =
                        this.dataset.question;


                    const button =
                        document.getElementById(
                            'questionBtn' +
                            questionIndex
                        );


                    if (button) {

                        button.classList.add(
                            'answered'
                        );

                    }

                }
            );

        }
    );


/*
|--------------------------------------------------------------------------
| CONFIRM SUBMISSION
|--------------------------------------------------------------------------
*/

function confirmSubmit() {

    const answered =
        document.querySelectorAll(
            '.answer-input:checked'
        ).length;


    const unanswered =
        totalQuestions - answered;


    if (unanswered > 0) {

        return confirm(
            "You have " +
            unanswered +
            " unanswered question(s).\n\n" +
            "Are you sure you want to submit this examination?"
        );

    }


    return confirm(
        "You have answered all questions.\n\n" +
        "Are you sure you want to submit your examination?"
    );

}


/*
|--------------------------------------------------------------------------
| FORM SUBMISSION PROTECTION
|--------------------------------------------------------------------------
*/

let examSubmitted = false;

const examForm =
    document.getElementById(
        'examForm'
    );


examForm.addEventListener(
    'submit',
    function(event) {

        if (examSubmitted) {

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | If submission is NOT automatic,
        | ask for confirmation.
        |--------------------------------------------------------------------------
        */

        if (
            !window.examAutoSubmit
        ) {

            if (
                !confirmSubmit()
            ) {

                event.preventDefault();

                return;

            }

        }


        examSubmitted = true;

        const submitButton =
            document.getElementById(
                'submitExamBtn'
            );


        if (submitButton) {

            submitButton.disabled = true;

            submitButton.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> ' +
                'Submitting...';

        }

    }
);


/*
|--------------------------------------------------------------------------
| TIMER
|--------------------------------------------------------------------------
*/

let timeLeft =
    <?= $duration_seconds ?>;


const timerElement =
    document.getElementById(
        'timer'
    );


const timerBox =
    document.getElementById(
        'timerBox'
    );


/*
|--------------------------------------------------------------------------
| FORMAT TIME
|--------------------------------------------------------------------------
*/

function formatTime(seconds) {

    let hours =
        Math.floor(
            seconds / 3600
        );


    let minutes =
        Math.floor(
            (seconds % 3600) / 60
        );


    let secs =
        seconds % 60;


    return (

        String(hours)
            .padStart(2, '0')

        + ":" +

        String(minutes)
            .padStart(2, '0')

        + ":" +

        String(secs)
            .padStart(2, '0')

    );

}


/*
|--------------------------------------------------------------------------
| TIMER UPDATE
|--------------------------------------------------------------------------
*/

function updateTimer() {

    if (timeLeft < 0) {

        return;

    }


    timerElement.innerText =
        formatTime(timeLeft);


    /*
    |--------------------------------------------------------------------------
    | LAST 5 MINUTES
    |--------------------------------------------------------------------------
    */

    if (
        timeLeft <= 300
    ) {

        timerBox.classList.add(
            'timer-warning'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | TIME FINISHED
    |--------------------------------------------------------------------------
    */

    if (timeLeft <= 0) {

        clearInterval(
            timerInterval
        );


        window.examAutoSubmit = true;

        examSubmitted = true;


        alert(
            "Time is up! Your examination will be submitted automatically."
        );


        examForm.submit();

        return;

    }


    timeLeft--;

}


updateTimer();


const timerInterval =
    setInterval(
        updateTimer,
        1000
    );


/*
|--------------------------------------------------------------------------
| PREVENT ACCIDENTAL REFRESH / CLOSE
|--------------------------------------------------------------------------
*/

window.addEventListener(
    'beforeunload',
    function(e) {

        if (examSubmitted) {

            return;

        }


        e.preventDefault();

        e.returnValue = '';

    }
);

</script>


</body>

</html>