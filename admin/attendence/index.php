<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// GET ALL BATCHES
// =====================================================

$stmt = $pdo->query("
    SELECT
        id,
        batch_name,
        start_date,
        end_date,
        status
    FROM batches
    ORDER BY id DESC
");

$batches = $stmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================================
// DEFAULT DATE
// =====================================================

$attendanceDate = date('Y-m-d');


// =====================================================
// MESSAGES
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
        Attendance - <?= APP_NAME ?>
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


        <!-- TOPBAR -->

        <?php require_once "../../includes/admin_topbar.php"; ?>


        <!-- =================================================
             PAGE CONTENT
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


                <div>

                    <h2 class="fw-bold mb-1">

                        <i
                            class="fas
                                   fa-calendar-check
                                   text-success"
                        ></i>

                        Attendance

                    </h2>


                    <p class="text-muted mb-0">

                        Manage student attendance by batch.

                    </p>

                </div>



                <!-- =================================================
                     NAVIGATION BUTTONS
                ================================================== -->

                <div
                    class="d-flex
                           gap-2
                           flex-wrap"
                >


                    <a
                        href="history.php"
                        class="btn
                               btn-outline-success"
                    >

                        <i
                            class="fas fa-history"
                        ></i>

                        Attendance History

                    </a>



                    <a
                        href="report.php"
                        class="btn
                               btn-outline-primary"
                    >

                        <i
                            class="fas fa-chart-line"
                        ></i>

                        Attendance Report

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
                 TAKE ATTENDANCE CARD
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
                                   fa-calendar-plus
                                   text-success"
                        ></i>

                        Take Attendance

                    </h5>

                </div>



                <div class="card-body">


                    <form
                        method="GET"
                        action="take.php"
                    >


                        <div class="row g-4">


                            <!-- =================================================
                                 BATCH
                            ================================================== -->

                            <div class="col-md-6">

                                <label
                                    class="form-label
                                           fw-semibold"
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
                                        >

                                            <?= htmlspecialchars(
                                                $batch['batch_name']
                                            ) ?>


                                            <?php if (
                                                $batch['status']
                                                === 'Open'
                                            ): ?>

                                                - Open

                                            <?php else: ?>

                                                - Closed

                                            <?php endif; ?>


                                        </option>


                                    <?php endforeach; ?>


                                </select>


                                <small
                                    class="text-muted"
                                >

                                    Students will be loaded from
                                    this batch only.

                                </small>


                            </div>



                            <!-- =================================================
                                 DATE
                            ================================================== -->

                            <div class="col-md-6">

                                <label
                                    class="form-label
                                           fw-semibold"
                                >

                                    Attendance Date

                                </label>


                                <input
                                    type="date"
                                    name="date"
                                    class="form-control"
                                    value="<?= $attendanceDate ?>"
                                    required
                                >


                                <small
                                    class="text-muted"
                                >

                                    Select the date for attendance.

                                </small>


                            </div>



                            <!-- =================================================
                                 BUTTON
                            ================================================== -->

                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="btn
                                           btn-success
                                           px-4"
                                >

                                    <i
                                        class="fas fa-users"
                                    ></i>

                                    Load Students

                                </button>

                            </div>


                        </div>


                    </form>


                </div>

            </div>



            <!-- =================================================
                 AVAILABLE BATCHES
            ================================================== -->

            <div
                class="card
                       border-0
                       shadow-sm
                       mt-4"
            >


                <div
                    class="card-header
                           bg-white
                           py-3"
                >

                    <div
                        class="d-flex
                               justify-content-between
                               align-items-center"
                    >

                        <h5 class="fw-bold mb-0">

                            <i
                                class="fas
                                       fa-layer-group
                                       text-success"
                            ></i>

                            Available Batches

                        </h5>


                        <span class="text-muted">

                            <?= count($batches) ?> Batch(s)

                        </span>

                    </div>

                </div>



                <div class="card-body p-0">


                    <?php if (empty($batches)): ?>


                        <!-- =================================================
                             NO BATCH
                        ================================================== -->

                        <div
                            class="text-center
                                   py-5"
                        >

                            <i
                                class="fas
                                       fa-layer-group
                                       text-muted"
                                style="font-size:50px;"
                            ></i>


                            <h5 class="mt-3">

                                No Batches Found

                            </h5>


                            <p class="text-muted">

                                Create a batch before taking
                                attendance.

                            </p>


                        </div>


                    <?php else: ?>


                        <!-- =================================================
                             BATCH TABLE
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

                                        <th>#</th>

                                        <th>
                                            Batch Name
                                        </th>

                                        <th>
                                            Start Date
                                        </th>

                                        <th>
                                            End Date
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
                                    $batches
                                    as $index => $batch
                                ): ?>


                                    <tr>


                                        <!-- NUMBER -->

                                        <td>

                                            <?= $index + 1 ?>

                                        </td>



                                        <!-- BATCH -->

                                        <td>

                                            <strong>

                                                <?= htmlspecialchars(
                                                    $batch['batch_name']
                                                ) ?>

                                            </strong>

                                        </td>



                                        <!-- START -->

                                        <td>

                                            <?php

                                            echo !empty(
                                                $batch['start_date']
                                            )

                                                ? date(
                                                    'd M Y',
                                                    strtotime(
                                                        $batch['start_date']
                                                    )
                                                )

                                                : '-';

                                            ?>

                                        </td>



                                        <!-- END -->

                                        <td>

                                            <?php

                                            echo !empty(
                                                $batch['end_date']
                                            )

                                                ? date(
                                                    'd M Y',
                                                    strtotime(
                                                        $batch['end_date']
                                                    )
                                                )

                                                : '-';

                                            ?>

                                        </td>



                                        <!-- STATUS -->

                                        <td>


                                            <?php if (
                                                $batch['status']
                                                === 'Open'
                                            ): ?>


                                                <span
                                                    class="badge
                                                           bg-success"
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
                                                           bg-secondary"
                                                >

                                                    <i
                                                        class="fas
                                                               fa-lock"
                                                    ></i>

                                                    Closed

                                                </span>


                                            <?php endif; ?>


                                        </td>



                                        <!-- ACTION -->

                                        <td>


                                            <a
                                                href="take.php?batch_id=<?= (int) $batch['id'] ?>&date=<?= $attendanceDate ?>"
                                                class="btn
                                                       btn-sm
                                                       btn-success"
                                            >

                                                <i
                                                    class="fas
                                                           fa-calendar-check"
                                                ></i>

                                                Take Attendance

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



            <!-- =================================================
                 QUICK LINKS
            ================================================== -->

            <div class="row g-3 mt-1">


                <!-- HISTORY -->

                <div class="col-md-6">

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

                                    <h5 class="fw-bold">

                                        <i
                                            class="fas
                                                   fa-history
                                                   text-success"
                                        ></i>

                                        Attendance History

                                    </h5>


                                    <p
                                        class="text-muted
                                               mb-3"
                                    >

                                        View attendance records
                                        for a specific batch and date.

                                    </p>


                                    <a
                                        href="history.php"
                                        class="btn
                                               btn-outline-success"
                                    >

                                        View History

                                        <i
                                            class="fas
                                                   fa-arrow-right"
                                        ></i>

                                    </a>

                                </div>


                                <i
                                    class="fas
                                           fa-calendar-days
                                           text-success"
                                    style="font-size:45px;"
                                ></i>


                            </div>


                        </div>

                    </div>

                </div>



                <!-- REPORT -->

                <div class="col-md-6">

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

                                    <h5 class="fw-bold">

                                        <i
                                            class="fas
                                                   fa-chart-line
                                                   text-primary"
                                        ></i>

                                        Attendance Report

                                    </h5>


                                    <p
                                        class="text-muted
                                               mb-3"
                                    >

                                        View attendance statistics
                                        for every student.

                                    </p>


                                    <a
                                        href="report.php"
                                        class="btn
                                               btn-outline-primary"
                                    >

                                        View Report

                                        <i
                                            class="fas
                                                   fa-arrow-right"
                                        ></i>

                                    </a>

                                </div>


                                <i
                                    class="fas
                                           fa-chart-pie
                                           text-primary"
                                    style="font-size:45px;"
                                ></i>


                            </div>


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