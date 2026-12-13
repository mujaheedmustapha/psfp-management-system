```php
<?php

session_start();

require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| CHECK STUDENT LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['student_id'])) {

    header("Location: login.php");
    exit;

}

$student_id = (int) $_SESSION['student_id'];


/*
|--------------------------------------------------------------------------
| GET STUDENT INFORMATION
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            fullname,
            admission_no,
            class,
            gender,
            phone,
            email,
            passport,
            status
        FROM students
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$student_id]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {

        die("Student account not found.");

    }

} catch (PDOException $e) {

    die(
        "Database Error: " .
        htmlspecialchars($e->getMessage())
    );

}


/*
|--------------------------------------------------------------------------
| COUNT STUDENT RESULTS
|--------------------------------------------------------------------------
*/

$result_count = 0;

try {

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM exam_results
        WHERE student_id = ?
    ");

    $stmt->execute([$student_id]);

    $result_count = (int) $stmt->fetchColumn();

} catch (PDOException $e) {

    $result_count = 0;

}


/*
|--------------------------------------------------------------------------
| COUNT ATTENDANCE
|--------------------------------------------------------------------------
*/

$attendance_count = 0;

try {

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM attendance
        WHERE student_id = ?
    ");

    $stmt->execute([$student_id]);

    $attendance_count = (int) $stmt->fetchColumn();

} catch (PDOException $e) {

    $attendance_count = 0;

}


/*
|--------------------------------------------------------------------------
| COUNT CERTIFICATES
|--------------------------------------------------------------------------
*/

$certificate_count = 0;

try {

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM certificates
        WHERE student_id = ?
    ");

    $stmt->execute([$student_id]);

    $certificate_count = (int) $stmt->fetchColumn();

} catch (PDOException $e) {

    $certificate_count = 0;

}


/*
|--------------------------------------------------------------------------
| COUNT OPEN EXAMS
|--------------------------------------------------------------------------
|
| Important:
| Our CBT system uses "Open" as the exam status.
|
*/

$exam_count = 0;

try {

    $stmt = $pdo->query("
        SELECT COUNT(*)
        FROM exams
        WHERE status = 'Open'
    ");

    $exam_count = (int) $stmt->fetchColumn();

} catch (PDOException $e) {

    $exam_count = 0;

}


/*
|--------------------------------------------------------------------------
| GET LATEST ANNOUNCEMENTS
|--------------------------------------------------------------------------
*/

$announcements = [];

try {

    $stmt = $pdo->query("
        SELECT
            id,
            title,
            message,
            created_at
        FROM announcements
        ORDER BY created_at DESC, id DESC
        LIMIT 5
    ");

    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $announcements = [];

}


/*
|--------------------------------------------------------------------------
| COUNT ANNOUNCEMENTS
|--------------------------------------------------------------------------
*/

$announcement_count = count($announcements);


/*
|--------------------------------------------------------------------------
| CERTIFICATE STATUS
|--------------------------------------------------------------------------
*/

if ($certificate_count > 0) {

    $certificate_status = "Available";

    $certificate_status_class = "text-success";

} else {

    $certificate_status = "Not Available";

    $certificate_status_class = "text-muted";

}


/*
|--------------------------------------------------------------------------
| PASSPORT
|--------------------------------------------------------------------------
*/

$passport = trim(
    $student['passport'] ?? ''
);


/*
|--------------------------------------------------------------------------
| CURRENT YEAR
|--------------------------------------------------------------------------
*/

$current_year = date("Y");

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
        Student Dashboard - PSFP
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <style>

        body {

            background: #f4f7f6;

            font-family: Arial, sans-serif;

            color: #333;

        }


        /*
        |--------------------------------------------------------------------------
        | TOPBAR
        |--------------------------------------------------------------------------
        */

        .topbar {

            background: #087f4f;

            color: white;

            padding: 17px 30px;

            box-shadow:
                0 2px 10px
                rgba(0,0,0,.10);

            position: sticky;

            top: 0;

            z-index: 1000;

        }


        .topbar h3 {

            margin: 0;

            font-weight: bold;

            font-size: 22px;

        }


        .topbar-logo {

            display: flex;

            align-items: center;

            gap: 9px;

        }


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD CONTAINER
        |--------------------------------------------------------------------------
        */

        .dashboard-container {

            max-width: 1200px;

            margin: 30px auto;

            padding: 0 15px;

        }


        /*
        |--------------------------------------------------------------------------
        | WELCOME CARD
        |--------------------------------------------------------------------------
        */

        .welcome-card {

            background: white;

            border-radius: 15px;

            padding: 25px;

            box-shadow:
                0 4px 18px
                rgba(0,0,0,.06);

            margin-bottom: 25px;

        }


        .welcome-title {

            color: #087f4f;

            font-weight: bold;

            margin-bottom: 8px;

        }


        /*
        |--------------------------------------------------------------------------
        | PROFILE CARD
        |--------------------------------------------------------------------------
        */

        .profile-card {

            background:

                linear-gradient(
                    135deg,
                    #087f4f,
                    #075b35
                );

            color: white;

            border-radius: 15px;

            padding: 25px;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,.10);

            margin-bottom: 30px;

        }


        .student-photo {

            width: 90px;

            height: 90px;

            object-fit: cover;

            border-radius: 50%;

            border: 4px solid white;

            background: white;

        }


        .student-photo-placeholder {

            width: 90px;

            height: 90px;

            border-radius: 50%;

            background: white;

            color: #087f4f;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 40px;

            border: 4px solid white;

        }


        .student-name {

            font-size: 25px;

            font-weight: bold;

        }


        .student-meta {

            opacity: .92;

            font-size: 14px;

        }


        /*
        |--------------------------------------------------------------------------
        | STAT CARDS
        |--------------------------------------------------------------------------
        */

        .stat-card {

            background: white;

            border-radius: 12px;

            padding: 22px;

            height: 100%;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,.06);

            transition:
                transform .2s,
                box-shadow .2s;

        }


        .stat-card:hover {

            transform: translateY(-3px);

            box-shadow:
                0 8px 22px
                rgba(0,0,0,.10);

        }


        .stat-icon {

            width: 55px;

            height: 55px;

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 23px;

            margin-bottom: 15px;

        }


        .icon-green {

            background: #e7f6ef;

            color: #087f4f;

        }


        .icon-blue {

            background: #eaf2ff;

            color: #0d6efd;

        }


        .icon-orange {

            background: #fff3df;

            color: #f39c12;

        }


        .icon-purple {

            background: #f1eafe;

            color: #6f42c1;

        }


        .stat-number {

            font-size: 28px;

            font-weight: bold;

            color: #333;

        }


        .stat-title {

            color: #777;

            font-size: 14px;

        }


        /*
        |--------------------------------------------------------------------------
        | SECTION TITLE
        |--------------------------------------------------------------------------
        */

        .section-title {

            color: #087f4f;

            font-weight: bold;

            margin-bottom: 15px;

        }


        /*
        |--------------------------------------------------------------------------
        | QUICK ACTIONS
        |--------------------------------------------------------------------------
        */

        .action-card {

            background: white;

            border-radius: 12px;

            padding: 22px;

            height: 100%;

            text-decoration: none;

            color: #333;

            display: block;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,.06);

            transition:
                transform .2s,
                box-shadow .2s;

        }


        .action-card:hover {

            color: #087f4f;

            transform: translateY(-3px);

            box-shadow:
                0 8px 22px
                rgba(0,0,0,.10);

        }


        .action-icon {

            width: 55px;

            height: 55px;

            border-radius: 12px;

            background: #e7f6ef;

            color: #087f4f;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 24px;

            margin-bottom: 15px;

        }


        .action-title {

            font-weight: bold;

            font-size: 17px;

            margin-bottom: 5px;

        }


        .action-description {

            color: #777;

            font-size: 13px;

        }


        /*
        |--------------------------------------------------------------------------
        | ANNOUNCEMENTS
        |--------------------------------------------------------------------------
        */

        .announcement-section {

            background: white;

            border-radius: 15px;

            padding: 25px;

            margin-top: 30px;

            box-shadow:
                0 4px 18px
                rgba(0,0,0,.06);

        }


        .announcement-item {

            border: 1px solid #e7ece9;

            border-radius: 10px;

            padding: 18px;

            margin-bottom: 15px;

            transition: .2s;

        }


        .announcement-item:last-child {

            margin-bottom: 0;

        }


        .announcement-item:hover {

            border-color: #087f4f;

            background: #fbfefc;

        }


        .announcement-title {

            color: #087f4f;

            font-weight: bold;

            font-size: 17px;

        }


        .announcement-message {

            color: #555;

            font-size: 14px;

            line-height: 1.6;

            margin-top: 8px;

            white-space: pre-line;

        }


        .announcement-date {

            color: #888;

            font-size: 12px;

            margin-top: 10px;

        }


        .new-badge {

            background: #dc3545;

            color: white;

            font-size: 10px;

            padding: 4px 7px;

            border-radius: 5px;

            margin-left: 5px;

            vertical-align: middle;

        }


        .no-announcement {

            text-align: center;

            padding: 35px 15px;

            color: #777;

        }


        .no-announcement i {

            font-size: 45px;

            color: #bbb;

            margin-bottom: 12px;

        }


        /*
        |--------------------------------------------------------------------------
        | CERTIFICATE
        |--------------------------------------------------------------------------
        */

        .certificate-card {

            background:

                linear-gradient(
                    135deg,
                    #ffffff,
                    #f0f9f5
                );

            border: 1px solid #d9eee4;

            border-radius: 15px;

            padding: 25px;

            margin-top: 30px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,.05);

        }


        .certificate-icon {

            width: 65px;

            height: 65px;

            border-radius: 50%;

            background: #087f4f;

            color: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 28px;

        }


        /*
        |--------------------------------------------------------------------------
        | GREEN BUTTON
        |--------------------------------------------------------------------------
        */

        .btn-green {

            background: #087f4f;

            color: white;

            border: none;

        }


        .btn-green:hover {

            background: #066b42;

            color: white;

        }


        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        .dashboard-footer {

            text-align: center;

            color: #777;

            padding: 35px 15px;

            font-size: 13px;

        }


        /*
        |--------------------------------------------------------------------------
        | MOBILE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 768px) {

            .topbar {

                padding: 15px 18px;

            }


            .topbar h3 {

                font-size: 18px;

            }


            .student-name {

                font-size: 21px;

            }


            .profile-card {

                padding: 20px;

            }


            .student-photo,
            .student-photo-placeholder {

                width: 75px;

                height: 75px;

            }


            .student-photo-placeholder {

                font-size: 30px;

            }

        }

    </style>

</head>


<body>


<!-- ==========================================================
     TOP BAR
========================================================== -->

<div class="topbar">

    <div
        class="d-flex
               justify-content-between
               align-items-center"
    >

        <div class="topbar-logo">

            <h3>

                <i class="fas fa-flask"></i>

                PSFP Student Portal

            </h3>

        </div>


        <a
            href="logout.php"
            class="btn btn-light btn-sm"
        >

            <i class="fas fa-sign-out-alt"></i>

            Logout

        </a>

    </div>

</div>



<!-- ==========================================================
     DASHBOARD
========================================================== -->

<div class="dashboard-container">


    <!-- ======================================================
         WELCOME
    ======================================================= -->

    <div class="welcome-card">

        <h2 class="welcome-title">

            Welcome,
            <?= htmlspecialchars($student['fullname']) ?>!

        </h2>

        <p class="text-muted mb-0">

            Welcome to your Premier Science Foundation Programme
            student dashboard.

        </p>

    </div>



    <!-- ======================================================
         STUDENT PROFILE
    ======================================================= -->

    <div class="profile-card">

        <div class="row align-items-center">


            <!-- PHOTO -->

            <div class="col-auto">

                <?php if ($passport !== ''): ?>

                    <img
                        src="../uploads/students/<?= htmlspecialchars($passport) ?>"
                        alt="Student Passport"
                        class="student-photo"
                    >

                <?php else: ?>

                    <div
                        class="student-photo-placeholder"
                    >

                        <i class="fas fa-user"></i>

                    </div>

                <?php endif; ?>

            </div>



            <!-- INFORMATION -->

            <div class="col">

                <div class="student-name">

                    <?= htmlspecialchars(
                        $student['fullname']
                    ) ?>

                </div>


                <div class="student-meta mt-1">

                    <i class="fas fa-id-card"></i>

                    Admission No:

                    <?= htmlspecialchars(
                        $student['admission_no']
                    ) ?>

                </div>


                <div class="student-meta mt-1">

                    <i class="fas fa-school"></i>

                    Class:

                    <?= htmlspecialchars(
                        $student['class'] ?? 'N/A'
                    ) ?>

                </div>


                <div class="student-meta mt-1">

                    <i class="fas fa-circle-check"></i>

                    Status:

                    <?= htmlspecialchars(
                        ucfirst(
                            $student['status'] ?? 'Active'
                        )
                    ) ?>

                </div>

            </div>



            <!-- PROFILE -->

            <div class="col-auto mt-3 mt-md-0">

                <a
                    href="profile.php"
                    class="btn btn-light"
                >

                    <i class="fas fa-user"></i>

                    My Profile

                </a>

            </div>

        </div>

    </div>



    <!-- ======================================================
         STATISTICS
    ======================================================= -->

    <div class="row g-4 mb-4">


        <!-- AVAILABLE EXAMS -->

        <div class="col-6 col-md-3">

            <a
                href="cbt/index.php"
                style="text-decoration:none;"
            >

                <div class="stat-card">

                    <div
                        class="stat-icon icon-green"
                    >

                        <i class="fas fa-file-pen"></i>

                    </div>

                    <div class="stat-number">

                        <?= $exam_count ?>

                    </div>

                    <div class="stat-title">

                        Available Exams

                    </div>

                </div>

            </a>

        </div>



        <!-- RESULTS -->

        <div class="col-6 col-md-3">

            <a
                href="result.php"
                style="text-decoration:none;"
            >

                <div class="stat-card">

                    <div
                        class="stat-icon icon-blue"
                    >

                        <i class="fas fa-chart-line"></i>

                    </div>

                    <div class="stat-number">

                        <?= $result_count ?>

                    </div>

                    <div class="stat-title">

                        My Results

                    </div>

                </div>

            </a>

        </div>



        <!-- ATTENDANCE -->

        <div class="col-6 col-md-3">

            <a
                href="attendance.php"
                style="text-decoration:none;"
            >

                <div class="stat-card">

                    <div
                        class="stat-icon icon-orange"
                    >

                        <i class="fas fa-calendar-check"></i>

                    </div>

                    <div class="stat-number">

                        <?= $attendance_count ?>

                    </div>

                    <div class="stat-title">

                        Attendance Records

                    </div>

                </div>

            </a>

        </div>



        <!-- CERTIFICATE -->

        <div class="col-6 col-md-3">

            <a
                href="certificate.php"
                style="text-decoration:none;"
            >

                <div class="stat-card">

                    <div
                        class="stat-icon icon-purple"
                    >

                        <i class="fas fa-certificate"></i>

                    </div>

                    <div class="stat-number">

                        <?= $certificate_count ?>

                    </div>

                    <div class="stat-title">

                        Certificate

                    </div>

                </div>

            </a>

        </div>

    </div>



    <!-- ======================================================
         QUICK ACTIONS
    ======================================================= -->

    <h4 class="section-title">

        <i class="fas fa-bolt"></i>

        Quick Actions

    </h4>


    <div class="row g-4">


        <!-- ==================================================
             CBT
        =================================================== -->

        <div class="col-md-6 col-lg-3">

            <a
                href="cbt/index.php"
                class="action-card"
            >

                <div class="action-icon">

                    <i class="fas fa-laptop-code"></i>

                </div>

                <div class="action-title">

                    CBT Exams

                </div>

                <div class="action-description">

                    View available examinations and
                    start your CBT.

                </div>

            </a>

        </div>



        <!-- ==================================================
             RESULTS
        =================================================== -->

        <div class="col-md-6 col-lg-3">

            <a
                href="result.php"
                class="action-card"
            >

                <div class="action-icon">

                    <i class="fas fa-chart-column"></i>

                </div>

                <div class="action-title">

                    My Results

                </div>

                <div class="action-description">

                    View your examination results,
                    scores and grades.

                </div>

            </a>

        </div>



        <!-- ==================================================
             ATTENDANCE
        =================================================== -->

        <div class="col-md-6 col-lg-3">

            <a
                href="attendance.php"
                class="action-card"
            >

                <div class="action-icon">

                    <i class="fas fa-calendar-check"></i>

                </div>

                <div class="action-title">

                    Attendance

                </div>

                <div class="action-description">

                    Check your programme attendance
                    records.

                </div>

            </a>

        </div>



        <!-- ==================================================
             CERTIFICATE
        =================================================== -->

        <div class="col-md-6 col-lg-3">

            <a
                href="certificate.php"
                class="action-card"
            >

                <div class="action-icon">

                    <i class="fas fa-certificate"></i>

                </div>

                <div class="action-title">

                    My Certificate

                </div>

                <div class="action-description">

                    View and print your PSFP certificate.

                </div>

            </a>

        </div>

    </div>

    <!-- ==================================================
     STUDENT ID CARD
=================================================== -->

<div class="col-md-6 col-lg-3">

    <a
        href="id_card.php"
        class="action-card"
    >

        <div class="action-icon">

            <i class="fas fa-id-card"></i>

        </div>

        <div class="action-title">

            Student ID Card

        </div>

        <div class="action-description">

            View and print your official PSFP
            student identification card.

        </div>

    </a>

</div>



    <!-- ======================================================
         ANNOUNCEMENTS
    ======================================================= -->

    <div class="announcement-section">

        <div
            class="d-flex
                   justify-content-between
                   align-items-center
                   mb-3"
        >

            <h4 class="section-title mb-0">

                <i class="fas fa-bullhorn"></i>

                Latest Announcements

            </h4>


            <span class="badge bg-success">

                <?= $announcement_count ?>

                Latest

            </span>

        </div>


        <?php if (!empty($announcements)): ?>


            <?php foreach (
                $announcements as $index => $announcement
            ): ?>


                <div class="announcement-item">


                    <div
                        class="d-flex
                               justify-content-between
                               align-items-start
                               gap-3"
                    >


                        <div class="flex-grow-1">


                            <div class="announcement-title">

                                <i
                                    class="fas fa-bullhorn me-1"
                                ></i>

                                <?= htmlspecialchars(
                                    $announcement['title']
                                ) ?>


                                <?php if ($index === 0): ?>

                                    <span class="new-badge">

                                        NEW

                                    </span>

                                <?php endif; ?>

                            </div>


                            <div class="announcement-message">

                                <?= htmlspecialchars(
                                    $announcement['message']
                                ) ?>

                            </div>


                            <div class="announcement-date">

                                <i
                                    class="fas fa-clock"
                                ></i>

                                <?= date(
                                    "d M Y, h:i A",
                                    strtotime(
                                        $announcement['created_at']
                                    )
                                ) ?>

                            </div>

                        </div>


                    </div>

                </div>


            <?php endforeach; ?>


        <?php else: ?>


            <div class="no-announcement">

                <div>

                    <i class="fas fa-bullhorn"></i>

                </div>

                <strong>

                    No announcements yet.

                </strong>

                <p class="mb-0 mt-1">

                    New announcements from PSFP management
                    will appear here.

                </p>

            </div>


        <?php endif; ?>

    </div>



    <!-- ======================================================
         CERTIFICATE STATUS
    ======================================================= -->

    <div class="certificate-card">

        <div
            class="row
                   align-items-center"
        >


            <div class="col-auto">

                <div class="certificate-icon">

                    <i class="fas fa-certificate"></i>

                </div>

            </div>


            <div class="col">

                <h5 class="mb-1">

                    My PSFP Certificate

                </h5>


                <p class="text-muted mb-1">

                    Certificate Status:

                    <strong
                        class="<?= $certificate_status_class ?>"
                    >

                        <?= $certificate_status ?>

                    </strong>

                </p>


                <?php if ($certificate_count > 0): ?>

                    <small class="text-muted">

                        Your certificate is ready to view
                        and print.

                    </small>

                <?php else: ?>

                    <small class="text-muted">

                        Your certificate will appear here
                        once it has been generated by
                        programme management.

                    </small>

                <?php endif; ?>

            </div>


            <div class="col-auto mt-3 mt-md-0">

                <a
                    href="certificate.php"
                    class="btn btn-green"
                >

                    <i class="fas fa-eye"></i>

                    View Certificate

                </a>

            </div>


        </div>

    </div>



    <!-- ======================================================
         FOOTER
    ======================================================= -->

    <div class="dashboard-footer">

        <div>

            <strong>

                PREMIER SCIENCE FOUNDATION PROGRAMME

            </strong>

        </div>


        <div>

            Building Future Scientists

        </div>


        <div class="mt-1">

            &copy;
            <?= $current_year ?>
            PSFP. All Rights Reserved.

        </div>

    </div>


</div>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>
```
