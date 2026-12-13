```php
<?php

session_start();

require_once "../../config/database.php";


/*
|--------------------------------------------------------------------------
| CHECK STUDENT LOGIN
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION['student_logged_in']) ||
    $_SESSION['student_logged_in'] !== true ||
    !isset($_SESSION['student_id'])
) {
    header("Location: ../login.php");
    exit;
}

$student_id = (int) $_SESSION['student_id'];


/*
|--------------------------------------------------------------------------
| CHECK EXAM ID
|--------------------------------------------------------------------------
*/

if (
    !isset($_GET['exam_id']) ||
    !is_numeric($_GET['exam_id'])
) {
    die("Invalid examination ID.");
}

$exam_id = (int) $_GET['exam_id'];

if ($exam_id <= 0) {
    die("Invalid examination ID.");
}


/*
|--------------------------------------------------------------------------
| GET STUDENT INFORMATION
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            admission_no,
            fullname,
            class,
            gender,
            passport,
            status
        FROM students
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([
        $student_id
    ]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        die("Student account not found.");
    }

} catch (PDOException $e) {

    die(
        "Database Error: " .
        htmlspecialchars($e->getMessage())
    );

}


/*
|--------------------------------------------------------------------------
| GET EXAM INFORMATION
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            e.id,
            e.exam_title,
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

    $stmt->execute([
        $exam_id
    ]);

    $exam = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$exam) {
        die("Examination not found.");
    }

} catch (PDOException $e) {

    die(
        "Database Error: " .
        htmlspecialchars($e->getMessage())
    );

}


/*
|--------------------------------------------------------------------------
| GET STUDENT RESULT
|--------------------------------------------------------------------------
*/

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

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
        die(
            "You have not taken this examination yet."
        );
    }

} catch (PDOException $e) {

    die(
        "Database Error: " .
        htmlspecialchars($e->getMessage())
    );

}


/*
|--------------------------------------------------------------------------
| COUNT TOTAL QUESTIONS
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM exam_questions
        WHERE exam_id = ?
    ");

    $stmt->execute([
        $exam_id
    ]);

    $total_questions = (int) $stmt->fetchColumn();

} catch (PDOException $e) {

    die(
        "Database Error: " .
        htmlspecialchars($e->getMessage())
    );

}


/*
|--------------------------------------------------------------------------
| COUNT ANSWERED QUESTIONS
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM exam_answers
        WHERE student_id = ?
        AND exam_id = ?
        AND selected_answer IS NOT NULL
        AND selected_answer != ''
    ");

    $stmt->execute([
        $student_id,
        $exam_id
    ]);

    $answered_questions = (int) $stmt->fetchColumn();

} catch (PDOException $e) {

    $answered_questions = 0;

}


/*
|--------------------------------------------------------------------------
| COUNT CORRECT ANSWERS
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM exam_answers
        WHERE student_id = ?
        AND exam_id = ?
        AND is_correct = 1
    ");

    $stmt->execute([
        $student_id,
        $exam_id
    ]);

    $correct_answers = (int) $stmt->fetchColumn();

} catch (PDOException $e) {

    $correct_answers = 0;

}


/*
|--------------------------------------------------------------------------
| CALCULATE TOTAL MARKS
|--------------------------------------------------------------------------
*/

$score = (float) ($result['score'] ?? 0);

$total_marks = (float) ($exam['total_marks'] ?? 0);


/*
|--------------------------------------------------------------------------
| FALLBACK TOTAL MARKS
|--------------------------------------------------------------------------
*/

if ($total_marks <= 0) {

    $total_marks = $total_questions;

}


/*
|--------------------------------------------------------------------------
| CALCULATE PERCENTAGE
|--------------------------------------------------------------------------
*/

$percentage = 0;

if ($total_marks > 0) {

    $percentage =
        ($score / $total_marks) * 100;

}


/*
|--------------------------------------------------------------------------
| LIMIT PERCENTAGE
|--------------------------------------------------------------------------
*/

if ($percentage > 100) {
    $percentage = 100;
}

if ($percentage < 0) {
    $percentage = 0;
}

$percentage = round(
    $percentage,
    2
);


/*
|--------------------------------------------------------------------------
| GRADE
|--------------------------------------------------------------------------
*/

$grade = strtoupper(
    trim($result['grade'] ?? '')
);


/*
|--------------------------------------------------------------------------
| GRADE MESSAGE
|--------------------------------------------------------------------------
*/

switch ($grade) {

    case "A":
        $grade_message =
            "Excellent Performance!";
        break;

    case "B":
        $grade_message =
            "Very Good Performance!";
        break;

    case "C":
        $grade_message =
            "Good Performance!";
        break;

    case "D":
        $grade_message =
            "Fair Performance. Keep improving.";
        break;

    case "E":
        $grade_message =
            "You passed. Keep improving.";
        break;

    default:
        $grade_message =
            "You need to improve your performance.";
        break;

}


/*
|--------------------------------------------------------------------------
| GRADE COLOR
|--------------------------------------------------------------------------
*/

$grade_class = "grade-f";

if ($grade === "A") {

    $grade_class = "grade-a";

} elseif ($grade === "B") {

    $grade_class = "grade-b";

} elseif ($grade === "C") {

    $grade_class = "grade-c";

} elseif ($grade === "D") {

    $grade_class = "grade-d";

} elseif ($grade === "E") {

    $grade_class = "grade-e";

}


/*
|--------------------------------------------------------------------------
| DATE SUBMITTED
|--------------------------------------------------------------------------
*/

$submitted_date = "";

if (!empty($result['taken_at'])) {

    $timestamp = strtotime(
        $result['taken_at']
    );

    if ($timestamp !== false) {

        $submitted_date = date(
            "d M Y, h:i A",
            $timestamp
        );

    }

}


/*
|--------------------------------------------------------------------------
| PASSPORT PATH
|--------------------------------------------------------------------------
*/

$passport = trim(
    $student['passport'] ?? ''
);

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
        Examination Result - PSFP
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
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


        /*
        |--------------------------------------------------------------------------
        | TOPBAR
        |--------------------------------------------------------------------------
        */

        .topbar {

            background: #087443;

            color: white;

            padding: 17px 25px;

            box-shadow:
                0 2px 10px
                rgba(0,0,0,.10);

        }


        .brand {

            color: white;

            text-decoration: none;

            font-size: 20px;

            font-weight: bold;

        }


        .brand:hover {

            color: white;

        }


        /*
        |--------------------------------------------------------------------------
        | CONTAINER
        |--------------------------------------------------------------------------
        */

        .result-container {

            max-width: 950px;

            margin: 35px auto;

            padding:
                0 15px 40px;

        }


        /*
        |--------------------------------------------------------------------------
        | RESULT CARD
        |--------------------------------------------------------------------------
        */

        .result-card {

            background: white;

            border-radius: 16px;

            overflow: hidden;

            box-shadow:
                0 7px 25px
                rgba(0,0,0,.08);

        }


        /*
        |--------------------------------------------------------------------------
        | RESULT HEADER
        |--------------------------------------------------------------------------
        */

        .result-header {

            background:
                linear-gradient(
                    135deg,
                    #087443,
                    #065d36
                );

            color: white;

            text-align: center;

            padding: 35px 20px;

        }


        .result-icon {

            width: 75px;

            height: 75px;

            margin:
                0 auto 15px;

            border-radius: 50%;

            background:
                rgba(255,255,255,.15);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 35px;

        }


        .result-header h2 {

            margin: 0;

            font-size: 28px;

            font-weight: bold;

        }


        .result-header p {

            margin:
                8px 0 0;

            opacity: .9;

        }


        /*
        |--------------------------------------------------------------------------
        | STUDENT INFO
        |--------------------------------------------------------------------------
        */

        .student-section {

            padding: 25px;

            border-bottom:
                1px solid #eee;

        }


        .student-photo {

            width: 90px;

            height: 90px;

            object-fit: cover;

            border-radius: 10px;

            border:
                2px solid #ddd;

        }


        .student-placeholder {

            width: 90px;

            height: 90px;

            border-radius: 10px;

            background: #e8f5ef;

            color: #087443;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 35px;

        }


        .student-name {

            color: #087443;

            font-size: 23px;

            font-weight: bold;

        }


        .student-meta {

            color: #666;

            margin-top: 5px;

            font-size: 14px;

        }


        /*
        |--------------------------------------------------------------------------
        | EXAM INFO
        |--------------------------------------------------------------------------
        */

        .exam-section {

            text-align: center;

            padding: 25px;

            border-bottom:
                1px solid #eee;

        }


        .exam-title {

            color: #333;

            font-size: 21px;

            font-weight: bold;

        }


        .subject-name {

            color: #777;

            margin-top: 5px;

        }


        /*
        |--------------------------------------------------------------------------
        | SCORE
        |--------------------------------------------------------------------------
        */

        .score-section {

            text-align: center;

            padding: 30px 20px;

        }


        .score {

            color: #087443;

            font-size: 58px;

            font-weight: bold;

            line-height: 1;

        }


        .score-label {

            color: #777;

            margin-top: 8px;

        }


        .percentage {

            font-size: 25px;

            font-weight: bold;

            color: #555;

            margin-top: 15px;

        }


        /*
        |--------------------------------------------------------------------------
        | GRADE
        |--------------------------------------------------------------------------
        */

        .grade {

            width: 105px;

            height: 105px;

            margin:
                20px auto;

            border-radius: 50%;

            color: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 45px;

            font-weight: bold;

        }


        .grade-a {

            background: #087443;

        }


        .grade-b {

            background: #198754;

        }


        .grade-c {

            background: #0d6efd;

        }


        .grade-d {

            background: #f39c12;

        }


        .grade-e {

            background: #6c757d;

        }


        .grade-f {

            background: #dc3545;

        }


        .grade-message {

            font-size: 19px;

            font-weight: bold;

            color: #087443;

        }


        /*
        |--------------------------------------------------------------------------
        | STATISTICS
        |--------------------------------------------------------------------------
        */

        .statistics {

            padding:
                0 25px 25px;

        }


        .stat-card {

            background: #f7f9f8;

            border-radius: 10px;

            padding: 18px;

            text-align: center;

            height: 100%;

        }


        .stat-icon {

            color: #087443;

            font-size: 23px;

            margin-bottom: 8px;

        }


        .stat-number {

            font-size: 23px;

            font-weight: bold;

        }


        .stat-label {

            color: #777;

            font-size: 13px;

        }


        /*
        |--------------------------------------------------------------------------
        | DETAILS
        |--------------------------------------------------------------------------
        */

        .details {

            padding: 25px;

            border-top:
                1px solid #eee;

        }


        .detail-item {

            background: #f8f9fa;

            border-radius: 9px;

            padding: 15px;

            margin-bottom: 15px;

            height: calc(100% - 15px);

        }


        .detail-label {

            color: #777;

            font-size: 13px;

            margin-bottom: 5px;

        }


        .detail-value {

            font-size: 16px;

            font-weight: bold;

            color: #333;

        }


        /*
        |--------------------------------------------------------------------------
        | COMPLETED NOTICE
        |--------------------------------------------------------------------------
        */

        .completed-notice {

            margin:
                0 25px 25px;

            padding: 15px;

            background: #e8f5ef;

            border:
                1px solid #b9e3ce;

            color: #087443;

            border-radius: 8px;

            text-align: center;

        }


        /*
        |--------------------------------------------------------------------------
        | BUTTONS
        |--------------------------------------------------------------------------
        */

        .buttons {

            padding: 25px;

            text-align: center;

            border-top:
                1px solid #eee;

        }


        .btn-green {

            background: #087443;

            color: white;

            border: none;

            padding:
                11px 22px;

            border-radius: 7px;

        }


        .btn-green:hover {

            background: #065d36;

            color: white;

        }


        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        .footer {

            text-align: center;

            color: #777;

            font-size: 13px;

            margin-top: 25px;

        }


        /*
        |--------------------------------------------------------------------------
        | MOBILE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 600px) {

            .topbar {

                padding:
                    15px;

            }


            .result-container {

                margin-top: 20px;

            }


            .result-header {

                padding:
                    28px 15px;

            }


            .result-header h2 {

                font-size: 23px;

            }


            .student-section {

                padding:
                    20px;

            }


            .student-name {

                font-size: 20px;

            }


            .score {

                font-size: 48px;

            }


            .buttons .btn {

                width: 100%;

                margin:
                    5px 0 !important;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | PRINT
        |--------------------------------------------------------------------------
        */

        @media print {

            body {

                background: white;

            }


            .topbar,

            .buttons,

            .footer {

                display: none !important;

            }


            .result-container {

                margin: 0;

                padding: 0;

                max-width: 100%;

            }


            .result-card {

                box-shadow: none;

                border:
                    1px solid #ddd;

            }


            .result-header {

                -webkit-print-color-adjust: exact;

                print-color-adjust: exact;

            }


            .grade {

                -webkit-print-color-adjust: exact;

                print-color-adjust: exact;

            }

        }

    </style>

</head>


<body>


<!-- ==========================================================
     TOPBAR
=========================================================== -->

<div class="topbar">

    <div
        class="container-fluid
               d-flex
               justify-content-between
               align-items-center"
    >

        <a
            href="../dashboard.php"
            class="brand"
        >

            <i class="fas fa-flask"></i>

            PSFP Student Portal

        </a>


        <a
            href="../dashboard.php"
            class="btn btn-light btn-sm"
        >

            <i class="fas fa-home"></i>

            Dashboard

        </a>

    </div>

</div>



<!-- ==========================================================
     RESULT CONTAINER
=========================================================== -->

<div class="result-container">


    <div class="result-card">


        <!-- ======================================================
             RESULT HEADER
        ======================================================= -->

        <div class="result-header">

            <div class="result-icon">

                <i class="fas fa-circle-check"></i>

            </div>


            <h2>

                Examination Completed

            </h2>


            <p>

                Your examination result has been
                successfully recorded.

            </p>

        </div>



        <!-- ======================================================
             STUDENT INFORMATION
        ======================================================= -->

        <div class="student-section">

            <div class="row align-items-center">


                <div class="col-auto">

                    <?php if ($passport !== ''): ?>

                        <img
                            src="../../uploads/students/<?= htmlspecialchars($passport) ?>"
                            alt="Student Passport"
                            class="student-photo"
                        >

                    <?php else: ?>

                        <div class="student-placeholder">

                            <i class="fas fa-user"></i>

                        </div>

                    <?php endif; ?>

                </div>


                <div class="col">

                    <div class="student-name">

                        <?= htmlspecialchars(
                            $student['fullname']
                        ) ?>

                    </div>


                    <div class="student-meta">

                        <i class="fas fa-id-card"></i>

                        Admission No:

                        <strong>

                            <?= htmlspecialchars(
                                $student['admission_no']
                            ) ?>

                        </strong>

                    </div>


                    <?php if (!empty($student['class'])): ?>

                        <div class="student-meta">

                            <i class="fas fa-school"></i>

                            Class:

                            <strong>

                                <?= htmlspecialchars(
                                    $student['class']
                                ) ?>

                            </strong>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>



        <!-- ======================================================
             EXAM INFORMATION
        ======================================================= -->

        <div class="exam-section">

            <div class="exam-title">

                <?= htmlspecialchars(
                    $exam['exam_title']
                ) ?>

            </div>


            <?php if (!empty($exam['subject_name'])): ?>

                <div class="subject-name">

                    <i class="fas fa-book"></i>

                    <?= htmlspecialchars(
                        $exam['subject_name']
                    ) ?>

                </div>

            <?php endif; ?>

        </div>



        <!-- ======================================================
             SCORE
        ======================================================= -->

        <div class="score-section">

            <div class="score">

                <?= htmlspecialchars(
                    rtrim(
                        rtrim(
                            number_format(
                                $score,
                                2,
                                '.',
                                ''
                            ),
                            '0'
                        ),
                        '.'
                    )
                ) ?>

                /

                <?= htmlspecialchars(
                    rtrim(
                        rtrim(
                            number_format(
                                $total_marks,
                                2,
                                '.',
                                ''
                            ),
                            '0'
                        ),
                        '.'
                    )
                ) ?>

            </div>


            <div class="score-label">

                Total Score

            </div>


            <div class="percentage">

                <?= htmlspecialchars(
                    $percentage
                ) ?>%

            </div>


            <div class="grade <?= $grade_class ?>">

                <?= htmlspecialchars(
                    $grade
                ) ?>

            </div>


            <div class="grade-message">

                <?= htmlspecialchars(
                    $grade_message
                ) ?>

            </div>

        </div>



        <!-- ======================================================
             STATISTICS
        ======================================================= -->

        <div class="statistics">

            <div class="row g-3">


                <!-- QUESTIONS -->

                <div class="col-6 col-md-4">

                    <div class="stat-card">

                        <div class="stat-icon">

                            <i class="fas fa-list-ol"></i>

                        </div>

                        <div class="stat-number">

                            <?= $total_questions ?>

                        </div>

                        <div class="stat-label">

                            Total Questions

                        </div>

                    </div>

                </div>


                <!-- ANSWERED -->

                <div class="col-6 col-md-4">

                    <div class="stat-card">

                        <div class="stat-icon">

                            <i class="fas fa-pen"></i>

                        </div>

                        <div class="stat-number">

                            <?= $answered_questions ?>

                        </div>

                        <div class="stat-label">

                            Answered

                        </div>

                    </div>

                </div>


                <!-- CORRECT -->

                <div class="col-6 col-md-4">

                    <div class="stat-card">

                        <div class="stat-icon">

                            <i class="fas fa-check-circle"></i>

                        </div>

                        <div class="stat-number">

                            <?= $correct_answers ?>

                        </div>

                        <div class="stat-label">

                            Correct Answers

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- ======================================================
             COMPLETED NOTICE
        ======================================================= -->

        <div class="completed-notice">

            <i class="fas fa-lock"></i>

            <strong>

                Examination Completed

            </strong>

            <br>

            <small>

                You have already taken this examination.
                You cannot take the same examination again.

            </small>

        </div>



        <!-- ======================================================
             DETAILS
        ======================================================= -->

        <div class="details">

            <div class="row">


                <!-- EXAMINATION -->

                <div class="col-md-6">

                    <div class="detail-item">

                        <div class="detail-label">

                            Examination

                        </div>

                        <div class="detail-value">

                            <?= htmlspecialchars(
                                $exam['exam_title']
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- SUBJECT -->

                <div class="col-md-6">

                    <div class="detail-item">

                        <div class="detail-label">

                            Subject

                        </div>

                        <div class="detail-value">

                            <?= htmlspecialchars(
                                $exam['subject_name']
                                ?? 'N/A'
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- TOTAL QUESTIONS -->

                <div class="col-md-6">

                    <div class="detail-item">

                        <div class="detail-label">

                            Total Questions

                        </div>

                        <div class="detail-value">

                            <?= $total_questions ?>

                        </div>

                    </div>

                </div>


                <!-- TOTAL MARKS -->

                <div class="col-md-6">

                    <div class="detail-item">

                        <div class="detail-label">

                            Total Marks

                        </div>

                        <div class="detail-value">

                            <?= htmlspecialchars(
                                $total_marks
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- SCORE -->

                <div class="col-md-6">

                    <div class="detail-item">

                        <div class="detail-label">

                            Score

                        </div>

                        <div class="detail-value">

                            <?= htmlspecialchars(
                                $score
                            ) ?>

                            /

                            <?= htmlspecialchars(
                                $total_marks
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- PERCENTAGE -->

                <div class="col-md-6">

                    <div class="detail-item">

                        <div class="detail-label">

                            Percentage

                        </div>

                        <div class="detail-value">

                            <?= htmlspecialchars(
                                $percentage
                            ) ?>%

                        </div>

                    </div>

                </div>


                <!-- GRADE -->

                <div class="col-md-6">

                    <div class="detail-item">

                        <div class="detail-label">

                            Grade

                        </div>

                        <div class="detail-value">

                            <?= htmlspecialchars(
                                $grade
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- DATE -->

                <div class="col-md-6">

                    <div class="detail-item">

                        <div class="detail-label">

                            Date Submitted

                        </div>

                        <div class="detail-value">

                            <?= htmlspecialchars(
                                $submitted_date
                            ) ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- ======================================================
             BUTTONS
        ======================================================= -->

        <div class="buttons">

            <a
                href="../dashboard.php"
                class="btn btn-secondary me-2"
            >

                <i class="fas fa-arrow-left"></i>

                Student Dashboard

            </a>


            <button
                type="button"
                onclick="window.print()"
                class="btn btn-green"
            >

                <i class="fas fa-print"></i>

                Print Result

            </button>

        </div>


    </div>


    <!-- FOOTER -->

    <div class="footer">

        <strong>
            PREMIER SCIENCE FOUNDATION PROGRAMME
        </strong>

        <br>

        Building Future Scientists

        <br>

        &copy; <?= date('Y') ?> PSFP.
        All Rights Reserved.

    </div>


</div>


</body>

</html>
