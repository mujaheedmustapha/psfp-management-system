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
            science_career,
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

    die("Database error.");

}


/*
|--------------------------------------------------------------------------
| STUDENT DATA
|--------------------------------------------------------------------------
*/

$fullname = htmlspecialchars(
    $student['fullname'] ?? 'Student',
    ENT_QUOTES,
    'UTF-8'
);

$admission_no = htmlspecialchars(
    $student['admission_no'] ?? 'N/A',
    ENT_QUOTES,
    'UTF-8'
);

$class = htmlspecialchars(
    $student['class'] ?? 'N/A',
    ENT_QUOTES,
    'UTF-8'
);

$science_career = htmlspecialchars(
    $student['science_career'] ?? 'Not Specified',
    ENT_QUOTES,
    'UTF-8'
);

$gender = htmlspecialchars(
    $student['gender'] ?? 'N/A',
    ENT_QUOTES,
    'UTF-8'
);

$phone = htmlspecialchars(
    $student['phone'] ?? 'N/A',
    ENT_QUOTES,
    'UTF-8'
);

$status = htmlspecialchars(
    ucfirst($student['status'] ?? 'Active'),
    ENT_QUOTES,
    'UTF-8'
);


/*
|--------------------------------------------------------------------------
| PASSPORT
|--------------------------------------------------------------------------
*/

$passport = trim(
    $student['passport'] ?? ''
);

$passport_path = "";

if ($passport !== "") {

    $passport_path =
        "../uploads/students/" .
        $passport;

}


/*
|--------------------------------------------------------------------------
| CURRENT YEAR
|--------------------------------------------------------------------------
*/

$year = date("Y");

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
    Student ID Card - PSFP
</title>


<style>

/*
|--------------------------------------------------------------------------
| GLOBAL
|--------------------------------------------------------------------------
*/

* {
    box-sizing: border-box;
}

body {

    margin: 0;

    padding: 30px;

    background: #eef2ef;

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    color: #222;

}


/*
|--------------------------------------------------------------------------
| CONTROLS
|--------------------------------------------------------------------------
*/

.controls {

    text-align: center;

    margin-bottom: 30px;

}

.controls button,
.controls a {

    display: inline-block;

    padding: 11px 18px;

    margin: 5px;

    border: none;

    border-radius: 7px;

    background: #087f4f;

    color: white;

    text-decoration: none;

    font-size: 14px;

    cursor: pointer;

}

.controls button:hover {

    background: #066b42;

}

.controls .back {

    background: #555;

}

.controls .back:hover {

    background: #333;

}


/*
|--------------------------------------------------------------------------
| CARD WRAPPER
|--------------------------------------------------------------------------
*/

.card-wrapper {

    display: flex;

    flex-direction: column;

    align-items: center;

    gap: 35px;

}


/*
|--------------------------------------------------------------------------
| ID CARD
|--------------------------------------------------------------------------
*/

.id-card {

    width: 500px;

    height: 315px;

    background: white;

    border-radius: 18px;

    overflow: hidden;

    position: relative;

    box-shadow:
        0 12px 35px
        rgba(0,0,0,.15);

}


/*
|--------------------------------------------------------------------------
| FRONT
|--------------------------------------------------------------------------
*/

.card-front {

    background: #ffffff;

}


/*
|--------------------------------------------------------------------------
| CARD HEADER
|--------------------------------------------------------------------------
*/

.card-header {

    height: 82px;

    background:
        linear-gradient(
            135deg,
            #087f4f,
            #075c38
        );

    color: white;

    display: flex;

    align-items: center;

    padding: 10px 18px;

    gap: 12px;

}


/*
|--------------------------------------------------------------------------
| LOGO
|--------------------------------------------------------------------------
*/

.card-logo {

    width: 58px;

    height: 58px;

    background: white;

    border-radius: 10px;

    padding: 4px;

    object-fit: contain;

}


/*
|--------------------------------------------------------------------------
| HEADER TEXT
|--------------------------------------------------------------------------
*/

.card-header-text {

    line-height: 1.2;

}

.card-header-text h2 {

    margin: 0;

    font-size: 18px;

    font-weight: 800;

}

.card-header-text p {

    margin: 4px 0 0;

    font-size: 10px;

    opacity: .9;

}


/*
|--------------------------------------------------------------------------
| CARD BODY
|--------------------------------------------------------------------------
*/

.card-body {

    display: flex;

    padding: 17px 20px;

    gap: 17px;

}


/*
|--------------------------------------------------------------------------
| STUDENT PHOTO
|--------------------------------------------------------------------------
*/

