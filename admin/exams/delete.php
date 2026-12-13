<?php

require_once __DIR__ . '/../../config/database.php';

/*
|--------------------------------------------------------------------------
| PSFP ADMIN - DELETE EXAM
|--------------------------------------------------------------------------
| File:
| admin/exams/delete.php
|
| URL:
| delete.php?id=1
|
| Tables used:
| exams
| subjects
|--------------------------------------------------------------------------
*/


// =========================================================
// GET EXAM ID
// =========================================================

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {

    header("Location: index.php?error=invalid_exam");

    exit;
}

$exam_id = (int) $_GET['id'];


// =========================================================
// FETCH EXAM INFORMATION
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
            ON s.id = e.subject_id
        WHERE e.id = ?
        LIMIT 1
    ");

    $stmt->execute([$exam_id]);

    $exam = $stmt->fetch(PDO::FETCH_ASSOC);


    // -----------------------------------------------------
    // EXAM NOT FOUND
    // -----------------------------------------------------

    if (!$exam) {

        header("Location: index.php?error=exam_not_found");

        exit;
    }


} catch (PDOException $e) {

    error_log(
        "Delete Exam Fetch Error: " .
        $e->getMessage()
    );

    header("Location: index.php?error=database_error");

    exit;
}


// =========================================================
// DELETE EXAM
// =========================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // -----------------------------------------------------
    // CHECK CONFIRMATION
    // -----------------------------------------------------

    if (
        !isset($_POST['confirm_delete']) ||
        $_POST['confirm_delete'] !== '1'
    ) {

        header("Location: index.php?error=invalid_request");

        exit;
    }


    try {

        // -------------------------------------------------
        // START TRANSACTION
        // -------------------------------------------------

        $pdo->beginTransaction();


        // -------------------------------------------------
        // DELETE EXAM
        // -------------------------------------------------

        $deleteStmt = $pdo->prepare("
            DELETE FROM exams
            WHERE id = ?
            LIMIT 1
        ");

        $deleteStmt->execute([$exam_id]);


        // -------------------------------------------------
        // CHECK IF DELETED
        // -------------------------------------------------

        if ($deleteStmt->rowCount() !== 1) {

            $pdo->rollBack();

            header(
                "Location: index.php?error=delete_failed"
            );

            exit;
        }


        // -------------------------------------------------
        // COMMIT
        // -------------------------------------------------

        $pdo->commit();


        // -------------------------------------------------
        // SUCCESS
        // -------------------------------------------------

        header(
            "Location: index.php?deleted=1"
        );

        exit;


    } catch (PDOException $e) {


        // -------------------------------------------------
        // ROLLBACK
        // -------------------------------------------------

        if ($pdo->inTransaction()) {

            $pdo->rollBack();
        }


        error_log(
            "Delete Exam Error: " .
            $e->getMessage()
        );


        /*
        |--------------------------------------------------------------------------
        | FOREIGN KEY ERROR
        |--------------------------------------------------------------------------
        | If another table is already using this exam,
        | MySQL may prevent deletion.
        |--------------------------------------------------------------------------
        */

        if ((int)$e->errorInfo[1] === 1451) {

            header(
                "Location: index.php?error=exam_in_use"
            );

            exit;
        }


        header(
            "Location: index.php?error=delete_failed"
        );

        exit;
    }
}


// =========================================================
// PAGE
// =========================================================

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
        Delete Exam | PSFP Admin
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
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <!-- =====================================================
         PAGE STYLE
    ====================================================== -->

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

        }


        .page-wrapper {

            width: 100%;

            max-width: 700px;

            margin: 60px auto;

            padding: 20px;

        }


        .delete-card {

            background: #ffffff;

            border-radius: 16px;

            overflow: hidden;

            box-shadow:
                0 8px 30px
                rgba(0, 0, 0, 0.08);

        }


        /* =================================================
           HEADER
        ================================================= */

        .delete-header {

            background: #dc3545;

            color: #ffffff;

            padding: 22px 25px;

        }


        .delete-header h4 {

            margin: 0;

            font-weight: 700;

        }


        .delete-header small {

            opacity: .9;

        }


        /* =================================================
           BODY
        ================================================= */

        .delete-body {

            padding: 35px;

            text-align: center;

        }


        .warning-icon {

            width: 85px;

            height: 85px;

            margin: 0 auto 20px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #fff0f1;

            color: #dc3545;

            font-size: 42px;

        }


        .delete-body h3 {

            font-weight: 700;

            margin-bottom: 10px;

        }


        .delete-description {

            color: #6c757d;

            margin-bottom: 25px;

        }


        /* =================================================
           EXAM DETAILS
        ================================================= */

        .exam-details {

            background: #f8f9fa;

            border: 1px solid #e9ecef;

            border-radius: 12px;

            padding: 20px;

            text-align: left;

            margin-bottom: 25px;

        }


        .detail-row {

            display: flex;

            justify-content: space-between;

            gap: 20px;

            padding: 11px 0;

            border-bottom: 1px solid #e9ecef;

        }


        .detail-row:last-child {

            border-bottom: none;

        }


        .detail-label {

            font-weight: 600;

            color: #495057;

        }


        .detail-value {

            color: #212529;

            text-align: right;

            word-break: break-word;

        }


        /* =================================================
           WARNING
        ================================================= */

        .warning-box {

            background: #fff3cd;

            border: 1px solid #ffecb5;

            color: #664d03;

            border-radius: 10px;

            padding: 15px;

            text-align: left;

            margin-bottom: 25px;

        }


        /* =================================================
           BUTTONS
        ================================================= */

        .action-buttons {

            display: flex;

            justify-content: center;

            gap: 12px;

            flex-wrap: wrap;

        }


        .btn-custom {

            min-width: 150px;

            padding: 11px 20px;

            border-radius: 8px;

            font-weight: 600;

        }


        /* =================================================
           MOBILE
        ================================================= */

        @media (max-width: 576px) {

            .page-wrapper {

                margin: 25px auto;

                padding: 12px;

            }


            .delete-body {

                padding: 25px 18px;

            }


            .detail-row {

                flex-direction: column;

                gap: 3px;

            }


            .detail-value {

                text-align: left;

            }


            .btn-custom {

                width: 100%;

            }

        }

    </style>

