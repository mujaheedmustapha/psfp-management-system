<?php

session_start();

require_once __DIR__ . '/../../config/database.php';

/*
|--------------------------------------------------------------------------
| CHECK ADMIN LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET APPLICATION ID
|--------------------------------------------------------------------------
*/

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| FETCH APPLICATION
|--------------------------------------------------------------------------
|
| IMPORTANT:
| applications now uses only:
| class
|
| students table uses:
| id
| admission_no
| class
|
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            a.*,
            s.id AS existing_student_id,
            s.admission_no

        FROM applications a

        LEFT JOIN students s
            ON a.student_id = s.id

        WHERE a.id = ?

        LIMIT 1
    ");

    $stmt->execute([$id]);

    $application = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$application) {
        header("Location: index.php");
        exit;
    }

} catch (PDOException $e) {

    die(
        "Database Error: " .
        htmlspecialchars($e->getMessage())
    );
}


/*
|--------------------------------------------------------------------------
| HELPER FUNCTION
|--------------------------------------------------------------------------
*/

function e($value): string
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}


/*
|--------------------------------------------------------------------------
| STATUS
|--------------------------------------------------------------------------
*/

$status = $application['status'] ?? 'Pending';


/*
|--------------------------------------------------------------------------
| STATUS CLASS
|--------------------------------------------------------------------------
*/

$statusClass = 'status-pending';

if ($status === 'Approved') {

    $statusClass = 'status-approved';

} elseif ($status === 'Rejected') {

    $statusClass = 'status-rejected';
}


/*
|--------------------------------------------------------------------------
| PASSPORT PATH
|--------------------------------------------------------------------------
*/

$passport = $application['passport'] ?? '';

$passportPath = '';

