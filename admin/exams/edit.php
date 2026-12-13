<?php

require_once __DIR__ . '/../../config/database.php';

/*
|--------------------------------------------------------------------------
| EDIT EXAM
|--------------------------------------------------------------------------
| File: admin/exams/edit.php
|
| Exams table:
| id
| exam_title
| subject_id
| duration
| total_marks
| exam_date
| status
|
| Subjects table:
| id
| subject_name
| teacher_id
|--------------------------------------------------------------------------
*/


// =========================================================
// GET EXAM ID
// =========================================================

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$exam_id = (int) $_GET['id'];


// =========================================================
// FETCH EXAM
// =========================================================

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            exam_title,
            subject_id,
            duration,
            total_marks,
            exam_date,
            status
        FROM exams
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$exam_id]);

    $exam = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$exam) {
        header("Location: index.php?error=exam_not_found");
        exit;
    }

} catch (PDOException $e) {

    error_log("Edit Exam Fetch Error: " . $e->getMessage());

    die("Unable to load exam information.");

}


// =========================================================
// FETCH SUBJECTS
// =========================================================

try {

    $subjectStmt = $pdo->query("
        SELECT
            id,
            subject_name
        FROM subjects
        ORDER BY subject_name ASC
    ");

    $subjects = $subjectStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("Subject Fetch Error: " . $e->getMessage());

    die("Unable to load subjects.");

}


// =========================================================
// VARIABLES
// =========================================================

$error = '';


// =========================================================
// UPDATE EXAM
// =========================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // -----------------------------------------------------
    // GET FORM DATA
    // -----------------------------------------------------

    $exam_title  = trim($_POST['exam_title'] ?? '');
    $subject_id  = filter_input(
        INPUT_POST,
        'subject_id',
        FILTER_VALIDATE_INT
    );

    $duration = filter_input(
        INPUT_POST,
        'duration',
        FILTER_VALIDATE_INT
    );

    $total_marks = filter_input(
        INPUT_POST,
        'total_marks',
        FILTER_VALIDATE_INT
    );

    $exam_date = trim($_POST['exam_date'] ?? '');

    $status = $_POST['status'] ?? 'Open';


    // -----------------------------------------------------
    // KEEP FORM VALUES
    // -----------------------------------------------------

    $exam['exam_title']  = $exam_title;
    $exam['subject_id']  = $subject_id ?: 0;
    $exam['duration']    = $duration ?: 0;
    $exam['total_marks'] = $total_marks ?: 0;
    $exam['exam_date']   = $exam_date;
    $exam['status']      = $status;


    // =====================================================
    // VALIDATION
    // =====================================================

    if ($exam_title === '') {

        $error = "Exam title is required.";

    } elseif (mb_strlen($exam_title) > 150) {

        $error = "Exam title cannot exceed 150 characters.";

    } elseif (!$subject_id || $subject_id <= 0) {

        $error = "Please select a valid subject.";

    } elseif (!$duration || $duration <= 0) {

        $error = "Duration must be greater than 0 minutes.";

    } elseif (!$total_marks || $total_marks <= 0) {

        $error = "Total marks must be greater than 0.";

    } elseif ($exam_date === '') {

        $error = "Please select the exam date.";

    } elseif (!in_array($status, ['Open', 'Closed'], true)) {

        $error = "Invalid exam status.";

    }


    // =====================================================
    // VALIDATE DATE
    // =====================================================

    if ($error === '') {

        $dateObject = DateTime::createFromFormat(
            'Y-m-d',
            $exam_date
        );

        if (
            !$dateObject ||
            $dateObject->format('Y-m-d') !== $exam_date
        ) {

            $error = "Invalid exam date.";

        }

    }


    // =====================================================
    // CHECK SUBJECT EXISTS
    // =====================================================

    if ($error === '') {

        try {

            $subjectCheck = $pdo->prepare("
                SELECT id
                FROM subjects
                WHERE id = ?
                LIMIT 1
            ");

            $subjectCheck->execute([$subject_id]);

            if (!$subjectCheck->fetch()) {

                $error = "Selected subject does not exist.";

            }

        } catch (PDOException $e) {

            error_log(
                "Subject Validation Error: " .
                $e->getMessage()
            );

            $error = "Unable to validate selected subject.";

        }

    }


    // =====================================================
    // UPDATE DATABASE
    // =====================================================

    if ($error === '') {

        try {

            $pdo->beginTransaction();


            $update = $pdo->prepare("
                UPDATE exams
                SET
                    exam_title = :exam_title,
                    subject_id = :subject_id,
                    duration = :duration,
                    total_marks = :total_marks,
                    exam_date = :exam_date,
                    status = :status
                WHERE id = :id
                LIMIT 1
            ");

            $update->execute([
                ':exam_title'  => $exam_title,
                ':subject_id'  => $subject_id,
                ':duration'    => $duration,
                ':total_marks' => $total_marks,
                ':exam_date'   => $exam_date,
                ':status'      => $status,
                ':id'          => $exam_id
            ]);


            $pdo->commit();


            // -------------------------------------------------
            // SUCCESS REDIRECT
            // -------------------------------------------------

            header(
                "Location: index.php?updated=1"
            );

            exit;


        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log(
                "Exam Update Error: " .
                $e->getMessage()
            );

            $error = "Unable to update exam. Please try again.";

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

    <title>Edit Exam | Admin</title>


    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <style>

        body {
            background: #f4f7f6;
        }

        .page-wrapper {
            max-width: 950px;
            margin: 40px auto;
            padding: 0 15px;
        }

        .page-title {
            font-weight: 700;
        }

        .card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .08);
        }

        .card-header {
            background: #198754;
            color: #fff;
            padding: 20px 24px;
        }

        .card-header h4 {
            margin: 0;
            font-weight: 700;
        }

        .exam-id {
            font-size: 13px;
            opacity: .85;
            margin-top: 3px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            min-height: 46px;
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 .2rem rgba(25, 135, 84, .12);
        }

        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 18px;
        }

        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #198754;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 25px;
        }

    </style>

</head>


<body>


<div class="page-wrapper">


    <!-- PAGE HEADER -->

    <div
        class="d-flex justify-content-between align-items-center mb-4"
    >

        <div>

            <h3 class="page-title mb-1">

                <i class="fas fa-file-pen text-success"></i>

                Edit Exam

            </h3>

            <div class="text-muted">

                Update examination information

            </div>

        </div>


        <a
            href="index.php"
            class="btn btn-secondary"
        >

            <i class="fas fa-arrow-left"></i>

            Back

        </a>

    </div>



    <!-- CARD -->

    <div class="card">


        <!-- HEADER -->

        <div class="card-header">

            <h4>

                <i class="fas fa-pen-to-square"></i>

                Edit Examination

            </h4>

            <div class="exam-id">

                Exam ID:
                <?= htmlspecialchars($exam['id']) ?>

            </div>

        </div>



        <!-- BODY -->

        <div class="card-body p-4">


            <!-- INFO -->

            <div class="info-box">

                <i class="fas fa-circle-info text-success"></i>

                Update the examination details below and click
                <strong>Update Exam</strong> to save changes.

            </div>



            <!-- ERROR -->

            <?php if ($error): ?>

                <div
                    class="alert alert-danger alert-dismissible fade show"
                >

                    <i class="fas fa-circle-exclamation"></i>

                    <?= htmlspecialchars($error) ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>



            <!-- FORM -->

            <form
                method="POST"
                action=""
                autocomplete="off"
            >


                <div class="row g-4">


                    <!-- EXAM TITLE -->

                    <div class="col-12">

                        <label
                            for="exam_title"
                            class="form-label"
                        >

                            Exam Title

                        </label>

                        <input
                            type="text"
                            name="exam_title"
                            id="exam_title"
                            class="form-control"
                            maxlength="150"
                            placeholder="Enter exam title"
                            value="<?= htmlspecialchars(
                                $exam['exam_title'] ?? ''
                            ) ?>"
                            required
                        >

                    </div>



                    <!-- SUBJECT -->

                    <div class="col-md-6">

                        <label
                            for="subject_id"
                            class="form-label"
                        >

                            Subject

                        </label>

                        <select
                            name="subject_id"
                            id="subject_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                -- Select Subject --
                            </option>

                            <?php foreach ($subjects as $subject): ?>

                                <option
                                    value="<?= (int)$subject['id'] ?>"
                                    <?= (
                                        (int)$exam['subject_id']
                                        ===
                                        (int)$subject['id']
                                    )
                                    ? 'selected'
                                    : ''
                                    ?>
                                >

                                    <?= htmlspecialchars(
                                        $subject['subject_name']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>



                    <!-- DURATION -->

                    <div class="col-md-3">

                        <label
                            for="duration"
                            class="form-label"
                        >

                            Duration

                        </label>

                        <div class="input-group">

                            <input
                                type="number"
                                name="duration"
                                id="duration"
                                class="form-control"
                                min="1"
                                max="1440"
                                value="<?= htmlspecialchars(
                                    $exam['duration'] ?? ''
                                ) ?>"
                                required
                            >

                            <span class="input-group-text">
                                min
                            </span>

                        </div>

                    </div>



                    <!-- TOTAL MARKS -->

                    <div class="col-md-3">

                        <label
                            for="total_marks"
                            class="form-label"
                        >

                            Total Marks

                        </label>

                        <input
                            type="number"
                            name="total_marks"
                            id="total_marks"
                            class="form-control"
                            min="1"
                            max="10000"
                            value="<?= htmlspecialchars(
                                $exam['total_marks'] ?? ''
                            ) ?>"
                            required
                        >

                    </div>



                    <!-- EXAM DATE -->

                    <div class="col-md-6">

                        <label
                            for="exam_date"
                            class="form-label"
                        >

                            Exam Date

                        </label>

                        <input
                            type="date"
                            name="exam_date"
                            id="exam_date"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $exam['exam_date'] ?? ''
                            ) ?>"
                            required
                        >

                    </div>



                    <!-- STATUS -->

                    <div class="col-md-6">

                        <label
                            for="status"
                            class="form-label"
                        >

                            Exam Status

                        </label>

                        <select
                            name="status"
                            id="status"
                            class="form-select"
                            required
                        >

                            <option
                                value="Open"
                                <?= (
                                    ($exam['status'] ?? '')
                                    === 'Open'
                                )
                                ? 'selected'
                                : ''
                                ?>
                            >

                                Open

                            </option>

                            <option
                                value="Closed"
                                <?= (
                                    ($exam['status'] ?? '')
                                    === 'Closed'
                                )
                                ? 'selected'
                                : ''
                                ?>
                            >

                                Closed

                            </option>

                        </select>

                    </div>


                </div>



                <!-- BUTTONS -->

                <hr class="my-4">


                <div
                    class="d-flex justify-content-between align-items-center"
                >

                    <a
                        href="index.php"
                        class="btn btn-secondary"
                    >

                        <i class="fas fa-arrow-left"></i>

                        Cancel

                    </a>


                    <button
                        type="submit"
                        class="btn btn-success"
                    >

                        <i class="fas fa-save"></i>

                        Update Exam

                    </button>

                </div>


            </form>


        </div>

    </div>


</div>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>

