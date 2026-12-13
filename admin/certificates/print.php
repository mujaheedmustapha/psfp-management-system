<?php

require_once "../../config/database.php";


/*
|--------------------------------------------------------------------------
| GET CERTIFICATE
|--------------------------------------------------------------------------
*/

$certificate_id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;


if ($certificate_id <= 0) {
    die("Invalid certificate ID.");
}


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

        LEFT JOIN students s
            ON c.student_id = s.id

        WHERE c.id = ?

        LIMIT 1
    ");


    $stmt->execute([
        $certificate_id
    ]);


    $certificate =
        $stmt->fetch(PDO::FETCH_ASSOC);


    if (!$certificate) {
        die("Certificate not found.");
    }


} catch (PDOException $e) {

    die(
        "Database Error: " .
        htmlspecialchars($e->getMessage())
    );

}


/*
|--------------------------------------------------------------------------
| HELPER: QR SOURCE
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
    | FULL URL
    |--------------------------------------------------------------------------
    */

    if (
        filter_var(
            $qr_code,
            FILTER_VALIDATE_URL
        )
    ) {

        /*
        | If the URL is already an image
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
        | Otherwise create QR from URL
        */

        return
            'https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=5&data='
            . rawurlencode($qr_code);
    }


    /*
    |--------------------------------------------------------------------------
    | LOCAL PATH
    |--------------------------------------------------------------------------
    */

    $qr_code =
        str_replace(
            '\\',
            '/',
            $qr_code
        );


    $qr_code =
        ltrim(
            $qr_code,
            '/'
        );


    /*
    |--------------------------------------------------------------------------
    | CHECK POSSIBLE LOCATIONS
    |--------------------------------------------------------------------------
    */

    $possible_files = [

        __DIR__ . "/../../" . $qr_code,

        __DIR__ . "/../../uploads/" . $qr_code,

        __DIR__ . "/../../uploads/qrcodes/"
        . basename($qr_code),

        __DIR__ . "/../../qrcodes/"
        . basename($qr_code),

    ];


    foreach ($possible_files as $file) {

        if (is_file($file)) {

            $project_root =
                realpath(
                    __DIR__ . "/../.."
                );


            $real_file =
                realpath($file);


            if (
                $project_root &&
                $real_file &&
                strpos(
                    $real_file,
                    $project_root
                ) === 0
            ) {

                $relative =
                    str_replace(
                        '\\',
                        '/',
                        substr(
                            $real_file,
                            strlen($project_root)
                        )
                    );


                return
                    '/psfp' .
                    $relative;
            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | TREAT AS QR DATA
    |--------------------------------------------------------------------------
    */

    return
        'https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=5&data='
        . rawurlencode($qr_code);
}


/*
|--------------------------------------------------------------------------
| DATA
|--------------------------------------------------------------------------
*/

$fullname =
    $certificate['fullname']
    ?? 'Student Name';


$admission_no =
    $certificate['admission_no']
    ?? 'N/A';


$student_class =
    $certificate['class']
    ?? 'N/A';


$grade =
    $certificate['grade']
    ?? 'N/A';


$certificate_no =
    $certificate['certificate_no']
    ?? 'N/A';


$science_career =
    trim(
        $certificate['science_career']
        ?? ''
    );


$issue_date =
    $certificate['issue_date']
    ?? '';


$formatted_date =
    $issue_date !== ''
        ? date(
            'd F Y',
            strtotime($issue_date)
        )
        : 'N/A';


$qr_source =
    getQrSource(
        $certificate['qr_code']
        ?? ''
    );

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

PSFP Certificate -

<?= htmlspecialchars($fullname) ?>

</title>


<style>

/* ==========================================================
   PAGE
========================================================== */

@page {

    size: A4 landscape;

    margin: 0;
}


* {

    box-sizing: border-box;

}


html,
body {

    margin: 0;

    padding: 0;

    width: 100%;

    height: 100%;

}


body {

    background: #ffffff;

    font-family:
        Georgia,
        "Times New Roman",
        serif;

    color: #333;

}


/* ==========================================================
   PRINT BUTTON
========================================================== */

.print-button {

    position: fixed;

    top: 20px;

    right: 20px;

    z-index: 9999;

    background: #075b35;

    color: white;

    border: none;

    padding: 12px 25px;

    border-radius: 7px;

    font-family: Arial, sans-serif;

    font-size: 14px;

    font-weight: bold;

    cursor: pointer;

    box-shadow:
        0 4px 15px rgba(0,0,0,.2);
}


.print-button:hover {

    background: #043f25;

}


/* ==========================================================
   CERTIFICATE
========================================================== */

.certificate {

    position: relative;

    width: 297mm;

    height: 210mm;

    margin: 0 auto;

    padding: 21mm 20mm;

    background:

        radial-gradient(
            circle at center,
            rgba(212,175,55,.035),
            transparent 55%
        ),

        #ffffff;

    border: 10px solid #075b35;

    outline:
        3px solid #d4af37;

    outline-offset: -18px;

    overflow: hidden;

}


/* ==========================================================
   INNER FRAME
========================================================== */

.certificate::before {

    content: "";

    position: absolute;

    inset: 8mm;

    border: 2px solid #d4af37;

    pointer-events: none;

}


/* ==========================================================
   WATERMARK
========================================================== */

.certificate::after {

    content: "PSFP";

    position: absolute;

    left: 50%;

    top: 52%;

    transform:
        translate(-50%, -50%);

    font-family: Arial, sans-serif;

    font-size: 180px;

    font-weight: 900;

    letter-spacing: 18px;

    color:
        rgba(7,91,53,.035);

    pointer-events: none;

}


/* ==========================================================
   CORNER FRAME
========================================================== */

.corner {

    position: absolute;

    width: 70px;

    height: 70px;

    z-index: 5;
}


.corner-tl {

    top: 18px;

    left: 18px;

    border-top:
        4px solid #d4af37;

    border-left:
        4px solid #d4af37;
}


.corner-tr {

    top: 18px;

    right: 18px;

    border-top:
        4px solid #d4af37;

    border-right:
        4px solid #d4af37;
}


.corner-bl {

    bottom: 18px;

    left: 18px;

    border-bottom:
        4px solid #d4af37;

    border-left:
        4px solid #d4af37;
}


.corner-br {

    bottom: 18px;

    right: 18px;

    border-bottom:
        4px solid #d4af37;

    border-right:
        4px solid #d4af37;
}


/* ==========================================================
   CONTENT
========================================================== */

.content {

    position: relative;

    z-index: 10;

    width: 100%;

    height: 100%;

    text-align: center;

}


/* ==========================================================
   CERTIFICATE NUMBER
========================================================== */

.certificate-number {

    position: absolute;

    right: 0;

    top: 0;

    color: #075b35;

    font-family: Arial, sans-serif;

    font-size: 10px;

    font-weight: bold;

}


/* ==========================================================
   LOGO
========================================================== */

.logo {

    width: 105px;

    height: 105px;

    object-fit: contain;

    display: block;

    margin: 0 auto 5px;

}


/* ==========================================================
   SCHOOL
========================================================== */

.school-name {

    color: #075b35;

    font-family: Arial, sans-serif;

    font-size: 26px;

    font-weight: 900;

    letter-spacing: 2px;

}


.school-motto {

    color: #b28a18;

    font-family: Arial, sans-serif;

    font-size: 13px;

    font-weight: bold;

    letter-spacing: 4px;

    margin-top: 3px;

}


/* ==========================================================
   TITLE
========================================================== */

.certificate-title {

    color: #222;

    font-size: 37px;

    font-weight: bold;

    letter-spacing: 6px;

    margin-top: 12px;

}


.certificate-subtitle {

    color: #9b7918;

    font-family: Arial, sans-serif;

    font-size: 12px;

    font-weight: bold;

    letter-spacing: 4px;

}


/* ==========================================================
   STUDENT
========================================================== */

.presented {

    margin-top: 21px;

    color: #555;

    font-family: Arial, sans-serif;

    font-size: 14px;

}


.student-name {

    color: #075b35;

    font-size: 35px;

    font-weight: bold;

    margin-top: 5px;

}


.student-line {

    width: 520px;

    height: 2px;

    background: #d4af37;

    margin: 5px auto 13px;

}


/* ==========================================================
   BODY
========================================================== */

.award-text {

    width: 760px;

    max-width: 75%;

    margin: auto;

    color: #444;

    font-family: Arial, sans-serif;

    font-size: 14px;

    line-height: 1.7;

}


.highlight {

    color: #075b35;

    font-weight: bold;

}


/* ==========================================================
   DETAILS
========================================================== */

.certificate-details {

    display: flex;

    justify-content: center;

    gap: 48px;

    margin-top: 18px;

}


.detail {

    min-width: 130px;

}


.detail-label {

    color: #888;

    font-family: Arial, sans-serif;

    font-size: 9px;

    text-transform: uppercase;

    letter-spacing: 1px;

}


.detail-value {

    color: #075b35;

    font-family: Arial, sans-serif;

    font-size: 13px;

    font-weight: bold;

    margin-top: 2px;

}


/* ==========================================================
   FOOTER
========================================================== */

.certificate-footer {

    position: absolute;

    left: 10px;

    right: 10px;

    bottom: 0;

    display: flex;

    justify-content: space-between;

    align-items: flex-end;

}


/* ==========================================================
   SIGNATURE
========================================================== */

.signature {

    width: 190px;

    text-align: center;

}


.signature-space {

    height: 28px;

}


.signature-line {

    border-top:
        1px solid #333;

    margin-bottom: 5px;

}


.signature-name {

    color: #075b35;

    font-family: Arial, sans-serif;

    font-size: 11px;

    font-weight: bold;

}


.signature-title {

    color: #777;

    font-family: Arial, sans-serif;

    font-size: 9px;

    margin-top: 2px;

}


/* ==========================================================
   QR
========================================================== */

.qr-box {

    width: 100px;

    text-align: center;

}


.qr-box img {

    width: 67px;

    height: 67px;

    display: block;

    object-fit: contain;

    margin: auto;

    padding: 3px;

    border:
        2px solid #d4af37;

    background: white;

}


.qr-text {

    color: #777;

    font-family: Arial, sans-serif;

    font-size: 7px;

    margin-top: 3px;

}


/* ==========================================================
   SCREEN
========================================================== */

@media screen {

    body {

        background: #eeeeee;

        padding: 20px;

    }


    .certificate {

        box-shadow:
            0 20px 50px
            rgba(0,0,0,.2);

    }

}


/* ==========================================================
   PRINT
========================================================== */

@media print {

    html,
    body {

        width: 297mm;

        height: 210mm;

        margin: 0;

        padding: 0;

        background: white;

    }


    .print-button {

        display: none !important;

    }


    .certificate {

        width: 297mm;

        height: 210mm;

        margin: 0;

        box-shadow: none;

        -webkit-print-color-adjust: exact;

        print-color-adjust: exact;

        page-break-after: avoid;

    }

}

</style>

</head>


<body>


<button
    class="print-button"
    onclick="window.print()"
>

    🖨 Print Certificate

</button>


<div class="certificate">


    <!-- CORNERS -->

    <div class="corner corner-tl"></div>

    <div class="corner corner-tr"></div>

    <div class="corner corner-bl"></div>

    <div class="corner corner-br"></div>


    <div class="content">


        <!-- CERTIFICATE NUMBER -->

        <div class="certificate-number">

            Certificate No:
            <?= htmlspecialchars($certificate_no) ?>

        </div>


        <!-- LOGO -->

        <img
            src="../../assets/images/logo.png"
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

            <?= htmlspecialchars($fullname) ?>

        </div>


        <div class="student-line"></div>


        <!-- DESCRIPTION -->

        <div class="award-text">

            This is to certify that

            <span class="highlight">

                <?= htmlspecialchars($fullname) ?>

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

                    <?= htmlspecialchars($science_career) ?>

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

                    <?= htmlspecialchars($admission_no) ?>

                </div>

            </div>


            <div class="detail">

                <div class="detail-label">
                    Class
                </div>

                <div class="detail-value">

                    <?= htmlspecialchars($student_class) ?>

                </div>

            </div>


            <div class="detail">

                <div class="detail-label">
                    Grade
                </div>

                <div class="detail-value">

                    <?= htmlspecialchars($grade) ?>

                </div>

            </div>


            <div class="detail">

                <div class="detail-label">
                    Date Issued
                </div>

                <div class="detail-value">

                    <?= htmlspecialchars($formatted_date) ?>

                </div>

            </div>


        </div>


        <!-- FOOTER -->

        <div class="certificate-footer">


            <!-- LEFT -->

            <div class="signature">

                <div class="signature-space"></div>

                <div class="signature-line"></div>

                <div class="signature-name">

                    Programme Director

                </div>

                <div class="signature-title">

                    Premier Science Foundation Programme

                </div>

            </div>


            <!-- QR -->

            <div class="qr-box">

                <?php if ($qr_source !== ""): ?>

                    <img
                        src="<?= htmlspecialchars($qr_source) ?>"
                        alt="Certificate QR Code"
                    >

                    <div class="qr-text">

                        Scan to verify certificate

                    </div>

                <?php endif; ?>

            </div>


            <!-- RIGHT -->

            <div class="signature">

                <div class="signature-space"></div>

                <div class="signature-line"></div>

                <div class="signature-name">

                    PSFP Management

                </div>

                <div class="signature-title">

                    Authorized Signature

                </div>

            </div>


        </div>


    </div>

</div>


</body>

</html>