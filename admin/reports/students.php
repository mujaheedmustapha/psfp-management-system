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
// STUDENT REPORT DATA
// =====================================================

$students = [];

$sql = "
    SELECT
        s.id,
        s.admission_no,
        s.fullname,
        s.gender,
        s.class,
        s.school,
        s.phone,
        s.status,
        s.created_at,

        GROUP_CONCAT(
            DISTINCT b.batch_name
            ORDER BY b.id DESC
            SEPARATOR ', '
        ) AS batch_names

    FROM students s

    LEFT JOIN student_enrollments se
        ON se.student_id = s.id

    LEFT JOIN batches b
        ON b.id = se.batch_id
";

$params = [];


// =====================================================
// BATCH FILTER
// =====================================================

if ($batchId > 0) {

    $sql .= "
        WHERE EXISTS (
            SELECT 1
            FROM student_enrollments se2
            WHERE se2.student_id = s.id
            AND se2.batch_id = :batch_id
        )
    ";

    $params[':batch_id'] = $batchId;
}


$sql .= "
    GROUP BY
        s.id,
        s.admission_no,
        s.fullname,
        s.gender,
        s.class,
        s.school,
        s.phone,
        s.status,
        s.created_at

    ORDER BY s.fullname ASC
";


$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================================
// OVERALL COUNTS
// =====================================================

$totalStudents = count($students);

$maleStudents = 0;
$femaleStudents = 0;
$activeStudents = 0;
$pendingStudents = 0;
$graduatedStudents = 0;

foreach ($students as $student) {

    if ($student['gender'] === 'Male') {
        $maleStudents++;
    }

    if ($student['gender'] === 'Female') {
        $femaleStudents++;
    }

    if ($student['status'] === 'Active') {
        $activeStudents++;
    }

    if ($student['status'] === 'Pending') {
        $pendingStudents++;
    }

    if ($student['status'] === 'Graduated') {
        $graduatedStudents++;
    }
}


// =====================================================
// SELECTED BATCH NAME
// =====================================================

$selectedBatchName = 'All Batches';

