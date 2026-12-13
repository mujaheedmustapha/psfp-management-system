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

$exams = [];
$error = "";


/*
|--------------------------------------------------------------------------
| GET AVAILABLE EXAMS
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->query("
        SELECT
            e.id,
            e.exam_title,
            e.subject_id,
            e.duration,
            e.total_marks,
            e.exam_date,
            e.status,

            s.subject_name,

            (
                SELECT COUNT(*)
                FROM exam_questions eq
                WHERE eq.exam_id = e.id
            ) AS question_count

        FROM exams e

        LEFT JOIN subjects s
            ON e.subject_id = s.id

        WHERE LOWER(TRIM(e.status))
              IN ('active', 'open', 'published')

        ORDER BY e.exam_date ASC, e.id DESC
    ");

    $exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $error = "Unable to load available examinations.";

}


/*
|--------------------------------------------------------------------------
| HELPER: STATUS
|--------------------------------------------------------------------------
*/

function getStatusClass($status)
{
    $status = strtolower(trim($status));

    if ($status === 'active') {
        return 'status-active';
    }

    if ($status === 'open') {
        return 'status-open';
    }

    return 'status-published';
}


function getStatusText($status)
{
    $status = strtolower(trim($status));

    return ucfirst($status);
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
        Available Exams | PSFP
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

            padding: 8px 14px;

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

            max-width: 1200px;

            margin: auto;

            padding: 40px 20px;

        }


        /*
        |--------------------------------------------------------------------------
        | PAGE HEADER
        |--------------------------------------------------------------------------
        */

        .page-header {

            margin-bottom: 30px;

        }


        .page-header h2 {

            color: #087443;

            font-weight: bold;

            margin-bottom: 5px;

        }


        .page-header p {

            color: #777;

            margin: 0;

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

            height: 100%;

            box-shadow:
                0 6px 22px
                rgba(0,0,0,.07);

            border:
                1px solid #e5ebe8;

            transition:
                transform .2s,
                box-shadow .2s;

        }


        .exam-card:hover {

            transform:
                translateY(-4px);

            box-shadow:
                0 12px 30px
                rgba(0,0,0,.11);

        }


        /*
        |--------------------------------------------------------------------------
        | EXAM TOP
        |--------------------------------------------------------------------------
        */

        .exam-top {

            background:
                linear-gradient(
                    135deg,
                    #087443,
                    #075b35
                );

            color: white;

            padding: 25px;

        }


        .exam-icon {

            width: 55px;

            height: 55px;

            border-radius: 12px;

            background:
                rgba(255,255,255,.15);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 24px;

            margin-bottom: 15px;

        }


        .exam-title {

            font-size: 20px;

            font-weight: bold;

            line-height: 1.3;

        }


        .subject-name {

            margin-top: 7px;

            font-size: 14px;

            opacity: .9;

        }


        /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

        .status-badge {

            display: inline-block;

            padding:
                5px 10px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: bold;

            text-transform: uppercase;

            margin-top: 12px;

        }


        .status-active {

            background: #d9f7e8;

            color: #087443;

        }


        .status-open {

            background: #dcecff;

            color: #0d6efd;

        }


        .status-published {

            background: #fff1d6;

            color: #996600;

        }


        /*
        |--------------------------------------------------------------------------
        | EXAM BODY
        |--------------------------------------------------------------------------
        */

        .exam-body {

            padding: 25px;

        }


        .info-row {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 10px 0;

            border-bottom:
                1px solid #eee;

        }


        .info-row:last-child {

            border-bottom: none;

        }


        .info-icon {

            width: 35px;

            height: 35px;

            border-radius: 8px;

            background: #e7f6ef;

            color: #087443;

            display: flex;

            align-items: center;

            justify-content: center;

            flex-shrink: 0;

        }


        .info-label {

            color: #777;

            font-size: 12px;

        }


        .info-value {

            font-size: 14px;

            font-weight: bold;

        }


        /*
        |--------------------------------------------------------------------------
        | START BUTTON
        |--------------------------------------------------------------------------
        */

        .start-btn {

            display: block;

            width: 100%;

            background: #087443;

            color: white;

            text-decoration: none;

            text-align: center;

            padding: 12px;

            border-radius: 8px;

            font-weight: bold;

            margin-top: 20px;

            transition: .2s;

        }


        .start-btn:hover {

            background: #065c35;

            color: white;

        }


        /*
        |--------------------------------------------------------------------------
        | EMPTY STATE
        |--------------------------------------------------------------------------
        */

        .empty-state {

            background: white;

            border-radius: 15px;

            padding: 70px 25px;

            text-align: center;

            box-shadow:
                0 6px 22px
                rgba(0,0,0,.06);

        }


        .empty-icon {

            width: 80px;

            height: 80px;

            border-radius: 50%;

            background: #e7f6ef;

            color: #087443;

            display: flex;

            align-items: center;

            justify-content: center;

            margin: 0 auto 20px;

            font-size: 35px;

        }


        .empty-state h4 {

            font-weight: bold;

            margin-bottom: 8px;

        }


        .empty-state p {

            color: #777;

        }


        /*
        |--------------------------------------------------------------------------
        | ERROR
        |--------------------------------------------------------------------------
        */

        .error-box {

            background: #ffe1e1;

            border:
                1px solid #ffb8b8;

            color: #a40000;

            padding: 18px;

            border-radius: 8px;

            margin-bottom: 25px;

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

            padding: 30px 15px;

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


            .page-header h2 {

                font-size: 24px;

            }


            .brand {

                font-size: 17px;

            }


            .back-btn {

                padding:
                    7px 10px;

            }

        }

    </style>

