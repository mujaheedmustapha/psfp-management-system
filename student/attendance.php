<?php

session_start();

require_once __DIR__ . '/../config/database.php';


/*
|--------------------------------------------------------------------------
| CHECK STUDENT LOGIN
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION['student_logged_in']) ||
    $_SESSION['student_logged_in'] !== true ||
    !isset($_SESSION['student_id'])
) {
    header("Location: login.php");
    exit;
}


$student_id = (int) $_SESSION['student_id'];

$error = "";

$student = null;
$attendance = [];


/*
|--------------------------------------------------------------------------
| GET STUDENT
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            admission_no,
            fullname,
            class,
            school,
            passport
        FROM students
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$student_id]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);


    if (!$student) {

        session_unset();
        session_destroy();

        header("Location: login.php");
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | GET ATTENDANCE
    |--------------------------------------------------------------------------
    |
    | We are using student_id to make sure the student
    | sees only his/her own attendance.
    |
    */

    $stmt = $pdo->prepare("
        SELECT *
        FROM attendance
        WHERE student_id = ?
        ORDER BY id DESC
    ");

    $stmt->execute([$student_id]);

    $attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);


} catch (PDOException $e) {

    $error = $e->getMessage();

}


/*
|--------------------------------------------------------------------------
| ATTENDANCE STATISTICS
|--------------------------------------------------------------------------
*/

$total_days = count($attendance);

$present = 0;
$absent = 0;
$late = 0;


foreach ($attendance as $record) {

    $status = strtolower(
        trim($record['status'] ?? '')
    );


    if ($status === 'present') {

        $present++;

    } elseif ($status === 'absent') {

        $absent++;

    } elseif ($status === 'late') {

        $late++;

    }

}


$attendance_percentage = 0;


if ($total_days > 0) {

    $attendance_percentage =
        (($present + $late) / $total_days) * 100;

}


$attendance_percentage =
    number_format(
        $attendance_percentage,
        1
    );


/*
|--------------------------------------------------------------------------
| PASSPORT
|--------------------------------------------------------------------------
*/

$passport = trim(
    $student['passport'] ?? ''
);

$passport_url = "";


if ($passport !== "") {

    $passport_url =
        "../uploads/students/" .
        rawurlencode($passport);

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
        Attendance | PSFP Student Portal
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #f4f7f5;

            color: #222;

        }


        /* NAVBAR */

        .navbar-custom {

            background: #087443;

            min-height: 70px;

            box-shadow:
                0 2px 10px
                rgba(0,0,0,.10);

        }


        .brand {

            color: white;

            text-decoration: none;

            font-size: 21px;

            font-weight: bold;

        }


        .brand:hover {

            color: white;

        }


        .nav-btn {

            color: white;

            border:
                1px solid
                rgba(255,255,255,.5);

            padding: 8px 14px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

        }


        .nav-btn:hover {

            background: white;

            color: #087443;

        }


        /* MAIN */

        .main-container {

            max-width: 1200px;

            margin: auto;

            padding: 30px 20px;

        }


        /* STUDENT HEADER */

        .student-header {

            background: white;

            border-radius: 14px;

            padding: 25px;

            margin-bottom: 25px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,.06);

        }


        .student-photo {

            width: 80px;

            height: 80px;

            object-fit: cover;

            border-radius: 12px;

            border:
                3px solid #087443;

        }


        .photo-placeholder {

            width: 80px;

            height: 80px;

            border-radius: 12px;

            background: #e9f5ef;

            color: #087443;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 32px;

            border:
                3px solid #087443;

        }


        .student-name {

            font-size: 23px;

            font-weight: bold;

            margin-bottom: 5px;

        }


        .student-details {

            color: #777;

            margin: 0;

        }


        /* STAT CARDS */

        .stat-card {

            background: white;

            border-radius: 12px;

            padding: 22px;

            height: 100%;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,.05);

        }


        .stat-icon {

            width: 48px;

            height: 48px;

            border-radius: 10px;

            background: #e9f5ef;

            color: #087443;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 21px;

            margin-bottom: 12px;

        }


        .stat-label {

            color: #777;

            font-size: 13px;

            margin-bottom: 4px;

        }


        .stat-value {

            font-size: 25px;

            font-weight: bold;

        }


        /* SECTION */

        .section-title {

            font-size: 21px;

            font-weight: bold;

            margin-bottom: 18px;

        }


        /* TABLE */

        .attendance-card {

            background: white;

            border-radius: 12px;

            padding: 20px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,.05);

        }


        .table th {

            white-space: nowrap;

        }


        /* STATUS */

        .status-present {

            background: #d1e7dd;

            color: #0f5132;

        }


        .status-absent {

            background: #f8d7da;

            color: #842029;

        }


        .status-late {

            background: #fff3cd;

            color: #664d03;

        }


        .status-default {

            background: #e2e3e5;

            color: #41464b;

        }


        .status-badge {

            padding: 6px 10px;

            border-radius: 6px;

            font-size: 12px;

            font-weight: bold;

        }


        /* EMPTY */

        .empty-state {

            background: white;

            border-radius: 12px;

            padding: 55px 20px;

            text-align: center;

            color: #777;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,.05);

        }


        .empty-state i {

            font-size: 50px;

            color: #087443;

            margin-bottom: 15px;

        }


        /* FOOTER */

        footer {

            margin-top: 40px;

            padding: 20px;

            text-align: center;

            color: #777;

            font-size: 13px;

        }


        @media (max-width: 576px) {

            .main-container {

                padding: 20px 15px;

            }


            .student-name {

                font-size: 20px;

            }

        }

    </style>

