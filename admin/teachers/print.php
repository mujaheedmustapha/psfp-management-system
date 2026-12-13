<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// GET TEACHER ID
// =====================================================

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}


// =====================================================
// GET TEACHER
// =====================================================

$stmt = $pdo->prepare("
    SELECT *
    FROM teachers
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$teacher = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$teacher) {
    header(
        "Location: index.php?error=" .
        urlencode("Teacher not found.")
    );
    exit;
}


// =====================================================
// PHOTO
// =====================================================

$photo = BASE_URL . "assets/images/default_teacher.png";

if (!empty($teacher['passport'])) {

    $photo =
        BASE_URL .
        "assets/images/uploads/" .
        $teacher['passport'];
}


// =====================================================
// STATUS
// =====================================================

$status = ((int)$teacher['status'] === 1)
    ? 'Active'
    : 'Inactive';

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
        Teacher Profile -
        <?= htmlspecialchars($teacher['fullname']) ?>
    </title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            padding: 30px;

            background: #eeeeee;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            color: #222;

        }


        .print-container {

            width: 210mm;

            min-height: 297mm;

            margin: auto;

            background: #ffffff;

            padding: 18mm;

            box-shadow:
                0 0 10px
                rgba(0,0,0,0.15);

        }


        /* ==========================================
           HEADER
        ========================================== */

        .header {

            display: flex;

            align-items: center;

            justify-content: center;

            border-bottom:
                3px solid #198754;

            padding-bottom: 15px;

            margin-bottom: 25px;

        }


        .logo {

            width: 75px;

            height: 75px;

            object-fit: contain;

            margin-right: 20px;

        }


        .school-info {

            text-align: center;

        }


        .school-name {

            margin: 0;

            color: #198754;

            font-size: 24px;

            font-weight: 700;

            text-transform: uppercase;

        }


        .programme-name {

            margin-top: 5px;

            font-size: 15px;

            font-weight: 600;

        }


        .motto {

            margin-top: 5px;

            color: #777;

            font-size: 13px;

        }


        /* ==========================================
           TITLE
        ========================================== */

        .title {

            text-align: center;

            margin-bottom: 25px;

        }


        .title h2 {

            margin: 0;

            color: #198754;

            font-size: 22px;

            text-transform: uppercase;

        }


        .title p {

            margin-top: 5px;

            color: #777;

            font-size: 13px;

        }


        /* ==========================================
           PROFILE HEADER
        ========================================== */

        .profile-header {

            display: flex;

            align-items: center;

            gap: 25px;

            padding: 20px;

            background: #f4faf6;

            border: 1px solid #d9eadf;

            border-radius: 8px;

            margin-bottom: 25px;

        }


        .passport {

            width: 125px;

            height: 145px;

            object-fit: cover;

            border: 3px solid #198754;

            border-radius: 5px;

        }


        .teacher-name {

            font-size: 25px;

            font-weight: bold;

            margin-bottom: 8px;

        }


        .staff-no {

            color: #198754;

            font-weight: bold;

            font-size: 15px;

        }


        .status {

            display: inline-block;

            margin-top: 12px;

            padding: 6px 14px;

            border-radius: 20px;

            background: #198754;

            color: white;

            font-size: 12px;

            font-weight: bold;

        }


        /* ==========================================
           SECTION
        ========================================== */

        .section {

            margin-top: 25px;

        }


        .section-title {

            background: #198754;

            color: white;

            padding: 10px 14px;

            font-size: 15px;

            font-weight: bold;

            border-radius: 4px 4px 0 0;

        }


        .info-table {

            width: 100%;

            border-collapse: collapse;

        }


        .info-table td {

            border: 1px solid #dddddd;

            padding: 11px 13px;

            font-size: 14px;

        }


        .info-table td:first-child {

            width: 35%;

            background: #f7f7f7;

            font-weight: bold;

        }


        /* ==========================================
           FOOTER
        ========================================== */

        .footer {

            margin-top: 50px;

            border-top: 1px solid #cccccc;

            padding-top: 15px;

            display: flex;

            justify-content: space-between;

            font-size: 12px;

            color: #777;

        }


        .signature {

            margin-top: 55px;

            width: 220px;

            border-top: 1px solid #222;

            text-align: center;

            padding-top: 6px;

            font-size: 12px;

        }


        /* ==========================================
           PRINT BUTTONS
        ========================================== */

        .print-buttons {

            text-align: center;

            margin-bottom: 20px;

        }


        .btn {

            display: inline-block;

            padding: 10px 18px;

            border: none;

            border-radius: 5px;

            cursor: pointer;

            text-decoration: none;

            font-size: 14px;

            margin: 3px;

        }


        .btn-print {

            background: #198754;

            color: white;

        }


        .btn-back {

            background: #6c757d;

            color: white;

        }


        /* ==========================================
           PRINT MEDIA
        ========================================== */

        @media print {

            body {

                padding: 0;

                background: white;

            }


            .print-container {

                width: 100%;

                min-height: auto;

                padding: 0;

                box-shadow: none;

            }


            .print-buttons {

                display: none;

            }


            @page {

                size: A4 portrait;

                margin: 12mm;

            }

        }

    </style>

