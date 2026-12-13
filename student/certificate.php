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

$error = "";
$certificate = null;


/*
|--------------------------------------------------------------------------
| GET STUDENT CERTIFICATE
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            c.id,
            c.certificate_no,
            c.student_id,
            c.issue_date,
            c.grade,
            c.qr_code,

            s.fullname,
            s.admission_no,
            s.gender,
            s.class,
            s.school,
            s.science_career,
            s.passport,
            s.status

        FROM certificates c

        INNER JOIN students s
            ON c.student_id = s.id

        WHERE c.student_id = ?

        ORDER BY c.id DESC

        LIMIT 1
    ");

    $stmt->execute([$student_id]);

    $certificate = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $error = "Database Error: " . $e->getMessage();

}


/*
|--------------------------------------------------------------------------
| QR CODE HELPER
|--------------------------------------------------------------------------
*/

function getQrSource($qr_code)
{
    $qr_code = trim($qr_code);

    if ($qr_code === '') {
        return '';
    }


    /*
    |--------------------------------------------------------------------------
    | IF FULL URL
    |--------------------------------------------------------------------------
    */

    if (filter_var($qr_code, FILTER_VALIDATE_URL)) {

        /*
        | If QR value is already an image URL
        */

        if (
            preg_match(
                '/\.(png|jpg|jpeg|gif|webp)(\?.*)?$/i',
                $qr_code
            )
        ) {

            return $qr_code;

        }


        /*
        | Otherwise generate QR from URL
        */

        return
            'https://api.qrserver.com/v1/create-qr-code/?size=180x180&margin=5&data='
            . rawurlencode($qr_code);
    }


    /*
    |--------------------------------------------------------------------------
    | NORMALIZE LOCAL PATH
    |--------------------------------------------------------------------------
    */

    $qr_code = str_replace('\\', '/', $qr_code);

    $qr_code = ltrim($qr_code, '/');


    /*
    |--------------------------------------------------------------------------
    | POSSIBLE LOCAL QR FILES
    |--------------------------------------------------------------------------
    */

    $possible_files = [

        __DIR__ . "/../" . $qr_code,

        __DIR__ . "/../uploads/" . $qr_code,

        __DIR__ . "/../uploads/qrcodes/" . basename($qr_code),

        __DIR__ . "/../qrcodes/" . basename($qr_code),

    ];


    foreach ($possible_files as $file) {

        if (is_file($file)) {

            $project_root = realpath(__DIR__ . "/..");

            $real_file = realpath($file);

            if (
                $project_root &&
                $real_file &&
                strpos($real_file, $project_root) === 0
            ) {

                $relative = str_replace(
                    '\\',
                    '/',
                    substr(
                        $real_file,
                        strlen($project_root)
                    )
                );

                return '../' . ltrim($relative, '/');
            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | OTHERWISE TREAT VALUE AS QR DATA
    |--------------------------------------------------------------------------
    */

    return
        'https://api.qrserver.com/v1/create-qr-code/?size=180x180&margin=5&data='
        . rawurlencode($qr_code);
}


/*
|--------------------------------------------------------------------------
| PREPARE DATA
|--------------------------------------------------------------------------
*/

if ($certificate) {

    $fullname =
        $certificate['fullname'] ?? 'Student Name';

    $admission_no =
        $certificate['admission_no'] ?? 'N/A';

    $student_class =
        $certificate['class'] ?? 'N/A';

    $school =
        $certificate['school'] ?? '';

    $grade =
        $certificate['grade'] ?? 'N/A';

    $certificate_no =
        $certificate['certificate_no'] ?? 'N/A';

    $science_career =
        trim(
            $certificate['science_career'] ?? ''
        );

    $issue_date =
        $certificate['issue_date'] ?? '';

    $formatted_date =
        $issue_date !== ''
            ? date(
                'd F Y',
                strtotime($issue_date)
            )
            : 'N/A';


    $qr_source =
        getQrSource(
            $certificate['qr_code'] ?? ''
        );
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
        My Certificate - PSFP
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

        /*
        |--------------------------------------------------------------------------
        | GENERAL
        |--------------------------------------------------------------------------
        */

        body {

            margin: 0;

            background: #eef3f0;

            font-family: Arial, sans-serif;

        }


        /*
        |--------------------------------------------------------------------------
        | TOP BAR
        |--------------------------------------------------------------------------
        */

        .topbar {

            background: #075b35;

            color: white;

            padding: 18px 30px;

        }


        .topbar h3 {

            margin: 0;

            font-weight: bold;

        }


        /*
        |--------------------------------------------------------------------------
        | PAGE
        |--------------------------------------------------------------------------
        */

        .page-container {

            max-width: 1250px;

            margin: 30px auto;

            padding: 0 15px;

        }


        /*
        |--------------------------------------------------------------------------
        | PAGE HEADER
        |--------------------------------------------------------------------------
        */

        .page-header {

            background: white;

            padding: 20px 25px;

            border-radius: 12px;

            margin-bottom: 25px;

            box-shadow:
                0 4px 18px
                rgba(0,0,0,.06);

        }


        .page-header h2 {

            margin: 0;

            color: #075b35;

            font-weight: 800;

        }


        .page-header p {

            margin: 5px 0 0;

            color: #777;

        }


        /*
        |--------------------------------------------------------------------------
        | CERTIFICATE WRAPPER
        |--------------------------------------------------------------------------
        */

        .certificate-wrapper {

            display: flex;

            justify-content: center;

            padding: 10px;

        }


        /*
        |--------------------------------------------------------------------------
        | CERTIFICATE
        |--------------------------------------------------------------------------
        */

        .certificate {

            position: relative;

            width: 1120px;

            min-height: 790px;

            background:

                radial-gradient(
                    circle at center,
                    rgba(212,175,55,.035),
                    transparent 55%
                ),

                #ffffff;

            border: 12px solid #075b35;

            outline:
                3px solid #d4af37;

            outline-offset: -20px;

            padding: 50px 65px;

            box-shadow:
                0 18px 50px
                rgba(0,0,0,.18);

            overflow: hidden;

        }


        /*
        |--------------------------------------------------------------------------
        | INNER FRAME
        |--------------------------------------------------------------------------
        */

        .certificate::before {

            content: "";

            position: absolute;

            inset: 27px;

            border:
                2px solid #d4af37;

            pointer-events: none;

        }


        /*
        |--------------------------------------------------------------------------
        | WATERMARK
        |--------------------------------------------------------------------------
        */

        .certificate::after {

            content: "PSFP";

            position: absolute;

            left: 50%;

            top: 52%;

            transform:
                translate(-50%, -50%);

            font-size: 180px;

            font-weight: 900;

            letter-spacing: 18px;

            color:
                rgba(7,91,53,.035);

            pointer-events: none;

        }


        /*
        |--------------------------------------------------------------------------
        | CORNERS
        |--------------------------------------------------------------------------
        */

        .corner {

            position: absolute;

            width: 75px;

            height: 75px;

            z-index: 3;

        }


        .corner-tl {

            top: 20px;

            left: 20px;

            border-top:
                4px solid #d4af37;

            border-left:
                4px solid #d4af37;

        }


        .corner-tr {

            top: 20px;

            right: 20px;

            border-top:
                4px solid #d4af37;

            border-right:
                4px solid #d4af37;

        }


        .corner-bl {

            bottom: 20px;

            left: 20px;

            border-bottom:
                4px solid #d4af37;

            border-left:
                4px solid #d4af37;

        }


        .corner-br {

            bottom: 20px;

            right: 20px;

            border-bottom:
                4px solid #d4af37;

            border-right:
                4px solid #d4af37;

        }


        /*
        |--------------------------------------------------------------------------
        | CONTENT
        |--------------------------------------------------------------------------
        */

        .certificate-content {

            position: relative;

            z-index: 5;

            text-align: center;

        }


        /*
        |--------------------------------------------------------------------------
        | CERTIFICATE NUMBER
        |--------------------------------------------------------------------------
        */

        .certificate-number {

            position: absolute;

            top: 7px;

            right: 10px;

            color: #075b35;

            font-size: 11px;

            font-weight: bold;

        }


        /*
        |--------------------------------------------------------------------------
        | LOGO
        |--------------------------------------------------------------------------
        */

        .logo {

            width: 125px;

            height: 125px;

            object-fit: contain;

            display: block;

            margin:
                0 auto 5px;

        }


        /*
        |--------------------------------------------------------------------------
        | SCHOOL
        |--------------------------------------------------------------------------
        */

        .school-name {

            color: #075b35;

            font-size: 30px;

            font-weight: 900;

            letter-spacing: 2px;

        }


        .school-motto {

            color: #b28a18;

            font-size: 14px;

            font-weight: 700;

            letter-spacing: 4px;

            margin-top: 4px;

        }


        /*
        |--------------------------------------------------------------------------
        | TITLE
        |--------------------------------------------------------------------------
        */

        .certificate-title {

            margin-top: 15px;

            color: #222;

            font-family:
                Georgia,
                "Times New Roman",
                serif;

            font-size: 42px;

            font-weight: bold;

            letter-spacing: 6px;

        }


        .certificate-subtitle {

            color: #9b7918;

            font-size: 13px;

            font-weight: bold;

            letter-spacing: 4px;

        }


        /*
        |--------------------------------------------------------------------------
        | PRESENTED
        |--------------------------------------------------------------------------
        */

        .presented {

            margin-top: 28px;

            color: #555;

            font-size: 16px;

        }


        .student-name {

            margin-top: 7px;

            color: #075b35;

            font-family:
                Georgia,
                "Times New Roman",
                serif;

            font-size: 40px;

            font-weight: bold;

        }


        .student-line {

            width: 550px;

            max-width: 70%;

            height: 2px;

            background: #d4af37;

            margin:
                7px auto 17px;

        }


        /*
        |--------------------------------------------------------------------------
        | DESCRIPTION
        |--------------------------------------------------------------------------
        */

        .award-text {

            max-width: 800px;

            margin: auto;

            color: #444;

            font-size: 16px;

            line-height: 1.8;

        }


        .highlight {

            color: #075b35;

            font-weight: bold;

        }


        /*
        |--------------------------------------------------------------------------
        | DETAILS
        |--------------------------------------------------------------------------
        */

        .certificate-details {

            display: flex;

            justify-content: center;

            gap: 55px;

            margin-top: 25px;

        }


        .detail {

            min-width: 140px;

            text-align: center;

        }


        .detail-label {

            color: #888;

            font-size: 10px;

            text-transform: uppercase;

            letter-spacing: 1.5px;

        }


        .detail-value {

            margin-top: 4px;

            color: #075b35;

            font-size: 15px;

            font-weight: bold;

        }


        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        .certificate-footer {

            display: flex;

            justify-content:
                space-between;

            align-items: flex-end;

            margin-top: 42px;

        }


        .signature {

            width: 220px;

            text-align: center;

        }


        .signature-space {

            height: 35px;

        }


        .signature-line {

            border-top:
                1px solid #333;

            margin-bottom: 7px;

        }


        .signature-name {

            color: #075b35;

            font-size: 13px;

            font-weight: bold;

        }


        .signature-title {

            color: #777;

            font-size: 10px;

            margin-top: 2px;

        }


        /*
        |--------------------------------------------------------------------------
        | QR
        |--------------------------------------------------------------------------
        */

        .qr-box {

            width: 120px;

            text-align: center;

        }


        .qr-box img {

            width: 85px;

            height: 85px;

            object-fit: contain;

            display: block;

            margin: auto;

            border:
                2px solid #d4af37;

            padding: 4px;

            background: white;

        }


        .qr-text {

            color: #777;

            font-size: 9px;

            margin-top: 5px;

        }


        /*
        |--------------------------------------------------------------------------
        | BUTTONS
        |--------------------------------------------------------------------------
        */

        .action-bar {

            text-align: center;

            margin: 25px 0;

        }


        .btn-green {

            background: #075b35;

            color: white;

            border: none;

            padding:
                12px 28px;

            border-radius: 7px;

            text-decoration: none;

            font-weight: bold;

            margin: 5px;

        }


        .btn-green:hover {

            background: #043f25;

            color: white;

        }


        /*
        |--------------------------------------------------------------------------
        | EMPTY / ERROR
        |--------------------------------------------------------------------------
        */

        .message-card {

            max-width: 700px;

            margin: 60px auto;

            background: white;

            padding: 50px 30px;

            text-align: center;

            border-radius: 15px;

            box-shadow:
                0 5px 25px
                rgba(0,0,0,.08);

        }


        .message-card i {

            font-size: 60px;

            color: #075b35;

            margin-bottom: 20px;

        }


        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 768px) {

            .page-container {

                padding: 0 8px;

            }


            .certificate {

                padding:
                    40px 25px;

            }


            .school-name {

                font-size: 20px;

            }


            .certificate-title {

                font-size: 30px;

            }


            .student-name {

                font-size: 28px;

            }


            .certificate-details {

                flex-direction: column;

                gap: 12px;

                align-items: center;

            }


            .certificate-footer {

                flex-direction: column;

                align-items: center;

                gap: 25px;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | PRINT
        |--------------------------------------------------------------------------
        */

        @media print {

            @page {

                size: A4 landscape;

                margin: 0;

            }


            body {

                background: white !important;

            }


            .no-print {

                display: none !important;

            }


            .page-container {

                padding: 0 !important;

                margin: 0 !important;

                max-width: 100% !important;

            }


            .certificate-wrapper {

                padding: 0 !important;

            }


            .certificate {

                width: 297mm;

                height: 210mm;

                min-height: 0;

                margin: 0;

                box-shadow: none;

                -webkit-print-color-adjust:
                    exact;

                print-color-adjust:
                    exact;

            }

        }

    </style>

</head>


<body>


<!-- TOP BAR -->

<div class="topbar no-print">

    <h3>

        <i class="fas fa-flask"></i>

        PSFP Student Portal

    </h3>

</div>



<div class="page-container">


    <!-- PAGE HEADER -->

    <div class="page-header no-print">

        <div
            class="d-flex
                   justify-content-between
                   align-items-center"
        >

            <div>

                <h2>

                    <i class="fas fa-certificate"></i>

                    My Certificate

                </h2>

                <p>

                    View and print your PSFP certificate.

                </p>

            </div>


            <div>

                <a
                    href="dashboard.php"
                    class="btn btn-secondary"
                >

                    <i class="fas fa-arrow-left"></i>

                    Dashboard

                </a>

            </div>

        </div>

    </div>



    <!-- DATABASE ERROR -->

    <?php if ($error !== ""): ?>

        <div class="message-card">

            <i
                class="fas fa-circle-exclamation
                       text-danger"
            ></i>

            <h4>

                Something Went Wrong

            </h4>

            <p class="text-muted">

                <?= htmlspecialchars($error) ?>

            </p>

            <a
                href="dashboard.php"
                class="btn btn-secondary"
            >

                Back to Dashboard

            </a>

        </div>


    <!-- NO CERTIFICATE -->

    <?php elseif (!$certificate): ?>

        <div class="message-card">

            <i class="fas fa-certificate"></i>

            <h4>

                Certificate Not Available Yet

            </h4>

            <p class="text-muted">

                Your PSFP certificate has not been generated yet.

                Please contact the programme management if you believe

                you should already have received your certificate.

            </p>

            <a
                href="dashboard.php"
                class="btn btn-green"
            >

                <i class="fas fa-arrow-left"></i>

                Back to Dashboard

            </a>

        </div>


    <!-- CERTIFICATE -->

    <?php else: ?>


        <div class="certificate-wrapper">


            <div class="certificate">


                <!-- CORNERS -->

                <div class="corner corner-tl"></div>

                <div class="corner corner-tr"></div>

                <div class="corner corner-bl"></div>

                <div class="corner corner-br"></div>



                <div class="certificate-content">


                    <!-- CERTIFICATE NUMBER -->

                    <div class="certificate-number">

                        Certificate No:

                        <?= htmlspecialchars(
                            $certificate_no
                        ) ?>

                    </div>



                    <!-- LOGO -->

                    <img
                        src="../assets/images/logo.png"
                        alt="PSFP Logo"
                        class="logo"
                    >



                    <!-- SCHOOL -->

                    <div class="school-name">

                        PREMIER SCIENCE FOUNDATION PROGRAMME

                    </div>


                    <div class="school-motto">

                        BUILDING FUTURE SCIENTISTS

                    </div>



                    <!-- TITLE -->

                    <div class="certificate-title">

                        CERTIFICATE

                    </div>


                    <div class="certificate-subtitle">

                        OF COMPLETION

                    </div>



                    <!-- PRESENTED -->

                    <div class="presented">

                        This certificate is proudly presented to

                    </div>



                    <!-- STUDENT -->

                    <div class="student-name">

                        <?= htmlspecialchars(
                            $fullname
                        ) ?>

                    </div>


                    <div class="student-line"></div>



                    <!-- DESCRIPTION -->

                    <div class="award-text">

                        This is to certify that

                        <span class="highlight">

                            <?= htmlspecialchars(
                                $fullname
                            ) ?>

                        </span>

                        has successfully completed the

                        <span class="highlight">

                            Premier Science Foundation Programme (PSFP)

                        </span>

                        and has demonstrated satisfactory participation

                        and commitment to the programme.


                        <?php if ($science_career !== ""): ?>

                            The student has shown interest in

                            <span class="highlight">

                                <?= htmlspecialchars(
                                    $science_career
                                ) ?>

                            </span>

                            as a future science career.

                        <?php endif; ?>

                    </div>



                    <!-- DETAILS -->

                    <div class="certificate-details">


                        <div class="detail">

                            <div class="detail-label">

                                Admission No.

                            </div>

                            <div class="detail-value">

                                <?= htmlspecialchars(
                                    $admission_no
                                ) ?>

                            </div>

                        </div>



                        <div class="detail">

                            <div class="detail-label">

                                Class

                            </div>

                            <div class="detail-value">

                                <?= htmlspecialchars(
                                    $student_class
                                ) ?>

                            </div>

                        </div>



                        <div class="detail">

                            <div class="detail-label">

                                Grade

                            </div>

                            <div class="detail-value">

                                <?= htmlspecialchars(
                                    $grade
                                ) ?>

                            </div>

                        </div>



                        <div class="detail">

                            <div class="detail-label">

                                Date Issued

                            </div>

                            <div class="detail-value">

                                <?= htmlspecialchars(
                                    $formatted_date
                                ) ?>

                            </div>

                        </div>


                    </div>



                    <!-- FOOTER -->

                    <div class="certificate-footer">


                        <!-- LEFT SIGNATURE -->

                        <div class="signature">

                            <div
                                class="signature-space"
                            ></div>

                            <div
                                class="signature-line"
                            ></div>

                            <div
                                class="signature-name"
                            >

                                Programme Director

                            </div>

                            <div
                                class="signature-title"
                            >

                                Premier Science Foundation Programme

                            </div>

                        </div>



                        <!-- QR -->

                        <div class="qr-box">

                            <?php if ($qr_source !== ""): ?>

                                <img
                                    src="<?= htmlspecialchars(
                                        $qr_source
                                    ) ?>"
                                    alt="Certificate QR Code"
                                >

                                <div class="qr-text">

                                    Scan to verify certificate

                                </div>

                            <?php else: ?>

                                <div class="qr-text">

                                    Certificate Verification

                                </div>

                            <?php endif; ?>

                        </div>



                        <!-- RIGHT SIGNATURE -->

                        <div class="signature">

                            <div
                                class="signature-space"
                            ></div>

                            <div
                                class="signature-line"
                            ></div>

                            <div
                                class="signature-name"
                            >

                                PSFP Management

                            </div>

                            <div
                                class="signature-title"
                            >

                                Authorized Signature

                            </div>

                        </div>


                    </div>


                </div>

            </div>

        </div>



        <!-- ACTION BUTTONS -->

        <div class="action-bar no-print">

            <a
                href="dashboard.php"
                class="btn btn-secondary"
            >

                <i class="fas fa-arrow-left"></i>

                Dashboard

            </a>


            <button
                onclick="window.print()"
                class="btn-green"
            >

                <i class="fas fa-print"></i>

                Print Certificate

            </button>

        </div>


    <?php endif; ?>


</div>


</body>

</html>