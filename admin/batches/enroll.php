<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// GET BATCH ID
// =====================================================

$batchId = isset($_GET['id']) ? (int) $_GET['id'] : 0;


// =====================================================
// VALIDATE BATCH ID
// =====================================================

if ($batchId <= 0) {

    header("Location: index.php?error=Invalid batch ID.");
    exit;

}


// =====================================================
// GET BATCH
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        id,
        batch_name,
        status
    FROM batches
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $batchId
]);

$batch = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$batch) {

    header("Location: index.php?error=Batch not found.");
    exit;

}


// =====================================================
// CHECK IF BATCH IS OPEN
// =====================================================

if ($batch['status'] !== 'Open') {

    header(
        "Location: view.php?id=" .
        $batchId .
        "&error=This batch is closed."
    );

    exit;

}


// =====================================================
// ENROLL STUDENT
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $studentId = isset($_POST['student_id'])
        ? (int) $_POST['student_id']
        : 0;


    // Validate student

    if ($studentId <= 0) {

        header(
            "Location: enroll.php?id=" .
            $batchId .
            "&error=Please select a student."
        );

        exit;
    }


    // Check student exists

    $studentCheck = $pdo->prepare("
        SELECT id, fullname
        FROM students
        WHERE id = :student_id
        LIMIT 1
    ");

    $studentCheck->execute([
        ':student_id' => $studentId
    ]);

    $student = $studentCheck->fetch(PDO::FETCH_ASSOC);


    if (!$student) {

        header(
            "Location: enroll.php?id=" .
            $batchId .
            "&error=Student not found."
        );

        exit;
    }


    // Check if already enrolled in this batch

    $duplicateCheck = $pdo->prepare("
        SELECT id
        FROM student_enrollments
        WHERE student_id = :student_id
        AND batch_id = :batch_id
        LIMIT 1
    ");

    $duplicateCheck->execute([
        ':student_id' => $studentId,
        ':batch_id'   => $batchId
    ]);


    if ($duplicateCheck->fetch()) {

        header(
            "Location: enroll.php?id=" .
            $batchId .
            "&error=Student is already enrolled in this batch."
        );

        exit;
    }


    // =================================================
    // INSERT ENROLLMENT
    // =================================================

    $insert = $pdo->prepare("
        INSERT INTO student_enrollments
        (
            student_id,
            batch_id
        )
        VALUES
        (
            :student_id,
            :batch_id
        )
    ");

    $insert->execute([
        ':student_id' => $studentId,
        ':batch_id'   => $batchId
    ]);


    // Success

    header(
        "Location: view.php?id=" .
        $batchId .
        "&success=Student enrolled successfully."
    );

    exit;
}


// =====================================================
// GET STUDENTS NOT ALREADY IN THIS BATCH
// =====================================================

$studentStmt = $pdo->prepare("
    SELECT
        s.id,
        s.admission_no,
        s.fullname,
        s.gender,
        s.class,
        s.phone,
        s.status

    FROM students s

    WHERE NOT EXISTS (

        SELECT 1

        FROM student_enrollments se

        WHERE se.student_id = s.id

        AND se.batch_id = :batch_id
    )

    ORDER BY s.fullname ASC
");

$studentStmt->execute([
    ':batch_id' => $batchId
]);

$students = $studentStmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================================
// ERROR MESSAGE
// =====================================================

$error = $_GET['error'] ?? '';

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
        Enroll Student -
        <?= htmlspecialchars($batch['batch_name']) ?>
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

</head>


<body>


<div class="wrapper">


    <!-- SIDEBAR -->

    <?php require_once "../../includes/admin_sidebar.php"; ?>


    <!-- MAIN CONTENT -->

    <div class="main-content">


        <!-- TOPBAR -->

        <?php require_once "../../includes/admin_topbar.php"; ?>


        <!-- CONTENT -->

        <div class="container-fluid py-4">


            <!-- BACK -->

            <div class="mb-3">

                <a
                    href="view.php?id=<?= $batchId ?>"
                    class="btn btn-light"
                >

                    <i class="fas fa-arrow-left"></i>

                    Back to Batch

                </a>

            </div>


            <!-- ERROR -->

            <?php if (!empty($error)): ?>

                <div
                    class="alert alert-danger
                           alert-dismissible fade show"
                >

                    <i class="fas fa-exclamation-circle"></i>

                    <?= htmlspecialchars($error) ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>


            <!-- PAGE HEADER -->

            <div
                class="card border-0 shadow-sm mb-4"
            >

                <div class="card-body">

                    <div
                        class="d-flex
                               justify-content-between
                               align-items-center
                               flex-wrap
                               gap-3"
                    >

                        <div>

                            <h3 class="fw-bold mb-1">

                                <i
                                    class="fas
                                           fa-user-plus
                                           text-success"
                                ></i>

                                Enroll Student

                            </h3>

                            <p class="text-muted mb-0">

                                Add a student to:

                                <strong>

                                    <?= htmlspecialchars(
                                        $batch['batch_name']
                                    ) ?>

                                </strong>

                            </p>

                        </div>


                        <span
                            class="badge bg-success fs-6 px-3 py-2"
                        >

                            <i class="fas fa-folder-open"></i>

                            Open Batch

                        </span>

                    </div>

                </div>

            </div>


            <!-- ENROLL FORM -->

            <div
                class="card border-0 shadow-sm"
            >

                <div
                    class="card-header
                           bg-white
                           py-3"
                >

                    <h5 class="fw-bold mb-0">

                        <i
                            class="fas fa-users
                                   text-success"
                        ></i>

                        Select Student

                    </h5>

                </div>


                <div class="card-body">


                    <?php if (empty($students)): ?>

                        <div
                            class="text-center py-5"
                        >

                            <i
                                class="fas
                                       fa-user-check
                                       text-success"
                                style="font-size:55px;"
                            ></i>

                            <h5 class="mt-3">

                                All Students Are Enrolled

                            </h5>

                            <p class="text-muted">

                                There are no available students
                                to enroll into this batch.

                            </p>


                            <a
                                href="view.php?id=<?= $batchId ?>"
                                class="btn btn-success"
                            >

                                <i class="fas fa-users"></i>

                                View Batch Students

                            </a>

                        </div>


                    <?php else: ?>


                        <form
                            method="POST"
                            action="enroll.php?id=<?= $batchId ?>"
                        >


                            <!-- STUDENT -->

                            <div class="mb-4">

                                <label
                                    for="student_id"
                                    class="form-label fw-bold"
                                >

                                    Student

                                </label>


                                <select
                                    name="student_id"
                                    id="student_id"
                                    class="form-select"
                                    required
                                >

                                    <option value="">

                                        -- Select Student --

                                    </option>


                                    <?php foreach (
                                        $students
                                        as $student
                                    ): ?>

                                        <option
                                            value="<?= (int) $student['id'] ?>"
                                        >

                                            <?= htmlspecialchars(
                                                $student['fullname']
                                            ) ?>

                                            —

                                            <?= htmlspecialchars(
                                                $student[
                                                    'admission_no'
                                                ] ?? 'No Admission No.'
                                            ) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                                <small
                                    class="text-muted"
                                >

                                    Only students who are not already
                                    enrolled in this batch are shown.

                                </small>

                            </div>


                            <!-- STUDENT PREVIEW -->

                            <div
                                class="alert alert-light
                                       border"
                            >

                                <i
                                    class="fas fa-info-circle
                                           text-success"
                                ></i>

                                The selected student will be enrolled
                                into:

                                <strong>

                                    <?= htmlspecialchars(
                                        $batch['batch_name']
                                    ) ?>

                                </strong>

                            </div>


                            <!-- BUTTONS -->

                            <div
                                class="d-flex
                                       gap-2
                                       justify-content-end"
                            >

                                <a
                                    href="view.php?id=<?= $batchId ?>"
                                    class="btn btn-secondary"
                                >

                                    Cancel

                                </a>


                                <button
                                    type="submit"
                                    class="btn btn-success"
                                >

                                    <i
                                        class="fas fa-user-plus"
                                    ></i>

                                    Enroll Student

                                </button>

                            </div>


                        </form>


                    <?php endif; ?>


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