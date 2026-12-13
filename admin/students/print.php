<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

/*
|--------------------------------------------------------------------------
| Check Student ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    die("Invalid student ID.");

}

$id = (int) $_GET['id'];


/*
|--------------------------------------------------------------------------
| Get Student
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM students
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| Student Not Found
|--------------------------------------------------------------------------
*/

if (!$student) {

    die("Student not found.");

}


/*
|--------------------------------------------------------------------------
| Passport
|--------------------------------------------------------------------------
*/

$passport = "../../assets/images/default_student.png";

if (
    !empty($student['passport']) &&
    file_exists("../../uploads/students/" . $student['passport'])
) {

    $passport =
        "../../uploads/students/" .
        $student['passport'];

}

?>
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Student Profile -
        <?= htmlspecialchars($student['fullname']) ?>
    </title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            padding: 20px;

            background: #eeeeee;

            font-family: Arial, Helvetica, sans-serif;

            color: #222;

        }


        .print-container {

            width: 210mm;

            min-height: 297mm;

            margin: auto;

            background: white;

            padding: 15mm;

            box-shadow: 0 0 10px rgba(0,0,0,0.15);

        }


        .header {

            border-bottom: 4px solid #198754;

            padding-bottom: 15px;

            margin-bottom: 20px;

            display: flex;

            align-items: center;

            justify-content: space-between;

        }


        .logo {

            width: 85px;

            height: 85px;

            object-fit: contain;

        }


        .school-title {

            text-align: center;

            flex: 1;

            padding: 0 15px;

        }


        .school-title h1 {

            margin: 0;

            color: #198754;

            font-size: 24px;

            font-weight: bold;

        }


        .school-title h2 {

            margin: 5px 0;

            font-size: 15px;

            color: #555;

        }


        .school-title p {

            margin: 5px 0 0;

            font-size: 13px;

            color: #777;

        }


        .document-title {

            text-align: center;

            margin: 20px 0;

        }


        .document-title h2 {

            display: inline-block;

            background: #198754;

            color: white;

            padding: 8px 30px;

            border-radius: 4px;

            font-size: 18px;

            margin: 0;

        }


        .student-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;

        }


        .student-name {

            flex: 1;

        }


        .student-name h2 {

            margin: 0 0 8px;

            color: #198754;

            font-size: 22px;

        }


        .student-name p {

            margin: 5px 0;

            font-size: 14px;

        }


        .passport-box {

            width: 125px;

            height: 145px;

            border: 2px solid #198754;

            padding: 3px;

        }


        .passport-box img {

            width: 100%;

            height: 100%;

            object-fit: cover;

        }


        .section {

            margin-top: 20px;

        }


        .section-title {

            background: #198754;

            color: white;

            padding: 8px 12px;

            font-size: 15px;

            font-weight: bold;

            margin-bottom: 0;

        }


        table {

            width: 100%;

            border-collapse: collapse;

        }


        th,
        td {

            border: 1px solid #cccccc;

            padding: 9px;

            font-size: 13px;

            text-align: left;

        }


        th {

            width: 35%;

            background: #f5f5f5;

        }


        .footer-signatures {

            display: flex;

            justify-content: space-between;

            margin-top: 55px;

        }


        .signature {

            width: 40%;

            text-align: center;

        }


        .signature-line {

            border-top: 1px solid #333;

            padding-top: 7px;

            font-size: 12px;

        }


        .print-button {

            text-align: center;

            margin: 20px auto;

        }


        .print-button button {

            background: #198754;

            color: white;

            border: none;

            padding: 12px 25px;

            border-radius: 5px;

            font-size: 15px;

            cursor: pointer;

        }


        .print-button button:hover {

            background: #146c43;

        }


        @media print {

            body {

                background: white;

                padding: 0;

            }


            .print-container {

                width: 210mm;

                min-height: 297mm;

                margin: 0;

                padding: 12mm;

                box-shadow: none;

            }


            .print-button {

                display: none;

            }


            @page {

                size: A4 portrait;

                margin: 0;

            }

        }

    </style>

</head>


<body>


<div class="print-button">

    <button onclick="window.print()">

        🖨 Print Student Profile

    </button>

</div>


<div class="print-container">


    <!-- HEADER -->

    <div class="header">

        <img
            src="../../assets/images/uploads/psfp_logo.png"
            class="logo"
            alt="PSFP Logo"
        >


        <div class="school-title">

            <h1>
                PREMIER SCIENCE FOUNDATION PROGRAMME
            </h1>

            <h2>
                (PSFP)
            </h2>

            <p>
                Building Future Scientists
            </p>

        </div>

    </div>


    <!-- DOCUMENT TITLE -->

    <div class="document-title">

        <h2>
            STUDENT PROFILE
        </h2>

    </div>


    <!-- STUDENT HEADER -->

    <div class="student-header">


        <div class="student-name">

            <h2>
                <?= htmlspecialchars($student['fullname']) ?>
            </h2>


            <p>

                <strong>Admission No:</strong>

                <?= htmlspecialchars($student['admission_no']) ?>

            </p>


            <p>

                <strong>Status:</strong>

                <?= htmlspecialchars($student['status']) ?>

            </p>

        </div>


        <div class="passport-box">

            <img
                src="<?= htmlspecialchars($passport) ?>"
                alt="Student Passport"
            >

        </div>

    </div>
    <!-- ==========================================
     PERSONAL INFORMATION
=========================================== -->

