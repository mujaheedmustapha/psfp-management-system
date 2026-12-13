```php
<?php

require_once "../includes/admin_header.php";
require_once "../includes/admin_sidebar.php";
require_once "../includes/admin_topbar.php";


/*
|--------------------------------------------------------------------------
| DASHBOARD STATISTICS
|--------------------------------------------------------------------------
*/

$totalStudents = 0;
$totalTeachers = 0;
$pendingApplications = 0;
$approvedApplications = 0;
$totalAdmissions = 0;
$totalBatches = 0;
$totalExams = 0;
$todayAttendance = 0;


/*
|--------------------------------------------------------------------------
| SAFE STATISTICS
|--------------------------------------------------------------------------
| Each query is separated so that one missing/empty table does not
| completely break the dashboard.
|--------------------------------------------------------------------------
*/

try {

    // Total Students
    $totalStudents = (int) $pdo
        ->query("
            SELECT COUNT(*)
            FROM students
        ")
        ->fetchColumn();


} catch (PDOException $e) {

    $totalStudents = 0;

}


try {

    // Total Teachers
    $totalTeachers = (int) $pdo
        ->query("
            SELECT COUNT(*)
            FROM teachers
        ")
        ->fetchColumn();


} catch (PDOException $e) {

    $totalTeachers = 0;

}


try {

    // Pending Applications
    $pendingApplications = (int) $pdo
        ->query("
            SELECT COUNT(*)
            FROM applications
            WHERE LOWER(status) = 'pending'
        ")
        ->fetchColumn();


} catch (PDOException $e) {

    $pendingApplications = 0;

}


try {

    // Approved Applications
    $approvedApplications = (int) $pdo
        ->query("
            SELECT COUNT(*)
            FROM applications
            WHERE LOWER(status) = 'approved'
        ")
        ->fetchColumn();


} catch (PDOException $e) {

    $approvedApplications = 0;

}


try {

    // Total Admissions
    // Approved students are students with an admission number.
    $totalAdmissions = (int) $pdo
        ->query("
            SELECT COUNT(*)
            FROM students
            WHERE admission_no IS NOT NULL
            AND admission_no != ''
        ")
        ->fetchColumn();


} catch (PDOException $e) {

    $totalAdmissions = 0;

}


try {

    // Total Batches
    $totalBatches = (int) $pdo
        ->query("
            SELECT COUNT(*)
            FROM batches
        ")
        ->fetchColumn();


} catch (PDOException $e) {

    $totalBatches = 0;

}


try {

    // Total Exams
    $totalExams = (int) $pdo
        ->query("
            SELECT COUNT(*)
            FROM exams
        ")
        ->fetchColumn();


} catch (PDOException $e) {

    $totalExams = 0;

}


/*
|--------------------------------------------------------------------------
| TODAY'S ATTENDANCE
|--------------------------------------------------------------------------
*/

try {

    $todayAttendance = (int) $pdo
        ->query("
            SELECT COUNT(*)
            FROM attendance
            WHERE DATE(date) = CURDATE()
        ")
        ->fetchColumn();


} catch (PDOException $e) {

    $todayAttendance = 0;

}


/*
|--------------------------------------------------------------------------
| RECENT APPLICATIONS
|--------------------------------------------------------------------------
*/

$recentApplications = [];

try {

    $stmt = $pdo->query("
        SELECT
            id,
            application_no,
            fullname,
            class,
            passport,
            status,
            created_at

        FROM applications

        ORDER BY id DESC

        LIMIT 5
    ");

    $recentApplications =
        $stmt->fetchAll(PDO::FETCH_ASSOC);


} catch (PDOException $e) {

    $recentApplications = [];

}


/*
|--------------------------------------------------------------------------
| RECENT ADMISSIONS
|--------------------------------------------------------------------------
*/

$recentAdmissions = [];

try {

    $stmt = $pdo->query("
        SELECT
            id,
            admission_no,
            fullname,
            class,
            passport,
            status,
            created_at

        FROM students

        WHERE admission_no IS NOT NULL
        AND admission_no != ''

        ORDER BY id DESC

        LIMIT 5
    ");

    $recentAdmissions =
        $stmt->fetchAll(PDO::FETCH_ASSOC);


} catch (PDOException $e) {

    $recentAdmissions = [];

}


/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
*/

function h($value)
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}


function formatDashboardDate($date)
{
    if (
        empty($date) ||
        $date === '0000-00-00'
    ) {
        return 'N/A';
    }

    $time = strtotime($date);

    if (!$time) {
        return 'N/A';
    }

    return date(
        'd M Y',
        $time
    );
}

?>


<style>

/*
|--------------------------------------------------------------------------
| PSFP DASHBOARD
|--------------------------------------------------------------------------
*/

.dashboard-page {

    padding:
        5px 5px 35px;

}


/*
|--------------------------------------------------------------------------
| WELCOME HERO
|--------------------------------------------------------------------------
*/

.dashboard-hero {

    position:
        relative;

    overflow:
        hidden;

    background:
        linear-gradient(
            135deg,
            #064e3b 0%,
            #087f5b 55%,
            #0b9b6f 100%
        );

    color:
        white;

    border-radius:
        20px;

    padding:
        30px;

    margin-bottom:
        25px;

    box-shadow:
        0 12px 35px
        rgba(6,78,59,.18);

}


.dashboard-hero::before {

    content:
        "";

    position:
        absolute;

    width:
        260px;

    height:
        260px;

    right:
        -90px;

    top:
        -110px;

    border:
        1px solid
        rgba(255,255,255,.18);

    border-radius:
        50%;

}


.dashboard-hero::after {

    content:
        "";

    position:
        absolute;

    width:
        180px;

    height:
        180px;

    right:
        60px;

    bottom:
        -125px;

    border:
        1px solid
        rgba(212,175,55,.35);

    border-radius:
        50%;

}


.hero-content {

    position:
        relative;

    z-index:
        2;

    display:
        flex;

    align-items:
        center;

    justify-content:
        space-between;

    gap:
        25px;

}


.hero-left {

    display:
        flex;

    align-items:
        center;

    gap:
        18px;

}


.hero-logo {

    width:
        76px;

    height:
        76px;

    object-fit:
        contain;

    background:
        white;

    border-radius:
        50%;

    padding:
        6px;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,.12);

}


.hero-title {

    margin:
        0;

    font-size:
        27px;

    font-weight:
        800;

}


.hero-subtitle {

    margin:
        6px 0 0;

    color:
        #d1fae5;

    font-size:
        14px;

}


.hero-welcome {

    margin:
        12px 0 0;

    font-size:
        14px;

}


.hero-welcome strong {

    color:
        #f5d76e;

}


.hero-date {

    position:
        relative;

    z-index:
        2;

    background:
        rgba(255,255,255,.10);

    border:
        1px solid
        rgba(255,255,255,.15);

    padding:
        13px 17px;

    border-radius:
        12px;

    text-align:
        right;

    min-width:
        160px;

}


.hero-date-label {

    display:
        block;

    color:
        #d1fae5;

    font-size:
        11px;

    text-transform:
        uppercase;

    font-weight:
        700;

}


.hero-date-value {

    display:
        block;

    margin-top:
        4px;

    font-weight:
        700;

    font-size:
        14px;

}


/*
|--------------------------------------------------------------------------
| STATISTICS
|--------------------------------------------------------------------------
*/

.stats-grid {

    display:
        grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap:
        17px;

    margin-bottom:
        25px;

}


.stat-card {

    position:
        relative;

    overflow:
        hidden;

    background:
        white;

    border-radius:
        16px;

    padding:
        20px;

    border:
        1px solid
        #e8ecea;

    box-shadow:
        0 7px 25px
        rgba(0,0,0,.055);

    transition:
        .25s ease;

}


.stat-card:hover {

    transform:
        translateY(-4px);

    box-shadow:
        0 12px 30px
        rgba(0,0,0,.09);

}


.stat-card::after {

    content:
        "";

    position:
        absolute;

    width:
        80px;

    height:
        80px;

    right:
        -30px;

    bottom:
        -30px;

    border-radius:
        50%;

    background:
        rgba(6,78,59,.04);

}


.stat-top {

    display:
        flex;

    align-items:
        center;

    justify-content:
        space-between;

}


.stat-icon {

    width:
        46px;

    height:
        46px;

    border-radius:
        12px;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    font-size:
        19px;

}


.icon-green {

    background:
        #ecfdf5;

    color:
        #047857;

}


.icon-gold {

    background:
        #fffbeb;

    color:
        #b45309;

}


.icon-blue {

    background:
        #eff6ff;

    color:
        #2563eb;

}


.icon-red {

    background:
        #fef2f2;

    color:
        #dc2626;

}


.stat-label {

    color:
        #64748b;

    font-size:
        12px;

    font-weight:
        700;

    margin-top:
        17px;

}


.stat-number {

    color:
        #064e3b;

    font-size:
        29px;

    font-weight:
        800;

    line-height:
        1.2;

    margin-top:
        3px;

}


.stat-link {

    display:
        inline-flex;

    align-items:
        center;

    gap:
        5px;

    color:
        #087f5b;

    text-decoration:
        none;

    font-size:
        11px;

    font-weight:
        700;

    margin-top:
        10px;

}


.stat-link:hover {

    color:
        #064e3b;

}


/*
|--------------------------------------------------------------------------
| SECTION GRID
|--------------------------------------------------------------------------
*/

.dashboard-grid {

    display:
        grid;

    grid-template-columns:
        1.35fr 1fr;

    gap:
        20px;

    margin-bottom:
        25px;

}


/*
|--------------------------------------------------------------------------
| PANEL
|--------------------------------------------------------------------------
*/

.dashboard-panel {

    background:
        white;

    border:
        1px solid
        #e8ecea;

    border-radius:
        16px;

    overflow:
        hidden;

    box-shadow:
        0 7px 25px
        rgba(0,0,0,.05);

}


.panel-header {

    padding:
        18px 20px;

    border-bottom:
        1px solid
        #edf0ef;

    display:
        flex;

    justify-content:
        space-between;

    align-items:
        center;

}


.panel-title {

    margin:
        0;

    color:
        #064e3b;

    font-size:
        16px;

    font-weight:
        800;

}


.panel-title i {

    margin-right:
        7px;

    color:
        #d4af37;

}


.panel-link {

    color:
        #087f5b;

    text-decoration:
        none;

    font-size:
        12px;

    font-weight:
        700;

}


.panel-body {

    padding:
        0;

}


/*
|--------------------------------------------------------------------------
| APPLICATION ROW
|--------------------------------------------------------------------------
*/

.application-row {

    display:
        flex;

    align-items:
        center;

    gap:
        12px;

    padding:
        13px 20px;

    border-bottom:
        1px solid
        #f0f2f1;

}


.application-row:last-child {

    border-bottom:
        none;

}


.small-avatar {

    width:
        42px;

    height:
        42px;

    min-width:
        42px;

    border-radius:
        10px;

    overflow:
        hidden;

    background:
        #ecfdf5;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    color:
        #087f5b;

}


.small-avatar img {

    width:
        100%;

    height:
        100%;

    object-fit:
        cover;

}


.row-info {

    flex:
        1;

    min-width:
        0;

}


.row-name {

    color:
        #1f2937;

    font-size:
        13px;

    font-weight:
        700;

    white-space:
        nowrap;

    overflow:
        hidden;

    text-overflow:
        ellipsis;

}


.row-meta {

    color:
        #94a3b8;

    font-size:
        10px;

    margin-top:
        3px;

}


.row-status {

    padding:
        5px 9px;

    border-radius:
        50px;

    font-size:
        9px;

    font-weight:
        800;

}


.status-pending {

    background:
        #fff7ed;

    color:
        #c2410c;

}


.status-approved {

    background:
        #ecfdf5;

    color:
        #047857;

}


.status-rejected {

    background:
        #fef2f2;

    color:
        #b91c1c;

}


/*
|--------------------------------------------------------------------------
| QUICK ACTIONS
|--------------------------------------------------------------------------
*/

.quick-actions {

    display:
        grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap:
        12px;

    padding:
        20px;

}


.quick-action {

    display:
        flex;

    align-items:
        center;

    gap:
        11px;

    padding:
        14px;

    border:
        1px solid
        #e5e7eb;

    border-radius:
        12px;

    text-decoration:
        none;

    background:
        #fafdfb;

    transition:
        .2s;

}


.quick-action:hover {

    border-color:
        #a7f3d0;

    background:
        #ecfdf5;

    transform:
        translateY(-2px);

}


.quick-icon {

    width:
        38px;

    height:
        38px;

    min-width:
        38px;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    border-radius:
        10px;

    background:
        #064e3b;

    color:
        white;

}


.quick-text strong {

    display:
        block;

    color:
        #1f2937;

    font-size:
        12px;

}


.quick-text span {

    display:
        block;

    color:
        #94a3b8;

    font-size:
        10px;

    margin-top:
        2px;

}


/*
|--------------------------------------------------------------------------
| OVERVIEW
|--------------------------------------------------------------------------
*/

.overview-grid {

    display:
        grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap:
        14px;

    padding:
        20px;

}


.overview-item {

    background:
        #f8fafc;

    border-radius:
        11px;

    padding:
        15px;

}


.overview-label {

    color:
        #64748b;

    font-size:
        10px;

    font-weight:
        700;

}


.overview-value {

    color:
        #064e3b;

    font-size:
        22px;

    font-weight:
        800;

    margin-top:
        4px;

}


/*
|--------------------------------------------------------------------------
| EMPTY STATE
|--------------------------------------------------------------------------
*/

.empty-state {

    padding:
        35px 20px;

    text-align:
        center;

    color:
        #94a3b8;

}


.empty-state i {

    font-size:
        28px;

    margin-bottom:
        8px;

}


/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media (max-width: 1100px) {

    .stats-grid {

        grid-template-columns:
            repeat(2, 1fr);

    }


    .dashboard-grid {

        grid-template-columns:
            1fr;

    }

}


@media (max-width: 768px) {

    .dashboard-hero {

        padding:
            22px;

    }


    .hero-content {

        flex-direction:
            column;

        align-items:
            flex-start;

    }


    .hero-date {

        width:
            100%;

        text-align:
            left;

    }


    .hero-title {

        font-size:
            21px;

    }


    .stats-grid {

        grid-template-columns:
            1fr;

    }


    .quick-actions {

        grid-template-columns:
            1fr;

    }


    .overview-grid {

        grid-template-columns:
            repeat(2, 1fr);

    }

}


@media (max-width: 480px) {

    .hero-left {

        align-items:
            flex-start;

    }


    .hero-logo {

        width:
            58px;

        height:
            58px;

    }


    .overview-grid {

        grid-template-columns:
            1fr;

    }

}

</style>


<div class="dashboard-page">

<div class="container-fluid">


<!-- ==========================================================
     WELCOME HERO
     ========================================================== -->

<div class="dashboard-hero">

    <div class="hero-content">


        <div class="hero-left">


            <img
                src="../assets/images/logo.png"
                class="hero-logo"
                alt="PSFP Logo"
                onerror="this.style.display='none';"
            >


            <div>

                <h1 class="hero-title">

                    PSFP Admin Dashboard

                </h1>


                <p class="hero-subtitle">

                    Premier Science Foundation Programme
                    • Building Future Scientists

                </p>


                <div class="hero-welcome">

                    Welcome back,

                    <strong>

                        <?= h(
                            $_SESSION['admin_name']
                            ?? 'Administrator'
                        ) ?>

                    </strong>

                    👋

                </div>

            </div>


        </div>


        <div class="hero-date">

            <span class="hero-date-label">

                Today

            </span>


            <span class="hero-date-value">

                <?= date('l, d M Y') ?>

            </span>

        </div>


    </div>

</div>



<!-- ==========================================================
     STATISTICS
     ========================================================== -->

<div class="stats-grid">


    <!-- STUDENTS -->

    <div class="stat-card">

        <div class="stat-top">

            <div>

                <div class="stat-label">

                    TOTAL STUDENTS

                </div>


                <div class="stat-number">

                    <?= number_format(
                        $totalStudents
                    ) ?>

                </div>

            </div>


            <div class="stat-icon icon-green">

                <i class="fas fa-user-graduate"></i>

            </div>

        </div>


        <a
            href="students/index.php"
            class="stat-link"
        >

            View Students

            <i class="fas fa-arrow-right"></i>

        </a>

    </div>



    <!-- TEACHERS -->

    <div class="stat-card">

        <div class="stat-top">

            <div>

                <div class="stat-label">

                    TOTAL TEACHERS

                </div>


                <div class="stat-number">

                    <?= number_format(
                        $totalTeachers
                    ) ?>

                </div>

            </div>


            <div class="stat-icon icon-blue">

                <i class="fas fa-chalkboard-user"></i>

            </div>

        </div>


        <a
            href="teachers/index.php"
            class="stat-link"
        >

            View Teachers

            <i class="fas fa-arrow-right"></i>

        </a>

    </div>



    <!-- APPLICATIONS -->

    <div class="stat-card">

        <div class="stat-top">

            <div>

                <div class="stat-label">

                    PENDING APPLICATIONS

                </div>


                <div class="stat-number">

                    <?= number_format(
                        $pendingApplications
                    ) ?>

                </div>

            </div>


            <div class="stat-icon icon-gold">

                <i class="fas fa-file-signature"></i>

            </div>

        </div>


        <a
            href="applications/index.php"
            class="stat-link"
        >

            Review Applications

            <i class="fas fa-arrow-right"></i>

        </a>

    </div>



    <!-- ADMISSIONS -->

    <div class="stat-card">

        <div class="stat-top">

            <div>

                <div class="stat-label">

                    TOTAL ADMISSIONS

                </div>


                <div class="stat-number">

                    <?= number_format(
                        $totalAdmissions
                    ) ?>

                </div>

            </div>


            <div class="stat-icon icon-green">

                <i class="fas fa-graduation-cap"></i>

            </div>

        </div>


        <a
            href="admissions/index.php"
            class="stat-link"
        >

            View Admissions

            <i class="fas fa-arrow-right"></i>

        </a>

    </div>



</div>



<!-- ==========================================================
     SECONDARY OVERVIEW
     ========================================================== -->

<div class="dashboard-panel mb-4">

    <div class="panel-header">

        <h3 class="panel-title">

            <i class="fas fa-chart-simple"></i>

            System Overview

        </h3>

    </div>


    <div class="overview-grid">


        <div class="overview-item">

            <div class="overview-label">

                APPROVED APPLICATIONS

            </div>


            <div class="overview-value">

                <?= number_format(
                    $approvedApplications
                ) ?>

            </div>

        </div>


        <div class="overview-item">

            <div class="overview-label">

                BATCHES

            </div>


            <div class="overview-value">

                <?= number_format(
                    $totalBatches
                ) ?>

            </div>

        </div>


        <div class="overview-item">

            <div class="overview-label">

                EXAMS

            </div>


            <div class="overview-value">

                <?= number_format(
                    $totalExams
                ) ?>

            </div>

        </div>


        <div class="overview-item">

            <div class="overview-label">

                TODAY'S ATTENDANCE

            </div>


            <div class="overview-value">

                <?= number_format(
                    $todayAttendance
                ) ?>

            </div>

        </div>


    </div>

</div>



<!-- ==========================================================
     RECENT APPLICATIONS + QUICK ACTIONS
     ========================================================== -->

<div class="dashboard-grid">


    <!-- RECENT APPLICATIONS -->

    <div class="dashboard-panel">


        <div class="panel-header">

            <h3 class="panel-title">

                <i class="fas fa-file-lines"></i>

                Recent Applications

            </h3>


            <a
                href="applications/index.php"
                class="panel-link"
            >

                View All

            </a>

        </div>


        <div class="panel-body">


            <?php if (
                !empty(
                    $recentApplications
                )
            ): ?>


                <?php foreach (
                    $recentApplications
                    as $application
                ): ?>


                    <div class="application-row">


                        <div class="small-avatar">


                            <?php

                            $applicationPassport =
                                trim(
                                    $application['passport']
                                    ?? ''
                                );

                            $applicationPassportFile =
                                __DIR__ .
                                "/../uploads/applications/" .
                                $applicationPassport;

                            ?>


                            <?php if (
                                $applicationPassport !== '' &&
                                file_exists(
                                    $applicationPassportFile
                                )
                            ): ?>


                                <img
                                    src="../uploads/applications/<?= h($applicationPassport) ?>"
                                    alt="Passport"
                                >


                            <?php else: ?>


                                <i class="fas fa-user"></i>


                            <?php endif; ?>


                        </div>


                        <div class="row-info">


                            <div class="row-name">

                                <?= h(
                                    $application['fullname']
                                ) ?>

                            </div>


                            <div class="row-meta">

                                <?= h(
                                    $application['application_no']
                                    ?? 'Application'
                                ) ?>

                                •

                                <?= h(
                                    $application['class']
                                    ?? 'N/A'
                                ) ?>

                                •

                                <?= formatDashboardDate(
                                    $application['created_at']
                                    ?? null
                                ) ?>

                            </div>


                        </div>


                        <?php

                        $applicationStatus =
                            strtolower(
                                trim(
                                    $application['status']
                                    ?? 'pending'
                                )
                            );

                        ?>


                        <?php if (
                            $applicationStatus ===
                            'approved'
                        ): ?>


                            <span class="row-status status-approved">

                                APPROVED

                            </span>


                        <?php elseif (
                            $applicationStatus ===
                            'rejected'
                        ): ?>


                            <span class="row-status status-rejected">

                                REJECTED

                            </span>


                        <?php else: ?>


                            <span class="row-status status-pending">

                                PENDING

                            </span>


                        <?php endif; ?>


                    </div>


                <?php endforeach; ?>


            <?php else: ?>


                <div class="empty-state">

                    <i class="fas fa-folder-open"></i>

                    <div>

                        No applications found.

                    </div>

                </div>


            <?php endif; ?>


        </div>


    </div>



    <!-- QUICK ACTIONS -->

    <div class="dashboard-panel">


        <div class="panel-header">

            <h3 class="panel-title">

                <i class="fas fa-bolt"></i>

                Quick Actions

            </h3>

        </div>


        <div class="quick-actions">


            <a
                href="students/add.php"
                class="quick-action"
            >

                <div class="quick-icon">

                    <i class="fas fa-user-plus"></i>

                </div>


                <div class="quick-text">

                    <strong>
                        Add Student
                    </strong>

                    <span>
                        Register student
                    </span>

                </div>

            </a>



            <a
                href="teachers/add.php"
                class="quick-action"
            >

                <div class="quick-icon">

                    <i class="fas fa-chalkboard-user"></i>

                </div>


                <div class="quick-text">

                    <strong>
                        Add Teacher
                    </strong>

                    <span>
                        Register teacher
                    </span>

                </div>

            </a>



            <a
                href="applications/index.php"
                class="quick-action"
            >

                <div class="quick-icon">

                    <i class="fas fa-file-signature"></i>

                </div>


                <div class="quick-text">

                    <strong>
                        Applications
                    </strong>

                    <span>
                        Review submissions
                    </span>

                </div>

            </a>



            <a
                href="admissions/index.php"
                class="quick-action"
            >

                <div class="quick-icon">

                    <i class="fas fa-graduation-cap"></i>

                </div>


                <div class="quick-text">

                    <strong>
                        Admissions
                    </strong>

                    <span>
                        Manage admissions
                    </span>

                </div>

            </a>



            <a
                href="attendance/index.php"
                class="quick-action"
            >

                <div class="quick-icon">

                    <i class="fas fa-calendar-check"></i>

                </div>


                <div class="quick-text">

                    <strong>
                        Attendance
                    </strong>

                    <span>
                        Manage attendance
                    </span>

                </div>

            </a>



            <a
                href="exams/index.php"
                class="quick-action"
            >

                <div class="quick-icon">

                    <i class="fas fa-pen-to-square"></i>

                </div>


                <div class="quick-text">

                    <strong>
                        Exams
                    </strong>

                    <span>
                        Manage examinations
                    </span>

                </div>

            </a>


        </div>


    </div>


</div>



<!-- ==========================================================
     RECENT ADMISSIONS
     ========================================================== -->

<div class="dashboard-panel mb-4">


    <div class="panel-header">

        <h3 class="panel-title">

            <i class="fas fa-user-graduate"></i>

            Recent Admissions

        </h3>


        <a
            href="admissions/index.php"
            class="panel-link"
        >

            View All

        </a>

    </div>


    <div class="panel-body">


        <?php if (
            !empty(
                $recentAdmissions
            )
        ): ?>


            <?php foreach (
                $recentAdmissions
                as $admission
            ): ?>


                <div class="application-row">


                    <div class="small-avatar">


                        <?php

                        $studentPassport =
                            trim(
                                $admission['passport']
                                ?? ''
                            );

                        $studentPassportFile =
                            __DIR__ .
                            "/../uploads/students/" .
                            $studentPassport;

                        ?>


                        <?php if (
                            $studentPassport !== '' &&
                            file_exists(
                                $studentPassportFile
                            )
                        ): ?>


                            <img
                                src="../uploads/students/<?= h($studentPassport) ?>"
                                alt="Passport"
                            >


                        <?php else: ?>


                            <i class="fas fa-user-graduate"></i>


                        <?php endif; ?>


                    </div>


                    <div class="row-info">


                        <div class="row-name">

                            <?= h(
                                $admission['fullname']
                            ) ?>

                        </div>


                        <div class="row-meta">

                            <?= h(
                                $admission['admission_no']
                            ) ?>

                            •

                            <?= h(
                                $admission['class']
                                ?? 'N/A'
                            ) ?>

                            •

                            <?= formatDashboardDate(
                                $admission['created_at']
                                ?? null
                            ) ?>

                        </div>


                    </div>


                    <span class="row-status status-approved">

                        ADMITTED

                    </span>


                </div>


            <?php endforeach; ?>


        <?php else: ?>


            <div class="empty-state">

                <i class="fas fa-user-graduate"></i>

                <div>

                    No admissions found.

                </div>

            </div>


        <?php endif; ?>


    </div>


</div>


</div>

</div>


<?php

require_once "../includes/admin_footer.php";

?>
```