</head>


<body>


<div class="page-wrapper">


    <div class="delete-card">


        <!-- =================================================
             HEADER
        ================================================== -->

        <div class="delete-header">

            <h4>

                <i class="fas fa-trash-can"></i>

                Delete Examination

            </h4>

            <small>

                PSFP Administration Panel

            </small>

        </div>



        <!-- =================================================
             BODY
        ================================================== -->

        <div class="delete-body">


            <!-- WARNING ICON -->

            <div class="warning-icon">

                <i class="fas fa-triangle-exclamation"></i>

            </div>



            <!-- TITLE -->

            <h3>

                Delete this exam?

            </h3>


            <p class="delete-description">

                You are about to permanently delete this
                examination from the system.

            </p>



            <!-- =================================================
                 EXAM DETAILS
            ================================================== -->

            <div class="exam-details">


                <!-- EXAM TITLE -->

                <div class="detail-row">

                    <span class="detail-label">

                        <i class="fas fa-file-lines"></i>

                        Exam Title

                    </span>

                    <span class="detail-value">

                        <?= htmlspecialchars(
                            $exam['exam_title']
                            ?? 'N/A'
                        ) ?>

                    </span>

                </div>



                <!-- SUBJECT -->

                <div class="detail-row">

                    <span class="detail-label">

                        <i class="fas fa-book"></i>

                        Subject

                    </span>

                    <span class="detail-value">

                        <?= htmlspecialchars(
                            $exam['subject_name']
                            ?? 'N/A'
                        ) ?>

                    </span>

                </div>



                <!-- DURATION -->

                <div class="detail-row">

                    <span class="detail-label">

                        <i class="fas fa-clock"></i>

                        Duration

                    </span>

                    <span class="detail-value">

                        <?= (int)(
                            $exam['duration'] ?? 0
                        ) ?>

                        minutes

                    </span>

                </div>



                <!-- TOTAL MARKS -->

                <div class="detail-row">

                    <span class="detail-label">

                        <i class="fas fa-star"></i>

                        Total Marks

                    </span>

                    <span class="detail-value">

                        <?= (int)(
                            $exam['total_marks'] ?? 0
                        ) ?>

                    </span>

                </div>



                <!-- EXAM DATE -->

                <div class="detail-row">

                    <span class="detail-label">

                        <i class="fas fa-calendar"></i>

                        Exam Date

                    </span>

                    <span class="detail-value">

                        <?= htmlspecialchars(
                            $exam['exam_date']
                            ?? 'N/A'
                        ) ?>

                    </span>

                </div>



                <!-- STATUS -->

                <div class="detail-row">

                    <span class="detail-label">

                        <i class="fas fa-circle"></i>

                        Status

                    </span>

                    <span class="detail-value">


                        <?php if (
                            ($exam['status'] ?? '')
                            === 'Open'
                        ): ?>

                            <span class="badge bg-success">

                                Open

                            </span>

                        <?php else: ?>

                            <span class="badge bg-secondary">

                                Closed

                            </span>

                        <?php endif; ?>


                    </span>

                </div>



            </div>



            <!-- =================================================
                 WARNING MESSAGE
            ================================================== -->

            <div class="warning-box">

                <i class="fas fa-circle-exclamation"></i>

                <strong>Warning:</strong>

                This action cannot be undone.

                Once you delete this examination,
                it will be removed from the
                <strong>exams</strong> table.

            </div>



            <!-- =================================================
                 DELETE FORM
            ================================================== -->

            <form
                method="POST"
                action=""
            >

                <input
                    type="hidden"
                    name="confirm_delete"
                    value="1"
                >


                <div class="action-buttons">


                    <!-- CANCEL -->

                    <a
                        href="index.php"
                        class="btn btn-secondary btn-custom"
                    >

                        <i class="fas fa-arrow-left"></i>

                        Cancel

                    </a>



                    <!-- DELETE -->

                    <button
                        type="submit"
                        class="btn btn-danger btn-custom"
                        onclick="
                            return confirm(
                                'Are you sure you want to permanently delete this exam?'
                            );
                        "
                    >

                        <i class="fas fa-trash-can"></i>

                        Yes, Delete Exam

                    </button>


                </div>

            </form>


        </div>

    </div>

</div>


<!-- =========================================================
     BOOTSTRAP JS
========================================================= -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>

