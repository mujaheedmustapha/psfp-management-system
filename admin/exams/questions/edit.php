<?php

require_once "../../../config/config.php";
require_once "../../../config/database.php";
require_once "../../../config/session.php";

require_once "../../../includes/functions.php";
require_once "../../../includes/auth.php";


// ======================================================
// GET QUESTION ID
// ======================================================

$question_id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

$exam_id = isset($_GET['exam_id'])
    ? (int) $_GET['exam_id']
    : 0;


// ======================================================
// VALIDATE QUESTION ID
// ======================================================

if ($question_id <= 0) {

    header(
        "Location: index.php?error=" .
        urlencode("Invalid question ID.")
    );

    exit;
}


// ======================================================
// GET QUESTION
// ======================================================

try {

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

        WHERE q.id = ?

        LIMIT 1
    ");

    $stmt->execute([
        $question_id
    ]);

    $question = $stmt->fetch(PDO::FETCH_ASSOC);


    // --------------------------------------------------
    // QUESTION NOT FOUND
    // --------------------------------------------------

    if (!$question) {

        header(
            "Location: index.php?error=" .
            urlencode("Question not found.")
        );

        exit;
    }


    // --------------------------------------------------
    // GET REAL EXAM ID
    // --------------------------------------------------

    $exam_id = (int) $question['exam_id'];


    // ==================================================
    // GET EXAM
    // ==================================================

    $stmt = $pdo->prepare("
        SELECT
            e.id,
            e.exam_title,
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

        header(
            "Location: ../index.php?error=" .
            urlencode("Exam not found.")
        );

        exit;
    }


} catch (PDOException $e) {

    die(
        "Database Error: " .
        htmlspecialchars(
            $e->getMessage()
        )
    );

}