</head>


<body>


<!-- ==========================================================
     NAVBAR
=========================================================== -->

<nav class="navbar-custom">

    <div class="container-fluid px-4 py-3">

        <div
            class="d-flex
                   justify-content-between
                   align-items-center"
        >

            <a
                href="dashboard.php"
                class="brand"
            >

                <i class="fas fa-flask"></i>

                PSFP Student Portal

            </a>


            <div class="d-flex gap-2">

                <a
                    href="dashboard.php"
                    class="nav-btn"
                >

                    <i class="fas fa-home"></i>

                    Dashboard

                </a>


                <a
                    href="logout.php"
                    class="nav-btn"
                >

                    <i class="fas fa-sign-out-alt"></i>

                    Logout

                </a>

            </div>

        </div>

    </div>

</nav>



<!-- ==========================================================
     MAIN
=========================================================== -->

<div class="main-container">


    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <strong>
                Database Error:
            </strong>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>



    <!-- STUDENT HEADER -->

    <div class="student-header">


        <div
            class="d-flex
                   align-items-center
                   gap-3
                   flex-wrap"
        >


            <!-- PHOTO -->

            <?php if ($passport_url !== ""): ?>

                <img
                    src="<?= htmlspecialchars($passport_url) ?>"
                    class="student-photo"
                    alt="Student Passport"
                >

            <?php else: ?>

                <div class="photo-placeholder">

                    <i class="fas fa-user"></i>

                </div>

            <?php endif; ?>


            <!-- DETAILS -->

            <div>

                <div class="student-name">

                    <?= htmlspecialchars(
                        $student['fullname']
                    ) ?>

                </div>


                <p class="student-details">

                    <?= htmlspecialchars(
                        $student['admission_no']
                    ) ?>

                    &nbsp; • &nbsp;

                    <?= htmlspecialchars(
                        $student['class']
                    ) ?>

                    <?php if (!empty($student['school'])): ?>

                        &nbsp; • &nbsp;

                        <?= htmlspecialchars(
                            $student['school']
                        ) ?>

                    <?php endif; ?>

                </p>

            </div>


        </div>

    </div>



    <!-- ======================================================
         STATISTICS
    ======================================================= -->

    <div class="row g-3 mb-5">


        <!-- TOTAL -->

        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fas fa-calendar-days"></i>

                </div>


                <div class="stat-label">

                    Total Days

                </div>


                <div class="stat-value">

                    <?= $total_days ?>

                </div>

            </div>

        </div>



        <!-- PRESENT -->

        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fas fa-circle-check"></i>

                </div>


                <div class="stat-label">

                    Present

                </div>


                <div class="stat-value">

                    <?= $present ?>

                </div>

            </div>

        </div>



        <!-- ABSENT -->

        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fas fa-circle-xmark"></i>

                </div>


                <div class="stat-label">

                    Absent

                </div>


                <div class="stat-value">

                    <?= $absent ?>

                </div>

            </div>

        </div>



        <!-- PERCENTAGE -->

        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fas fa-chart-pie"></i>

                </div>


                <div class="stat-label">

                    Attendance

                </div>


                <div class="stat-value">

                    <?= $attendance_percentage ?>%

                </div>

            </div>

        </div>


    </div>



    <!-- ======================================================
         ATTENDANCE HISTORY
    ======================================================= -->

    <div class="section-title">

        <i class="fas fa-calendar-check text-success"></i>

        Attendance History

    </div>



    <?php if (!empty($attendance)): ?>


        <div class="attendance-card">


            <div class="table-responsive">


                <table
                    class="table
                           table-hover
                           align-middle
                           mb-0"
                >


                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                Date
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Remark
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php foreach (
                            $attendance
                            as $index => $record
                        ): ?>


                            <?php

                            $status =
                                strtolower(
                                    trim(
                                        $record['status']
                                        ?? ''
                                    )
                                );


                            if (
                                $status === 'present'
                            ) {

                                $status_class =
                                    'status-present';

                            } elseif (
                                $status === 'absent'
                            ) {

                                $status_class =
                                    'status-absent';

                            } elseif (
                                $status === 'late'
                            ) {

                                $status_class =
                                    'status-late';

                            } else {

                                $status_class =
                                    'status-default';

                            }

                            ?>


                            <tr>


                                <td>

                                    <?= $index + 1 ?>

                                </td>


                                <td>

                                    <?php

                                    /*
                                    |--------------------------------------------------------------------------
                                    | SUPPORT COMMON DATE COLUMN NAMES
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        isset(
                                            $record['date']
                                        )
                                    ) {

                                        echo htmlspecialchars(
                                            $record['date']
                                        );

                                    } elseif (
                                        isset(
                                            $record['attendance_date']
                                        )
                                    ) {

                                        echo htmlspecialchars(
                                            $record[
                                                'attendance_date'
                                            ]
                                        );

                                    } elseif (
                                        isset(
                                            $record['created_at']
                                        )
                                    ) {

                                        echo htmlspecialchars(
                                            $record[
                                                'created_at'
                                            ]
                                        );

                                    } else {

                                        echo "N/A";

                                    }

                                    ?>

                                </td>


                                <td>

                                    <span
                                        class="status-badge
                                               <?= $status_class ?>"
                                    >

                                        <?= htmlspecialchars(
                                            ucfirst(
                                                $record[
                                                    'status'
                                                ]
                                                ?? 'Unknown'
                                            )
                                        ) ?>

                                    </span>

                                </td>


                                <td>

                                    <?php

                                    if (
                                        isset(
                                            $record['remark']
                                        )
                                    ) {

                                        echo htmlspecialchars(
                                            $record['remark']
                                        );

                                    } elseif (
                                        isset(
                                            $record['remarks']
                                        )
                                    ) {

                                        echo htmlspecialchars(
                                            $record['remarks']
                                        );

                                    } else {

                                        echo "-";

                                    }

                                    ?>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    </tbody>


                </table>


            </div>


        </div>


    <?php else: ?>


        <div class="empty-state">


            <i class="fas fa-calendar-xmark"></i>


            <h5>

                No Attendance Records

            </h5>


            <p class="mb-0">

                Your attendance records will appear here
                when attendance has been recorded.

            </p>


        </div>


    <?php endif; ?>


</div>



<!-- FOOTER -->

<footer>

    Premier Science Foundation Programme

    <br>

    <strong>

        Building Future Scientists

    </strong>

</footer>


</body>

</html>