if ($passport !== '') {

    $passportPath =
        '../../uploads/applications/' .
        $passport;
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
        View Application | PSFP
    </title>


    <!-- BOOTSTRAP -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- FONT AWESOME -->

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

            background: #f3f7f5;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            color: #222;

        }


        /* =====================================================
           TOPBAR
        ===================================================== */

        .topbar {

            background: #087443;

            color: white;

            padding: 15px 0;

            box-shadow:
                0 3px 15px
                rgba(0,0,0,.12);

        }


        .brand {

            display: flex;

            align-items: center;

            gap: 12px;

            color: white;

            text-decoration: none;

            font-weight: bold;

            font-size: 20px;

        }


        .brand img {

            width: 48px;

            height: 48px;

            object-fit: contain;

            background: white;

            border-radius: 50%;

            padding: 3px;

        }


        /* =====================================================
           MAIN
        ===================================================== */

        .page-wrapper {

            max-width: 1100px;

            margin:
                35px auto
                60px;

            padding:
                0 15px;

        }


        /* =====================================================
           PAGE HEADER
        ===================================================== */

        .page-header {

            background: white;

            border-radius: 15px;

            padding: 22px 25px;

            margin-bottom: 20px;

            box-shadow:
                0 5px 25px
                rgba(0,0,0,.06);

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 15px;

            flex-wrap: wrap;

        }


        .page-title {

            margin: 0;

            color: #087443;

            font-weight: 700;

            font-size: 25px;

        }


        .page-subtitle {

            color: #777;

            margin-top: 5px;

            font-size: 14px;

        }


        /* =====================================================
           APPLICATION NUMBER
        ===================================================== */

        .application-number {

            display: inline-block;

            background: #e9f5ef;

            color: #087443;

            border:
                1px solid
                #b9dcca;

            padding:
                8px 14px;

            border-radius: 8px;

            font-weight: bold;

            letter-spacing: .5px;

        }


        /* =====================================================
           STATUS
        ===================================================== */

        .status-badge {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding:
                7px 13px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: bold;

        }


        .status-pending {

            background: #fff4d6;

            color: #946c00;

        }


        .status-approved {

            background: #dff5e9;

            color: #087443;

        }


        .status-rejected {

            background: #fde2e2;

            color: #b42318;

        }


        /* =====================================================
           CARD
        ===================================================== */

        .card-box {

            background: white;

            border-radius: 15px;

            overflow: hidden;

            margin-bottom: 20px;

            box-shadow:
                0 5px 25px
                rgba(0,0,0,.06);

        }


        .section-heading {

            background: #087443;

            color: white;

            padding:
                14px 20px;

            font-weight: bold;

            font-size: 16px;

        }


        .section-heading i {

            margin-right: 8px;

        }


        .section-body {

            padding: 25px;

        }


        /* =====================================================
           PERSONAL HEADER
        ===================================================== */

        .profile-area {

            display: flex;

            gap: 25px;

            align-items: flex-start;

        }


        .passport-wrapper {

            width: 150px;

            min-width: 150px;

        }


        .passport {

            width: 150px;

            height: 175px;

            object-fit: cover;

            border-radius: 10px;

            border:
                3px solid
                #087443;

            background: #f4f4f4;

        }


        .no-passport {

            width: 150px;

            height: 175px;

            border:
                2px dashed
                #b9cfc4;

            border-radius: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            flex-direction: column;

            color: #777;

            background: #f8fbf9;

        }


        .no-passport i {

            font-size: 35px;

            color: #087443;

            margin-bottom: 8px;

        }


        .profile-details {

            flex: 1;

        }


        .profile-name {

            font-size: 24px;

            font-weight: 700;

            color: #087443;

            margin-bottom: 7px;

        }


        /* =====================================================
           INFO GRID
        ===================================================== */

        .info-grid {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 18px;

        }


        .info-item {

            background: #f8faf9;

            border:
                1px solid
                #e5ebe7;

            border-radius: 9px;

            padding: 14px;

        }


        .info-label {

            display: block;

            color: #777;

            font-size: 12px;

            font-weight: 600;

            text-transform: uppercase;

            margin-bottom: 5px;

            letter-spacing: .4px;

        }


        .info-value {

            font-size: 15px;

            font-weight: 600;

            color: #222;

            word-break: break-word;

        }


        /* =====================================================
           CLASS BADGE
        ===================================================== */

        .class-badge {

            display: inline-block;

            padding:
                6px 11px;

            border-radius: 7px;

            font-size: 13px;

            font-weight: bold;

        }


        .applying-class {

            background: #e7f0ff;

            color: #1756a9;

        }


        .career-badge {

            display: inline-block;

            background: #e8f6ef;

            color: #087443;

            padding:
                7px 12px;

            border-radius: 7px;

            font-weight: 600;

        }


        /* =====================================================
           TEXT AREA
        ===================================================== */

        .long-text {

            background: #f8faf9;

            border:
                1px solid
                #e5ebe7;

            border-radius: 9px;

            padding: 15px;

            line-height: 1.6;

            white-space: pre-wrap;

        }


        .empty-value {

            color: #999;

            font-style: italic;

        }


        /* =====================================================
           ACTION AREA
        ===================================================== */

        .action-area {

            background: white;

            border-radius: 15px;

            padding: 20px;

            box-shadow:
                0 5px 25px
                rgba(0,0,0,.06);

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 10px;

            flex-wrap: wrap;

        }


        .action-left,
        .action-right {

            display: flex;

            gap: 10px;

            flex-wrap: wrap;

        }


        .btn-custom {

            border: none;

            padding:
                11px 18px;

            border-radius: 8px;

            font-weight: 600;

            text-decoration: none;

            display: inline-flex;

            align-items: center;

            gap: 7px;

            transition: .2s;

        }


        .btn-back {

            background: #eef1ef;

            color: #333;

        }


        .btn-back:hover {

            background: #dfe5e1;

            color: #111;

        }


        .btn-approve {

            background: #087443;

            color: white;

        }


        .btn-approve:hover {

            background: #065c35;

            color: white;

        }


        .btn-reject {

            background: #c62828;

            color: white;

        }


        .btn-reject:hover {

            background: #a61f1f;

            color: white;

        }


        .btn-print {

            background: #263238;

            color: white;

        }


        .btn-print:hover {

            background: #111a1d;

            color: white;

        }


        /* =====================================================
           APPROVED INFO
        ===================================================== */

        .approved-box {

            background: #eaf8f0;

            border:
                1px solid
                #b9dfc8;

            color: #087443;

            border-radius: 10px;

            padding: 15px;

        }


        .rejected-box {

            background: #fff0f0;

            border:
                1px solid
                #f0c1c1;

            color: #a61f1f;

            border-radius: 10px;

            padding: 15px;

        }


        /* =====================================================
           PRINT
        ===================================================== */

        @media print {

            body {

                background: white;

            }


            .topbar,
            .page-header .action-right,
            .action-area {

                display: none !important;

            }


            .page-wrapper {

                margin: 0;

                max-width: 100%;

            }


            .card-box {

                box-shadow: none;

                border:
                    1px solid
                    #ddd;

            }

        }


        /* =====================================================
           MOBILE
        ===================================================== */

        @media (max-width: 768px) {

            .profile-area {

                flex-direction: column;

                align-items: center;

                text-align: center;

            }


            .profile-details {

                width: 100%;

            }


            .info-grid {

                grid-template-columns: 1fr;

            }


            .page-header {

                align-items: flex-start;

            }


            .page-title {

                font-size: 21px;

            }

        }


        @media (max-width: 480px) {

            .section-body {

                padding: 17px;

            }


            .passport-wrapper,
            .passport,
            .no-passport {

                width: 130px;

                min-width: 130px;

            }


            .passport,
            .no-passport {

                height: 155px;

            }


            .profile-name {

                font-size: 20px;

            }


            .btn-custom {

                width: 100%;

                justify-content: center;

            }


            .action-left,
            .action-right {

                width: 100%;

            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     TOPBAR
====================================================== -->

<div class="topbar">

    <div class="container">

        <a
            href="index.php"
            class="brand"
        >

            <img
                src="../../assets/images/logo.png"
                alt="PSFP Logo"
                onerror="this.style.display='none';"
            >

            <span>
                Premier Science Foundation Programme
            </span>

        </a>

    </div>

</div>



<!-- =====================================================
     PAGE
====================================================== -->

<div class="page-wrapper">


    <!-- PAGE HEADER -->

    <div class="page-header">

        <div>

            <h1 class="page-title">

                <i class="fas fa-file-lines"></i>

                Application Details

            </h1>


            <div class="page-subtitle">

                Review applicant information before
                taking an administrative action.

            </div>

        </div>


        <div class="action-right">

            <span class="application-number">

                <?= e(
                    $application['application_no']
                ) ?>

            </span>


            <span class="status-badge <?= e($statusClass) ?>">

                <?php if ($status === 'Approved'): ?>

                    <i class="fas fa-check-circle"></i>

                <?php elseif ($status === 'Rejected'): ?>

                    <i class="fas fa-times-circle"></i>

                <?php else: ?>

                    <i class="fas fa-clock"></i>

                <?php endif; ?>


                <?= e($status) ?>

            </span>

        </div>

    </div>



    <!-- =================================================
         APPLICANT PROFILE
    ================================================== -->

    <div class="card-box">

        <div class="section-heading">

            <i class="fas fa-user"></i>

            Applicant Information

        </div>


        <div class="section-body">

            <div class="profile-area">


                <!-- PASSPORT -->

                <div class="passport-wrapper">

                    <?php if (
                        $passportPath !== '' &&
                        file_exists(
                            __DIR__ .
                            '/' .
                            $passportPath
                        )
                    ): ?>

                        <img
                            src="<?= e($passportPath) ?>"
                            alt="Applicant Passport"
                            class="passport"
                        >

                    <?php else: ?>

                        <div class="no-passport">

                            <i class="fas fa-user"></i>

                            <small>
                                No Passport
                            </small>

                        </div>

                    <?php endif; ?>

                </div>


                <!-- BASIC DETAILS -->

                <div class="profile-details">

                    <div class="profile-name">

                        <?= e(
                            $application['fullname']
                        ) ?>

                    </div>


                    <div class="info-grid">


                        <div class="info-item">

                            <span class="info-label">
                                Gender
                            </span>

                            <div class="info-value">

                                <?= e(
                                    $application['gender']
                                    ?: 'N/A'
                                ) ?>

                            </div>

                        </div>


                        <div class="info-item">

                            <span class="info-label">
                                Date of Birth
                            </span>

                            <div class="info-value">

                                <?php

                                if (
                                    !empty(
                                        $application['dob']
                                    )
                                ) {

                                    echo e(
                                        date(
                                            'd M Y',
                                            strtotime(
                                                $application['dob']
                                            )
                                        )
                                    );

                                } else {

                                    echo 'N/A';

                                }

                                ?>

                            </div>

                        </div>


                        <div class="info-item">

                            <span class="info-label">
                                Age
                            </span>

                            <div class="info-value">

                                <?= e(
                                    $application['age']
                                    ?: 'N/A'
                                ) ?>

                            </div>

                        </div>


                        <div class="info-item">

                            <span class="info-label">
                                Phone Number
                            </span>

                            <div class="info-value">

                                <?= e(
                                    $application['phone']
                                    ?: 'N/A'
                                ) ?>

                            </div>

                        </div>


                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- =================================================
         CONTACT INFORMATION
    ================================================== -->

    <div class="card-box">

        <div class="section-heading">

            <i class="fas fa-address-book"></i>

            Contact Information

        </div>


        <div class="section-body">

            <div class="info-grid">


                <div class="info-item">

                    <span class="info-label">

                        Email Address

                    </span>

                    <div class="info-value">

                        <?php if (
                            !empty(
                                $application['email']
                            )
                        ): ?>

                            <?= e(
                                $application['email']
                            ) ?>

                        <?php else: ?>

                            <span class="empty-value">
                                Not provided
                            </span>

                        <?php endif; ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        School

                    </span>

                    <div class="info-value">

                        <?= e(
                            $application['school']
                            ?: 'N/A'
                        ) ?>

                    </div>

                </div>


                <div
                    class="info-item"
                    style="grid-column: 1 / -1;"
                >

                    <span class="info-label">

                        Residential Address

                    </span>

                    <div class="info-value">

                        <?= e(
                            $application['address']
                            ?: 'Not provided'
                        ) ?>

                    </div>

                </div>


            </div>

        </div>

    </div>



    <!-- =================================================
         ACADEMIC INFORMATION
    ================================================== -->

    <div class="card-box">

        <div class="section-heading">

            <i class="fas fa-graduation-cap"></i>

            Academic Information

        </div>


        <div class="section-body">

            <div class="info-grid">


                <!-- CLASS -->

                <div class="info-item">

                    <span class="info-label">

                        Class

                    </span>

                    <div class="info-value">

                        <?php if (
                            !empty(
                                $application['class']
                            )
                        ): ?>

                            <span
                                class="class-badge applying-class"
                            >

                                <?= e(
                                    $application['class']
                                ) ?>

                            </span>

                        <?php else: ?>

                            <span class="empty-value">
                                Not provided
                            </span>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- SCIENCE CAREER -->

                <div class="info-item">

                    <span class="info-label">

                        Preferred Science Career

                    </span>

                    <div class="info-value">

                        <?php if (
                            !empty(
                                $application[
                                    'science_career'
                                ]
                            )
                        ): ?>

                            <span class="career-badge">

                                <i
                                    class="fas fa-flask"
                                ></i>

                                <?= e(
                                    $application[
                                        'science_career'
                                    ]
                                ) ?>

                            </span>

                        <?php else: ?>

                            <span class="empty-value">
                                Not provided
                            </span>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- APPLICATION DATE -->

                <div class="info-item">

                    <span class="info-label">

                        Application Date

                    </span>

                    <div class="info-value">

                        <?php

                        if (
                            !empty(
                                $application['created_at']
                            )
                        ) {

                            echo e(
                                date(
                                    'd M Y, h:i A',
                                    strtotime(
                                        $application[
                                            'created_at'
                                        ]
                                    )
                                )
                            );

                        } else {

                            echo 'N/A';

                        }

                        ?>

                    </div>

                </div>


            </div>

        </div>

    </div>



    <!-- =================================================
         MEDICAL INFORMATION
    ================================================== -->

    <div class="card-box">

        <div class="section-heading">

            <i class="fas fa-heart-pulse"></i>

            Medical Information

        </div>


        <div class="section-body">

            <div class="long-text">

                <?php if (
                    !empty(
                        trim(
                            $application[
                                'medical_info'
                            ] ?? ''
                        )
                    )
                ): ?>

                    <?= e(
                        $application[
                            'medical_info'
                        ]
                    ) ?>

                <?php else: ?>

                    <span class="empty-value">

                        No medical information
                        was provided.

                    </span>

                <?php endif; ?>

            </div>

        </div>

    </div>



    <!-- =================================================
         PARENT / GUARDIAN
    ================================================== -->

    <div class="card-box">

        <div class="section-heading">

            <i class="fas fa-users"></i>

            Parent / Guardian Information

        </div>


        <div class="section-body">

            <div class="info-grid">


                <div class="info-item">

                    <span class="info-label">

                        Parent / Guardian Name

                    </span>

                    <div class="info-value">

                        <?= e(
                            $application['parent_name']
                            ?: 'N/A'
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Parent / Guardian Phone

                    </span>

                    <div class="info-value">

                        <?= e(
                            $application['parent_phone']
                            ?: 'N/A'
                        ) ?>

                    </div>

                </div>


                <div
                    class="info-item"
                    style="grid-column: 1 / -1;"
                >

                    <span class="info-label">

                        Parent / Guardian Address

                    </span>

                    <div class="info-value">

                        <?= e(
                            $application['parent_address']
                            ?: 'Not provided'
                        ) ?>

                    </div>

                </div>


            </div>

        </div>

    </div>



    <!-- =================================================
         STATUS INFORMATION
    ================================================== -->

    <?php if ($status === 'Approved'): ?>

        <div class="card-box">

            <div class="section-heading">

                <i class="fas fa-circle-check"></i>

                Approval Information

            </div>


            <div class="section-body">

                <div class="approved-box">

                    <strong>

                        <i class="fas fa-check-circle"></i>

                        Application Approved

                    </strong>


                    <?php if (
                        !empty(
                            $application['approved_at']
                        )
                    ): ?>

                        <div class="mt-2">

                            Approved on:

                            <strong>

                                <?= e(
                                    date(
                                        'd M Y, h:i A',
                                        strtotime(
                                            $application[
                                                'approved_at'
                                            ]
                                        )
                                    )
                                ) ?>

                            </strong>

                        </div>

                    <?php endif; ?>


                    <?php if (
                        !empty(
                            $application['admission_no']
                        )
                    ): ?>

                        <div class="mt-2">

                            Admission Number:

                            <strong>

                                <?= e(
                                    $application[
                                        'admission_no'
                                    ]
                                ) ?>

                            </strong>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>


    <?php elseif ($status === 'Rejected'): ?>


        <div class="card-box">

            <div class="section-heading">

                <i class="fas fa-circle-xmark"></i>

                Rejection Information

            </div>


            <div class="section-body">

                <div class="rejected-box">

                    <strong>

                        <i class="fas fa-times-circle"></i>

                        Application Rejected

                    </strong>


                    <?php if (
                        !empty(
                            $application['rejected_at']
                        )
                    ): ?>

                        <div class="mt-2">

                            Rejected on:

                            <strong>

                                <?= e(
                                    date(
                                        'd M Y, h:i A',
                                        strtotime(
                                            $application[
                                                'rejected_at'
                                            ]
                                        )
                                    )
                                ) ?>

                            </strong>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>


    <?php endif; ?>



    <!-- =================================================
         ACTIONS
    ================================================== -->

    <div class="action-area">


        <div class="action-left">

            <a
                href="index.php"
                class="btn-custom btn-back"
            >

                <i class="fas fa-arrow-left"></i>

                Back to Applications

            </a>


            <button
                type="button"
                class="btn-custom btn-print"
                onclick="window.print()"
            >

                <i class="fas fa-print"></i>

                Print

            </button>

        </div>



        <?php if ($status === 'Pending'): ?>


            <div class="action-right">


                <!-- APPROVE -->

                <a
                    href="approve.php?id=<?= (int)$application['id'] ?>"
                    class="btn-custom btn-approve"
                    onclick="
                        return confirm(
                            'Are you sure you want to APPROVE this application?'
                        );
                    "
                >

                    <i class="fas fa-check-circle"></i>

                    Approve Application

                </a>


                <!-- REJECT -->

                <a
                    href="reject.php?id=<?= (int)$application['id'] ?>"
                    class="btn-custom btn-reject"
                    onclick="
                        return confirm(
                            'Are you sure you want to REJECT this application?'
                        );
                    "
                >

                    <i class="fas fa-times-circle"></i>

                    Reject Application

                </a>


            </div>


        <?php elseif ($status === 'Approved'): ?>


            <div class="action-right">

                <span
                    class="btn-custom"
                    style="
                        background:#e8f6ef;
                        color:#087443;
                    "
                >

                    <i class="fas fa-check-circle"></i>

                    Application Approved

                </span>

            </div>


        <?php elseif ($status === 'Rejected'): ?>


            <div class="action-right">

                <span
                    class="btn-custom"
                    style="
                        background:#fde8e8;
                        color:#a61f1f;
                    "
                >

                    <i class="fas fa-times-circle"></i>

                    Application Rejected

                </span>

            </div>


        <?php endif; ?>


    </div>


</div>



<!-- =====================================================
     FOOTER
====================================================== -->

<div
    class="text-center text-muted pb-4"
    style="font-size:13px;"
>

    Premier Science Foundation Programme

    <br>

    <strong>
        Building Future Scientists
    </strong>

</div>


</body>

</html>