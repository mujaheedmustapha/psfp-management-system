<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// VARIABLES
// =====================================================

$exam_title  = '';
$subject_id  = '';
$duration    = '';
$total_marks = '';
$exam_date   = date('Y-m-d');
$status      = 'Open';

$errors = [];


// =====================================================
// GET SUBJECTS
// =====================================================

try {

    $stmt = $pdo->query("
        SELECT id, subject_name
        FROM subjects
        ORDER BY subject_name ASC
    ");

    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $subjects = [];

    $errors[] =
        "Unable to load subjects: "
        . $e->getMessage();
}


// =====================================================
// FORM SUBMISSION
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // -------------------------------------------------
    // GET FORM DATA
    // -------------------------------------------------

    $exam_title = trim(
        $_POST['exam_title'] ?? ''
    );

    $subject_id = (int) (
        $_POST['subject_id'] ?? 0
    );

    $duration = (int) (
        $_POST['duration'] ?? 0
    );

    $total_marks = (int) (
        $_POST['total_marks'] ?? 0
    );

    $exam_date = trim(
        $_POST['exam_date'] ?? ''
    );

    $status = $_POST['status'] ?? 'Open';


    // -------------------------------------------------
    // VALIDATION
    // -------------------------------------------------

    if ($exam_title === '') {

        $errors[] =
            "Exam title is required.";

    }


    if ($subject_id <= 0) {

        $errors[] =
            "Please select a subject.";

    }


    if ($duration <= 0) {

        $errors[] =
            "Duration must be greater than 0 minutes.";

    }


    if ($total_marks <= 0) {

        $errors[] =
            "Total marks must be greater than 0.";

    }


    if ($exam_date === '') {

        $errors[] =
            "Exam date is required.";

    }


    if (
        !in_array(
            $status,
            ['Open', 'Closed'],
            true
        )
    ) {

        $errors[] =
            "Invalid exam status.";

    }


    // -------------------------------------------------
    // CHECK SUBJECT
    // -------------------------------------------------

    if ($subject_id > 0) {

        try {

            $checkSubject = $pdo->prepare("
                SELECT id
                FROM subjects
                WHERE id = ?
                LIMIT 1
            ");

            $checkSubject->execute([
                $subject_id
            ]);

            $subjectExists =
                $checkSubject->fetch(
                    PDO::FETCH_ASSOC
                );


            if (!$subjectExists) {

                $errors[] =
                    "Selected subject does not exist.";

            }

        } catch (PDOException $e) {

            $errors[] =
                "Subject verification error: "
                . $e->getMessage();

        }

    }


    // =================================================
    // CREATE EXAM
    // =================================================

    if (empty($errors)) {

        try {

            $sql = "
                INSERT INTO exams
                (
                    exam_title,
                    subject_id,
                    duration,
                    total_marks,
                    exam_date,
                    status
                )

                VALUES
                (
                    :exam_title,
                    :subject_id,
                    :duration,
                    :total_marks,
                    :exam_date,
                    :status
                )
            ";


            $stmt = $pdo->prepare($sql);


            $stmt->execute([

                ':exam_title' =>
                    $exam_title,

                ':subject_id' =>
                    $subject_id,

                ':duration' =>
                    $duration,

                ':total_marks' =>
                    $total_marks,

                ':exam_date' =>
                    $exam_date,

                ':status' =>
                    $status

            ]);


            // -------------------------------------------------
            // SUCCESS
            // -------------------------------------------------

            header(
                "Location: index.php?success="
                . urlencode(
                    "Exam created successfully."
                )
            );

            exit;


        } catch (PDOException $e) {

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
        Add Exam - PSFP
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

        .form-card {

            border: 0;

            border-radius: 12px;

        }


        .form-label {

            font-weight: 600;

        }


        .required {

            color: #dc3545;

        }


        .page-icon {

            width: 50px;

            height: 50px;

            border-radius: 12px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            background: #e8f5e9;

            color: #198754;

            font-size: 22px;

        }


        .error-box {

            border-left: 5px solid #dc3545;

        }

    </style>

</head>


<body>


<div class="wrapper">


    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

    <?php

    require_once
        "../../includes/admin_sidebar.php";

    ?>


    <div class="main-content">


        <!-- =================================================
             TOPBAR
        ================================================== -->

        <?php

        require_once
            "../../includes/admin_topbar.php";

        ?>


        <!-- =================================================
             MAIN CONTENT
        ================================================== -->

        <div class="container-fluid py-4">


            <!-- =================================================
                 PAGE HEADER
            ================================================== -->

            <div
                class="d-flex
                       justify-content-between
                       align-items-center
                       flex-wrap
                       gap-3
                       mb-4"
            >


                <div
                    class="d-flex
                           align-items-center
                           gap-3"
                >

                    <div class="page-icon">

                        <i class="fas fa-plus"></i>

                    </div>


                    <div>

                        <h2
                            class="fw-bold
                                   mb-1"
                        >

                            Add New Exam

                        </h2>


                        <p
                            class="text-muted
                                   mb-0"
                        >

                            Create a new PSFP CBT examination.

                        </p>

                    </div>

                </div>


                <a
                    href="index.php"
                    class="btn btn-outline-secondary"
                >

                    <i class="fas fa-arrow-left"></i>

                    Back to Exams

                </a>

            </div>



            <!-- =================================================
                 ERROR MESSAGE
            ================================================== -->

            <?php if (!empty($errors)): ?>

                <div
                    class="alert
                           alert-danger
                           error-box"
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


                    <ul class="mb-0">

                        <?php foreach (
                            $errors as $error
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
                 FORM CARD
            ================================================== -->

            <div
                class="card
                       form-card
                       shadow-sm"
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
                                   fa-file-circle-plus
                                   text-success"
                        ></i>

                        Examination Details

                    </h5>

                </div>


                <div class="card-body">


                    <form
                        method="POST"
                        action=""
                    >


                        <div class="row g-4">


                            <!-- =================================
                                 EXAM TITLE
                            ================================== -->

                            <div class="col-md-8">

                                <label
                                    for="exam_title"
                                    class="form-label"
                                >

                                    Exam Title

                                    <span class="required">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="text"
                                    id="exam_title"
                                    name="exam_title"
                                    class="form-control form-control-lg"
                                    value="<?= htmlspecialchars(
                                        $exam_title
                                    ) ?>"
                                    placeholder="e.g. Week 2 Chemistry CBT"
                                    required
                                >


                                <div
                                    class="form-text"
                                >

                                    Enter a clear name
                                    for this examination.

                                </div>

                            </div>



                            <!-- =================================
                                 SUBJECT
                            ================================== -->

                            <div class="col-md-4">

                                <label
                                    for="subject_id"
                                    class="form-label"
                                >

                                    Subject

                                    <span class="required">
                                        *
                                    </span>

                                </label>


                                <select
                                    id="subject_id"
                                    name="subject_id"
                                    class="form-select form-select-lg"
                                    required
                                >

                                    <option value="">

                                        -- Select Subject --

                                    </option>


                                    <?php foreach (
                                        $subjects
                                        as $subject
                                    ): ?>

                                        <option
                                            value="<?= (int)
                                                $subject['id'] ?>"
                                            <?= (
                                                (int)
                                                $subject_id
                                                ===
                                                (int)
                                                $subject['id']
                                            )
                                            ? 'selected'
                                            : ''
                                            ?>
                                        >

                                            <?= htmlspecialchars(
                                                $subject[
                                                    'subject_name'
                                                ]
                                            ) ?>

                                        </option>

                                    <?php endforeach; ?>


                                </select>


                                <?php if (
                                    empty($subjects)
                                ): ?>

                                    <div
                                        class="text-danger
                                               small
                                               mt-2"
                                    >

                                        No subjects found.

                                    </div>

                                <?php endif; ?>


                            </div>



                            <!-- =================================
                                 DURATION
                            ================================== -->

                            <div class="col-md-4">

                                <label
                                    for="duration"
                                    class="form-label"
                                >

                                    Duration

                                    <span class="required">
                                        *
                                    </span>

                                </label>


                                <div
                                    class="input-group
                                           input-group-lg"
                                >

                                    <input
                                        type="number"
                                        id="duration"
                                        name="duration"
                                        class="form-control"
                                        value="<?= htmlspecialchars(
                                            $duration
                                        ) ?>"
                                        min="1"
                                        placeholder="30"
                                        required
                                    >


                                    <span
                                        class="input-group-text"
                                    >

                                        Minutes

                                    </span>

                                </div>

                            </div>



                            <!-- =================================
                                 TOTAL MARKS
                            ================================== -->

                            <div class="col-md-4">

                                <label
                                    for="total_marks"
                                    class="form-label"
                                >

                                    Total Marks

                                    <span class="required">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="number"
                                    id="total_marks"
                                    name="total_marks"
                                    class="form-control form-control-lg"
                                    value="<?= htmlspecialchars(
                                        $total_marks
                                    ) ?>"
                                    min="1"
                                    placeholder="20"
                                    required
                                >

                            </div>



                            <!-- =================================
                                 EXAM DATE
                            ================================== -->

                            <div class="col-md-4">

                                <label
                                    for="exam_date"
                                    class="form-label"
                                >

                                    Exam Date

                                    <span class="required">
                                        *
                                    </span>

                                </label>


                                <input
                                    type="date"
                                    id="exam_date"
                                    name="exam_date"
                                    class="form-control form-control-lg"
                                    value="<?= htmlspecialchars(
                                        $exam_date
                                    ) ?>"
                                    required
                                >

                            </div>



                            <!-- =================================
                                 STATUS
                            ================================== -->

                            <div class="col-md-4">

                                <label
                                    for="status"
                                    class="form-label"
                                >

                                    Exam Status

                                </label>


                                <select
                                    id="status"
                                    name="status"
                                    class="form-select form-select-lg"
                                >

                                    <option
                                        value="Open"
                                        <?= $status === 'Open'
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >

                                        Open

                                    </option>


                                    <option
                                        value="Closed"
                                        <?= $status === 'Closed'
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >

                                        Closed

                                    </option>

                                </select>

                            </div>


                        </div>



                        <hr class="my-4">



                        <!-- =================================
                             BUTTONS
                        ================================== -->

                        <div
                            class="d-flex
                                   justify-content-end
                                   gap-2"
                        >

                            <a
                                href="index.php"
                                class="btn
                                       btn-outline-secondary
                                       btn-lg"
                            >

                                <i
                                    class="fas fa-xmark"
                                ></i>

                                Cancel

                            </a>


                            <button
                                type="submit"
                                class="btn
                                       btn-success
                                       btn-lg"
                            >

                                <i
                                    class="fas fa-save"
                                ></i>

                                Create Exam

                            </button>

                        </div>


                    </form>


                </div>

            </div>


        </div>

    </div>

</div>



<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>