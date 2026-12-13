```php
<?php

session_start();

/*
|--------------------------------------------------------------------------
| DATABASE CONNECTION
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../../config/database.php';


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
| GET EXAM ID
|--------------------------------------------------------------------------
*/

$exam_id = isset($_GET['exam_id'])
    ? (int) $_GET['exam_id']
    : 0;


if ($exam_id <= 0) {

    header("Location: ../dashboard.php");

    exit;

}


$error = "";

$exam = null;

$question_count = 0;

$existing_result = null;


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

    $stmt->execute([
        $exam_id
    ]);

    $exam = $stmt->fetch(PDO::FETCH_ASSOC);


    /*
    |--------------------------------------------------------------------------
    | CHECK EXAM
    |--------------------------------------------------------------------------
    */

    if (!$exam) {

        $error =
            "The examination you selected does not exist.";

    }


    /*
    |--------------------------------------------------------------------------
    | CHECK EXAM STATUS
    |--------------------------------------------------------------------------
    */

    if (
        $exam &&
        $error === ""
    ) {

        $status = strtolower(
            trim($exam['status'] ?? '')
        );


        if (
            !in_array(
                $status,
                [
                    'open',
                    'active',
                    'published'
                ],
                true
            )
        ) {

            $error =
                "This examination is not currently available.";

        }

    }


    /*
    |--------------------------------------------------------------------------
    | COUNT QUESTIONS
    |--------------------------------------------------------------------------
    */

    if (
        $exam &&
        $error === ""
    ) {

        $stmt = $pdo->prepare("
            SELECT COUNT(*)

            FROM exam_questions

            WHERE exam_id = ?
        ");

        $stmt->execute([
            $exam_id
        ]);

        $question_count =
            (int) $stmt->fetchColumn();


        /*
        |--------------------------------------------------------------------------
        | CHECK QUESTIONS
        |--------------------------------------------------------------------------
        */

        if ($question_count <= 0) {

            $error =
                "There are no questions available for this examination yet.";

        }

    }


    /*
    |--------------------------------------------------------------------------
    | CHECK IF STUDENT ALREADY TOOK EXAM
    |--------------------------------------------------------------------------
    |
    | We check exam_results.
    |
    | If a record exists:
    |
    | Student has already completed the examination.
    |
    */

    if (
        $exam &&
        $error === ""
    ) {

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

    }


} catch (PDOException $e) {

    $error =
        "Database Error: " .
        $e->getMessage();

}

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

        <?= $exam
            ? htmlspecialchars(
                $exam['exam_title']
            )
            : 'Start Examination'
        ?>

        | PSFP

    </title>


    <!-- ==========================================================
         BOOTSTRAP
    =========================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- ==========================================================
         FONT AWESOME
    =========================================================== -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >


    <style>

        /*
        |--------------------------------------------------------------------------
        | GLOBAL
        |--------------------------------------------------------------------------
        */

        * {

            box-sizing: border-box;

        }


        body {

            margin: 0;

            min-height: 100vh;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #f4f7f5;

            color: #222;

        }


        /*
        |--------------------------------------------------------------------------
        | NAVBAR
        |--------------------------------------------------------------------------
        */

        .navbar-custom {

            background: #087443;

            min-height: 70px;

            box-shadow:
                0 2px 10px
                rgba(0,0,0,.10);

        }


        .brand {

            color: white;

            text-decoration: none;

            font-size: 21px;

            font-weight: bold;

        }


        .brand:hover {

            color: white;

        }


        .back-btn {

            color: white;

            text-decoration: none;

            border:
                1px solid
                rgba(255,255,255,.5);

            padding:
                8px 14px;

            border-radius: 6px;

            font-size: 14px;

        }


        .back-btn:hover {

            background: white;

            color: #087443;

        }


        /*
        |--------------------------------------------------------------------------
        | PAGE
        |--------------------------------------------------------------------------
        */

        .page {

            max-width: 900px;

            margin: auto;

            padding:
                40px 20px;

        }


        /*
        |--------------------------------------------------------------------------
        | EXAM CARD
        |--------------------------------------------------------------------------
        */

        .exam-card {

            background: white;

            border-radius: 15px;

            overflow: hidden;

            box-shadow:
                0 8px 25px
                rgba(0,0,0,.08);

        }


        /*
        |--------------------------------------------------------------------------
        | EXAM HEADER
        |--------------------------------------------------------------------------
        */

        .exam-header {

            background: #087443;

            color: white;

            padding: 30px;

            text-align: center;

        }


        .exam-icon {

            width: 70px;

            height: 70px;

            border-radius: 50%;

            background:
                rgba(255,255,255,.15);

            display: flex;

            align-items: center;

            justify-content: center;

            margin:
                0 auto 15px;

            font-size: 30px;

        }


        .exam-title {

            font-size: 28px;

            font-weight: bold;

            margin-bottom: 8px;

        }


        .subject {

            font-size: 16px;

            opacity: .9;

        }


        /*
        |--------------------------------------------------------------------------
        | BODY
        |--------------------------------------------------------------------------
        */

        .exam-body {

            padding: 30px;

        }


        /*
        |--------------------------------------------------------------------------
        | INFORMATION CARDS
        |--------------------------------------------------------------------------
        */

        .info-card {

            background: #f4f7f5;

            border-radius: 10px;

            padding: 18px;

            height: 100%;

        }


        .info-icon {

            color: #087443;

            font-size: 22px;

            margin-bottom: 8px;

        }


        .info-label {

            color: #777;

            font-size: 13px;

            margin-bottom: 3px;

        }


        .info-value {

            font-size: 18px;

            font-weight: bold;

        }


        /*
        |--------------------------------------------------------------------------
        | INSTRUCTIONS
        |--------------------------------------------------------------------------
        */

        .instructions {

            background: #fff8e6;

            border-left:
                4px solid
                #d99a00;

            border-radius: 6px;

            padding: 20px;

            margin-top: 25px;

        }


        .instructions h5 {

            color: #8a6500;

            margin-bottom: 12px;

        }


        .instructions ul {

            margin-bottom: 0;

            padding-left: 20px;

        }


        .instructions li {

            margin-bottom: 8px;

            color: #555;

        }


        /*
        |--------------------------------------------------------------------------
        | ALREADY COMPLETED
        |--------------------------------------------------------------------------
        */

        .completed-box {

            background: #e8f7ee;

            border:
                1px solid
                #b7e4c7;

            border-left:
                5px solid
                #198754;

            border-radius: 8px;

            padding: 20px;

            margin-top: 25px;

        }


        .completed-box h5 {

            color: #146c43;

            font-weight: bold;

            margin-bottom: 10px;

        }


        .completed-box p {

            color: #555;

            margin-bottom: 5px;

        }


        /*
        |--------------------------------------------------------------------------
        | START SECTION
        |--------------------------------------------------------------------------
        */

        .start-section {

            text-align: center;

            margin-top: 30px;

            padding-top: 25px;

            border-top:
                1px solid
                #eee;

        }


        /*
        |--------------------------------------------------------------------------
        | START BUTTON
        |--------------------------------------------------------------------------
        */

        .start-btn {

            display: inline-block;

            background: #087443;

            color: white;

            text-decoration: none;

            border: none;

            padding:
                14px 35px;

            border-radius: 8px;

            font-size: 17px;

            font-weight: bold;

            cursor: pointer;

            transition: .2s;

        }


        .start-btn:hover {

            background: #065c35;

            color: white;

            transform:
                translateY(-1px);

        }


        /*
        |--------------------------------------------------------------------------
        | RESULT BUTTON
        |--------------------------------------------------------------------------
        */

        .result-btn {

            display: inline-block;

            background: #198754;

            color: white;

            text-decoration: none;

            border: none;

            padding:
                14px 30px;

            border-radius: 8px;

            font-size: 17px;

            font-weight: bold;

            transition: .2s;

        }


        .result-btn:hover {

            background: #146c43;

            color: white;

            transform:
                translateY(-1px);

        }


        /*
        |--------------------------------------------------------------------------
        | CANCEL BUTTON
        |--------------------------------------------------------------------------
        */

        .cancel-btn {

            display: inline-block;

            margin-left: 10px;

            background: #6c757d;

            color: white;

            text-decoration: none;

            padding:
                14px 25px;

            border-radius: 8px;

            font-weight: bold;

        }


        .cancel-btn:hover {

            background: #555;

            color: white;

        }


        /*
        |--------------------------------------------------------------------------
        | ERROR
        |--------------------------------------------------------------------------
        */

        .error-box {

            background: #ffe1e1;

            border:
                1px solid
                #ffb8b8;

            color: #a40000;

            padding: 20px;

            border-radius: 8px;

            margin-bottom: 20px;

            text-align: center;

        }


        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        footer {

            text-align: center;

            color: #777;

            font-size: 13px;

            padding: 25px;

        }


        /*
        |--------------------------------------------------------------------------
        | MOBILE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 600px) {

            .page {

                padding:
                    25px 15px;

            }


            .exam-header {

                padding:
                    25px 15px;

            }


            .exam-title {

                font-size: 22px;

            }


            .exam-body {

                padding: 20px;

            }


            .cancel-btn {

                margin-left: 0;

                margin-top: 10px;

                width: 100%;

            }


            .start-btn,
            .result-btn {

                width: 100%;

            }

        }

    </style>

</head>


<body>


<!-- ==============================================================
     NAVBAR
================================================================ -->

<nav class="navbar-custom">

    <div
        class="
            container-fluid
            px-4
            py-3
        "
    >

        <div
            class="
                d-flex
                justify-content-between
                align-items-center
            "
        >


            <!-- BRAND -->

            <a
                href="../dashboard.php"
                class="brand"
            >

                <i class="fas fa-flask"></i>

                PSFP Student Portal

            </a>



            <!-- DASHBOARD -->

            <a
                href="../dashboard.php"
                class="back-btn"
            >

                <i class="fas fa-arrow-left"></i>

                Dashboard

            </a>


        </div>

    </div>

</nav>



<!-- ==============================================================
     PAGE
================================================================ -->

<div class="page">


<?php if ($error !== ""): ?>


    <!-- ==========================================================
         ERROR
    =========================================================== -->

    <div class="error-box">

        <i
            class="
                fas
                fa-circle-exclamation
                fa-lg
            "
        ></i>

        <div class="mt-2">

            <strong>

                <?= htmlspecialchars($error) ?>

            </strong>

        </div>


        <div class="mt-3">

            <a
                href="../dashboard.php"
                class="btn btn-secondary"
            >

                <i class="fas fa-arrow-left"></i>

                Return to Dashboard

            </a>

        </div>

    </div>


<?php else: ?>


    <!-- ==========================================================
         EXAM CARD
    =========================================================== -->

    <div class="exam-card">


        <!-- ======================================================
             HEADER
        ======================================================= -->

        <div class="exam-header">


            <div class="exam-icon">

                <?php if ($existing_result): ?>

                    <i class="fas fa-circle-check"></i>

                <?php else: ?>

                    <i class="fas fa-file-pen"></i>

                <?php endif; ?>

            </div>


            <div class="exam-title">

                <?= htmlspecialchars(
                    $exam['exam_title']
                ) ?>

            </div>


            <div class="subject">

                <i class="fas fa-book"></i>

                <?= htmlspecialchars(
                    $exam['subject_name']
                    ?? 'Subject'
                ) ?>

            </div>


        </div>



        <!-- ======================================================
             BODY
        ======================================================= -->

        <div class="exam-body">


            <!-- ==================================================
                 EXAM INFORMATION
            =================================================== -->

            <div class="row g-3">


                <!-- DURATION -->

                <div class="col-6 col-md-3">

                    <div class="info-card">

                        <div class="info-icon">

                            <i
                                class="
                                    fas
                                    fa-clock
                                "
                            ></i>

                        </div>


                        <div class="info-label">

                            Duration

                        </div>


                        <div class="info-value">

                            <?= htmlspecialchars(
                                $exam['duration']
                            ) ?>

                            mins

                        </div>

                    </div>

                </div>



                <!-- QUESTIONS -->

                <div class="col-6 col-md-3">

                    <div class="info-card">

                        <div class="info-icon">

                            <i
                                class="
                                    fas
                                    fa-list-ol
                                "
                            ></i>

                        </div>


                        <div class="info-label">

                            Questions

                        </div>


                        <div class="info-value">

                            <?= $question_count ?>

                        </div>

                    </div>

                </div>



                <!-- TOTAL MARKS -->

                <div class="col-6 col-md-3">

                    <div class="info-card">

                        <div class="info-icon">

                            <i
                                class="
                                    fas
                                    fa-star
                                "
                            ></i>

                        </div>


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



                <!-- STATUS -->

                <div class="col-6 col-md-3">

                    <div class="info-card">

                        <div class="info-icon">

                            <?php if (
                                $existing_result
                            ): ?>

                                <i
                                    class="
                                        fas
                                        fa-circle-check
                                    "
                                ></i>

                            <?php else: ?>

                                <i
                                    class="
                                        fas
                                        fa-circle-check
                                    "
                                ></i>

                            <?php endif; ?>

                        </div>


                        <div class="info-label">

                            Status

                        </div>


                        <div
                            class="
                                info-value
                                text-success
                            "
                        >

                            <?php if (
                                $existing_result
                            ): ?>

                                Completed

                            <?php else: ?>

                                Available

                            <?php endif; ?>

                        </div>

                    </div>

                </div>


            </div>



            <?php if (!$existing_result): ?>


                <!-- ==================================================
                     INSTRUCTIONS
                =================================================== -->

                <div class="instructions">


                    <h5>

                        <i
                            class="
                                fas
                                fa-circle-info
                            "
                        ></i>

                        Examination Instructions

                    </h5>


                    <ul>


                        <li>

                            Make sure you have a stable
                            internet connection before
                            starting the examination.

                        </li>


                        <li>

                            Once you start the examination,
                            the timer will begin counting down.

                        </li>


                        <li>

                            Answer all questions carefully.

                        </li>


                        <li>

                            Do not refresh or close the
                            examination page while taking
                            the examination.

                        </li>


                        <li>

                            Make sure you submit your answers
                            before the time expires.

                        </li>


                        <li>

                            Once submitted, you will not be
                            allowed to take this examination
                            again.

                        </li>


                    </ul>

                </div>



                <!-- ==================================================
                     START SECTION
                =================================================== -->

                <div class="start-section">


                    <p class="text-muted mb-3">

                        Are you ready to begin?

                    </p>


                    <a
                        href="exam.php?exam_id=<?= (int) $exam['id'] ?>"
                        class="start-btn"
                        onclick="return confirmStart();"
                    >

                        <i class="fas fa-play"></i>

                        Start Examination

                    </a>


                    <a
                        href="../dashboard.php"
                        class="cancel-btn"
                    >

                        <i
                            class="
                                fas
                                fa-arrow-left
                            "
                        ></i>

                        Cancel

                    </a>


                </div>


            <?php else: ?>


                <!-- ==================================================
                     ALREADY COMPLETED
                =================================================== -->

                <div class="completed-box">


                    <h5>

                        <i
                            class="
                                fas
                                fa-circle-check
                            "
                        ></i>

                        Examination Already Completed

                    </h5>


                    <p>

                        You have already taken this examination.

                    </p>


                    <p>

                        You cannot take the same examination
                        more than once.

                    </p>


                    <?php if (
                        !empty(
                            $existing_result['taken_at']
                        )
                    ): ?>

                        <p class="small">

                            <strong>
                                Submitted:
                            </strong>

                            <?= date(
                                "d M Y, h:i A",
                                strtotime(
                                    $existing_result[
                                        'taken_at'
                                    ]
                                )
                            ) ?>

                        </p>

                    <?php endif; ?>


                    <p class="small mb-0">

                        <strong>
                            Score:
                        </strong>

                        <?= htmlspecialchars(
                            $existing_result['score']
                        ) ?>

                        &nbsp; | &nbsp;

                        <strong>
                            Grade:
                        </strong>

                        <?= htmlspecialchars(
                            $existing_result['grade']
                        ) ?>

                    </p>


                </div>



                <!-- ==================================================
                     RESULT SECTION
                =================================================== -->

                <div class="start-section">


                    <p class="text-muted mb-3">

                        Your result is already available.

                    </p>


                    <a
                        href="
                            result.php?exam_id=
                            <?= (int) $exam['id'] ?>
                        "
                        class="result-btn"
                    >

                        <i
                            class="
                                fas
                                fa-chart-column
                            "
                        ></i>

                        View Result

                    </a>


                    <a
                        href="../dashboard.php"
                        class="cancel-btn"
                    >

                        <i
                            class="
                                fas
                                fa-arrow-left
                            "
                        ></i>

                        Dashboard

                    </a>


                </div>


            <?php endif; ?>


        </div>

    </div>


<?php endif; ?>


</div>



<!-- ==============================================================
     FOOTER
================================================================ -->

<footer>

    Premier Science Foundation Programme

    <br>

    <strong>

        Building Future Scientists

    </strong>

</footer>



<!-- ==============================================================
     JAVASCRIPT
================================================================ -->

<script>


/*
|--------------------------------------------------------------------------
| START EXAM CONFIRMATION
|--------------------------------------------------------------------------
*/

function confirmStart() {

    return confirm(

        "Are you ready to start this examination?\n\n" +

        "Once you click OK:\n" +

        "• The examination will begin.\n" +

        "• The timer will start.\n" +

        "• You will not be allowed to take this examination again " +
        "after submission.\n\n" +

        "Click OK to start."

    );

}


</script>


</body>

</html>
```
