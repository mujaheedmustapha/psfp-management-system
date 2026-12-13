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

if ($exam_id <= 0) {
    header(
        "Location: ../index.php?error="
        . urlencode("Invalid exam ID.")
    );
    exit;
}


// =====================================================
// GET EXAM INFORMATION
// =====================================================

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

    $stmt->execute([$exam_id]);

    $exam = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$exam) {

        header(
            "Location: ../index.php?error="
            . urlencode("Exam not found.")
        );

        exit;
    }


} catch (PDOException $e) {

    die(
        "Database Error: "
        . htmlspecialchars($e->getMessage())
    );

}


// =====================================================
// FORM VARIABLES
// =====================================================

$question = "";

$option_a = "";
$option_b = "";
$option_c = "";
$option_d = "";

$correct_answer = "";

$errors = [];


// =====================================================
// PROCESS FORM
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // -------------------------------------------------
    // GET FORM DATA
    // -------------------------------------------------

    $question = trim(
        $_POST['question'] ?? ''
    );

    $option_a = trim(
        $_POST['option_a'] ?? ''
    );

    $option_b = trim(
        $_POST['option_b'] ?? ''
    );

    $option_c = trim(
        $_POST['option_c'] ?? ''
    );

    $option_d = trim(
        $_POST['option_d'] ?? ''
    );

    $correct_answer = strtoupper(
        trim(
            $_POST['correct_answer'] ?? ''
        )
    );


    // -------------------------------------------------
    // VALIDATION
    // -------------------------------------------------

    if ($question === '') {

        $errors[] =
            "Please enter the question.";

    }


    if ($option_a === '') {

        $errors[] =
            "Please enter Option A.";

    }


    if ($option_b === '') {

        $errors[] =
            "Please enter Option B.";

    }


    if ($option_c === '') {

        $errors[] =
            "Please enter Option C.";

    }


    if ($option_d === '') {

        $errors[] =
            "Please enter Option D.";

    }


    if (
        !in_array(
            $correct_answer,
            ['A', 'B', 'C', 'D'],
            true
        )
    ) {

        $errors[] =
            "Please select the correct answer.";

    }


    // -------------------------------------------------
    // SAVE
    // -------------------------------------------------

    if (empty($errors)) {

        try {

            // Start transaction

            $pdo->beginTransaction();


            // =================================================
            // INSERT QUESTION
            // =================================================

            $stmt = $pdo->prepare("
                INSERT INTO exam_questions
                (
                    exam_id,
                    question
                )
                VALUES
                (
                    ?,
                    ?
                )
            ");

            $stmt->execute([
                $exam_id,
                $question
            ]);


            // Get question ID

            $question_id =
                (int) $pdo->lastInsertId();


            if ($question_id <= 0) {

                throw new Exception(
                    "Unable to create question."
                );

            }


            // =================================================
            // INSERT OPTIONS
            // =================================================

            $stmt = $pdo->prepare("
                INSERT INTO exam_options
                (
                    question_id,
                    option_a,
                    option_b,
                    option_c,
                    option_d,
                    correct_answer
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?
                )
            ");

            $stmt->execute([
                $question_id,
                $option_a,
                $option_b,
                $option_c,
                $option_d,
                $correct_answer
            ]);


            // =================================================
            // COMMIT
            // =================================================

            $pdo->commit();


            // Redirect

            header(
                "Location: index.php?exam_id="
                . $exam_id
                . "&success="
                . urlencode(
                    "Question added successfully."
                )
            );

            exit;


        } catch (Throwable $e) {

            // Rollback

            if (
                $pdo->inTransaction()
            ) {

                $pdo->rollBack();

            }


            $errors[] =
                "Database Error: "
                . $e->getMessage();

        }

    }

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
        Add Question -
        <?= htmlspecialchars(
            $exam['exam_title']
        ) ?>
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet"
    >


    <!-- Admin CSS -->

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>assets/css/admin.css"
    >


    <style>

        .question-form-card {

            border: none;

            border-radius: 12px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.08);

        }


        .exam-info {

            background: #f8f9fa;

            border-radius: 10px;

        }


        .option-box {

            border: 1px solid #dee2e6;

            border-radius: 10px;

            padding: 15px;

            margin-bottom: 15px;

            transition: 0.2s;

        }


        .option-box:focus-within {

            border-color: #198754;

            box-shadow:
                0 0 0 0.15rem
                rgba(25,135,84,.12);

        }


        .option-letter {

            width: 38px;

            height: 38px;

            min-width: 38px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: bold;

            background: #198754;

            color: white;

        }


        textarea {

            resize: vertical;

        }


        .correct-box {

            background: #f8f9fa;

            border-radius: 10px;

            padding: 20px;

        }

    </style>

</head>


<body>


<div class="wrapper">


    <!-- =================================================
         SIDEBAR
    ================================================== -->

    <?php
    require_once "../../../includes/admin_sidebar.php";
    ?>


    <!-- =================================================
         MAIN CONTENT
    ================================================== -->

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

                        Add Question

                    </h2>


                    <p
                        class="text-muted
                               mb-0"
                    >

                        Add a new question to this examination.

                    </p>

                </div>


                <a
                    href="index.php?exam_id=<?= $exam_id ?>"
                    class="btn btn-outline-secondary"
                >

                    <i
                        class="fas fa-arrow-left"
                    ></i>

                    Back to Questions

                </a>

            </div>



            <!-- =================================================
                 EXAM INFORMATION
            ================================================== -->

            <div
                class="card
                       exam-info
                       border-0
                       mb-4"
            >

                <div class="card-body">


                    <div class="row g-3">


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


                        <div class="col-md-3">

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


                        <div class="col-md-2">

                            <small
                                class="text-muted"
                            >

                                Total Marks

                            </small>


                            <div
                                class="fw-semibold"
                            >

                                <?= (int)
                                    $exam['total_marks']
                                ?>

                            </div>

                        </div>


                    </div>

                </div>

            </div>



            <!-- =================================================
                 ERRORS
            ================================================== -->

            <?php if (
                !empty($errors)
            ): ?>

                <div
                    class="alert
                           alert-danger"
                >

                    <div
                        class="fw-bold
                               mb-2"
                    >

                        <i
                            class="fas
                                   fa-circle-exclamation"
                        ></i>

                        Please correct the following:

                    </div>


                    <ul
                        class="mb-0"
                    >

                        <?php foreach (
                            $errors
                            as $error
                        ): ?>

                            <li>

                                <?= htmlspecialchars(
                                    $error
                                ) ?>

                            </li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            <?php endif; ?>



            <!-- =================================================
                 FORM
            ================================================== -->

            <div
                class="card
                       question-form-card"
            >


                <div
                    class="card-header
                           bg-white
                           py-3"
                >

                    <h5
                        class="fw-bold
                               mb-0"
                    >

                        <i
                            class="fas
                                   fa-pen-to-square
                                   text-success"
                        ></i>

                        Question Details

                    </h5>

                </div>



                <div class="card-body">


                    <form
                        method="POST"
                        action=""
                    >


                        <!-- =================================================
                             QUESTION
                        ================================================== -->

                        <div class="mb-4">

                            <label
                                class="form-label
                                       fw-bold"
                            >

                                Question

                                <span
                                    class="text-danger"
                                >
                                    *
                                </span>

                            </label>


                            <textarea
                                name="question"
                                class="form-control"
                                rows="4"
                                placeholder="Enter the question here..."
                                required
                            ><?= htmlspecialchars(
                                $question
                            ) ?></textarea>


                            <small
                                class="text-muted"
                            >

                                Write the complete examination
                                question.

                            </small>

                        </div>



                        <!-- =================================================
                             OPTIONS
                        ================================================== -->

                        <h5
                            class="fw-bold
                                   mb-3"
                        >

                            <i
                                class="fas fa-list"
                            ></i>

                            Answer Options

                        </h5>



                        <!-- OPTION A -->

                        <div
                            class="option-box"
                        >

                            <div
                                class="d-flex
                                       align-items-start
                                       gap-3"
                            >

                                <div
                                    class="option-letter"
                                >

                                    A

                                </div>


                                <div
                                    class="flex-grow-1"
                                >

                                    <label
                                        class="form-label
                                               fw-bold"
                                    >

                                        Option A

                                        <span
                                            class="text-danger"
                                        >
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="text"
                                        name="option_a"
                                        class="form-control"
                                        value="<?= htmlspecialchars(
                                            $option_a
                                        ) ?>"
                                        placeholder="Enter option A"
                                        required
                                    >

                                </div>

                            </div>

                        </div>



                        <!-- OPTION B -->

                        <div
                            class="option-box"
                        >

                            <div
                                class="d-flex
                                       align-items-start
                                       gap-3"
                            >

                                <div
                                    class="option-letter"
                                >

                                    B

                                </div>


                                <div
                                    class="flex-grow-1"
                                >

                                    <label
                                        class="form-label
                                               fw-bold"
                                    >

                                        Option B

                                        <span
                                            class="text-danger"
                                        >
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="text"
                                        name="option_b"
                                        class="form-control"
                                        value="<?= htmlspecialchars(
                                            $option_b
                                        ) ?>"
                                        placeholder="Enter option B"
                                        required
                                    >

                                </div>

                            </div>

                        </div>



                        <!-- OPTION C -->

                        <div
                            class="option-box"
                        >

                            <div
                                class="d-flex
                                       align-items-start
                                       gap-3"
                            >

                                <div
                                    class="option-letter"
                                >

                                    C

                                </div>


                                <div
                                    class="flex-grow-1"
                                >

                                    <label
                                        class="form-label
                                               fw-bold"
                                    >

                                        Option C

                                        <span
                                            class="text-danger"
                                        >
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="text"
                                        name="option_c"
                                        class="form-control"
                                        value="<?= htmlspecialchars(
                                            $option_c
                                        ) ?>"
                                        placeholder="Enter option C"
                                        required
                                    >

                                </div>

                            </div>

                        </div>



                        <!-- OPTION D -->

                        <div
                            class="option-box"
                        >

                            <div
                                class="d-flex
                                       align-items-start
                                       gap-3"
                            >

                                <div
                                    class="option-letter"
                                >

                                    D

                                </div>


                                <div
                                    class="flex-grow-1"
                                >

                                    <label
                                        class="form-label
                                               fw-bold"
                                    >

                                        Option D

                                        <span
                                            class="text-danger"
                                        >
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="text"
                                        name="option_d"
                                        class="form-control"
                                        value="<?= htmlspecialchars(
                                            $option_d
                                        ) ?>"
                                        placeholder="Enter option D"
                                        required
                                    >

                                </div>

                            </div>

                        </div>



                        <!-- =================================================
                             CORRECT ANSWER
                        ================================================== -->

                        <div
                            class="correct-box
                                   mt-4
                                   mb-4"
                        >

                            <label
                                class="form-label
                                       fw-bold"
                            >

                                <i
                                    class="fas
                                           fa-check-circle
                                           text-success"
                                ></i>

                                Correct Answer

                                <span
                                    class="text-danger"
                                >
                                    *
                                </span>

                            </label>


                            <select
                                name="correct_answer"
                                class="form-select"
                                required
                            >

                                <option
                                    value=""
                                >

                                    -- Select Correct Answer --

                                </option>


                                <option
                                    value="A"
                                    <?= $correct_answer === 'A'
                                        ? 'selected'
                                        : ''
                                    ?>
                                >

                                    A

                                </option>


                                <option
                                    value="B"
                                    <?= $correct_answer === 'B'
                                        ? 'selected'
                                        : ''
                                    ?>
                                >

                                    B

                                </option>


                                <option
                                    value="C"
                                    <?= $correct_answer === 'C'
                                        ? 'selected'
                                        : ''
                                    ?>
                                >

                                    C

                                </option>


                                <option
                                    value="D"
                                    <?= $correct_answer === 'D'
                                        ? 'selected'
                                        : ''
                                    ?>
                                >

                                    D

                                </option>

                            </select>


                            <small
                                class="text-muted"
                            >

                                Select the letter corresponding
                                to the correct answer.

                            </small>

                        </div>



                        <!-- =================================================
                             BUTTONS
                        ================================================== -->

                        <div
                            class="d-flex
                                   justify-content-end
                                   gap-2"
                        >


                            <a
                                href="index.php?exam_id=<?= $exam_id ?>"
                                class="btn
                                       btn-secondary"
                            >

                                <i
                                    class="fas fa-times"
                                ></i>

                                Cancel

                            </a>


                            <button
                                type="submit"
                                class="btn btn-success"
                            >

                                <i
                                    class="fas fa-save"
                                ></i>

                                Save Question

                            </button>


                        </div>


                    </form>

                </div>

            </div>


        </div>

    </div>

</div>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>