if ($batchId > 0) {

    foreach ($batches as $batch) {

        if ((int) $batch['id'] === $batchId) {

            $selectedBatchName = $batch['batch_name'];
            break;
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
        Student Report - <?= APP_NAME ?>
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


    <!-- PSFP Admin CSS -->

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>assets/css/admin.css"
    >


    <style>

        .report-card {
            transition: .2s ease;
        }

        .report-card:hover {
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 20px;
        }

        .student-avatar {
            width: 40px;
            height: 40px;

            border-radius: 50%;

            background: #e8f5ef;

            color: #087443;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            font-weight: 700;

            margin-right: 8px;
        }

        .print-title {
            display: none;
        }


        @media print {

            .sidebar,
            .topbar,
            .no-print,
            form,
            .btn,
            .stat-icon {
                display: none !important;
            }

            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .print-title {
                display: block;
                text-align: center;
                margin-bottom: 25px;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }

            body {
                background: white !important;
            }

        }

    </style>

</head>


<body>


<div class="wrapper">


    <!-- SIDEBAR -->

    <?php require_once "../../includes/admin_sidebar.php"; ?>


    <div class="main-content">


        <!-- TOPBAR -->

        <?php require_once "../../includes/admin_topbar.php"; ?>


        <div class="container-fluid py-4">


            <!-- =====================================================
                 HEADER
            ====================================================== -->

            <div
                class="d-flex
                       justify-content-between
                       align-items-center
                       flex-wrap
                       gap-2
                       mb-4
                       no-print"
            >

                <div>

                    <h2 class="fw-bold mb-1">

                        <i
                            class="fas
                                   fa-user-graduate
                                   text-success"
                        ></i>

                        Student Reports

                    </h2>

                    <p class="text-muted mb-0">

                        View student statistics and enrollment information.

                    </p>

                </div>


                <div class="d-flex gap-2">

                    <a
                        href="index.php"
                        class="btn btn-outline-success"
                    >

                        <i class="fas fa-arrow-left"></i>

                        Reports

                    </a>


                    <button
                        type="button"
                        onclick="window.print()"
                        class="btn btn-success"
                    >

                        <i class="fas fa-print"></i>

                        Print Report

                    </button>

                </div>

            </div>


            <!-- PRINT TITLE -->

            <div class="print-title">

                <h2 class="fw-bold">
                    <?= htmlspecialchars(APP_NAME) ?>
                </h2>

                <h3>
                    Student Report
                </h3>

                <p>
                    <?= htmlspecialchars($selectedBatchName) ?>
                </p>

            </div>


            <!-- =====================================================
                 FILTER
            ====================================================== -->

            <div
                class="card
                       border-0
                       shadow-sm
                       mb-4
                       no-print"
            >

                <div class="card-body">

                    <form
                        method="GET"
                        action="students.php"
                        class="row g-3 align-items-end"
                    >

                        <div class="col-md-8">

                            <label
                                class="form-label fw-semibold"
                            >

                                <i class="fas fa-layer-group text-success"></i>

                                Select Batch

                            </label>


                            <select
                                name="batch_id"
                                class="form-select"
                            >

                                <option value="0">

                                    -- All Batches --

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

                                        <?php if (
                                            $batch['status'] === 'Open'
                                        ): ?>

                                            - Open

                                        <?php endif; ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <div class="col-md-4">

                            <button
                                type="submit"
                                class="btn btn-success w-100"
                            >

                                <i class="fas fa-chart-bar"></i>

                                Generate Report

                            </button>

                        </div>

                    </form>

                </div>

            </div>


            <!-- =====================================================
                 SELECTED BATCH
            ====================================================== -->

            <div class="mb-3">

                <span class="badge bg-success fs-6 px-3 py-2">

                    <i class="fas fa-layer-group"></i>

                    <?= htmlspecialchars($selectedBatchName) ?>

                </span>

            </div>


            <!-- =====================================================
                 SUMMARY CARDS
            ====================================================== -->

            <div class="row g-3 mb-4">


                <!-- TOTAL -->

                <div class="col-md-3">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               report-card"
                    >

                        <div class="card-body">

                            <div
                                class="d-flex
                                       justify-content-between
                                       align-items-center"
                            >

                                <div>

                                    <small class="text-muted">
                                        Total Students
                                    </small>

                                    <h2 class="fw-bold mb-0">

                                        <?= $totalStudents ?>

                                    </h2>

                                </div>


                                <div
                                    class="stat-icon
                                           bg-success-subtle
                                           text-success"
                                >

                                    <i class="fas fa-users"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- MALE -->

                <div class="col-md-3">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               report-card"
                    >

                        <div class="card-body">

                            <div
                                class="d-flex
                                       justify-content-between
                                       align-items-center"
                            >

                                <div>

                                    <small class="text-primary">
                                        Male Students
                                    </small>

                                    <h2 class="fw-bold mb-0 text-primary">

                                        <?= $maleStudents ?>

                                    </h2>

                                </div>


                                <div
                                    class="stat-icon
                                           bg-primary-subtle
                                           text-primary"
                                >

                                    <i class="fas fa-mars"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- FEMALE -->

                <div class="col-md-3">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               report-card"
                    >

                        <div class="card-body">

                            <div
                                class="d-flex
                                       justify-content-between
                                       align-items-center"
                            >

                                <div>

                                    <small class="text-danger">
                                        Female Students
                                    </small>

                                    <h2 class="fw-bold mb-0 text-danger">

                                        <?= $femaleStudents ?>

                                    </h2>

                                </div>


                                <div
                                    class="stat-icon
                                           bg-danger-subtle
                                           text-danger"
                                >

                                    <i class="fas fa-venus"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- ACTIVE -->

                <div class="col-md-3">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               report-card"
                    >

                        <div class="card-body">

                            <div
                                class="d-flex
                                       justify-content-between
                                       align-items-center"
                            >

                                <div>

                                    <small class="text-success">
                                        Active Students
                                    </small>

                                    <h2 class="fw-bold mb-0 text-success">

                                        <?= $activeStudents ?>

                                    </h2>

                                </div>


                                <div
                                    class="stat-icon
                                           bg-success-subtle
                                           text-success"
                                >

                                    <i class="fas fa-user-check"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =====================================================
                 ADDITIONAL STATUS SUMMARY
            ====================================================== -->

            <div class="row g-3 mb-4">


                <div class="col-md-4">

                    <div class="card border-0 shadow-sm">

                        <div class="card-body">

                            <div class="d-flex align-items-center">

                                <div
                                    class="stat-icon
                                           bg-warning-subtle
                                           text-warning
                                           me-3"
                                >

                                    <i class="fas fa-clock"></i>

                                </div>

                                <div>

                                    <small class="text-muted">
                                        Pending
                                    </small>

                                    <h4 class="fw-bold mb-0">
                                        <?= $pendingStudents ?>
                                    </h4>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="card border-0 shadow-sm">

                        <div class="card-body">

                            <div class="d-flex align-items-center">

                                <div
                                    class="stat-icon
                                           bg-secondary-subtle
                                           text-secondary
                                           me-3"
                                >

                                    <i class="fas fa-graduation-cap"></i>

                                </div>

                                <div>

                                    <small class="text-muted">
                                        Graduated
                                    </small>

                                    <h4 class="fw-bold mb-0">
                                        <?= $graduatedStudents ?>
                                    </h4>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="card border-0 shadow-sm">

                        <div class="card-body">

                            <div class="d-flex align-items-center">

                                <div
                                    class="stat-icon
                                           bg-info-subtle
                                           text-info
                                           me-3"
                                >

                                    <i class="fas fa-layer-group"></i>

                                </div>

                                <div>

                                    <small class="text-muted">
                                        Report Scope
                                    </small>

                                    <h6 class="fw-bold mb-0">
                                        <?= htmlspecialchars(
                                            $selectedBatchName
                                        ) ?>
                                    </h6>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =====================================================
                 STUDENT TABLE
            ====================================================== -->

            <div
                class="card
                       border-0
                       shadow-sm"
            >

                <div
                    class="card-header
                           bg-white
                           py-3
                           d-flex
                           justify-content-between
                           align-items-center"
                >

                    <h5 class="fw-bold mb-0">

                        <i
                            class="fas
                                   fa-users
                                   text-success"
                        ></i>

                        Student List

                    </h5>


                    <span class="badge bg-success">

                        <?= $totalStudents ?> Students

                    </span>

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


                            <p class="text-muted mb-0">

                                There are no students matching
                                the selected batch.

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

                                <thead class="table-light">

                                    <tr>

                                        <th>#</th>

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
                                            Batch
                                        </th>

                                        <th>
                                            Phone
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>


                                <?php foreach (
                                    $students
                                    as $index => $student
                                ): ?>


                                    <tr>


                                        <td>

                                            <?= $index + 1 ?>

                                        </td>


                                        <td>

                                            <strong>

                                                <?= htmlspecialchars(
                                                    $student['admission_no']
                                                    ?? '-'
                                                ) ?>

                                            </strong>

                                        </td>


                                        <td>

                                            <div
                                                class="d-flex
                                                       align-items-center"
                                            >

                                                <span
                                                    class="student-avatar"
                                                >

                                                    <?= strtoupper(
                                                        substr(
                                                            trim(
                                                                $student['fullname']
                                                            ),
                                                            0,
                                                            1
                                                        )
                                                    ) ?>

                                                </span>


                                                <strong>

                                                    <?= htmlspecialchars(
                                                        $student['fullname']
                                                    ) ?>

                                                </strong>

                                            </div>

                                        </td>


                                        <td>

                                            <?php if (
                                                $student['gender'] === 'Male'
                                            ): ?>

                                                <span
                                                    class="badge
                                                           bg-primary-subtle
                                                           text-primary"
                                                >

                                                    <i class="fas fa-mars"></i>

                                                    Male

                                                </span>

                                            <?php elseif (
                                                $student['gender'] === 'Female'
                                            ): ?>

                                                <span
                                                    class="badge
                                                           bg-danger-subtle
                                                           text-danger"
                                                >

                                                    <i class="fas fa-venus"></i>

                                                    Female

                                                </span>

                                            <?php else: ?>

                                                <span
                                                    class="badge
                                                           bg-secondary"
                                                >

                                                    -

                                                </span>

                                            <?php endif; ?>

                                        </td>


                                        <td>

                                            <?= htmlspecialchars(
                                                $student['class'] ?? '-'
                                            ) ?>

                                        </td>


                                        <td>

                                            <?= htmlspecialchars(
                                                $student['batch_names']
                                                ?? '-'
                                            ) ?>

                                        </td>


                                        <td>

                                            <?= htmlspecialchars(
                                                $student['phone']
                                                ?? '-'
                                            ) ?>

                                        </td>


                                        <td>

                                            <?php

                                            $status =
                                                $student['status']
                                                ?? 'Pending';

                                            $statusClass = 'bg-secondary';

                                            if ($status === 'Active') {
                                                $statusClass = 'bg-success';
                                            }

                                            elseif ($status === 'Pending') {
                                                $statusClass =
                                                    'bg-warning text-dark';
                                            }

                                            elseif ($status === 'Graduated') {
                                                $statusClass = 'bg-primary';
                                            }

                                            ?>


                                            <span
                                                class="badge
                                                       <?= $statusClass ?>"
                                            >

                                                <?= htmlspecialchars(
                                                    $status
                                                ) ?>

                                            </span>

                                        </td>


                                    </tr>


                                <?php endforeach; ?>


                                </tbody>

                            </table>

                        </div>


                    <?php endif; ?>


                </div>

            </div>


            <!-- =====================================================
                 FOOTER
            ====================================================== -->

            <div
                class="text-muted
                       small
                       mt-3
                       no-print"
            >

                <i class="fas fa-info-circle"></i>

                This report uses the existing PSFP student,
                enrollment and batch records.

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