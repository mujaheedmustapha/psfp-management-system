<?php

require_once "../../config/database.php";

session_start();

/*
|--------------------------------------------------------------------------
| GET STUDENT ID
|--------------------------------------------------------------------------
*/

$student_id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($student_id <= 0) {
    die("Invalid student ID.");
}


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
            gender,
            dob,
            age,
            phone,
            email,
            address,
            school,
            class,
            science_career,
            parent_name,
            parent_phone,
            parent_address,
            passport,
            status,
            created_at

        FROM students

        WHERE id = ?

        AND admission_no IS NOT NULL

        AND admission_no != ''

        LIMIT 1
    ");

    $stmt->execute([
        $student_id
    ]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);


    if (!$student) {
        die("Admitted student not found.");
    }


} catch (PDOException $e) {

    die(
        "Database error: " .
        htmlspecialchars($e->getMessage())
    );

}


/*
|--------------------------------------------------------------------------
| FORMAT DATE
|--------------------------------------------------------------------------
*/

function formatDate($date)
{
    if (
        empty($date) ||
        $date === '0000-00-00'
    ) {
        return 'N/A';
    }

    $timestamp = strtotime($date);

    if (!$timestamp) {
        return 'N/A';
    }

    return date(
        'd F Y',
        $timestamp
    );
}


/*
|--------------------------------------------------------------------------
| PASSPORT
|--------------------------------------------------------------------------
*/

$passport = trim(
    $student['passport'] ?? ''
);

$passport_path = "";

$passport_file = "";

if ($passport !== '') {

    $passport_path =
        "../../uploads/students/" .
        $passport;

    $passport_file =
        __DIR__ .
        "/../../uploads/students/" .
        $passport;
}


/*
|--------------------------------------------------------------------------
| ADMISSION DATE
|--------------------------------------------------------------------------
*/

$admission_date =
    formatDate(
        $student['created_at'] ?? null
    );


/*
|--------------------------------------------------------------------------
| CURRENT YEAR
|--------------------------------------------------------------------------
*/

$current_year = date('Y');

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
    Admission Letter -
    <?= htmlspecialchars($student['fullname']) ?>
</title>


<style>

/*
|--------------------------------------------------------------------------
| RESET
|--------------------------------------------------------------------------
*/

* {
    box-sizing: border-box;
}


/*
|--------------------------------------------------------------------------
| PAGE
|--------------------------------------------------------------------------
*/

body {

    margin: 0;

    padding: 25px;

    background: #e9ecef;

    font-family:
        Georgia,
        "Times New Roman",
        serif;

    color: #1f2937;

}


/*
|--------------------------------------------------------------------------
| PRINT BUTTON
|--------------------------------------------------------------------------
*/

.print-bar {

    max-width: 210mm;

    margin: 0 auto 15px;

    display: flex;

    justify-content: flex-end;

    gap: 10px;

}


.print-btn {

    background: #064e3b;

    color: white;

    border: none;

    padding: 11px 18px;

    border-radius: 7px;

    font-family: Arial, sans-serif;

    font-weight: 600;

    cursor: pointer;

}


.back-btn {

    background: white;

    color: #064e3b;

    border: 1px solid #064e3b;

    padding: 11px 18px;

    border-radius: 7px;

    text-decoration: none;

    font-family: Arial, sans-serif;

    font-weight: 600;

}


/*
|--------------------------------------------------------------------------
| A4 PAGE
|--------------------------------------------------------------------------
*/

.page {

    width: 210mm;

    min-height: 297mm;

    margin: auto;

    background: white;

    position: relative;

    padding: 14mm;

    box-shadow:
        0 5px 30px
        rgba(0,0,0,.15);

}


/*
|--------------------------------------------------------------------------
| PROFESSIONAL FRAME
|--------------------------------------------------------------------------
*/

.page::before {

    content: "";

    position: absolute;

    inset: 7mm;

    border:
        2px solid #064e3b;

    pointer-events: none;

}


.page::after {

    content: "";

    position: absolute;

    inset: 9mm;

    border:
        1px solid #d4af37;

    pointer-events: none;

}