<div class="section">

    <div class="section-title">
        Personal Information
    </div>

    <table>

        <tr>
            <th>Full Name</th>
            <td>
                <?= htmlspecialchars($student['fullname']) ?>
            </td>
        </tr>

        <tr>
            <th>Gender</th>
            <td>
                <?= htmlspecialchars($student['gender']) ?>
            </td>
        </tr>

        <tr>
            <th>Date of Birth</th>
            <td>
                <?= !empty($student['dob'])
                    ? date("d M, Y", strtotime($student['dob']))
                    : "N/A"
                ?>
            </td>
        </tr>

        <tr>
            <th>Age</th>
            <td>
                <?= htmlspecialchars($student['age']) ?>
            </td>
        </tr>

        <tr>
            <th>Phone Number</th>
            <td>
                <?= !empty($student['phone'])
                    ? htmlspecialchars($student['phone'])
                    : "N/A"
                ?>
            </td>
        </tr>

        <tr>
            <th>Email Address</th>
            <td>
                <?= !empty($student['email'])
                    ? htmlspecialchars($student['email'])
                    : "N/A"
                ?>
            </td>
        </tr>

        <tr>
            <th>Home Address</th>
            <td>
                <?= !empty($student['address'])
                    ? nl2br(htmlspecialchars($student['address']))
                    : "N/A"
                ?>
            </td>
        </tr>

    </table>

</div>


<!-- ==========================================
     ACADEMIC INFORMATION
=========================================== -->

<div class="section">

    <div class="section-title">
        Academic Information
    </div>

    <table>

        <tr>
            <th>Current School</th>
            <td>
                <?= !empty($student['school'])
                    ? htmlspecialchars($student['school'])
                    : "N/A"
                ?>
            </td>
        </tr>

        <tr>
            <th>Class</th>
            <td>
                <?= !empty($student['class'])
                    ? htmlspecialchars($student['class'])
                    : "N/A"
                ?>
            </td>
        </tr>

        <tr>
            <th>Preferred Science Career</th>
            <td>
                <?= !empty($student['science_career'])
                    ? htmlspecialchars($student['science_career'])
                    : "N/A"
                ?>
            </td>
        </tr>

        <tr>
            <th>Medical Information</th>
            <td>
                <?= !empty($student['medical_info'])
                    ? htmlspecialchars($student['medical_info'])
                    : "None"
                ?>
            </td>
        </tr>

    </table>

</div>
<!-- ==========================================
     PARENT / GUARDIAN INFORMATION
=========================================== -->

<div class="section">

    <div class="section-title">
        Parent / Guardian Information
    </div>

    <table>

        <tr>
            <th>Parent / Guardian Name</th>
            <td>
                <?= !empty($student['parent_name'])
                    ? htmlspecialchars($student['parent_name'])
                    : "N/A"
                ?>
            </td>
        </tr>

        <tr>
            <th>Parent Phone</th>
            <td>
                <?= !empty($student['parent_phone'])
                    ? htmlspecialchars($student['parent_phone'])
                    : "N/A"
                ?>
            </td>
        </tr>

        <tr>
            <th>Parent Address</th>
            <td>
                <?= !empty($student['parent_address'])
                    ? nl2br(htmlspecialchars($student['parent_address']))
                    : "N/A"
                ?>
            </td>
        </tr>

    </table>

</div>


<!-- ==========================================
     REGISTRATION INFORMATION
=========================================== -->

<div class="section">

    <div class="section-title">
        Registration Information
    </div>

    <table>

        <tr>

            <th>Admission Number</th>

            <td>
                <?= htmlspecialchars($student['admission_no']) ?>
            </td>

        </tr>


        <tr>

            <th>Registration Date</th>

            <td>

                <?php

                if (!empty($student['created_at'])) {

                    echo date(
                        "d M, Y",
                        strtotime($student['created_at'])
                    );

                } else {

                    echo "N/A";

                }

                ?>

            </td>

        </tr>


        <tr>

            <th>Student Status</th>

            <td>
                <?= htmlspecialchars($student['status']) ?>
            </td>

        </tr>

    </table>

</div>


<!-- ==========================================
     DECLARATION
=========================================== -->

<div class="section">

    <div class="section-title">
        Declaration
    </div>

    <div style="
        border:1px solid #cccccc;
        padding:12px;
        font-size:13px;
        line-height:1.6;
    ">

        I certify that the information provided in this
        student profile is correct and accurate to the
        best of my knowledge. I understand that the
        information may be used for the proper
        administration and academic activities of the
        Premier Science Foundation Programme (PSFP).

    </div>

</div>


<!-- ==========================================
     SIGNATURES
=========================================== -->

<div class="footer-signatures">

    <div class="signature">

        <div style="height:35px;"></div>

        <div class="signature-line">
            Student / Parent Signature
        </div>

    </div>


    <div class="signature">

        <div style="height:35px;"></div>

        <div class="signature-line">
            Programme Coordinator
        </div>

    </div>

</div>


<!-- ==========================================
     FOOTER
=========================================== -->

<div style="
    margin-top:45px;
    padding-top:10px;
    border-top:2px solid #198754;
    text-align:center;
    font-size:11px;
    color:#777;
">

    <strong>
        PREMIER SCIENCE FOUNDATION PROGRAMME (PSFP)
    </strong>

    <br>

    Building Future Scientists

    <br>

    Student Profile Document

</div>


</div>

</body>

</html>