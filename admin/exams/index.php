<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// ======================================================
// GET ALL EXAMS
// ======================================================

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
        ORDER BY e.id DESC
    ");

    $stmt->execute();

    $exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die(
        "Database Error: " .
        htmlspecialchars($e->getMessage())
    );

}


// ======================================================
// STATISTICS
// ======================================================

$totalExams = count($exams);

$openExams = 0;
$closedExams = 0;

foreach ($exams as $exam) {

    if (
        strtolower(trim($exam['status'] ?? ''))
        === 'open'
    ) {

        $openExams++;

    } else {

        $closedExams++;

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

    <title>CBT Exams - PSFP Admin</title>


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

        body {
            background: #f4f6f9;
        }

        .main-content {
            min-height: 100vh;
        }

        .stat-card {

            border: none;

            border-radius: 12px;

            box-shadow:
                0 3px 12px
                rgba(0, 0, 0, 0.08);

        }

        .stat-icon {

            width: 60px;

            height: 60px;

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 24px;

        }

        .exam-card {

            border: none;

            border-radius: 12px;

            box-shadow:
                0 3px 12px
                rgba(0, 0, 0, 0.08);

        }

        .table td {

            vertical-align: middle;

        }

        .table th {

            white-space: nowrap;

        }

        .action-btn {

            width: 38px;

            height: 36px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

        }

        .subject-badge {

            background: #e5efff;

            color: #1769e0;

            padding: 5px 10px;

            border-radius: 7px;

            font-size: 13px;

            font-weight: 600;

        }

        .status-open {

            background: #198754;

            color: #fff;

        }

        .status-closed {

            background: #6c757d;

            color: #fff;

        }

    </style>

</head>


<body>


<div class="wrapper">


    <!-- ==================================================
         SIDEBAR
    =================================================== -->

    <?php

    require_once "../../includes/admin_sidebar.php";

    ?>


    <!-- ==================================================
         MAIN CONTENT
    =================================================== -->

    <div class="main-content">


        <!-- TOPBAR -->

        <?php

        require_once "../../includes/admin_topbar.php";

        ?>


        <div class="container-fluid py-4">


            <!-- ==================================================
                 PAGE HEADER
            =================================================== -->

            <div
                class="d-flex
                       justify-content-between
                       align-items-center
                       flex-wrap
                       gap-3
                       mb-4"
            >

                <div>

                    <h2
                        class="fw-bold
                               mb-1"
                    >

                        <i
                            class="fas
                                   fa-desktop
                                   text-success"
                        ></i>

                        CBT Exams

                    </h2>


                    <p
                        class="text-muted
                               mb-0"
                    >

                        Create and manage PSFP
                        computer-based examinations.

                    </p>

                </div>


                <a
                    href="add.php"
                    class="btn btn-success"
                >

                    <i
                        class="fas fa-plus"
                    ></i>

                    Add Exam

                </a>

            </div>



            <!-- ==================================================
                 ERROR MESSAGE
            =================================================== -->

            <?php if (isset($_GET['error'])): ?>

                <div
                    class="alert
                           alert-danger
                           alert-dismissible
                           fade
                           show"
                >

                    <i
                        class="fas
                               fa-circle-exclamation"
                    ></i>

                    <?= htmlspecialchars(
                        $_GET['error']
                    ) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>



            <!-- ==================================================
                 SUCCESS MESSAGE
            =================================================== -->

            <?php if (isset($_GET['success'])): ?>

                <div
                    class="alert
                           alert-success
                           alert-dismissible
                           fade
                           show"
                >

                    <i
                        class="fas
                               fa-circle-check"
                    ></i>

                    <?= htmlspecialchars(
                        $_GET['success']
                    ) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>



            <!-- ==================================================
                 STATISTICS
            =================================================== -->

            <div class="row g-4 mb-4">


                <!-- TOTAL EXAMS -->

                <div class="col-md-4">

                    <div class="card stat-card h-100">

                        <div
                            class="card-body
                                   d-flex
                                   justify-content-between
                                   align-items-center"
                        >

                            <div>

                                <p
                                    class="text-muted
                                           mb-2"
                                >

                                    Total Exams

                                </p>


                                <h2
                                    class="fw-bold
                                           mb-0"
                                >

                                    <?= $totalExams ?>

                                </h2>

                            </div>


                            <div
                                class="stat-icon
                                       bg-success-subtle
                                       text-success"
                            >

                                <i
                                    class="fas
                                           fa-file-circle-check"
                                ></i>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- OPEN EXAMS -->

                <div class="col-md-4">

                    <div class="card stat-card h-100">

                        <div
                            class="card-body
                                   d-flex
                                   justify-content-between
                                   align-items-center"
                        >

                            <div>

                                <p
                                    class="text-muted
                                           mb-2"
                                >

                                    Open Exams

                                </p>


                                <h2
                                    class="fw-bold
                                           text-success
                                           mb-0"
                                >

                                    <?= $openExams ?>

                                </h2>

                            </div>


                            <div
                                class="stat-icon
                                       bg-success-subtle
                                       text-success"
                            >

                                <i
                                    class="fas
                                           fa-folder-open"
                                ></i>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- CLOSED EXAMS -->

                <div class="col-md-4">

                    <div class="card stat-card h-100">

                        <div
                            class="card-body
                                   d-flex
                                   justify-content-between
                                   align-items-center"
                        >

                            <div>

                                <p
                                    class="text-muted
                                           mb-2"
                                >

                                    Closed Exams

                                </p>


                                <h2
                                    class="fw-bold
                                           text-secondary
                                           mb-0"
                                >

                                    <?= $closedExams ?>

                                </h2>

                            </div>


                            <div
                                class="stat-icon
                                       bg-secondary-subtle
                                       text-secondary"
                            >

                                <i
                                    class="fas
                                           fa-folder"
                                ></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            <!-- ==================================================
                 EXAMINATION LIST
            =================================================== -->

            <div class="card exam-card">


                <!-- CARD HEADER -->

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

                        <h5
                            class="fw-bold
                                   mb-0"
                        >

                            <i
                                class="fas
                                       fa-list
                                       text-success"
                            ></i>

                            Examination List

                        </h5>


                        <span
                            class="text-muted"
                        >

                            <?= $totalExams ?> exam(s)

                        </span>

                    </div>

                </div>



                <!-- CARD BODY -->

                <div class="card-body p-0">


                    <?php if (empty($exams)): ?>


                        <!-- NO EXAMS -->

                        <div
                            class="text-center
                                   py-5"
                        >

                            <i
                                class="fas
                                       fa-file-circle-question
                                       fa-3x
                                       text-muted
                                       mb-3"
                            ></i>


                            <h5
                                class="fw-bold"
                            >

                                No Exams Found

                            </h5>


                            <p
                                class="text-muted"
                            >

                                No examination has
                                been created yet.

                            </p>


                            <a
                                href="add.php"
                                class="btn btn-success"
                            >

                                <i
                                    class="fas fa-plus"
                                ></i>

                                Create First Exam

                            </a>

                        </div>


                    <?php else: ?>


                        <div
                            class="table-responsive"
                        >

                            <table
                                class="table
                                       table-hover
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
                                            Exam Title
                                        </th>

                                        <th>
                                            Subject
                                        </th>

                                        <th>
                                            Duration
                                        </th>

                                        <th>
                                            Total Marks
                                        </th>

                                        <th>
                                            Exam Date
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                        <th>
                                            Actions
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>


                                <?php

                                $number = 1;

                                foreach (
                                    $exams
                                    as $exam
                                ):

                                    /*
                                     * VERY IMPORTANT
                                     *
                                     * This is the actual ID
                                     * from exams.id
                                     */

                                    $examId = (int)
                                        $exam['id'];

                                ?>


                                    <tr>


                                        <!-- NUMBER -->

                                        <td>

                                            <?= $number ?>

                                        </td>



                                        <!-- EXAM TITLE -->

                                        <td>

                                            <strong>

                                                <?= htmlspecialchars(
                                                    $exam['exam_title']
                                                ) ?>

                                            </strong>

                                        </td>



                                        <!-- SUBJECT -->

                                        <td>

                                            <span
                                                class="subject-badge"
                                            >

                                                <?= htmlspecialchars(
                                                    $exam['subject_name']
                                                    ?? 'N/A'
                                                ) ?>

                                            </span>

                                        </td>



                                        <!-- DURATION -->

                                        <td>

                                            <?= (int)
                                                $exam['duration']
                                            ?>

                                            minutes

                                        </td>



                                        <!-- TOTAL MARKS -->

                                        <td>

                                            <strong>

                                                <?= (int)
                                                    $exam['total_marks']
                                                ?>

                                            </strong>

                                        </td>



                                        <!-- EXAM DATE -->

                                        <td>

                                            <?php

                                            if (
                                                !empty(
                                                    $exam['exam_date']
                                                )
                                            ) {

                                                echo htmlspecialchars(
                                                    date(
                                                        'd M Y',
                                                        strtotime(
                                                            $exam['exam_date']
                                                        )
                                                    )
                                                );

                                            } else {

                                                echo 'N/A';

                                            }

                                            ?>

                                        </td>



                                        <!-- STATUS -->

                                        <td>

                                            <?php

                                            $status = strtolower(
                                                trim(
                                                    $exam['status']
                                                    ?? ''
                                                )
                                            );

                                            ?>


                                            <?php if (
                                                $status === 'open'
                                            ): ?>

                                                <span
                                                    class="badge
                                                           status-open"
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
                                                           status-closed"
                                                >

                                                    <?= htmlspecialchars(
                                                        $exam['status']
                                                        ?? 'Closed'
                                                    ) ?>

                                                </span>

                                            <?php endif; ?>

                                        </td>



                                        <!-- =================================================
                                             ACTIONS
                                        ================================================== -->

                                        <td>

                                            <div
                                                class="d-flex
                                                       gap-1"
                                            >


                                                <!-- ==========================================
                                                     VIEW QUESTIONS
                                                     ========================================== -->

                                                <a
                                                    href="<?= BASE_URL ?>admin/exams/questions/index.php?exam_id=<?= $examId ?>"
                                                    class="btn
                                                           btn-sm
                                                           btn-outline-success
                                                           action-btn"
                                                    title="View Questions"
                                                >

                                                    <i
                                                        class="fas
                                                               fa-eye"
                                                    ></i>

                                                </a>



                                                <!-- ==========================================
                                                     EDIT EXAM
                                                     ========================================== -->

                                                <a
                                                    href="edit.php?id=<?= $examId ?>"
                                                    class="btn
                                                           btn-sm
                                                           btn-outline-primary
                                                           action-btn"
                                                    title="Edit Exam"
                                                >

                                                    <i
                                                        class="fas
                                                               fa-edit"
                                                    ></i>

                                                </a>



                                                <!-- ==========================================
                                                     DELETE EXAM
                                                     ========================================== -->

                                                <a
                                                    href="delete.php?id=<?= $examId ?>"
                                                    class="btn
                                                           btn-sm
                                                           btn-outline-danger
                                                           action-btn"
                                                    title="Delete Exam"

                                                    onclick="
                                                        return confirm(
                                                            'Are you sure you want to delete this exam?'
                                                        );
                                                    "
                                                >

                                                    <i
                                                        class="fas
                                                               fa-trash"
                                                    ></i>

                                                </a>


                                            </div>

                                        </td>


                                    </tr>


                                <?php

                                    $number++;

                                endforeach;

                                ?>


                                </tbody>

                            </table>

                        </div>


                    <?php endif; ?>


                </div>

            </div>


        </div>

    </div>

</div>



<!-- ======================================================
     BOOTSTRAP JS
====================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>