/*
|--------------------------------------------------------------------------
| CONTENT
|--------------------------------------------------------------------------
*/

.content {

    position: relative;

    z-index: 2;

}


/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

.header {

    text-align: center;

    padding-top: 4mm;

}


.logo {

    width: 82px;

    height: 82px;

    object-fit: contain;

    margin-bottom: 5px;

}


.school-name {

    margin: 0;

    color: #064e3b;

    font-family: Arial, sans-serif;

    font-size: 22px;

    font-weight: 800;

    letter-spacing: .5px;

    text-transform: uppercase;

}


.motto {

    margin-top: 5px;

    color: #b08a18;

    font-size: 13px;

    font-style: italic;

}


.address {

    margin-top: 6px;

    color: #555;

    font-family: Arial, sans-serif;

    font-size: 10.5px;

}


/*
|--------------------------------------------------------------------------
| GOLD LINE
|--------------------------------------------------------------------------
*/

.gold-line {

    width: 85%;

    height: 2px;

    background: #d4af37;

    margin: 12px auto 8px;

}


.green-line {

    width: 65%;

    height: 1px;

    background: #064e3b;

    margin: auto;

}


/*
|--------------------------------------------------------------------------
| LETTER HEADING
|--------------------------------------------------------------------------
*/

.letter-title {

    text-align: center;

    margin-top: 20px;

}


.letter-title h1 {

    margin: 0;

    color: #064e3b;

    font-family: Arial, sans-serif;

    font-size: 22px;

    font-weight: 800;

    letter-spacing: 1px;

    text-transform: uppercase;

}


.letter-title p {

    margin-top: 5px;

    color: #b08a18;

    font-family: Arial, sans-serif;

    font-size: 11px;

    font-weight: 600;

    letter-spacing: 1px;

}


/*
|--------------------------------------------------------------------------
| DATE + ADMISSION NUMBER
|--------------------------------------------------------------------------
*/

.meta {

    display: flex;

    justify-content: space-between;

    margin-top: 18px;

    font-family: Arial, sans-serif;

    font-size: 11px;

}


.meta strong {

    color: #064e3b;

}


/*
|--------------------------------------------------------------------------
| GREETING
|--------------------------------------------------------------------------
*/

.greeting {

    margin-top: 25px;

    font-size: 14px;

}


/*
|--------------------------------------------------------------------------
| BODY
|--------------------------------------------------------------------------
*/

.body-text {

    margin-top: 12px;

    font-size: 14px;

    line-height: 1.8;

    text-align: justify;

}


.body-text strong {

    color: #064e3b;

}


/*
|--------------------------------------------------------------------------
| STUDENT SUMMARY
|--------------------------------------------------------------------------
*/

.student-summary {

    margin-top: 20px;

    border:
        1px solid #d4af37;

    border-radius: 5px;

    padding: 13px;

    background:
        #fbfdfc;

}


.summary-title {

    color: #064e3b;

    font-family: Arial, sans-serif;

    font-size: 12px;

    font-weight: 800;

    text-transform: uppercase;

    border-bottom:
        1px solid #d4af37;

    padding-bottom: 7px;

    margin-bottom: 10px;

}


.student-row {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 8px 20px;

}


.student-item {

    font-family: Arial, sans-serif;

    font-size: 11px;

    padding: 5px 0;

}


.student-item span {

    color: #6b7280;

    display: inline-block;

    min-width: 105px;

}


.student-item strong {

    color: #111827;

}


/*
|--------------------------------------------------------------------------
| PASSPORT
|--------------------------------------------------------------------------
*/

.passport-area {

    position: absolute;

    top: 48mm;

    right: 18mm;

}


.passport {

    width: 32mm;

    height: 40mm;

    border:
        2px solid #d4af37;

    padding: 2px;

    object-fit: cover;

}


.no-passport {

    width: 32mm;

    height: 40mm;

    border:
        2px solid #d4af37;

    display: flex;

    align-items: center;

    justify-content: center;

    text-align: center;

    font-family: Arial, sans-serif;

    font-size: 9px;

    color: #777;

}


