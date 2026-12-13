<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// GET FILTER VALUES
// =====================================================

$batchId = isset($_GET['batch_id'])
    ? (int) $_GET['batch_id']
    : 0;

$date = $_GET['date'] ?? '';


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
// GET ATTENDANCE RECORDS
// =====================================================

$records = [];

if ($batchId > 0 && !empty($date)) {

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

        WHERE a.batch_id = :batch_id

        AND a.attendance_date = :attendance_date

        ORDER BY s.fullname ASC
    ");

    $stmt->execute([
        ':batch_id' => $batchId,
        ':attendance_date' => $date
    ]);

    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// =====================================================
// COUNTS
// =====================================================

$total = count($records);

$present = 0;
$absent = 0;
$late = 0;

foreach ($records as $record) {

    if ($record['status'] === 'Present') {
        $present++;
    }

    if ($record['status'] === 'Absent') {
        $absent++;
    }

    if ($record['status'] === 'Late') {
        $late++;
    }
}


// =====================================================
// SUCCESS / ERROR MESSAGE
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
        Attendance History - <?= APP_NAME ?>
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


    <div class="main-content">


        <!-- TOPBAR -->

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
                                   fa-history
                                   text-success"
                        ></i>

                        Attendance History

                    </h2>

                    <p class="text-muted mb-0">

                        View and manage attendance records.

                    </p>

                </div>


                <div class="d-flex gap-2">

                    <a
                        href="index.php"
                        class="btn btn-success"
                    >

                        <i
                            class="fas
                                   fa-calendar-check"
                        ></i>

                        Attendance

                    </a>


                    <a
                        href="report.php"
                        class="btn btn-outline-primary"
                    >

                        <i
                            class="fas
                                   fa-chart-line"
                        ></i>

                        Report

                    </a>

                </div>

            </div>



            <!-- =================================================
                 SUCCESS MESSAGE
            ================================================== -->

            <?php if (!empty($success)): ?>

                <div
                    class="alert
                           alert-success
                           alert-dismissible
                           fade show"
                    role="alert"
                >

                    <i
                        class="fas
                               fa-check-circle"
                    ></i>

                    <?= htmlspecialchars($success) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>



            <!-- =================================================
                 ERROR MESSAGE
            ================================================== -->

            <?php if (!empty($error)): ?>

                <div
                    class="alert
                           alert-danger
                           alert-dismissible
                           fade show"
                    role="alert"
                >

                    <i
                        class="fas
                               fa-exclamation-circle"
                    ></i>

                    <?= htmlspecialchars($error) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>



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
                        action="history.php"
                        class="row g-3 align-items-end"
                    >


                        <!-- BATCH -->

                        <div class="col-md-5">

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



                        <!-- DATE -->

                        <div class="col-md-4">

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
                                    $date
                                ) ?>"
                                required
                            >

                        </div>



                        <!-- BUTTON -->

                        <div class="col-md-3">

                            <button
                                type="submit"
                                class="btn
                                       btn-success
                                       w-100"
                            >

                                <i
                                    class="fas fa-search"
                                ></i>

                                View Attendance

                            </button>

                        </div>


                    </form>

                </div>

            </div>



            <?php if (
                $batchId > 0 &&
                !empty($date)
            ): ?>


                <!-- =================================================
                     SUMMARY CARDS
                ================================================== -->

                <div class="row g-3 mb-4">


                    <!-- TOTAL -->

                    <div class="col-md-3">

                        <div
                            class="card
                                   border-0
                                   shadow-sm
                                   h-100"
                        >

                            <div class="card-body">

                                <div
                                    class="d-flex
                                           justify-content-between
                                           align-items-center"
                                >

                                    <div>

                                        <h6
                                            class="text-muted
                                                   mb-1"
                                        >

                                            Total

                                        </h6>

                                        <h2
                                            class="fw-bold
                                                   mb-0"
                                        >

                                            <?= $total ?>

                                        </h2>

                                    </div>


                                    <i
                                        class="fas
                                               fa-users
                                               text-primary
                                               fs-2"
                                    ></i>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- PRESENT -->

                    <div class="col-md-3">

                        <div
                            class="card
                                   border-0
                                   shadow-sm
                                   h-100"
                        >

                            <div class="card-body">

                                <div
                                    class="d-flex
                                           justify-content-between
                                           align-items-center"
                                >

                                    <div>

                                        <h6
                                            class="text-success
                                                   mb-1"
                                        >

                                            Present

                                        </h6>

                                        <h2
                                            class="fw-bold
                                                   text-success
                                                   mb-0"
                                        >

                                            <?= $present ?>

                                        </h2>

                                    </div>


                                    <i
                                        class="fas
                                               fa-user-check
                                               text-success
                                               fs-2"
                                    ></i>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- ABSENT -->

                    <div class="col-md-3">

                        <div
                            class="card
                                   border-0
                                   shadow-sm
                                   h-100"
                        >

                            <div class="card-body">

                                <div
                                    class="d-flex
                                           justify-content-between
                                           align-items-center"
                                >

                                    <div>

                                        <h6
                                            class="text-danger
                                                   mb-1"
                                        >

                                            Absent

                                        </h6>

                                        <h2
                                            class="fw-bold
                                                   text-danger
                                                   mb-0"
                                        >

                                            <?= $absent ?>

                                        </h2>

                                    </div>


                                    <i
                                        class="fas
                                               fa-user-xmark
                                               text-danger
                                               fs-2"
                                    ></i>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- LATE -->

                    <div class="col-md-3">

                        <div
                            class="card
                                   border-0
                                   shadow-sm
                                   h-100"
                        >

                            <div class="card-body">

                                <div
                                    class="d-flex
                                           justify-content-between
                                           align-items-center"
                                >

                                    <div>

                                        <h6
                                            class="text-warning
                                                   mb-1"
                                        >

                                            Late

                                        </h6>

                                        <h2
                                            class="fw-bold
                                                   text-warning
                                                   mb-0"
                                        >

                                            <?= $late ?>

                                        </h2>

                                    </div>


                                    <i
                                        class="fas
                                               fa-clock
                                               text-warning
                                               fs-2"
                                    ></i>

                                </div>

                            </div>

                        </div>

                    </div>


                </div>



                <!-- =================================================
                     ATTENDANCE TABLE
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

                        <div
                            class="d-flex
                                   justify-content-between
                                   align-items-center
                                   flex-wrap
                                   gap-2"
                        >

                            <div>

                                <h5
                                    class="fw-bold
                                           mb-1"
                                >

                                    <i
                                        class="fas
                                               fa-users
                                               text-success"
                                    ></i>

                                    Attendance Records

                                </h5>


                                <small class="text-muted">

                                    Date:

                                    <?= date(
                                        'd M Y',
                                        strtotime($date)
                                    ) ?>

                                </small>

                            </div>


                            <span
                                class="badge
                                       bg-success
                                       fs-6"
                            >

                                <?= $total ?>

                                Record(s)

                            </span>

                        </div>

                    </div>



                    <div class="card-body p-0">


                        <?php if (empty($records)): ?>


                            <!-- NO RECORDS -->

                            <div
                                class="text-center
                                       py-5"
                            >

                                <i
                                    class="fas
                                           fa-calendar-xmark
                                           text-muted"
                                    style="
                                        font-size:55px;
                                    "
                                ></i>


                                <h5 class="mt-3">

                                    No Attendance Records

                                </h5>


                                <p class="text-muted">

                                    No attendance has been
                                    recorded for this date.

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

                                            <th>
                                                #
                                            </th>

                                            <th>
                                                Student
                                            </th>

                                            <th>
                                                Admission No.
                                            </th>

                                            <th>
                                                Gender
                                            </th>

                                            <th>
                                                Class
                                            </th>

                                            <th>
                                                Status
                                            </th>

                                            <th>
                                                Action
                                            </th>

                                        </tr>

                                    </thead>



                                    <tbody>


                                    <?php foreach (
                                        $records
                                        as $index => $record
                                    ): ?>


                                        <tr>


                                            <!-- NUMBER -->

                                            <td>

                                                <?= $index + 1 ?>

                                            </td>



                                            <!-- STUDENT -->

                                            <td>

                                                <div
                                                    class="d-flex
                                                           align-items-center
                                                           gap-2"
                                                >


                                                    <?php if (
                                                        !empty(
                                                            $record[
                                                                'passport'
                                                            ]
                                                        )
                                                    ): ?>

                                                        <img
                                                            src="<?= BASE_URL ?>assets/images/uploads/<?= htmlspecialchars(
                                                                $record[
                                                                    'passport'
                                                                ]
                                                            ) ?>"
                                                            width="45"
                                                            height="45"
                                                            style="
                                                                object-fit:cover;
                                                                border-radius:50%;
                                                            "
                                                        >

                                                    <?php else: ?>

                                                        <i
                                                            class="fas
                                                                   fa-user-circle
                                                                   text-muted"
                                                            style="
                                                                font-size:42px;
                                                            "
                                                        ></i>

                                                    <?php endif; ?>


                                                    <div>

                                                        <strong>

                                                            <?= htmlspecialchars(
                                                                $record[
                                                                    'fullname'
                                                                ]
                                                            ) ?>

                                                        </strong>

                                                    </div>

                                                </div>

                                            </td>



                                            <!-- ADMISSION NUMBER -->

                                            <td>

                                                <?= htmlspecialchars(
                                                    $record[
                                                        'admission_no'
                                                    ]
                                                    ?? '-'
                                                ) ?>

                                            </td>



                                            <!-- GENDER -->

                                            <td>

                                                <?= htmlspecialchars(
                                                    $record[
                                                        'gender'
                                                    ]
                                                    ?? '-'
                                                ) ?>

                                            </td>



                                            <!-- CLASS -->

                                            <td>

                                                <?= htmlspecialchars(
                                                    $record[
                                                        'class'
                                                    ]
                                                    ?? '-'
                                                ) ?>

                                            </td>



                                            <!-- STATUS -->

                                            <td>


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

                                                        <i
                                                            class="fas
                                                                   fa-check"
                                                        ></i>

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

                                                        <i
                                                            class="fas
                                                                   fa-times"
                                                        ></i>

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

                                                        <i
                                                            class="fas
                                                                   fa-clock"
                                                        ></i>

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
                                                            $record[
                                                                'status'
                                                            ]
                                                        ) ?>

                                                    </span>

                                                <?php endif; ?>


                                            </td>



                                            <!-- ACTION -->

                                            <td>

                                                <a
                                                    href="edit.php?id=<?= (int) $record['id'] ?>"
                                                    class="btn
                                                           btn-sm
                                                           btn-outline-primary"
                                                >

                                                    <i
                                                        class="fas
                                                               fa-edit"
                                                    ></i>

                                                    Edit

                                                </a>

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



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>