.student-photo {

    width: 105px;

    height: 125px;

    border-radius: 8px;

    border: 2px solid #087f4f;

    object-fit: cover;

    background: #f2f2f2;

}


.photo-placeholder {

    width: 105px;

    height: 125px;

    border-radius: 8px;

    border: 2px solid #087f4f;

    background: #eef8f2;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #087f4f;

    font-size: 40px;

}


/*
|--------------------------------------------------------------------------
| STUDENT DETAILS
|--------------------------------------------------------------------------
*/

.student-details {

    flex: 1;

    min-width: 0;

}

.student-details h3 {

    margin: 0 0 8px;

    color: #087f4f;

    font-size: 19px;

    line-height: 1.15;

    font-weight: 800;

}


/*
|--------------------------------------------------------------------------
| DETAIL ROW
|--------------------------------------------------------------------------
*/

.detail {

    display: flex;

    align-items: flex-start;

    gap: 6px;

    margin-bottom: 6px;

    font-size: 11px;

    line-height: 1.25;

}

.detail strong {

    width: 92px;

    min-width: 92px;

    color: #555;

}

.detail span {

    color: #222;

    font-weight: 600;

}


/*
|--------------------------------------------------------------------------
| SCIENCE CAREER
|--------------------------------------------------------------------------
*/

.career-value {

    color: #087f4f !important;

    font-weight: 800 !important;

}


/*
|--------------------------------------------------------------------------
| STATUS
|--------------------------------------------------------------------------
*/

.status {

    display: inline-block;

    padding: 3px 8px;

    background: #e7f6ef;

    color: #087f4f !important;

    border-radius: 20px;

    font-size: 9px;

    font-weight: bold !important;

}


/*
|--------------------------------------------------------------------------
| FOOTER
|--------------------------------------------------------------------------
*/

.card-footer {

    position: absolute;

    bottom: 0;

    left: 0;

    width: 100%;

    height: 35px;

    background: #f3f8f5;

    border-top:
        1px solid #dcebe3;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 18px;

    font-size: 9px;

    color: #666;

}


/*
|--------------------------------------------------------------------------
| BACK SIDE
|--------------------------------------------------------------------------
*/

.card-back {

    background:
        linear-gradient(
            135deg,
            #f7fbf8,
            #ffffff
        );

    padding: 25px;

}


/*
|--------------------------------------------------------------------------
| BACK WATERMARK
|--------------------------------------------------------------------------
*/

.card-back::before {

    content: "";

    position: absolute;

    width: 180px;

    height: 180px;

    top: 65px;

    left: 160px;

    background-image:
        url("../assets/images/uploads/psfp_logo.png");

    background-position: center;

    background-repeat: no-repeat;

    background-size: contain;

    opacity: .045;

    pointer-events: none;

}


/*
|--------------------------------------------------------------------------
| BACK TITLE
|--------------------------------------------------------------------------
*/

.back-title {

    text-align: center;

    color: #087f4f;

    font-size: 18px;

    font-weight: bold;

    margin-bottom: 18px;

}


/*
|--------------------------------------------------------------------------
| BACK CONTENT
|--------------------------------------------------------------------------
*/

.back-content {

    position: relative;

    z-index: 2;

    font-size: 11px;

    color: #555;

    line-height: 1.55;

}

.back-content p {

    margin:
        0 0 9px;

}

.back-content strong {

    color: #087f4f;

}


/*
|--------------------------------------------------------------------------
| NOTICE
|--------------------------------------------------------------------------
*/

.notice {

    margin-top: 12px;

    padding: 10px;

    border-radius: 8px;

    background: #eef8f2;

    border-left:
        4px solid #087f4f;

    font-size: 9px;

    line-height: 1.5;

}


/*
|--------------------------------------------------------------------------
| SIGNATURE
|--------------------------------------------------------------------------
*/

.signature {

    position: absolute;

    bottom: 40px;

    left: 25px;

    right: 25px;

    display: flex;

    justify-content: space-between;

    gap: 30px;

}

.signature-box {

    width: 45%;

    text-align: center;

    font-size: 9px;

    color: #555;

}

.signature-line {

    border-top:
        1px solid #777;

    margin-bottom: 5px;

}


/*
|--------------------------------------------------------------------------
| MOBILE
|--------------------------------------------------------------------------
*/

@media (max-width: 600px) {

    body {

        padding: 15px;

    }

    .id-card {

        width: 100%;

        max-width: 500px;

        height: auto;

        min-height: 315px;

    }

    .card-header-text h2 {

        font-size: 15px;

    }

    .detail {

        font-size: 10px;

    }

}


