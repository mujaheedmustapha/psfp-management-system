<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// FILTER
// =====================================================

$batchId = isset($_GET['batch_id'])
    ? (int) $_GET['batch_id']
    : 0;


// =====================================================
// GET BATCHES
// =====================================================

$batchStmt = $pdo->query("
    SELECT
        id,
        batch_name,
        status
    FROM batches
    ORDER BY id DESC
");

$batches = $batchStmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================================
// REPORT DATA
// =====================================================

$students = [];

if ($batchId > 0) {

    $stmt = $pdo->prepare("
        SELECT
            s.id,
            s.admission_no,
            s.fullname,
            s.gender,
            s.class,

            COUNT(a.id) AS total_days,

            SUM(
                CASE
                    WHEN a.status = 'Present'
                    THEN 1
                    ELSE 0
                END
            ) AS present_days,

            SUM(
                CASE
                    WHEN a.status = 'Absent'
                    THEN 1
                    ELSE 0
                END
            ) AS absent_days,

            SUM(
                CASE
                    WHEN a.status = 'Late'
                    THEN 1
                    ELSE 0
                END
            ) AS late_days

        FROM student_enrollments se

        INNER JOIN students s
            ON s.id = se.student_id

        LEFT JOIN attendance a
            ON a.student_id = s.id
            AND a.batch_id = se.batch_id

        WHERE se.batch_id = :batch_id

        GROUP BY
            s.id,
            s.admission_no,
            s.fullname,
            s.gender,
            s.class

        ORDER BY s.fullname ASC
    ");

    $stmt->execute([
        ':batch_id' => $batchId
    ]);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// =====================================================
// OVERALL COUNTS
// =====================================================

$totalStudents = count($students);

$totalPresent = 0;
$totalAbsent = 0;
$totalLate = 0;
$totalRecords = 0;

foreach ($students as $student) {

    $totalPresent += (int) $student['present_days'];

    $totalAbsent += (int) $student['absent_days'];

    $totalLate += (int) $student['late_days'];

    $totalRecords += (int) $student['total_days'];
}


// =====================================================
// OVERALL PERCENTAGE
// =====================================================

$overallPercentage = 0;

if ($totalRecords > 0) {

    $overallPercentage =
        ($totalPresent / $totalRecords) * 100;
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
        Attendance Report - <?= APP_NAME ?>
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>assets/css/admin.css"
    >

</head>


<body>


<div class="wrapper">


    <?php require_once "../../includes/admin_sidebar.php"; ?>


    <div class="main-content">


        <?php require_once "../../includes/admin_topbar.php"; ?>


        <div class="container-fluid py-4">


            <!-- =================================================
                 HEADER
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

                    <h2 class="fw-bold mb-1">

                        <i
                            class="fas
                                   fa-chart-line
                                   text-success"
                        ></i>

                        Attendance Report

                    </h2>

                    <p class="text-muted mb-0">

                        View student attendance statistics
                        by batch.

                    </p>

                </div>


                <div class="d-flex gap-2">

                    <a
                        href="index.php"
                        class="btn btn-success"
                    >

                        <i
                            class="fas fa-calendar-check"
                        ></i>

                        Take Attendance

                    </a>

                    <a
                        href="history.php"
                        class="btn btn-outline-success"
                    >

                        <i class="fas fa-history"></i>

                        History

                    </a>

                </div>

            </div>



            <!-- =================================================
                 FILTER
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
                        action="report.php"
                        class="row g-3 align-items-end"
                    >

                        <div class="col-md-8">

                            <label
                                class="form-label fw-semibold"
                            >

                                Select Batch

                            </label>


                            <select
                                name="batch_id"
                                class="form-select"
                                required
                            >

                                <option value="">

                                    -- Select Batch --

                                </option>


                                <?php foreach (
                                    $batches
                                    as $batch
                                ): ?>

                                    <option
                                        value="<?= (int) $batch['id'] ?>"
                                        <?= $batchId === (int) $batch['id']
                                            ? 'selected'
                                            : '' ?>
                                    >

                                        <?= htmlspecialchars(
                                            $batch['batch_name']
                                        ) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="col-md-4">

                            <button
                                type="submit"
                                class="btn
                                       btn-success
                                       w-100"
                            >

                                <i class="fas fa-chart-bar"></i>

                                Generate Report

                            </button>

                        </div>

                    </form>

                </div>

            </div>



            <?php if ($batchId > 0): ?>


                <!-- =================================================
                     SUMMARY CARDS
                ================================================== -->

                <div class="row g-3 mb-4">


                    <div class="col-md-3">

                        <div
                            class="card
                                   border-0
                                   shadow-sm"
                        >

                            <div class="card-body">

                                <small
                                    class="text-muted"
                                >

                                    Students

                                </small>

                                <h2
                                    class="fw-bold
                                           mb-0"
                                >

                                    <?= $totalStudents ?>

                                </h2>

                            </div>

                        </div>

                    </div>



                    <div class="col-md-3">

                        <div
                            class="card
                                   border-0
                                   shadow-sm"
                        >

                            <div class="card-body">

                                <small
                                    class="text-success"
                                >

                                    Present

                                </small>

                                <h2
                                    class="fw-bold
                                           text-success
                                           mb-0"
                                >

                                    <?= $totalPresent ?>

                                </h2>

                            </div>

                        </div>

                    </div>



                    <div class="col-md-3">

                        <div
                            class="card
                                   border-0
                                   shadow-sm"
                        >

                            <div class="card-body">

                                <small
                                    class="text-danger"
                                >

                                    Absent

                                </small>

                                <h2
                                    class="fw-bold
                                           text-danger
                                           mb-0"
                                >

                                    <?= $totalAbsent ?>

                                </h2>

                            </div>

                        </div>

                    </div>



                    <div class="col-md-3">

                        <div
                            class="card
                                   border-0
                                   shadow-sm"
                        >

                            <div class="card-body">

                                <small
                                    class="text-primary"
                                >

                                    Attendance Rate

                                </small>

                                <h2
                                    class="fw-bold
                                           text-primary
                                           mb-0"
                                >

                                    <?= number_format(
                                        $overallPercentage,
                                        1
                                    ) ?>%

                                </h2>

                            </div>

                        </div>

                    </div>


                </div>



                <!-- =================================================
                     REPORT TABLE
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

                        <h5 class="fw-bold mb-0">

                            <i
                                class="fas
                                       fa-users
                                       text-success"
                            ></i>

                            Student Attendance Report

                        </h5>

                    </div>


                    <div class="card-body p-0">


                        <?php if (empty($students)): ?>

                            <div
                                class="text-center
                                       py-5"
                            >

                                <i
                                    class="fas
                                           fa-user-slash
                                           text-muted"
                                    style="font-size:50px;"
                                ></i>

                                <h5 class="mt-3">

                                    No Students Found

                                </h5>

                                <p class="text-muted">

                                    There are no students enrolled
                                    in this batch.

                                </p>

                            </div>


                        <?php else: ?>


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

                                            <th>#</th>

                                            <th>
                                                Admission No.
                                            </th>

                                            <th>
                                                Student Name
                                            </th>

                                            <th>
                                                Present
                                            </th>

                                            <th>
                                                Absent
                                            </th>

                                            <th>
                                                Late
                                            </th>

                                            <th>
                                                Total
                                            </th>

                                            <th>
                                                Attendance %
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody>


                                    <?php foreach (
                                        $students
                                        as $index => $student
                                    ): ?>


                                        <?php

                                        $totalDays =
                                            (int) $student[
                                                'total_days'
                                            ];

                                        $presentDays =
                                            (int) $student[
                                                'present_days'
                                            ];

                                        $percentage = 0;

                                        if ($totalDays > 0) {

                                            $percentage =
                                                (
                                                    $presentDays
                                                    /
                                                    $totalDays
                                                ) * 100;
                                        }

                                        ?>


                                        <tr>

                                            <td>

                                                <?= $index + 1 ?>

                                            </td>


                                            <td>

                                                <?= htmlspecialchars(
                                                    $student[
                                                        'admission_no'
                                                    ]
                                                    ?? '-'
                                                ) ?>

                                            </td>


                                            <td>

                                                <strong>

                                                    <?= htmlspecialchars(
                                                        $student[
                                                            'fullname'
                                                        ]
                                                    ) ?>

                                                </strong>

                                            </td>


                                            <td>

                                                <span
                                                    class="badge
                                                           bg-success"
                                                >

                                                    <?= $student[
                                                        'present_days'
                                                    ] ?>

                                                </span>

                                            </td>


                                            <td>

                                                <span
                                                    class="badge
                                                           bg-danger"
                                                >

                                                    <?= $student[
                                                        'absent_days'
                                                    ] ?>

                                                </span>

                                            </td>


                                            <td>

                                                <span
                                                    class="badge
                                                           bg-warning
                                                           text-dark"
                                                >

                                                    <?= $student[
                                                        'late_days'
                                                    ] ?>

                                                </span>

                                            </td>


                                            <td>

                                                <?= $totalDays ?>

                                            </td>


                                            <td>

                                                <strong>

                                                    <?= number_format(
                                                        $percentage,
                                                        1
                                                    ) ?>%

                                                </strong>


                                                <div
                                                    class="progress
                                                           mt-1"
                                                    style="
                                                        height:6px;
                                                    "
                                                >

                                                    <div
                                                        class="progress-bar
                                                               bg-success"
                                                        style="
                                                            width:<?= min(
                                                                $percentage,
                                                                100
                                                            ) ?>%;
                                                        "
                                                    ></div>

                                                </div>

                                            </td>

                                        </tr>


                                    <?php endforeach; ?>


                                    </tbody>

                                </table>

                            </div>


                        <?php endif; ?>


                    </div>

                </div>


            <?php endif; ?>


        </div>

    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

</body>

</html>