</head>


<body>


<!-- ==========================================================
     NAVBAR
========================================================== -->

<nav class="navbar-custom">

    <div
        class="container-fluid
               px-4
               py-3"
    >

        <div
            class="d-flex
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
                class="back-btn"
            >

                <i class="fas fa-arrow-left"></i>

                Dashboard

            </a>

        </div>

    </div>

</nav>



<!-- ==========================================================
     PAGE
========================================================== -->

<div class="page">


    <!-- PAGE HEADER -->

    <div class="page-header">

        <h2>

            <i class="fas fa-file-pen"></i>

            Available Examinations

        </h2>

        <p>

            Select an examination below to view its instructions
            and begin your test.

        </p>

    </div>



    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="error-box">

            <i class="fas fa-circle-exclamation"></i>

            <?= htmlspecialchars($error) ?>

        </div>


    <?php elseif (empty($exams)): ?>


        <!-- EMPTY STATE -->

        <div class="empty-state">

            <div class="empty-icon">

                <i class="fas fa-file-circle-question"></i>

            </div>


            <h4>

                No Examinations Available

            </h4>


            <p>

                There are currently no examinations available
                for you to take.

            </p>


            <a
                href="../dashboard.php"
                class="btn btn-success"
            >

                <i class="fas fa-arrow-left"></i>

                Return to Dashboard

            </a>

        </div>


    <?php else: ?>


        <!-- ==================================================
             EXAM LIST
        =================================================== -->

        <div class="row g-4">


            <?php foreach ($exams as $exam): ?>


                <div class="col-md-6 col-lg-4">

                    <div class="exam-card">


                        <!-- EXAM TOP -->

                        <div class="exam-top">

                            <div class="exam-icon">

                                <i
                                    class="fas fa-file-pen"
                                ></i>

                            </div>


                            <div class="exam-title">

                                <?= htmlspecialchars(
                                    $exam['exam_title']
                                ) ?>

                            </div>


                            <div class="subject-name">

                                <i class="fas fa-book"></i>

                                <?= htmlspecialchars(
                                    $exam['subject_name']
                                    ?? 'Subject'
                                ) ?>

                            </div>


                            <span
                                class="status-badge
                                <?= getStatusClass(
                                    $exam['status']
                                ) ?>"
                            >

                                <?= htmlspecialchars(
                                    getStatusText(
                                        $exam['status']
                                    )
                                ) ?>

                            </span>

                        </div>



                        <!-- EXAM BODY -->

                        <div class="exam-body">


                            <!-- QUESTIONS -->

                            <div class="info-row">

                                <div class="info-icon">

                                    <i
                                        class="fas fa-list-ol"
                                    ></i>

                                </div>


                                <div>

                                    <div class="info-label">

                                        Questions

                                    </div>

                                    <div class="info-value">

                                        <?= (int)
                                            $exam['question_count'] ?>

                                    </div>

                                </div>

                            </div>



                            <!-- DURATION -->

                            <div class="info-row">

                                <div class="info-icon">

                                    <i
                                        class="fas fa-clock"
                                    ></i>

                                </div>


                                <div>

                                    <div class="info-label">

                                        Duration

                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $exam['duration']
                                        ) ?>

                                        minutes

                                    </div>

                                </div>

                            </div>



                            <!-- MARKS -->

                            <div class="info-row">

                                <div class="info-icon">

                                    <i
                                        class="fas fa-star"
                                    ></i>

                                </div>


                                <div>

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



                            <!-- DATE -->

                            <div class="info-row">

                                <div class="info-icon">

                                    <i
                                        class="fas fa-calendar"
                                    ></i>

                                </div>


                                <div>

                                    <div class="info-label">

                                        Exam Date

                                    </div>

                                    <div class="info-value">

                                        <?php

                                        if (
                                            !empty(
                                                $exam['exam_date']
                                            )
                                        ) {

                                            echo htmlspecialchars(
                                                date(
                                                    'd M Y',
                                                    strtotime(
                                                        $exam['exam_date']
                                                    )
                                                )
                                            );

                                        } else {

                                            echo "Not specified";

                                        }

                                        ?>

                                    </div>

                                </div>

                            </div>



                            <!-- START -->

                            <?php if (
                                (int)
                                $exam['question_count']
                                > 0
                            ): ?>

                                <a
                                    href="start.php?exam_id=<?= (int)$exam['id'] ?>"
                                    class="start-btn"
                                >

                                    <i
                                        class="fas fa-play"
                                    ></i>

                                    Start Examination

                                </a>

                            <?php else: ?>

                                <button
                                    type="button"
                                    class="btn btn-secondary w-100 mt-3"
                                    disabled
                                >

                                    <i
                                        class="fas fa-ban"
                                    ></i>

                                    No Questions Available

                                </button>

                            <?php endif; ?>


                        </div>

                    </div>

                </div>


            <?php endforeach; ?>


        </div>


    <?php endif; ?>


</div>



<!-- ==========================================================
     FOOTER
========================================================== -->

<footer>

    Premier Science Foundation Programme

    <br>

    <strong>

        Building Future Scientists

    </strong>

</footer>


</body>

</html>
```