/*
|--------------------------------------------------------------------------
| PRINT
|--------------------------------------------------------------------------
*/

@media print {

    @page {

        size: A4 portrait;

        margin: 10mm;

    }

    body {

        background: white;

        padding: 0;

    }

    .controls {

        display: none;

    }

    .card-wrapper {

        display: block;

    }

    .id-card {

        width: 500px;

        height: 315px;

        box-shadow: none;

        border:
            1px solid #ddd;

        border-radius: 0;

        margin: 0 auto 20mm;

        page-break-after: always;

        break-after: page;

    }

    .id-card:last-child {

        page-break-after: auto;

        break-after: auto;

    }

}

</style>

</head>


<body>


<!-- ==========================================================
     CONTROLS
=========================================================== -->

<div class="controls">

    <button onclick="window.print()">

        🖨️ Print ID Card

    </button>


    <a
        href="dashboard.php"
        class="back"
    >

        ← Back to Dashboard

    </a>

</div>



<!-- ==========================================================
     CARD WRAPPER
=========================================================== -->

<div class="card-wrapper">


    <!-- ======================================================
         FRONT SIDE
    ======================================================= -->

    <div class="id-card card-front">


        <!-- HEADER -->

        <div class="card-header">


            <img
                src="../assets/images/uploads/psfp_logo.png"
                class="card-logo"
                alt="PSFP Logo"
            >


            <div class="card-header-text">

                <h2>
                    PREMIER SCIENCE FOUNDATION PROGRAMME
                </h2>

                <p>
                    Building Future Scientists
                </p>

            </div>


        </div>



        <!-- BODY -->

        <div class="card-body">


            <!-- PHOTO -->

            <div>

                <?php if ($passport_path !== ""): ?>

                    <img
                        src="<?= htmlspecialchars(
                            $passport_path,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        class="student-photo"
                        alt="Student Passport"
                    >

                <?php else: ?>

                    <div class="photo-placeholder">

                        <span>👤</span>

                    </div>

                <?php endif; ?>

            </div>



            <!-- DETAILS -->

            <div class="student-details">

                <h3>

                    <?= $fullname ?>

                </h3>


                <div class="detail">

                    <strong>
                        Admission No:
                    </strong>

                    <span>
                        <?= $admission_no ?>
                    </span>

                </div>


                <div class="detail">

                    <strong>
                        Class:
                    </strong>

                    <span>
                        <?= $class ?>
                    </span>

                </div>


                <!-- SCIENCE CAREER -->

                <div class="detail">

                    <strong>
                        Science Career:
                    </strong>

                    <span class="career-value">

                        <?= $science_career ?>

                    </span>

                </div>


                <div class="detail">

                    <strong>
                        Gender:
                    </strong>

                    <span>
                        <?= $gender ?>
                    </span>

                </div>


                <div class="detail">

                    <strong>
                        Phone:
                    </strong>

                    <span>
                        <?= $phone ?>
                    </span>

                </div>


                <div class="detail">

                    <strong>
                        Status:
                    </strong>

                    <span>

                        <span class="status">

                            <?= $status ?>

                        </span>

                    </span>

                </div>

            </div>

        </div>



        <!-- FOOTER -->

        <div class="card-footer">

            <span>
                PSFP STUDENT ID CARD
            </span>

            <span>
                <?= $year ?>
            </span>

        </div>


    </div>



    <!-- ======================================================
         BACK SIDE
    ======================================================= -->

    <div class="id-card card-back">


        <div class="back-title">

            STUDENT IDENTIFICATION CARD

        </div>


        <div class="back-content">

            <p>

                This card is the official identification
                card of the student named on the front of
                this card.

            </p>


            <p>

                <strong>
                    Programme:
                </strong>

                Premier Science Foundation Programme (PSFP)

            </p>


            <p>

                <strong>
                    Location:
                </strong>

                Gangara, Giwa LGA,
                Kaduna State, Nigeria

            </p>


            <p>

                <strong>
                    Phone:
                </strong>

                0814 668 5906

            </p>


            <div class="notice">

                <strong>
                    Important Notice:
                </strong>

                <br>

                This card remains the property of PSFP.
                If found, please return it to the programme
                administration.

            </div>


        </div>



        <!-- SIGNATURE -->

        <div class="signature">


            <div class="signature-box">

                <div class="signature-line"></div>

                Student Signature

            </div>


            <div class="signature-box">

                <div class="signature-line"></div>

                Programme Coordinator

            </div>


        </div>


    </div>


</div>



</body>

</html>