<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// GET ATTENDANCE ID
// =====================================================

$attendanceId = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;


// =====================================================
// VALIDATE ID
// =====================================================

if ($attendanceId <= 0) {

    header("Location: history.php?error=Invalid attendance ID.");
    exit;

}


// =====================================================
// GET ATTENDANCE RECORD
// =====================================================

$stmt = $pdo->prepare("
    SELECT
        a.id,
        a.student_id,
        a.batch_id,
        a.attendance_date,
        a.status,

        s.admission_no,
        s.fullname,
        s.gender,
        s.class,
        s.passport,

        b.batch_name

    FROM attendance a

    INNER JOIN students s
        ON s.id = a.student_id

    INNER JOIN batches b
        ON b.id = a.batch_id

    WHERE a.id = :id

    LIMIT 1
");

$stmt->execute([
    ':id' => $attendanceId
]);

$record = $stmt->fetch(PDO::FETCH_ASSOC);


// =====================================================
// RECORD NOT FOUND
// =====================================================

if (!$record) {

    header(
        "Location: history.php?error=Attendance record not found."
    );

    exit;
}


// =====================================================
// UPDATE ATTENDANCE
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $status = $_POST['status'] ?? '';

    $allowedStatuses = [
        'Present',
        'Absent',
        'Late'
    ];


    if (!in_array($status, $allowedStatuses, true)) {

        $error = "Please select a valid attendance status.";

    } else {

        try {

            $update = $pdo->prepare("
                UPDATE attendance
                SET status = :status
                WHERE id = :id
                LIMIT 1
            ");

            $update->execute([
                ':status' => $status,
                ':id' => $attendanceId
            ]);


            $message =
                "Attendance for "
                . $record['fullname']
                . " has been updated successfully.";


            header(
                "Location: history.php"
                . "?batch_id="
                . (int) $record['batch_id']
                . "&date="
                . urlencode($record['attendance_date'])
                . "&success="
                . urlencode($message)
            );

            exit;


        } catch (PDOException $e) {

            $error =
                "Unable to update attendance. Please try again.";

        }

    }

}


// =====================================================
// PREPARE STUDENT IMAGE
// =====================================================

$passportUrl = '';

if (!empty($record['passport'])) {

    /*
     * Database example:
     *
     * uploads/students/1786083998_ASLAM.jpg
     */

    $passportFile = basename($record['passport']);

    $passportUrl =
        "http://localhost/psfp/uploads/students/"
        . rawurlencode($passportFile);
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
        Edit Attendance - PSFP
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

        .student-image {

            width: 100px;
            height: 100px;

            object-fit: cover;

            border-radius: 50%;

            border: 3px solid #198754;

            display: block;

        }


        .student-image-placeholder {

            width: 100px;
            height: 100px;

            border-radius: 50%;

            border: 3px solid #dee2e6;

            background: #f8f9fa;

            display: flex;

            align-items: center;

            justify-content: center;

            color: #6c757d;

        }


        .status-option {

            min-height: 120px;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

        }


        .status-option i {

            font-size: 28px;

            margin-bottom: 8px;

        }

    </style>

</head>


<body>


<div class="wrapper">


    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

    <?php

    require_once "../../includes/admin_sidebar.php";

    ?>


    <div class="main-content">


        <!-- =================================================
             TOPBAR
        ================================================== -->

        <?php

        require_once "../../includes/admin_topbar.php";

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
                       gap-2
                       mb-4"
            >

                <div>

                    <h2
                        class="fw-bold
                               mb-1"
                    >

                        <i
                            class="fas
                                   fa-edit
                                   text-primary"
                        ></i>

                        Edit Attendance

                    </h2>


                    <p
                        class="text-muted
                               mb-0"
                    >

                        Update student's attendance status.

                    </p>

                </div>


                <a
                    href="history.php?batch_id=<?= (int) $record['batch_id'] ?>&date=<?= urlencode($record['attendance_date']) ?>"
                    class="btn btn-outline-secondary"
                >

                    <i class="fas fa-arrow-left"></i>

                    Back to History

                </a>

            </div>



            <!-- =================================================
                 ERROR
            ================================================== -->

            <?php if (!empty($error)): ?>

                <div
                    class="alert
                           alert-danger
                           alert-dismissible
                           fade show"
                >

                    <i
                        class="fas
                               fa-circle-exclamation"
                    ></i>

                    <?= htmlspecialchars($error) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>



            <div class="row justify-content-center">


                <div class="col-lg-8 col-xl-7">


                    <!-- =================================================
                         STUDENT INFORMATION
                    ================================================== -->

                    <div
                        class="card
                               border-0
                               shadow-sm
                               mb-4"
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
                                           fa-user-graduate
                                           text-success"
                                ></i>

                                Student Information

                            </h5>

                        </div>


                        <div class="card-body">


                            <div
                                class="d-flex
                                       align-items-center
                                       gap-4"
                            >


                                <!-- =================================================
                                     STUDENT PASSPORT
                                ================================================== -->

                                <div>

                                    <?php if (!empty($passportUrl)): ?>

                                        <img
                                            src="<?= htmlspecialchars($passportUrl) ?>"
                                            alt="Student Passport"
                                            class="student-image"
                                        >

                                    <?php else: ?>

                                        <div
                                            class="student-image-placeholder"
                                        >

                                            <i
                                                class="fas
                                                       fa-user
                                                       fa-2x"
                                            ></i>

                                        </div>

                                    <?php endif; ?>

                                </div>



                                <!-- =================================================
                                     STUDENT DETAILS
                                ================================================== -->

                                <div
                                    class="flex-grow-1"
                                >

                                    <h3
                                        class="fw-bold
                                               mb-2"
                                    >

                                        <?= htmlspecialchars(
                                            $record['fullname']
                                        ) ?>

                                    </h3>


                                    <div
                                        class="row
                                               g-2"
                                    >


                                        <div class="col-md-6">

                                            <strong>
                                                Admission No:
                                            </strong>

                                            <span class="text-muted">

                                                <?= htmlspecialchars(
                                                    $record['admission_no']
                                                    ?? '-'
                                                ) ?>

                                            </span>

                                        </div>


                                        <div class="col-md-6">

                                            <strong>
                                                Gender:
                                            </strong>

                                            <span class="text-muted">

                                                <?= htmlspecialchars(
                                                    $record['gender']
                                                    ?? '-'
                                                ) ?>

                                            </span>

                                        </div>


                                        <div class="col-md-6">

                                            <strong>
                                                Class:
                                            </strong>

                                            <span class="text-muted">

                                                <?= htmlspecialchars(
                                                    $record['class']
                                                    ?? '-'
                                                ) ?>

                                            </span>

                                        </div>


                                        <div class="col-md-6">

                                            <strong>
                                                Batch:
                                            </strong>

                                            <span class="text-muted">

                                                <?= htmlspecialchars(
                                                    $record['batch_name']
                                                ) ?>

                                            </span>

                                        </div>


                                        <div class="col-md-6">

                                            <strong>
                                                Date:
                                            </strong>

                                            <span class="text-muted">

                                                <?= date(
                                                    'd M Y',
                                                    strtotime(
                                                        $record[
                                                            'attendance_date'
                                                        ]
                                                    )
                                                ) ?>

                                            </span>

                                        </div>


                                    </div>

                                </div>


                            </div>


                        </div>

                    </div>



                    <!-- =================================================
                         ATTENDANCE FORM
                    ================================================== -->

                    <div
                        class="card
                               border-0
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
                                           fa-calendar-check
                                           text-success"
                                ></i>

                                Change Attendance

                            </h5>

                        </div>


                        <div class="card-body">


                            <form
                                method="POST"
                                action=""
                            >


                                <label
                                    class="form-label
                                           fw-semibold
                                           mb-3"
                                >

                                    Attendance Status

                                </label>


                                <!-- =================================================
                                     STATUS OPTIONS
                                ================================================== -->

                                <div
                                    class="row
                                           g-3
                                           mb-4"
                                >


                                    <!-- PRESENT -->

                                    <div class="col-md-4">

                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="status"
                                            id="status_present"
                                            value="Present"
                                            <?= $record['status'] === 'Present'
                                                ? 'checked'
                                                : '' ?>
                                            required
                                        >


                                        <label
                                            for="status_present"
                                            class="btn
                                                   btn-outline-success
                                                   status-option
                                                   w-100"
                                        >

                                            <i
                                                class="fas
                                                       fa-circle-check"
                                            ></i>

                                            <span>
                                                Present
                                            </span>

                                        </label>

                                    </div>



                                    <!-- ABSENT -->

                                    <div class="col-md-4">

                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="status"
                                            id="status_absent"
                                            value="Absent"
                                            <?= $record['status'] === 'Absent'
                                                ? 'checked'
                                                : '' ?>
                                        >


                                        <label
                                            for="status_absent"
                                            class="btn
                                                   btn-outline-danger
                                                   status-option
                                                   w-100"
                                        >

                                            <i
                                                class="fas
                                                       fa-circle-xmark"
                                            ></i>

                                            <span>
                                                Absent
                                            </span>

                                        </label>

                                    </div>



                                    <!-- LATE -->

                                    <div class="col-md-4">

                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="status"
                                            id="status_late"
                                            value="Late"
                                            <?= $record['status'] === 'Late'
                                                ? 'checked'
                                                : '' ?>
                                        >


                                        <label
                                            for="status_late"
                                            class="btn
                                                   btn-outline-warning
                                                   status-option
                                                   w-100"
                                        >

                                            <i
                                                class="fas
                                                       fa-clock"
                                            ></i>

                                            <span>
                                                Late
                                            </span>

                                        </label>

                                    </div>


                                </div>



                                <!-- =================================================
                                     CURRENT STATUS
                                ================================================== -->

                                <div
                                    class="alert
                                           alert-light
                                           border
                                           d-flex
                                           justify-content-between
                                           align-items-center"
                                >

                                    <strong>
                                        Current Status
                                    </strong>


                                    <?php if (
                                        $record['status']
                                        === 'Present'
                                    ): ?>

                                        <span
                                            class="badge
                                                   bg-success
                                                   px-3
                                                   py-2"
                                        >

                                            Present

                                        </span>


                                    <?php elseif (
                                        $record['status']
                                        === 'Absent'
                                    ): ?>

                                        <span
                                            class="badge
                                                   bg-danger
                                                   px-3
                                                   py-2"
                                        >

                                            Absent

                                        </span>


                                    <?php elseif (
                                        $record['status']
                                        === 'Late'
                                    ): ?>

                                        <span
                                            class="badge
                                                   bg-warning
                                                   text-dark
                                                   px-3
                                                   py-2"
                                        >

                                            Late

                                        </span>


                                    <?php else: ?>

                                        <span
                                            class="badge
                                                   bg-secondary
                                                   px-3
                                                   py-2"
                                        >

                                            <?= htmlspecialchars(
                                                $record['status']
                                            ) ?>

                                        </span>

                                    <?php endif; ?>

                                </div>



                                <!-- =================================================
                                     BUTTONS
                                ================================================== -->

                                <div
                                    class="d-flex
                                           justify-content-end
                                           gap-2
                                           mt-4"
                                >


                                    <a
                                        href="history.php?batch_id=<?= (int) $record['batch_id'] ?>&date=<?= urlencode($record['attendance_date']) ?>"
                                        class="btn btn-secondary"
                                    >

                                        <i
                                            class="fas
                                                   fa-arrow-left"
                                        ></i>

                                        Cancel

                                    </a>


                                    <button
                                        type="submit"
                                        class="btn
                                               btn-success
                                               px-4"
                                    >

                                        <i
                                            class="fas
                                                   fa-save"
                                        ></i>

                                        Update Attendance

                                    </button>


                                </div>


                            </form>


                        </div>

                    </div>


                </div>

            </div>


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