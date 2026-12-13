<?php

require_once "../../../config/config.php";
require_once "../../../config/database.php";
require_once "../../../config/session.php";

require_once "../../../includes/functions.php";
require_once "../../../includes/auth.php";


// =====================================================
// GET EXAM ID
// =====================================================

$exam_id = isset($_GET['exam_id'])
    ? (int) $_GET['exam_id']
    : 0;


// =====================================================
// VALIDATE EXAM ID
// =====================================================

if ($exam_id <= 0) {

    header(
        "Location: ../index.php?error="
        . urlencode("Invalid exam ID.")
    );

    exit;
}


// =====================================================
// GET EXAM
// =====================================================

try {

    $stmt = $pdo->prepare("
        SELECT
            e.id,
            e.exam_title,
            e.exam_date,
            e.duration,
            e.total_marks,
            e.status,
            e.subject_id,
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

    $exam = $stmt->fetch(
        PDO::FETCH_ASSOC
    );


    // -------------------------------------------------
    // CHECK EXAM
    // -------------------------------------------------

    if (!$exam) {

        header(
            "Location: ../index.php?error="
            . urlencode("Exam not found.")
        );

        exit;
    }


    // =================================================
    // GET QUESTIONS
    // =================================================

    $stmt = $pdo->prepare("
        SELECT
            q.id,
            q.exam_id,
            q.question,

            o.id AS option_id,
            o.option_a,
            o.option_b,
            o.option_c,
            o.option_d,
            o.correct_answer

        FROM exam_questions q

        LEFT JOIN exam_options o
            ON q.id = o.question_id

        WHERE q.exam_id = ?

        ORDER BY q.id ASC
    ");

    $stmt->execute([
        $exam_id
    ]);

    $questions = $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );


} catch (PDOException $e) {

    die(
        "Database Error: "
        . htmlspecialchars(
            $e->getMessage()
        )
    );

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

        Questions -
        <?= htmlspecialchars(
            $exam['exam_title']
        ) ?>

    </title>


    <!-- =====================================================
         BOOTSTRAP
    ====================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- =====================================================
         FONT AWESOME
    ====================================================== -->

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet"
    >


    <!-- =====================================================
         ADMIN CSS
    ====================================================== -->

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>assets/css/admin.css"
    >


    <style>

        .question-card {

            border: none;

            border-radius: 12px;

            box-shadow:
                0 4px 12px
                rgba(0,0,0,0.08);

            margin-bottom: 20px;

        }


        .question-number {

            width: 42px;

            height: 42px;

            min-width: 42px;

            border-radius: 50%;

            background: #198754;

            color: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: bold;

        }


        .option {

            padding: 12px 15px;

            border: 1px solid #dee2e6;

            border-radius: 8px;

            margin-bottom: 10px;

        }


        .correct-option {

            background: #d1e7dd;

            border-color: #198754;

        }


        .exam-info {

            border: none;

            border-radius: 12px;

            background: #f8f9fa;

        }


        .empty-box {

            border-radius: 12px;

            background: #fff;

            padding: 60px 20px;

            text-align: center;

        }

    </style>

</head>


<body>


<div class="wrapper">


    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

    <?php
    require_once "../../../includes/admin_sidebar.php";
    ?>


    <!-- =====================================================
         MAIN CONTENT
    ====================================================== -->

    <div class="main-content">


        <!-- TOPBAR -->

        <?php
        require_once "../../../includes/admin_topbar.php";
        ?>


        <div class="container-fluid py-4">


            <!-- =================================================
                 HEADER
            ================================================== -->

            <div
                class="d-flex
                       justify-content-between
                       align-items-center
                       flex-wrap
                       gap-3
                       mb-4"
            >


                <div>

                    <h2
                        class="fw-bold
                               mb-1"
                    >

                        <i
                            class="fas
                                   fa-circle-question
                                   text-success"
                        ></i>

                        Exam Questions

                    </h2>


                    <p
                        class="text-muted
                               mb-0"
                    >

                        Manage questions for this examination.

                    </p>

                </div>


                <div
                    class="d-flex
                           gap-2"
                >


                    <!-- BACK -->

                    <a
                        href="../index.php"
                        class="btn
                               btn-outline-secondary"
                    >

                        <i
                            class="fas
                                   fa-arrow-left"
                        ></i>

                        Back to Exams

                    </a>


                    <!-- ADD QUESTION -->

                    <a
                        href="add.php?exam_id=<?= $exam_id ?>"
                        class="btn btn-success"
                    >

                        <i
                            class="fas fa-plus"
                        ></i>

                        Add Question

                    </a>


                </div>

            </div>



            <!-- =================================================
                 SUCCESS MESSAGE
            ================================================== -->

            <?php if (
                isset($_GET['success'])
            ): ?>

                <div
                    class="alert
                           alert-success
                           alert-dismissible
                           fade
                           show"
                >

                    <i
                        class="fas
                               fa-circle-check"
                    ></i>

                    <?= htmlspecialchars(
                        $_GET['success']
                    ) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>



            <!-- =================================================
                 ERROR MESSAGE
            ================================================== -->

            <?php if (
                isset($_GET['error'])
            ): ?>

                <div
                    class="alert
                           alert-danger
                           alert-dismissible
                           fade
                           show"
                >

                    <i
                        class="fas
                               fa-circle-exclamation"
                    ></i>

                    <?= htmlspecialchars(
                        $_GET['error']
                    ) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>



            <!-- =================================================
                 EXAM INFORMATION
            ================================================== -->

            <div
                class="card
                       exam-info
                       mb-4"
            >

                <div class="card-body">


                    <div class="row g-4">


                        <!-- TITLE -->

                        <div class="col-md-5">

                            <small
                                class="text-muted"
                            >

                                Examination

                            </small>


                            <h5
                                class="fw-bold
                                       mb-0"
                            >

                                <?= htmlspecialchars(
                                    $exam['exam_title']
                                ) ?>

                            </h5>

                        </div>



                        <!-- SUBJECT -->

                        <div class="col-md-2">

                            <small
                                class="text-muted"
                            >

                                Subject

                            </small>


                            <div
                                class="fw-semibold"
                            >

                                <?= htmlspecialchars(
                                    $exam['subject_name']
                                    ?? 'N/A'
                                ) ?>

                            </div>

                        </div>



                        <!-- DURATION -->

                        <div class="col-md-2">

                            <small
                                class="text-muted"
                            >

                                Duration

                            </small>


                            <div
                                class="fw-semibold"
                            >

                                <?= (int)
                                    $exam['duration']
                                ?>

                                minutes

                            </div>

                        </div>



                        <!-- MARKS -->

                        <div class="col-md-1">

                            <small
                                class="text-muted"
                            >

                                Marks

                            </small>


                            <div
                                class="fw-semibold"
                            >

                                <?= (int)
                                    $exam['total_marks']
                                ?>

                            </div>

                        </div>



                        <!-- STATUS -->

                        <div class="col-md-2">

                            <small
                                class="text-muted"
                            >

                                Status

                            </small>


                            <div>


                                <?php

                                $status = strtolower(
                                    trim(
                                        $exam['status']
                                        ?? ''
                                    )
                                );

                                ?>


                                <?php if (
                                    $status === 'open'
                                ): ?>

                                    <span
                                        class="badge
                                               bg-success"
                                    >

                                        <i
                                            class="fas
                                                   fa-check-circle"
                                        ></i>

                                        Open

                                    </span>

                                <?php else: ?>

                                    <span
                                        class="badge
                                               bg-secondary"
                                    >

                                        <?= htmlspecialchars(
                                            $exam['status']
                                            ?? 'Closed'
                                        ) ?>

                                    </span>

                                <?php endif; ?>


                            </div>

                        </div>


                    </div>

                </div>

            </div>



            <!-- =================================================
                 QUESTIONS
            ================================================== -->

            <?php if (
                empty($questions)
            ): ?>


                <!-- EMPTY -->

                <div
                    class="card
                           border-0
                           shadow-sm"
                >

                    <div
                        class="empty-box"
                    >


                        <i
                            class="fas
                                   fa-circle-question
                                   fa-4x
                                   text-muted
                                   mb-4"
                        ></i>


                        <h4
                            class="fw-bold"
                        >

                            No Questions Yet

                        </h4>


                        <p
                            class="text-muted
                                   mb-4"
                        >

                            This examination does not
                            have any questions yet.

                        </p>


                        <a
                            href="add.php?exam_id=<?= $exam_id ?>"
                            class="btn btn-success"
                        >

                            <i
                                class="fas fa-plus"
                            ></i>

                            Add First Question

                        </a>


                    </div>

                </div>


            <?php else: ?>


                <?php

                $number = 1;

                foreach (
                    $questions
                    as $q
                ):

                ?>


                    <!-- =================================================
                         QUESTION CARD
                    ================================================== -->

                    <div
                        class="card
                               question-card"
                    >

                        <div class="card-body">


                            <!-- QUESTION HEADER -->

                            <div
                                class="d-flex
                                       align-items-start
                                       gap-3"
                            >


                                <!-- NUMBER -->

                                <div
                                    class="question-number"
                                >

                                    <?= $number ?>

                                </div>


                                <!-- QUESTION -->

                                <div
                                    class="flex-grow-1"
                                >

                                    <h5
                                        class="fw-bold
                                               mb-3"
                                    >

                                        <?= nl2br(
                                            htmlspecialchars(
                                                $q['question']
                                            )
                                        ) ?>

                                    </h5>


                                    <!-- OPTIONS -->

                                    <?php

                                    $options = [

                                        'A' =>
                                            $q['option_a']
                                            ?? '',

                                        'B' =>
                                            $q['option_b']
                                            ?? '',

                                        'C' =>
                                            $q['option_c']
                                            ?? '',

                                        'D' =>
                                            $q['option_d']
                                            ?? ''

                                    ];


                                    $correct =
                                        strtoupper(
                                            trim(
                                                $q[
                                                    'correct_answer'
                                                ]
                                                ?? ''
                                            )
                                        );

                                    ?>


                                    <?php foreach (
                                        $options
                                        as $letter =>
                                        $text
                                    ): ?>


                                        <div
                                            class="option
                                                <?= $correct === $letter
                                                    ? 'correct-option'
                                                    : ''
                                                ?>"
                                        >


                                            <strong>

                                                <?= $letter ?>.

                                            </strong>


                                            <?= htmlspecialchars(
                                                $text
                                            ) ?>


                                            <?php if (
                                                $correct === $letter
                                            ): ?>

                                                <span
                                                    class="badge
                                                           bg-success
                                                           float-end"
                                                >

                                                    <i
                                                        class="fas
                                                               fa-check"
                                                    ></i>

                                                    Correct Answer

                                                </span>

                                            <?php endif; ?>


                                        </div>


                                    <?php endforeach; ?>


                                </div>


                                <!-- ACTIONS -->

                                <div
                                    class="d-flex
                                           gap-1"
                                >


                                    <!-- EDIT -->

                                    <a
                                        href="edit.php?id=<?= (int)$q['id'] ?>&exam_id=<?= $exam_id ?>"
                                        class="btn
                                               btn-sm
                                               btn-outline-primary"
                                        title="Edit Question"
                                    >

                                        <i
                                            class="fas fa-edit"
                                        ></i>

                                    </a>


                                    <!-- DELETE -->

                                    <a
                                        href="delete.php?id=<?= (int)$q['id'] ?>&exam_id=<?= $exam_id ?>"
                                        class="btn
                                               btn-sm
                                               btn-outline-danger"
                                        title="Delete Question"
                                        onclick="return confirm(
                                            'Are you sure you want to delete this question?'
                                        );"
                                    >

                                        <i
                                            class="fas fa-trash"
                                        ></i>

                                    </a>


                                </div>


                            </div>


                        </div>

                    </div>


                <?php

                    $number++;

                endforeach;

                ?>


            <?php endif; ?>


        </div>

    </div>

</div>



<!-- =====================================================
     BOOTSTRAP JS
====================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>