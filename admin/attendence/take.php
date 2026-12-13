<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// GET BATCH ID AND DATE
// =====================================================

$batchId = isset($_GET['batch_id'])
    ? (int) $_GET['batch_id']
    : 0;

$attendanceDate = $_GET['date']
    ?? date('Y-m-d');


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

$batchStmt = $pdo->prepare("
    SELECT
        id,
        batch_name,
        start_date,
        end_date,
        duration,
        status
    FROM batches
    WHERE id = :id
    LIMIT 1
");

$batchStmt->execute([
    ':id' => $batchId
]);

$batch = $batchStmt->fetch(PDO::FETCH_ASSOC);


// =====================================================
// CHECK BATCH
// =====================================================

if (!$batch) {

    header("Location: index.php?error=Batch not found.");
    exit;

}


// =====================================================
// GET STUDENTS IN THIS BATCH ONLY
// =====================================================

$studentStmt = $pdo->prepare("
    SELECT
        s.id,
        s.admission_no,
        s.fullname,
        s.gender,
        s.class,
        s.phone,
        s.passport,
        s.status,

        se.id AS enrollment_id

    FROM student_enrollments se

    INNER JOIN students s
        ON s.id = se.student_id

    WHERE se.batch_id = :batch_id

    ORDER BY s.fullname ASC
");

$studentStmt->execute([
    ':batch_id' => $batchId
]);

$students = $studentStmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================================
// GET EXISTING ATTENDANCE FOR THIS DATE
// =====================================================

$attendanceStmt = $pdo->prepare("
    SELECT
        student_id,
        status
    FROM attendance
    WHERE batch_id = :batch_id
    AND attendance_date = :attendance_date
");

$attendanceStmt->execute([
    ':batch_id' => $batchId,
    ':attendance_date' => $attendanceDate
]);

$existingAttendance = [];

while ($row = $attendanceStmt->fetch(PDO::FETCH_ASSOC)) {

    $existingAttendance[
        (int) $row['student_id']
    ] = $row['status'];

}


// =====================================================
// SUCCESS / ERROR
// =====================================================

$success = $_GET['success'] ?? '';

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

        Take Attendance -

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


    <!-- =================================================
         SIDEBAR
    ================================================== -->

    <?php require_once "../../includes/admin_sidebar.php"; ?>


    <!-- =================================================
         MAIN CONTENT
    ================================================== -->

    <div class="main-content">


        <!-- =================================================
             TOPBAR
        ================================================== -->

        <?php require_once "../../includes/admin_topbar.php"; ?>


        <!-- =================================================
             PAGE CONTENT
        ================================================== -->

        <div class="container-fluid py-4">


            <!-- =================================================
                 BACK
            ================================================== -->

            <div class="mb-3">

                <a
                    href="index.php"
                    class="btn btn-light"
                >

                    <i class="fas fa-arrow-left"></i>

                    Back to Attendance

                </a>

            </div>



            <!-- =================================================
                 MESSAGES
            ================================================== -->

            <?php if (!empty($success)): ?>

                <div
                    class="alert
                           alert-success
                           alert-dismissible
                           fade show"
                >

                    <i class="fas fa-check-circle"></i>

                    <?= htmlspecialchars($success) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>


            <?php if (!empty($error)): ?>

                <div
                    class="alert
                           alert-danger
                           alert-dismissible
                           fade show"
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



            <!-- =================================================
                 BATCH INFORMATION
            ================================================== -->

            <div
                class="card
                       border-0
                       shadow-sm
                       mb-4"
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

                            <h2 class="fw-bold mb-1">

                                <i
                                    class="fas
                                           fa-calendar-check
                                           text-success"
                                ></i>

                                Take Attendance

                            </h2>


                            <p class="text-muted mb-0">

                                Batch:

                                <strong>

                                    <?= htmlspecialchars(
                                        $batch['batch_name']
                                    ) ?>

                                </strong>

                            </p>

                        </div>


                        <div>

                            <?php if (
                                $batch['status']
                                === 'Open'
                            ): ?>

                                <span
                                    class="badge
                                           bg-success
                                           fs-6
                                           px-3
                                           py-2"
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
                                           bg-secondary
                                           fs-6
                                           px-3
                                           py-2"
                                >

                                    <i
                                        class="fas fa-lock"
                                    ></i>

                                    Closed

                                </span>

                            <?php endif; ?>

                        </div>


                    </div>


                </div>

            </div>



            <!-- =================================================
                 DATE SELECTOR
            ================================================== -->

            <div
                class="card
                       border-0
                       shadow-sm
                       mb-4"
            >

                <div class="card-body">


                    <form
                        method="GET"
                        action="take.php"
                        class="row g-3 align-items-end"
                    >


                        <!-- KEEP BATCH -->

                        <input
                            type="hidden"
                            name="batch_id"
                            value="<?= $batchId ?>"
                        >


                        <!-- DATE -->

                        <div class="col-md-5">

                            <label
                                class="form-label fw-semibold"
                            >

                                Attendance Date

                            </label>


                            <input
                                type="date"
                                name="date"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $attendanceDate
                                ) ?>"
                                required
                            >

                        </div>



                        <!-- LOAD DATE -->

                        <div class="col-md-auto">

                            <button
                                type="submit"
                                class="btn
                                       btn-outline-success"
                            >

                                <i
                                    class="fas fa-calendar"
                                ></i>

                                Load Date

                            </button>

                        </div>


                    </form>


                </div>

            </div>



            <!-- =================================================
                 STUDENTS
            ================================================== -->

            <div
                class="card
                       border-0
                       shadow-sm"
            >


                <!-- HEADER -->

                <div
                    class="card-header
                           bg-white
                           py-3"
                >


                    <div
                        class="d-flex
                               justify-content-between
                               align-items-center
                               flex-wrap
                               gap-2"
                    >

                        <h5 class="fw-bold mb-0">

                            <i
                                class="fas
                                       fa-users
                                       text-success"
                            ></i>

                            Students in this Batch

                        </h5>


                        <span class="text-muted">

                            <?= count($students) ?>

                            student(s)

                        </span>


                    </div>


                </div>



                <!-- BODY -->

                <div class="card-body p-0">


                    <?php if (empty($students)): ?>


                        <!-- NO STUDENTS -->

                        <div
                            class="text-center
                                   py-5"
                        >

                            <i
                                class="fas
                                       fa-user-graduate
                                       text-muted"
                                style="font-size:55px;"
                            ></i>


                            <h5 class="mt-3">

                                No students in this batch

                            </h5>


                            <p class="text-muted">

                                No student has been enrolled
                                in this batch yet.

                            </p>


                            <a
                                href="../batches/view.php?id=<?= $batchId ?>"
                                class="btn btn-success"
                            >

                                <i
                                    class="fas fa-users"
                                ></i>

                                View Batch

                            </a>

                        </div>


                    <?php else: ?>


                        <!-- =================================================
                             ATTENDANCE FORM
                        ================================================== -->

                        <form
                            method="POST"
                            action="save.php"
                        >


                            <!-- SEND BATCH -->

                            <input
                                type="hidden"
                                name="batch_id"
                                value="<?= $batchId ?>"
                            >


                            <!-- SEND DATE -->

                            <input
                                type="hidden"
                                name="attendance_date"
                                value="<?= htmlspecialchars(
                                    $attendanceDate
                                ) ?>"
                            >



                            <!-- =================================================
                                 TABLE
                            ================================================== -->

                            <div class="table-responsive">


                                <table
                                    class="table
                                           table-hover
                                           align-middle
                                           mb-0"
                                >


                                    <thead
                                        class="table-light"
                                    >

                                        <tr>

                                            <th>
                                                #
                                            </th>

                                            <th>
                                                Passport
                                            </th>

                                            <th>
                                                Admission No.
                                            </th>

                                            <th>
                                                Student Name
                                            </th>

                                            <th>
                                                Gender
                                            </th>

                                            <th>
                                                Class
                                            </th>

                                            <th>
                                                Attendance
                                            </th>

                                        </tr>

                                    </thead>



                                    <tbody>


                                    <?php foreach (
                                        $students
                                        as $index => $student
                                    ): ?>


                                        <?php

                                        $studentId =
                                            (int) $student['id'];

                                        $currentStatus =
                                            $existingAttendance[
                                                $studentId
                                            ]
                                            ?? 'Present';

                                        ?>


                                        <tr>


                                            <!-- NUMBER -->

                                            <td>

                                                <?= $index + 1 ?>

                                            </td>



                                            <!-- PASSPORT -->

                                            <td>


                                                <?php if (
                                                    !empty(
                                                        $student[
                                                            'passport'
                                                        ]
                                                    )
                                                ): ?>

                                                    <img
                                                        src="<?= BASE_URL ?>assets/images/uploads/<?= htmlspecialchars(
                                                            $student[
                                                                'passport'
                                                            ]
                                                        ) ?>"
                                                        alt="Student"
                                                        width="45"
                                                        height="45"
                                                        style="
                                                            object-fit:cover;
                                                            border-radius:50%;
                                                        "
                                                    >

                                                <?php else: ?>

                                                    <div
                                                        class="rounded-circle
                                                               bg-light
                                                               d-flex
                                                               align-items-center
                                                               justify-content-center"
                                                        style="
                                                            width:45px;
                                                            height:45px;
                                                        "
                                                    >

                                                        <i
                                                            class="fas
                                                                   fa-user
                                                                   text-muted"
                                                        ></i>

                                                    </div>

                                                <?php endif; ?>


                                            </td>



                                            <!-- ADMISSION NO -->

                                            <td>

                                                <strong>

                                                    <?= htmlspecialchars(
                                                        $student[
                                                            'admission_no'
                                                        ]
                                                        ?? '-'
                                                    ) ?>

                                                </strong>

                                            </td>



                                            <!-- NAME -->

                                            <td>

                                                <?= htmlspecialchars(
                                                    $student[
                                                        'fullname'
                                                    ]
                                                ) ?>

                                            </td>



                                            <!-- GENDER -->

                                            <td>

                                                <?= htmlspecialchars(
                                                    $student[
                                                        'gender'
                                                    ]
                                                    ?? '-'
                                                ) ?>

                                            </td>



                                            <!-- CLASS -->

                                            <td>

                                                <?= htmlspecialchars(
                                                    $student[
                                                        'class'
                                                    ]
                                                    ?? '-'
                                                ) ?>

                                            </td>



                                            <!-- ATTENDANCE -->

                                            <td>


                                                <div
                                                    class="btn-group"
                                                    role="group"
                                                >


                                                    <!-- PRESENT -->

                                                    <input
                                                        type="radio"
                                                        class="btn-check"
                                                        name="status[<?= $studentId ?>]"
                                                        id="present_<?= $studentId ?>"
                                                        value="Present"
                                                        <?= $currentStatus === 'Present'
                                                            ? 'checked'
                                                            : '' ?>
                                                    >

                                                    <label
                                                        class="btn
                                                               btn-outline-success"
                                                        for="present_<?= $studentId ?>"
                                                    >

                                                        <i
                                                            class="fas
                                                                   fa-check"
                                                        ></i>

                                                        Present

                                                    </label>



                                                    <!-- ABSENT -->

                                                    <input
                                                        type="radio"
                                                        class="btn-check"
                                                        name="status[<?= $studentId ?>]"
                                                        id="absent_<?= $studentId ?>"
                                                        value="Absent"
                                                        <?= $currentStatus === 'Absent'
                                                            ? 'checked'
                                                            : '' ?>
                                                    >

                                                    <label
                                                        class="btn
                                                               btn-outline-danger"
                                                        for="absent_<?= $studentId ?>"
                                                    >

                                                        <i
                                                            class="fas
                                                                   fa-times"
                                                        ></i>

                                                        Absent

                                                    </label>



                                                    <!-- LATE -->

                                                    <input
                                                        type="radio"
                                                        class="btn-check"
                                                        name="status[<?= $studentId ?>]"
                                                        id="late_<?= $studentId ?>"
                                                        value="Late"
                                                        <?= $currentStatus === 'Late'
                                                            ? 'checked'
                                                            : '' ?>
                                                    >

                                                    <label
                                                        class="btn
                                                               btn-outline-warning"
                                                        for="late_<?= $studentId ?>"
                                                    >

                                                        <i
                                                            class="fas
                                                                   fa-clock"
                                                        ></i>

                                                        Late

                                                    </label>


                                                </div>


                                            </td>


                                        </tr>


                                    <?php endforeach; ?>


                                    </tbody>


                                </table>


                            </div>



                            <!-- =================================================
                                 SAVE AREA
                            ================================================== -->

                            <div
                                class="p-3
                                       border-top
                                       bg-light"
                            >


                                <div
                                    class="d-flex
                                           justify-content-between
                                           align-items-center
                                           flex-wrap
                                           gap-2"
                                >


                                    <div>

                                        <strong>

                                            Date:

                                        </strong>

                                        <?= date(
                                            'd M Y',
                                            strtotime(
                                                $attendanceDate
                                            )
                                        ) ?>

                                    </div>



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

                                        Save Attendance

                                    </button>


                                </div>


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