/*
|--------------------------------------------------------------------------
| IMPORTANT NOTICE
|--------------------------------------------------------------------------
*/

.notice {

    margin-top: 20px;

    padding: 12px 15px;

    background: #ecfdf5;

    border-left:
        4px solid #064e3b;

    font-size: 12px;

    line-height: 1.7;

}


.notice strong {

    color: #064e3b;

}


/*
|--------------------------------------------------------------------------
| CLOSING
|--------------------------------------------------------------------------
*/

.closing {

    margin-top: 20px;

    font-size: 14px;

    line-height: 1.7;

}


/*
|--------------------------------------------------------------------------
| SIGNATURES
|--------------------------------------------------------------------------
*/

.signature-section {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 35px;

    margin-top: 38px;

}


.signature {

    text-align: center;

}


.signature-space {

    height: 30px;

}


.signature-line {

    border-top:
        1px solid #333;

    margin-bottom: 5px;

}


.signature-name {

    font-family: Arial, sans-serif;

    font-weight: 700;

    font-size: 11px;

    color: #064e3b;

}


.signature-title {

    font-family: Arial, sans-serif;

    font-size: 9px;

    color: #666;

    margin-top: 3px;

}


/*
|--------------------------------------------------------------------------
| FOOTER
|--------------------------------------------------------------------------
*/

.footer {

    position: absolute;

    bottom: 15mm;

    left: 18mm;

    right: 18mm;

    text-align: center;

    border-top:
        1px solid #d4af37;

    padding-top: 7px;

    font-family: Arial, sans-serif;

    font-size: 9px;

    color: #777;

}


.footer strong {

    color: #064e3b;

}


/*
|--------------------------------------------------------------------------
| PRINT
|--------------------------------------------------------------------------
*/

@page {

    size: A4;

    margin: 0;

}


@media print {

    body {

        padding: 0;

        background: white;

    }


    .print-bar {

        display: none;

    }


    .page {

        width: 210mm;

        min-height: 297mm;

        margin: 0;

        box-shadow: none;

        page-break-after: always;

    }

}


</style>

</head>


<body>


<!-- ==============================================================
     PRINT BAR
     ============================================================== -->

<div class="print-bar">

    <a
        href="view.php?id=<?= (int)$student['id'] ?>"
        class="back-btn"
    >
        ← Back
    </a>


    <button
        onclick="window.print()"
        class="print-btn"
    >
        🖨 Print Admission Letter
    </button>

</div>



<!-- ==============================================================
     A4 DOCUMENT
     ============================================================== -->

<div class="page">


<div class="content">


<!-- ==========================================================
     HEADER
     ========================================================== -->

<div class="header">


    <img
        src="../../assets/images/logo.png"
        class="logo"
        alt="PSFP Logo"
    >


    <h2 class="school-name">

        Premier Science Foundation Programme

    </h2>


    <div class="motto">

        Building Future Scientists

    </div>


    <div class="address">

        Premier Science Foundation Programme

        &nbsp; • &nbsp;

        Nigeria

    </div>


    <div class="gold-line"></div>

    <div class="green-line"></div>


</div>



<!-- ==========================================================
     TITLE
     ========================================================== -->

<div class="letter-title">

    <h1>

        Admission Letter

    </h1>


    <p>

        OFFICIAL ADMISSION NOTIFICATION

    </p>

</div>



<!-- ==========================================================
     META
     ========================================================== -->

<div class="meta">

    <div>

        <strong>
            Date:
        </strong>

        <?= htmlspecialchars(
            $admission_date
        ) ?>

    </div>


    <div>

        <strong>
            Admission No:
        </strong>

        <?= htmlspecialchars(
            $student['admission_no']
        ) ?>

    </div>

</div>



<!-- ==========================================================
     PASSPORT
     ========================================================== -->

<div class="passport-area">

<?php if (
    $passport !== '' &&
    file_exists($passport_file)
): ?>

    <img
        src="<?= htmlspecialchars($passport_path) ?>"
        class="passport"
        alt="Student Passport"
    >

<?php else: ?>

    <div class="no-passport">

        PASSPORT<br>
        PHOTO

    </div>

