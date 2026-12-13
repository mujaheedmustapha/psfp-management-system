<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";

$error = "";
$certificate = null;

/*
|--------------------------------------------------------------------------
| CERTIFICATE ID
|--------------------------------------------------------------------------
*/

$certificate_id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($certificate_id <= 0) {

    $error = "Invalid certificate ID.";

} else {

    try {

        /*
        |--------------------------------------------------------------------------
        | GET CERTIFICATE
        |--------------------------------------------------------------------------
        */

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

        $stmt->execute([$certificate_id]);

        $certificate = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$certificate) {

            $error = "Certificate not found.";

        }

    } catch (PDOException $e) {

        $error = "Database Error: " . $e->getMessage();

    }

}


/*
|--------------------------------------------------------------------------
| QR CODE HELPER
|--------------------------------------------------------------------------
|
| Handles:
|
| 1. Full QR image URL
| 2. Normal verification URL
| 3. Local QR image
| 4. QR text/data
|
*/

function getQrSource($qr_code)
{
    $qr_code = trim((string)$qr_code);

    if ($qr_code === '') {
        return '';
    }


    /*
    |--------------------------------------------------------------------------
    | CASE 1: FULL URL
    |--------------------------------------------------------------------------
    */

    if (filter_var($qr_code, FILTER_VALIDATE_URL)) {

        /*
        |--------------------------------------------------------------------------
        | URL IS ALREADY AN IMAGE
        |--------------------------------------------------------------------------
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
        |--------------------------------------------------------------------------
        | URL IS VERIFICATION DATA
        |--------------------------------------------------------------------------
        |
        | Generate QR from the URL.
        |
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
    | PROJECT ROOT
    |--------------------------------------------------------------------------
    */

    $project_root = realpath(__DIR__ . "/../..");


    /*
    |--------------------------------------------------------------------------
    | POSSIBLE LOCAL QR FILE LOCATIONS
    |--------------------------------------------------------------------------
    */

    $possible_files = [

        /*
        | Example:
        | /psfp/qrcodes/example.png
        */
        $project_root . "/" . $qr_code,


        /*
        | Example:
        | /psfp/uploads/example.png
        */
        $project_root . "/uploads/" . $qr_code,


        /*
        | Example:
        | /psfp/uploads/qrcodes/example.png
        */
        $project_root . "/uploads/qrcodes/" . basename($qr_code),


        /*
        | Example:
        | /psfp/qrcodes/example.png
        */
        $project_root . "/qrcodes/" . basename($qr_code),


        /*
        | Example:
        | /psfp/assets/images/uploads/example.png
        */
        $project_root .
            "/assets/images/uploads/" .
            basename($qr_code),

    ];


    /*
    |--------------------------------------------------------------------------
    | FIND LOCAL FILE
    |--------------------------------------------------------------------------
    */

    foreach ($possible_files as $file) {

        if (!is_file($file)) {
            continue;
        }


        /*
        |--------------------------------------------------------------------------
        | GET REAL PATH
        |--------------------------------------------------------------------------
        */

        $real_file = realpath($file);

        if (
            !$project_root ||
            !$real_file ||
            strpos($real_file, $project_root) !== 0
        ) {
            continue;
        }


        /*
        |--------------------------------------------------------------------------
        | GET RELATIVE PATH
        |--------------------------------------------------------------------------
        */

        $relative = str_replace(
            '\\',
            '/',
            substr(
                $real_file,
                strlen($project_root)
            )
        );

        $relative = ltrim($relative, '/');


        /*
        |--------------------------------------------------------------------------
        | DETECT PROJECT BASE URL
        |--------------------------------------------------------------------------
        */

        $script_name = str_replace(
            '\\',
            '/',
            $_SERVER['SCRIPT_NAME'] ?? ''
        );


        $base_url = '';


        /*
        |--------------------------------------------------------------------------
        | PROJECT IS INSIDE /admin/
        |--------------------------------------------------------------------------
        */

        $admin_position = strpos(
            $script_name,
            '/admin/'
        );


        if ($admin_position !== false) {

            $base_url = substr(
                $script_name,
                0,
                $admin_position
            );

        }


        /*
        |--------------------------------------------------------------------------
        | FINAL LOCAL IMAGE URL
        |--------------------------------------------------------------------------
        */

        return
            $base_url .
            '/' .
            $relative;
    }


    /*
    |--------------------------------------------------------------------------
    | CASE 4: QR CODE VALUE IS TEXT
    |--------------------------------------------------------------------------
    |
    | Generate QR dynamically.
    |
    */

    return
        'https://api.qrserver.com/v1/create-qr-code/?size=180x180&margin=5&data='
        . rawurlencode($qr_code);
}


/*
|--------------------------------------------------------------------------
| PREPARE CERTIFICATE DATA
|--------------------------------------------------------------------------
*/

if ($certificate) {

    $fullname =
        $certificate['fullname'] ?? 'Student Name';


    $admission_no =
        $certificate['admission_no'] ?? 'N/A';


    $student_class =
        $certificate['class'] ?? 'N/A';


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


    /*
    |--------------------------------------------------------------------------
    | FORMAT DATE
    |--------------------------------------------------------------------------
    */

    $formatted_date = 'N/A';

    if ($issue_date !== '') {

        $timestamp = strtotime($issue_date);

        if ($timestamp !== false) {

            $formatted_date =
                date(
                    'd F Y',
                    $timestamp
                );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | QR SOURCE
    |--------------------------------------------------------------------------
    */

    $qr_source =
        getQrSource(
            $certificate['qr_code'] ?? ''
        );
}

?>

<style>

/* ==========================================================
   GENERAL
========================================================== */

body {

    background: #eef3f0;

}


.certificate-page {

    padding: 30px;

}


/* ==========================================================
   PAGE HEADER
========================================================== */

.page-header {

    background: #ffffff;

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


/* ==========================================================
   CERTIFICATE OUTER
========================================================== */

.certificate-wrapper {

    display: flex;

    justify-content: center;

    padding: 10px;

}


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


/* ==========================================================
   INNER FRAME
========================================================== */

.certificate::before {

    content: "";

    position: absolute;

    inset: 27px;

    border:
        2px solid
        #d4af37;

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

    font-family:
        Arial,
        sans-serif;

    font-size: 180px;

    font-weight: 900;

    letter-spacing: 18px;

    color:
        rgba(7,91,53,.035);

    pointer-events: none;

}


/* ==========================================================
   DECORATIVE CORNERS
========================================================== */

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
        4px solid
        #d4af37;

    border-left:
        4px solid
        #d4af37;

}


.corner-tr {

    top: 20px;

    right: 20px;

    border-top:
        4px solid
        #d4af37;

    border-right:
        4px solid
        #d4af37;

}


.corner-bl {

    bottom: 20px;

    left: 20px;

    border-bottom:
        4px solid
        #d4af37;

    border-left:
        4px solid
        #d4af37;

}


.corner-br {

    bottom: 20px;

    right: 20px;

    border-bottom:
        4px solid
        #d4af37;

    border-right:
        4px solid
        #d4af37;

}


/* ==========================================================
   CONTENT
========================================================== */

.certificate-content {

    position: relative;

    z-index: 5;

    text-align: center;

}


/* ==========================================================
   CERTIFICATE NUMBER
========================================================== */

.certificate-number {

    position: absolute;

    top: 7px;

    right: 10px;

    color: #075b35;

    font-family:
        Arial,
        sans-serif;

    font-size: 11px;

    font-weight: bold;

}


/* ==========================================================
   LOGO
========================================================== */

.logo {

    width: 125px;

    height: 125px;

    object-fit: contain;

    display: block;

    margin:
        0 auto 5px;

}


/* ==========================================================
   SCHOOL
========================================================== */

.school-name {

    color: #075b35;

    font-family:
        Arial,
        sans-serif;

    font-size: 30px;

    font-weight: 900;

    letter-spacing: 2px;

}


.school-motto {

    color: #b28a18;

    font-family:
        Arial,
        sans-serif;

    font-size: 14px;

    font-weight: 700;

    letter-spacing: 4px;

    margin-top: 4px;

}


/* ==========================================================
   TITLE
========================================================== */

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

    font-family:
        Arial,
        sans-serif;

    font-size: 13px;

    font-weight: bold;

    letter-spacing: 4px;

}


/* ==========================================================
   PRESENTED
========================================================== */

.presented {

    margin-top: 28px;

    color: #555;

    font-family:
        Arial,
        sans-serif;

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


/* ==========================================================
   DESCRIPTION
========================================================== */

.award-text {

    max-width: 800px;

    margin: auto;

    color: #444;

    font-family:
        Arial,
        sans-serif;

    font-size: 16px;

    line-height: 1.8;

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

    gap: 55px;

    margin-top: 25px;

}


.detail {

    min-width: 140px;

    text-align: center;

}


.detail-label {

    color: #888;

    font-family:
        Arial,
        sans-serif;

    font-size: 10px;

    text-transform: uppercase;

    letter-spacing: 1.5px;

}


.detail-value {

    margin-top: 4px;

    color: #075b35;

    font-family:
        Arial,
        sans-serif;

    font-size: 15px;

    font-weight: bold;

}


/* ==========================================================
   FOOTER
========================================================== */

.certificate-footer {

    display: flex;

    justify-content: space-between;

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
        1px solid
        #333;

    margin-bottom: 7px;

}


.signature-name {

    color: #075b35;

    font-family:
        Arial,
        sans-serif;

    font-size: 13px;

    font-weight: bold;

}


.signature-title {

    color: #777;

    font-family:
        Arial,
        sans-serif;

    font-size: 10px;

    margin-top: 2px;

}


/* ==========================================================
   QR CODE
========================================================== */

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
        2px solid
        #d4af37;

    padding: 4px;

    background: white;

}


.qr-text {

    color: #777;

    font-family:
        Arial,
        sans-serif;

    font-size: 9px;

    margin-top: 5px;

}


/* ==========================================================
   QR ERROR
========================================================== */

.qr-error {

    width: 85px;

    height: 85px;

    margin: auto;

    border:
        2px dashed
        #d4af37;

    display: flex;

    align-items: center;

    justify-content: center;

    text-align: center;

    padding: 5px;

    font-size: 9px;

    color: #777;

}


/* ==========================================================
   BUTTONS
========================================================== */

.action-bar {

    text-align: center;

    margin: 25px 0;

}


.btn-print {

    display: inline-block;

    background: #075b35;

    color: white;

    padding:
        12px 28px;

    border-radius: 7px;

    text-decoration: none;

    font-family:
        Arial,
        sans-serif;

    font-weight: bold;

    margin: 5px;

}


.btn-print:hover {

    background: #043f25;

    color: white;

}


.btn-back {

    display: inline-block;

    background: #6c757d;

    color: white;

    padding:
        12px 28px;

    border-radius: 7px;

    text-decoration: none;

    font-family:
        Arial,
        sans-serif;

    font-weight: bold;

    margin: 5px;

}


.btn-back:hover {

    color: white;

    background: #565e64;

}


/* ==========================================================
   ERROR
========================================================== */

.error-box {

    background: white;

    border-left:
        5px solid
        #dc3545;

    padding: 20px;

    border-radius: 8px;

    color: #842029;

}


/* ==========================================================
   RESPONSIVE
========================================================== */

@media (max-width: 768px) {

    .certificate-page {

        padding: 10px;

    }


    .certificate {

        padding:
            40px 25px;

        min-height: auto;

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


/* ==========================================================
   PRINT
========================================================== */

@media print {

    @page {

        size: A4 landscape;

        margin: 0;

    }


    html,
    body {

        width: 297mm;

        height: 210mm;

        background: white !important;

    }


    .no-print {

        display: none !important;

    }


    .certificate-page {

        padding: 0 !important;

        margin: 0 !important;

    }


    .certificate-wrapper {

        padding: 0 !important;

        margin: 0 !important;

    }


    .certificate {

        width: 297mm;

        height: 210mm;

        min-height: 0;

        margin: 0;

        box-shadow: none;

        box-sizing: border-box;

        -webkit-print-color-adjust: exact;

        print-color-adjust: exact;

    }

}

</style>


<div class="certificate-page">


    <!-- ======================================================
         PAGE HEADER
    ======================================================= -->

    <div class="page-header no-print">

        <div
            class="d-flex
                   justify-content-between
                   align-items-center"
        >

            <div>

                <h2>

                    <i class="fas fa-certificate"></i>

                    Certificate Preview

                </h2>

                <p>

                    Preview and print student certificate

                </p>

            </div>

        </div>

    </div>


    <?php if ($error !== ""): ?>


        <!-- ==================================================
             ERROR
        =================================================== -->

        <div class="error-box no-print">

            <strong>Error:</strong>

            <?= htmlspecialchars(
                $error,
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </div>


    <?php else: ?>


        <!-- ==================================================
             CERTIFICATE
        =================================================== -->

        <div class="certificate-wrapper">

            <div class="certificate">


                <!-- DECORATIVE CORNERS -->

                <div class="corner corner-tl"></div>

                <div class="corner corner-tr"></div>

                <div class="corner corner-bl"></div>

                <div class="corner corner-br"></div>


                <div class="certificate-content">


                    <!-- CERTIFICATE NUMBER -->

                    <div class="certificate-number">

                        Certificate No:

                        <?= htmlspecialchars(
                            $certificate_no,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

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


                    <!-- STUDENT NAME -->

                    <div class="student-name">

                        <?= htmlspecialchars(
                            $fullname,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </div>


                    <div class="student-line"></div>


                    <!-- DESCRIPTION -->

                    <div class="award-text">

                        This is to certify that

                        <span class="highlight">

                            <?= htmlspecialchars(
                                $fullname,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </span>

                        has successfully completed the

                        <span class="highlight">

                            Premier Science Foundation Programme (PSFP)

                        </span>

                        and has demonstrated satisfactory
                        participation and commitment to the programme.


                        <?php if ($science_career !== ""): ?>

                            The student has shown interest in

                            <span class="highlight">

                                <?= htmlspecialchars(
                                    $science_career,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </span>

                            as a future science career.

                        <?php endif; ?>

                    </div>


                    <!-- DETAILS -->

                    <div class="certificate-details">


                        <!-- ADMISSION -->

                        <div class="detail">

                            <div class="detail-label">

                                Admission No.

                            </div>

                            <div class="detail-value">

                                <?= htmlspecialchars(
                                    $admission_no,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                        </div>


                        <!-- CLASS -->

                        <div class="detail">

                            <div class="detail-label">

                                Class

                            </div>

                            <div class="detail-value">

                                <?= htmlspecialchars(
                                    $student_class,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                        </div>


                        <!-- GRADE -->

                        <div class="detail">

                            <div class="detail-label">

                                Grade

                            </div>

                            <div class="detail-value">

                                <?= htmlspecialchars(
                                    $grade,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                        </div>


                        <!-- DATE -->

                        <div class="detail">

                            <div class="detail-label">

                                Date Issued

                            </div>

                            <div class="detail-value">

                                <?= htmlspecialchars(
                                    $formatted_date,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                        </div>


                    </div>


                    <!-- FOOTER -->

                    <div class="certificate-footer">


                        <!-- LEFT SIGNATURE -->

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


                        <!-- QR CODE -->

                        <div class="qr-box">

                            <?php if ($qr_source !== ""): ?>

                                <img
                                    src="<?= htmlspecialchars(
                                        $qr_source,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    alt="Certificate QR Code"
                                    loading="eager"
                                    onerror="
                                        this.style.display='none';
                                        this.nextElementSibling
                                            .style.display='block';
                                    "
                                >

                                <div
                                    class="qr-error"
                                    style="display:none;"
                                >

                                    QR verification unavailable

                                </div>

                                <div class="qr-text">

                                    Scan to verify certificate

                                </div>

                            <?php else: ?>

                                <div class="qr-error">

                                    QR Code unavailable

                                </div>

                                <div class="qr-text">

                                    Certificate Verification

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- RIGHT SIGNATURE -->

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

        </div>


        <!-- ==================================================
             ACTION BUTTONS
        =================================================== -->

        <div class="action-bar no-print">

            <a
                href="index.php"
                class="btn-back"
            >

                <i class="fas fa-arrow-left"></i>

                Back

            </a>


            <a
                href="print.php?id=<?= (int)$certificate['id'] ?>"
                target="_blank"
                class="btn-print"
            >

                <i class="fas fa-print"></i>

                Print Certificate

            </a>

        </div>


    <?php endif; ?>


</div>


<?php

require_once "../../includes/admin_footer.php";

?>