</head>


<body>


<div class="print-buttons">

    <button
        onclick="window.print()"
        class="btn btn-print"
    >

        🖨 Print / Save PDF

    </button>


    <a
        href="view.php?id=<?= (int)$teacher['id'] ?>"
        class="btn btn-back"
    >

        ← Back to Profile

    </a>

</div>



<div class="print-container">


    <!-- ==========================================
         SCHOOL HEADER
    =========================================== -->

    <div class="header">


        <img
            src="<?= BASE_URL ?>assets/images/uploads/psfp_logo.png"
            class="logo"
            alt="PSFP Logo"
        >


        <div class="school-info">


            <h1 class="school-name">

                PREMIER SCIENCE FOUNDATION PROGRAMME

            </h1>


            <div class="programme-name">

                PSFP

            </div>


            <div class="motto">

                Building Future Scientists

            </div>


        </div>


    </div>



    <!-- ==========================================
         TITLE
    =========================================== -->

    <div class="title">

        <h2>

            Teacher Profile

        </h2>


        <p>

            Official Staff Record

        </p>

    </div>



    <!-- ==========================================
         PROFILE HEADER
    =========================================== -->

    <div class="profile-header">


        <img
            src="<?= htmlspecialchars($photo) ?>"
            class="passport"
            alt="Teacher Photo"
            onerror="
                this.src='<?= BASE_URL ?>assets/images/default_teacher.png';
            "
        >


        <div>


            <div class="teacher-name">

                <?= htmlspecialchars(
                    $teacher['fullname']
                ) ?>

            </div>


            <div class="staff-no">

                Staff No:
                <?= htmlspecialchars(
                    $teacher['staff_no']
                ) ?>

            </div>


            <div class="status">

                <?= htmlspecialchars($status) ?>

            </div>


        </div>


    </div>



    <!-- ==========================================
         PERSONAL INFORMATION
    =========================================== -->

    <div class="section">


        <div class="section-title">

            PERSONAL INFORMATION

        </div>


        <table class="info-table">


            <tr>

                <td>Full Name</td>

                <td>
                    <?= htmlspecialchars(
                        $teacher['fullname'] ?? '-'
                    ) ?>
                </td>

            </tr>


            <tr>

                <td>Gender</td>

                <td>
                    <?= htmlspecialchars(
                        $teacher['gender'] ?? '-'
                    ) ?>
                </td>

            </tr>


            <tr>

                <td>Phone Number</td>

                <td>
                    <?= htmlspecialchars(
                        $teacher['phone'] ?? '-'
                    ) ?>
                </td>

            </tr>


            <tr>

                <td>Email Address</td>

                <td>
                    <?= htmlspecialchars(
                        $teacher['email'] ?? '-'
                    ) ?>
                </td>

            </tr>


        </table>


    </div>



    <!-- ==========================================
         PROFESSIONAL INFORMATION
    =========================================== -->

    <div class="section">


        <div class="section-title">

            PROFESSIONAL INFORMATION

        </div>


        <table class="info-table">


            <tr>

                <td>Staff Number</td>

                <td>
                    <?= htmlspecialchars(
                        $teacher['staff_no'] ?? '-'
                    ) ?>
                </td>

            </tr>


            <tr>

                <td>Qualification</td>

                <td>
                    <?= htmlspecialchars(
                        $teacher['qualification'] ?? '-'
                    ) ?>
                </td>

            </tr>


            <tr>

                <td>Specialization</td>

                <td>
                    <?= htmlspecialchars(
                        $teacher['specialization'] ?? '-'
                    ) ?>
                </td>

            </tr>


            <tr>

                <td>Employment Status</td>

                <td>
                    <?= htmlspecialchars($status) ?>
                </td>

            </tr>


        </table>


    </div>



    <!-- ==========================================
         REGISTRATION INFORMATION
    =========================================== -->

    <div class="section">


        <div class="section-title">

            REGISTRATION INFORMATION

        </div>


        <table class="info-table">


            <tr>

                <td>Teacher ID</td>

                <td>
                    #<?= (int)$teacher['id'] ?>
                </td>

            </tr>


            <tr>

                <td>Registered Date</td>

                <td>

                    <?php

                    if (!empty($teacher['created_at'])) {

                        echo date(
                            'd M Y, h:i A',
                            strtotime(
                                $teacher['created_at']
                            )
                        );

                    } else {

                        echo '-';

                    }

                    ?>

                </td>

            </tr>


        </table>


    </div>



    <!-- ==========================================
         SIGNATURE
    =========================================== -->

    <div class="signature">

        Authorized Signature

    </div>



    <!-- ==========================================
         FOOTER
    =========================================== -->

    <div class="footer">


        <div>

            PSFP — Building Future Scientists

        </div>


        <div>

            Printed:
            <?= date('d M Y') ?>

        </div>


    </div>


</div>


</body>

</html>