<?php endif; ?>

</div>



<!-- ==========================================================
     GREETING
     ========================================================== -->

<div class="greeting">

    Dear

    <strong>

        <?= htmlspecialchars(
            $student['parent_name'] ??
            'Parent / Guardian'
        ) ?>

    </strong>,

</div>



<!-- ==========================================================
     BODY
     ========================================================== -->

<div class="body-text">

    We are pleased to inform you that

    <strong>
        <?= htmlspecialchars(
            $student['fullname']
        ) ?>
    </strong>

    has been officially admitted into the

    <strong>
        Premier Science Foundation Programme (PSFP)
    </strong>

    for the

    <strong>
        <?= $current_year ?>
    </strong>

    programme session.


    <br><br>


    This admission is granted following the successful
    consideration and approval of the student's application.
    We are delighted to welcome the student into our programme
    and look forward to supporting their academic development,
    scientific knowledge and future career aspirations.

</div>



<!-- ==========================================================
     STUDENT SUMMARY
     ========================================================== -->

<div class="student-summary">


    <div class="summary-title">

        Student Admission Information

    </div>


    <div class="student-row">


        <div class="student-item">

            <span>
                Full Name:
            </span>

            <strong>

                <?= htmlspecialchars(
                    $student['fullname']
                ) ?>

            </strong>

        </div>


        <div class="student-item">

            <span>
                Admission No:
            </span>

            <strong>

                <?= htmlspecialchars(
                    $student['admission_no']
                ) ?>

            </strong>

        </div>


        <div class="student-item">

            <span>
                Gender:
            </span>

            <strong>

                <?= htmlspecialchars(
                    $student['gender'] ?? 'N/A'
                ) ?>

            </strong>

        </div>


        <div class="student-item">

            <span>
                Age:
            </span>

            <strong>

                <?= htmlspecialchars(
                    $student['age'] ?? 'N/A'
                ) ?>

            </strong>

        </div>


        <div class="student-item">

            <span>
                School:
            </span>

            <strong>

                <?= htmlspecialchars(
                    $student['school'] ?? 'N/A'
                ) ?>

            </strong>

        </div>


        <div class="student-item">

            <span>
                Class:
            </span>

            <strong>

                <?= htmlspecialchars(
                    $student['class'] ?? 'N/A'
                ) ?>

            </strong>

        </div>


        <div class="student-item">

            <span>
                Science Career:
            </span>

            <strong>

                <?= htmlspecialchars(
                    $student['science_career'] ?? 'N/A'
                ) ?>

            </strong>

        </div>


        <div class="student-item">

            <span>
                Status:
            </span>

            <strong>

                Active

            </strong>

        </div>


    </div>

</div>



<!-- ==========================================================
     NOTICE
     ========================================================== -->

<div class="notice">

    <strong>
        Important:
    </strong>

    The student is expected to comply with all PSFP
    rules, regulations, academic requirements and programme
    guidelines throughout the session. Parents or guardians
    are encouraged to provide the necessary support for the
    student's successful participation in the programme.

</div>



<!-- ==========================================================
     CLOSING
     ========================================================== -->

<div class="closing">

    We sincerely congratulate you on this achievement and
    welcome you to the Premier Science Foundation Programme.


    <br><br>


    We look forward to a successful and rewarding learning
    experience together.


    <br><br>


    Yours faithfully,

</div>



<!-- ==========================================================
     SIGNATURES
     ========================================================== -->

<div class="signature-section">


    <div class="signature">


        <div class="signature-space"></div>


        <div class="signature-line"></div>


        <div class="signature-name">

            Programme Coordinator

        </div>


        <div class="signature-title">

            Premier Science Foundation Programme

        </div>


    </div>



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


</div>


</div>


<!-- ==========================================================
     FOOTER
     ========================================================== -->

<div class="footer">

    <strong>
        PREMIER SCIENCE FOUNDATION PROGRAMME
    </strong>

    &nbsp; | &nbsp;

    Building Future Scientists

    &nbsp; | &nbsp;

    Official Admission Document

</div>


</div>


</body>

</html>