// ======================================================
// UPDATE QUESTION
// ======================================================

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $question_text = trim(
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


    // ==================================================
    // VALIDATION
    // ==================================================

    if ($question_text === '') {

        $errors[] =
            "Question is required.";

    }

    if ($option_a === '') {

        $errors[] =
            "Option A is required.";

    }

    if ($option_b === '') {

        $errors[] =
            "Option B is required.";

    }

    if ($option_c === '') {

        $errors[] =
            "Option C is required.";

    }

    if ($option_d === '') {

        $errors[] =
            "Option D is required.";

    }

    if (!in_array(
        $correct_answer,
        ['A', 'B', 'C', 'D'],
        true
    )) {

        $errors[] =
            "Please select a valid correct answer.";

    }


    // ==================================================
    // SAVE
    // ==================================================

    if (empty($errors)) {

        try {

            $pdo->beginTransaction();


            // ------------------------------------------
            // UPDATE QUESTION
            // ------------------------------------------

            $stmt = $pdo->prepare("
                UPDATE exam_questions

                SET question = ?

                WHERE id = ?
            ");

            $stmt->execute([
                $question_text,
                $question_id
            ]);


            // ------------------------------------------
            // CHECK OPTIONS
            // ------------------------------------------

            if (!empty($question['option_id'])) {

                // --------------------------------------
                // UPDATE EXISTING OPTIONS
                // --------------------------------------

                $stmt = $pdo->prepare("
                    UPDATE exam_options

                    SET
                        option_a = ?,
                        option_b = ?,
                        option_c = ?,
                        option_d = ?,
                        correct_answer = ?

                    WHERE question_id = ?
                ");

                $stmt->execute([

                    $option_a,
                    $option_b,
                    $option_c,
                    $option_d,
                    $correct_answer,
                    $question_id

                ]);

            } else {

                // --------------------------------------
                // CREATE OPTIONS IF MISSING
                // --------------------------------------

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

                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([

                    $question_id,
                    $option_a,
                    $option_b,
                    $option_c,
                    $option_d,
                    $correct_answer

                ]);

            }


            $pdo->commit();


            // ------------------------------------------
            // SUCCESS
            // ------------------------------------------

            header(
                "Location: index.php?exam_id=" .
                $exam_id .
                "&success=" .
                urlencode(
                    "Question updated successfully."
                )
            );

            exit;


        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {

                $pdo->rollBack();

            }

            $errors[] =
                "Database Error: " .
                $e->getMessage();

        }

    }


    // Keep submitted values in form

    $question['question'] =
        $question_text;

    $question['option_a'] =
        $option_a;

    $question['option_b'] =
        $option_b;

    $question['option_c'] =
        $option_c;

    $question['option_d'] =
        $option_d;

    $question['correct_answer'] =
        $correct_answer;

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
        Edit Question - PSFP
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

        body {
            background: #f4f6f9;
        }

        .form-card {

            border: none;

            border-radius: 12px;

            box-shadow:
                0 4px 15px
                rgba(0, 0, 0, 0.08);

        }

        .option-label {

            font-weight: 600;

        }

        .correct-box {

            border: 2px solid #198754;

            background: #f0fff7;

        }

        textarea {

            min-height: 140px;

            resize: vertical;

        }

    </style>

</head>


<body>


<div class="wrapper">


    <!-- ==================================================
         SIDEBAR
    =================================================== -->

    <?php

    require_once "../../../includes/admin_sidebar.php";

    ?>


    <!-- ==================================================
         MAIN CONTENT
    =================================================== -->

    <div class="main-content">


        <?php

        require_once "../../../includes/admin_topbar.php";

        ?>


        <div class="container-fluid py-4">


            <!-- ==================================================
                 HEADER
            =================================================== -->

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
                        class="fw-bold mb-1"
                    >

                        <i
                            class="fas
                                   fa-pen-to-square
                                   text-success"
                        ></i>

                        Edit Question

                    </h2>


                    <p
                        class="text-muted mb-0"
                    >

                        Update this examination question.

                    </p>

                </div>


                <a
                    href="index.php?exam_id=<?= $exam_id ?>"
                    class="btn
                           btn-outline-secondary"
                >

                    <i
                        class="fas fa-arrow-left"
                    ></i>

                    Back to Questions

                </a>

            </div>



            <!-- ==================================================
                 EXAM INFORMATION
            =================================================== -->

            <div
                class="alert
                       alert-success
                       mb-4"
            >

                <strong>

                    Examination:

                </strong>

                <?= htmlspecialchars(
                    $exam['exam_title']
                ) ?>


                <?php if (
                    !empty($exam['subject_name'])
                ): ?>

                    &nbsp; | &nbsp;

                    <strong>

                        Subject:

                    </strong>

                    <?= htmlspecialchars(
                        $exam['subject_name']
                    ) ?>

                <?php endif; ?>

            </div>



            <!-- ==================================================
                 ERRORS
            =================================================== -->

            <?php if (!empty($errors)): ?>

                <div
                    class="alert
                           alert-danger"
                >

                    <strong>
                        Please correct the following:
                    </strong>

                    <ul class="mb-0 mt-2">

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



            <!-- ==================================================
                 FORM
            =================================================== -->

            <div
                class="card
                       form-card"
            >

                <div class="card-body p-4">


                    <form
                        method="POST"
                        action=""
                    >


                        <!-- ======================================
                             QUESTION
                        ======================================= -->

                        <div class="mb-4">

                            <label
                                class="form-label
                                       fw-bold"
                            >

                                Question

                                <span class="text-danger">
                                    *
                                </span>

                            </label>


                            <textarea
                                name="question"
                                class="form-control"
                                required
                                placeholder="Enter the examination question..."
                            ><?= htmlspecialchars(
                                $question['question']
                            ) ?></textarea>

                        </div>



                        <!-- ======================================
                             OPTIONS
                        ======================================= -->

                        <div class="row g-4">


                            <!-- OPTION A -->

                            <div class="col-md-6">

                                <label
                                    class="form-label
                                           option-label"
                                >

                                    Option A

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="text"
                                    name="option_a"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $question['option_a']
                                        ?? ''
                                    ) ?>"
                                    required
                                >

                            </div>



                            <!-- OPTION B -->

                            <div class="col-md-6">

                                <label
                                    class="form-label
                                           option-label"
                                >

                                    Option B

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="text"
                                    name="option_b"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $question['option_b']
                                        ?? ''
                                    ) ?>"
                                    required
                                >

                            </div>



                            <!-- OPTION C -->

                            <div class="col-md-6">

                                <label
                                    class="form-label
                                           option-label"
                                >

                                    Option C

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="text"
                                    name="option_c"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $question['option_c']
                                        ?? ''
                                    ) ?>"
                                    required
                                >

                            </div>



                            <!-- OPTION D -->

                            <div class="col-md-6">

                                <label
                                    class="form-label
                                           option-label"
                                >

                                    Option D

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="text"
                                    name="option_d"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $question['option_d']
                                        ?? ''
                                    ) ?>"
                                    required
                                >

                            </div>


                        </div>



                        <!-- ======================================
                             CORRECT ANSWER
                        ======================================= -->

                        <div class="mt-4">


                            <label
                                class="form-label
                                       fw-bold"
                            >

                                Correct Answer

                                <span class="text-danger">
                                    *
                                </span>

                            </label>


                            <div
                                class="row
                                       g-2"
                            >


                                <?php

                                $answers = [
                                    'A',
                                    'B',
                                    'C',
                                    'D'
                                ];

                                foreach (
                                    $answers
                                    as $answer
                                ):

                                    $checked =
                                        strtoupper(
                                            $question[
                                                'correct_answer'
                                            ] ?? ''
                                        )
                                        === $answer;

                                ?>


                                    <div
                                        class="col-6
                                               col-md-3"
                                    >

                                        <label
                                            class="border
                                                   rounded
                                                   p-3
                                                   w-100
                                                   text-center
                                                   <?= $checked
                                                       ? 'correct-box'
                                                       : ''
                                                   ?>"
                                        >

                                            <input
                                                type="radio"
                                                name="correct_answer"
                                                value="<?= $answer ?>"
                                                <?= $checked
                                                    ? 'checked'
                                                    : ''
                                                ?>
                                                required
                                            >

                                            <strong>

                                                Option
                                                <?= $answer ?>

                                            </strong>

                                        </label>

                                    </div>


                                <?php endforeach; ?>


                            </div>

                        </div>



                        <!-- ======================================
                             BUTTONS
                        ======================================= -->

                        <div
                            class="d-flex
                                   justify-content-end
                                   gap-2
                                   mt-5"
                        >


                            <a
                                href="index.php?exam_id=<?= $exam_id ?>"
                                class="btn
                                       btn-secondary"
                            >

                                <i
                                    class="fas
                                           fa-xmark"
                                ></i>

                                Cancel

                            </a>


                            <button
                                type="submit"
                                class="btn btn-success"
                            >

                                <i
                                    class="fas
                                           fa-save"
                                ></i>

                                Update Question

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