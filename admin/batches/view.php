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
// GET BATCH INFORMATION
// =====================================================

$stmt = $pdo->prepare("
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

$stmt->execute([
    ':id' => $batchId
]);

$batch = $stmt->fetch(PDO::FETCH_ASSOC);


// =====================================================
// CHECK BATCH EXISTS
// =====================================================

if (!$batch) {

    header("Location: index.php?error=Batch not found.");
    exit;

}


// =====================================================
// SEARCH VALUE
// =====================================================

$search = trim($_GET['search'] ?? '');


// =====================================================
// GET STUDENTS BELONGING TO THIS BATCH
// =====================================================

$studentSql = "
    SELECT
        s.id,
        s.admission_no,
        s.fullname,
        s.gender,
        s.class,
        s.phone,
        s.email,
        s.passport,
        s.status,

        se.id AS enrollment_id,
        se.enrolled_at

    FROM student_enrollments se

    INNER JOIN students s
        ON s.id = se.student_id

    WHERE se.batch_id = :batch_id
";


$params = [
    ':batch_id' => $batchId
];


// =====================================================
// SEARCH WITHIN THIS BATCH ONLY
// =====================================================

if ($search !== '') {

    $studentSql .= "
        AND (
            s.fullname LIKE :search
            OR s.admission_no LIKE :search
            OR s.phone LIKE :search
        )
    ";

    $params[':search'] = '%' . $search . '%';
}


// =====================================================
// ORDER
// =====================================================

$studentSql .= "
    ORDER BY s.fullname ASC
";


// =====================================================
// EXECUTE
// =====================================================

$studentStmt = $pdo->prepare($studentSql);

$studentStmt->execute($params);

$students = $studentStmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================================
// TOTAL STUDENTS
// =====================================================

$totalStudents = count($students);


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

        <?= htmlspecialchars($batch['batch_name']) ?>

        -

        <?= APP_NAME ?>

    </title>


    <!-- =================================================
         BOOTSTRAP
    ================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- =================================================
         FONT AWESOME
    ================================================== -->

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet"
    >


    <!-- =================================================
         ADMIN CSS
    ================================================== -->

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
                 BACK BUTTON
            ================================================== -->

            <div class="mb-3">

                <a
                    href="index.php"
                    class="btn btn-light"
                >

                    <i class="fas fa-arrow-left"></i>

                    Back to Batches

                </a>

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

                    <i class="fas fa-check-circle"></i>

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
                 BATCH HEADER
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


                        <!-- BATCH NAME -->

                        <div>

                            <h2 class="fw-bold mb-1">

                                <i
                                    class="fas
                                           fa-layer-group
                                           text-success"
                                ></i>

                                <?= htmlspecialchars(
                                    $batch['batch_name']
                                ) ?>

                            </h2>


                            <p class="text-muted mb-0">

                                Batch Information

                            </p>

                        </div>



                        <!-- STATUS -->

                        <div>

                            <?php if (
                                $batch['status'] === 'Open'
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
                                        class="fas
                                               fa-lock"
                                    ></i>

                                    Closed

                                </span>

                            <?php endif; ?>

                        </div>


                    </div>


                </div>

            </div>



            <!-- =================================================
                 BATCH STATISTICS
            ================================================== -->

            <div class="row g-4 mb-4">


                <!-- START DATE -->

                <div class="col-md-3">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               h-100"
                    >

                        <div class="card-body">

                            <small class="text-muted">

                                Start Date

                            </small>

                            <h5 class="fw-bold mt-2">

                                <?php

                                if (
                                    !empty(
                                        $batch['start_date']
                                    )
                                ) {

                                    echo date(
                                        'd M Y',
                                        strtotime(
                                            $batch['start_date']
                                        )
                                    );

                                } else {

                                    echo '-';

                                }

                                ?>

                            </h5>

                        </div>

                    </div>

                </div>



                <!-- END DATE -->

                <div class="col-md-3">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               h-100"
                    >

                        <div class="card-body">

                            <small class="text-muted">

                                End Date

                            </small>

                            <h5 class="fw-bold mt-2">

                                <?php

                                if (
                                    !empty(
                                        $batch['end_date']
                                    )
                                ) {

                                    echo date(
                                        'd M Y',
                                        strtotime(
                                            $batch['end_date']
                                        )
                                    );

                                } else {

                                    echo '-';

                                }

                                ?>

                            </h5>

                        </div>

                    </div>

                </div>



                <!-- DURATION -->

                <div class="col-md-3">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               h-100"
                    >

                        <div class="card-body">

                            <small class="text-muted">

                                Duration

                            </small>

                            <h5 class="fw-bold mt-2">

                                <?= htmlspecialchars(
                                    $batch['duration'] ?? '-'
                                ) ?>

                            </h5>

                        </div>

                    </div>

                </div>



                <!-- STUDENTS -->

                <div class="col-md-3">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               h-100"
                    >

                        <div class="card-body">

                            <small class="text-muted">

                                Students

                            </small>

                            <h5
                                class="fw-bold
                                       mt-2
                                       text-success"
                            >

                                <?= $totalStudents ?>

                            </h5>

                        </div>

                    </div>

                </div>


            </div>



            <!-- =================================================
                 STUDENTS CARD
            ================================================== -->

            <div
                class="card
                       border-0
                       shadow-sm"
            >


                <!-- =================================================
                     HEADER
                ================================================== -->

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


                        <!-- TITLE -->

                        <h5 class="fw-bold mb-0">

                            <i
                                class="fas
                                       fa-users
                                       text-success"
                            ></i>

                            Students in this Batch

                        </h5>



                        <!-- ACTIONS -->

                        <div
                            class="d-flex
                                   align-items-center
                                   gap-2"
                        >


                            <span class="text-muted">

                                <?= $totalStudents ?>

                                student(s)

                            </span>


                            <?php if (
                                $batch['status'] === 'Open'
                            ): ?>

                                <a
                                    href="enroll.php?id=<?= $batchId ?>"
                                    class="btn
                                           btn-success
                                           btn-sm"
                                >

                                    <i
                                        class="fas fa-user-plus"
                                    ></i>

                                    Enroll Student

                                </a>

                            <?php endif; ?>


                        </div>


                    </div>



                    <!-- =================================================
                         SEARCH
                    ================================================== -->

                    <div class="mt-3">


                        <form
                            method="GET"
                            action="view.php"
                            class="row g-2"
                        >


                            <!-- BATCH ID -->

                            <input
                                type="hidden"
                                name="id"
                                value="<?= $batchId ?>"
                            >


                            <!-- SEARCH INPUT -->

                            <div class="col-md-8">

                                <div class="input-group">

                                    <span
                                        class="input-group-text
                                               bg-white"
                                    >

                                        <i
                                            class="fas
                                                   fa-search
                                                   text-success"
                                        ></i>

                                    </span>


                                    <input
                                        type="text"
                                        name="search"
                                        class="form-control"
                                        placeholder="Search student by name, admission no. or phone..."
                                        value="<?= htmlspecialchars(
                                            $search
                                        ) ?>"
                                    >

                                </div>

                            </div>



                            <!-- SEARCH BUTTON -->

                            <div class="col-md-auto">

                                <button
                                    type="submit"
                                    class="btn btn-success"
                                >

                                    <i
                                        class="fas fa-search"
                                    ></i>

                                    Search

                                </button>

                            </div>



                            <!-- CLEAR BUTTON -->

                            <?php if (
                                $search !== ''
                            ): ?>

                                <div class="col-md-auto">

                                    <a
                                        href="view.php?id=<?= $batchId ?>"
                                        class="btn
                                               btn-outline-secondary"
                                    >

                                        <i
                                            class="fas fa-times"
                                        ></i>

                                        Clear

                                    </a>

                                </div>

                            <?php endif; ?>


                        </form>


                    </div>


                </div>



                <!-- =================================================
                     TABLE BODY
                ================================================== -->

                <div class="card-body p-0">


                    <?php if (empty($students)): ?>


                        <!-- =================================================
                             NO STUDENTS
                        ================================================== -->

                        <div
                            class="text-center
                                   py-5"
                        >


                            <?php if (
                                $search !== ''
                            ): ?>


                                <i
                                    class="fas
                                           fa-search
                                           text-muted"
                                    style="
                                        font-size:55px;
                                    "
                                ></i>


                                <h5 class="mt-3">

                                    No Student Found

                                </h5>


                                <p class="text-muted">

                                    No student matching

                                    <strong>
                                        <?= htmlspecialchars(
                                            $search
                                        ) ?>
                                    </strong>

                                    was found in this batch.

                                </p>


                                <a
                                    href="view.php?id=<?= $batchId ?>"
                                    class="btn
                                           btn-outline-secondary"
                                >

                                    <i
                                        class="fas fa-times"
                                    ></i>

                                    Clear Search

                                </a>


                            <?php else: ?>


                                <i
                                    class="fas
                                           fa-user-graduate
                                           text-muted"
                                    style="
                                        font-size:55px;
                                    "
                                ></i>


                                <h5 class="mt-3">

                                    No students in this batch

                                </h5>


                                <p class="text-muted">

                                    There are currently no students
                                    enrolled in

                                    <strong>

                                        <?= htmlspecialchars(
                                            $batch['batch_name']
                                        ) ?>

                                    </strong>.

                                </p>


                                <?php if (
                                    $batch['status'] === 'Open'
                                ): ?>

                                    <a
                                        href="enroll.php?id=<?= $batchId ?>"
                                        class="btn btn-success"
                                    >

                                        <i
                                            class="fas
                                                   fa-user-plus"
                                        ></i>

                                        Enroll Student

                                    </a>

                                <?php endif; ?>


                            <?php endif; ?>


                        </div>


                    <?php else: ?>


                        <!-- =================================================
                             STUDENTS TABLE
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
                                            Full Name
                                        </th>


                                        <th>
                                            Gender
                                        </th>


                                        <th>
                                            Class
                                        </th>


                                        <th>
                                            Phone
                                        </th>


                                        <th>
                                            Status
                                        </th>


                                        <th>
                                            Enrolled At
                                        </th>


                                        <th
                                            class="text-center"
                                        >

                                            Actions

                                        </th>


                                    </tr>

                                </thead>



                                <tbody>


                                <?php foreach (
                                    $students
                                    as $index => $student
                                ): ?>


                                    <tr>


                                        <!-- NUMBER -->

                                        <td>

                                            <?= $index + 1 ?>

                                        </td>



                                        <!-- PASSPORT -->

                                        <td>


                                            <?php if (
                                                !empty(
                                                    $student['passport']
                                                )
                                            ): ?>

                                                <img
                                                    src="<?= BASE_URL ?>assets/images/uploads/<?= htmlspecialchars(
                                                        $student['passport']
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



                                        <!-- ADMISSION NUMBER -->

                                        <td>

                                            <strong>

                                                <?= htmlspecialchars(
                                                    $student[
                                                        'admission_no'
                                                    ] ?? '-'
                                                ) ?>

                                            </strong>

                                        </td>



                                        <!-- FULL NAME -->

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
                                                ] ?? '-'
                                            ) ?>

                                        </td>



                                        <!-- CLASS -->

                                        <td>

                                            <?= htmlspecialchars(
                                                $student[
                                                    'class'
                                                ] ?? '-'
                                            ) ?>

                                        </td>



                                        <!-- PHONE -->

                                        <td>

                                            <?= htmlspecialchars(
                                                $student[
                                                    'phone'
                                                ] ?? '-'
                                            ) ?>

                                        </td>



                                        <!-- STATUS -->

                                        <td>


                                            <?php

                                            $studentStatus =
                                                $student['status']
                                                ?? '';

                                            ?>


                                            <?php if (
                                                $studentStatus
                                                === 'Active'
                                            ): ?>

                                                <span
                                                    class="badge
                                                           bg-success"
                                                >

                                                    Active

                                                </span>


                                            <?php elseif (
                                                $studentStatus
                                                === 'Pending'
                                            ): ?>

                                                <span
                                                    class="badge
                                                           bg-warning
                                                           text-dark"
                                                >

                                                    Pending

                                                </span>


                                            <?php elseif (
                                                $studentStatus
                                                === 'Graduated'
                                            ): ?>

                                                <span
                                                    class="badge
                                                           bg-primary"
                                                >

                                                    Graduated

                                                </span>


                                            <?php else: ?>

                                                <span
                                                    class="badge
                                                           bg-secondary"
                                                >

                                                    <?= htmlspecialchars(
                                                        $studentStatus
                                                    ) ?>

                                                </span>

                                            <?php endif; ?>


                                        </td>



                                        <!-- ENROLLED DATE -->

                                        <td>

                                            <?php

                                            if (
                                                !empty(
                                                    $student[
                                                        'enrolled_at'
                                                    ]
                                                )
                                            ) {

                                                echo date(
                                                    'd M Y',
                                                    strtotime(
                                                        $student[
                                                            'enrolled_at'
                                                        ]
                                                    )
                                                );

                                            } else {

                                                echo '-';

                                            }

                                            ?>

                                        </td>



                                        <!-- ACTIONS -->

                                        <td
                                            class="text-center"
                                        >


                                            <!-- VIEW STUDENT -->

                                            <a
                                                href="<?= BASE_URL ?>admin/students/view.php?id=<?= (int) $student['id'] ?>"
                                                class="btn
                                                       btn-sm
                                                       btn-outline-primary"
                                                title="View Student"
                                            >

                                                <i
                                                    class="fas
                                                           fa-eye"
                                                ></i>

                                            </a>



                                            <!-- REMOVE FROM BATCH -->

                                            <a
                                                href="remove_student.php?batch_id=<?= $batchId ?>&enrollment_id=<?= (int) $student['enrollment_id'] ?>"
                                                class="btn
                                                       btn-sm
                                                       btn-outline-danger"
                                                title="Remove from Batch"
                                                onclick="
                                                    return confirm(
                                                        'Are you sure you want to remove this student from this batch?'
                                                    );
                                                "
                                            >

                                                <i
                                                    class="fas
                                                           fa-user-minus"
                                                ></i>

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