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
| Student Passport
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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Student ID Card -
        <?= htmlspecialchars($student['fullname']) ?>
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

        }


        .print-button {

            text-align: center;

            margin-bottom: 25px;

        }


        .print-button button {

            background: #198754;

            color: white;

            border: none;

            padding: 12px 25px;

            border-radius: 6px;

            font-size: 15px;

            cursor: pointer;

        }


        .print-button button:hover {

            background: #146c43;

        }


        .cards-container {

    display: flex;

    gap: 25px;

    justify-content: center;

    align-items: flex-start;

    flex-wrap: nowrap;

}

        


        .id-card {

            width: 350px;

            height: 220px;

            background: white;

            border-radius: 12px;

            overflow: hidden;

            position: relative;

            box-shadow:
                0 5px 15px
                rgba(0,0,0,0.15);

            border: 2px solid #198754;

        }


        .card-header {

            height: 58px;

            background: #198754;

            color: white;

            display: flex;

            align-items: center;

            padding: 8px 12px;

        }


        .logo {

            width: 42px;

            height: 42px;

            object-fit: contain;

            background: white;

            border-radius: 50%;

            padding: 2px;

        }


        .programme-name {

            margin-left: 10px;

        }


        .programme-name h3 {

            margin: 0;

            font-size: 13px;

            line-height: 1.2;

        }


        .programme-name p {

            margin: 3px 0 0;

            font-size: 9px;

        }


        .card-body {

            display: flex;

            padding: 12px;

            gap: 12px;

        }


        .passport {

            width: 82px;

            height: 100px;

            border: 2px solid #198754;

            border-radius: 5px;

            overflow: hidden;

            flex-shrink: 0;

        }


        .passport img {

            width: 100%;

            height: 100%;

            object-fit: cover;

        }


        .student-info {

            flex: 1;

        }


        .student-info h2 {

            margin: 0 0 8px;

            font-size: 16px;

            color: #198754;

        }


        .info-row {

            display: flex;

            margin-bottom: 5px;

            font-size: 10px;

        }


        .info-label {

            width: 90px;

            font-weight: bold;

            color: #555;

        }


        .info-value {

            flex: 1;

            color: #222;

        }


        .status {

            display: inline-block;

            padding: 3px 8px;

            background: #198754;

            color: white;

            border-radius: 20px;

            font-size: 8px;

        }


        .card-footer {

            position: absolute;

            bottom: 0;

            left: 0;

            right: 0;

            height: 30px;

            background: #f5f5f5;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 9px;

            color: #198754;

            font-weight: bold;

        }


        @media print {

            body {

                background: white;

                padding: 0;

            }


            .print-button {

                display: none;

            }


            .cards-container {

    display: flex;

    gap: 25px;

    justify-content: center;

    align-items: flex-start;

    flex-wrap: nowrap;

}


            .id-card {

    width: 350px;

    height: 220px;
}
.back-card-content {

    padding: 9px 12px;

    font-size: 9px;

    line-height: 1.25;

}

.back-card-content .info-row {

    margin-bottom: 3px;

}

.back-card-content ul {

    margin-top: 3px;

    margin-bottom: 3px;

    padding-left: 15px;

    line-height: 1.25;

}

.back-card-content hr {

    margin: 5px 0;

}


            @page {

                size: A4 portrait;

                margin: 10mm;

            }
            .back-card-content {

    padding: 8px 12px;

    font-size: 9px;

    color: #333;

    line-height: 1.25;

}


.back-card-content .info-row {

    margin-bottom: 3px;

}


.back-card-content ul {

    margin: 3px 0;

    padding-left: 16px;

    line-height: 1.25;

}


.back-card-content hr {

    margin: 5px 0;

}

        }

    </style>

</head>


<body>


<div class="print-button">

    <button onclick="window.print()">

        🖨 Print Student ID Card

    </button>

</div>


<div class="cards-container">


    <!-- FRONT CARD -->

    <div class="id-card">


        <div class="card-header">


            <img
                src="../../assets/images/uploads/psfp_logo.png"
                class="logo"
                alt="PSFP Logo">


            <div class="programme-name">

                <h3>
                    PREMIER SCIENCE FOUNDATION PROGRAMME
                </h3>

                <p>
                    Building Future Scientists
                </p>

            </div>

        </div>


        <div class="card-body">


            <div class="passport">

                <img
                    src="<?= htmlspecialchars($passport) ?>"
                    alt="Student Passport">

            </div>


            <div class="student-info">

                <h2>
                    <?= htmlspecialchars($student['fullname']) ?>
                </h2>


                <div class="info-row">

                    <div class="info-label">
                        Admission No:
                    </div>

                    <div class="info-value">
                        <?= htmlspecialchars($student['admission_no']) ?>
                    </div>

                </div>


                <div class="info-row">

                    <div class="info-label">
                        Class:
                    </div>

                    <div class="info-value">
                        <?= htmlspecialchars($student['class']) ?>
                    </div>

                </div>


                <div class="info-row">

                    <div class="info-label">
                        Gender:
                    </div>

                    <div class="info-value">
                        <?= htmlspecialchars($student['gender']) ?>
                    </div>

                </div>


                <div class="info-row">

                    <div class="info-label">
                        Status:
                    </div>

                    <div class="info-value">

                        <span class="status">

                            <?= htmlspecialchars($student['status']) ?>

                        </span>

                    </div>

                </div>

            </div>

        </div>


        <div class="card-footer">

            PSFP • STUDENT ID CARD

        </div>


    </div>

</div>
<!-- ==========================================
     BACK CARD
=========================================== -->

<div class="id-card">


    <!-- Header -->

    <div class="card-header">

        <img
            src="../../assets/images/uploads/psfp_logo.png"
            class="logo"
            alt="PSFP Logo">


        <div class="programme-name">

            <h3>
                PREMIER SCIENCE FOUNDATION PROGRAMME
            </h3>

            <p>
                Building Future Scientists
            </p>

        </div>

    </div>


    <!-- Back Card Body -->

    
    <div class="back-card-content">


        <div style="
            text-align:center;
            margin-bottom:10px;
        ">

            <strong style="
                color:#198754;
                font-size:13px;
            ">

                STUDENT INFORMATION

            </strong>

        </div>


        <!-- Parent Information -->

        <div class="info-row">

            <div class="info-label">
                Parent/Guardian:
            </div>

            <div class="info-value">

                <?= !empty($student['parent_name'])
                    ? htmlspecialchars($student['parent_name'])
                    : "N/A"
                ?>

            </div>

        </div>


        <div class="info-row">

            <div class="info-label">
                Parent Phone:
            </div>

            <div class="info-value">

                <?= !empty($student['parent_phone'])
                    ? htmlspecialchars($student['parent_phone'])
                    : "N/A"
                ?>

            </div>

        </div>


        <!-- Contact -->

        <div class="info-row">

            <div class="info-label">
                Student Phone:
            </div>

            <div class="info-value">

                <?= !empty($student['phone'])
                    ? htmlspecialchars($student['phone'])
                    : "N/A"
                ?>

            </div>

        </div>


        <!-- Address -->

        <div class="info-row">

            <div class="info-label">
                Address:
            </div>

            <div class="info-value">

                <?= !empty($student['address'])
                    ? htmlspecialchars($student['address'])
                    : "N/A"
                ?>

            </div>

        </div>


        <!-- Divider -->

        <hr style="
            border:0;
            border-top:1px solid #198754;
            margin:8px 0;
        ">


        <!-- Important Instructions -->

        <div style="
            text-align:center;
            color:#198754;
            font-weight:bold;
            margin-bottom:5px;
        ">

            IMPORTANT

        </div>


        <ul style="
            margin:0;
            padding-left:18px;
            line-height:1.5;
        ">

            <li>
                This card remains the property of PSFP.
            </li>

            <li>
                The card should be kept safe at all times.
            </li>

            <li>
                Present this card when required.
            </li>

            <li>
                Report a lost card to the programme coordinator.
            </li>

        </ul>


        <!-- Motto -->

        <div style="
            text-align:center;
            margin-top:8px;
            font-weight:bold;
            color:#198754;
        ">

            "Building Future Scientists"

        </div>


        <!-- Signature -->

        <div style="
            display:flex;
            justify-content:space-between;
            margin-top:10px;
            text-align:center;
        ">


            <div style="width:45%;">

                <div style="
                    border-top:1px solid #333;
                    padding-top:3px;
                    font-size:8px;
                ">

                    Student/Parent

                </div>

            </div>


            <div style="width:45%;">

                <div style="
                    border-top:1px solid #333;
                    padding-top:3px;
                    font-size:8px;
                ">

                    Programme Coordinator

                </div>

            </div>


        </div>

    </div>


    <!-- Footer -->

    <div class="card-footer">

        PSFP • STUDENT ID CARD

    </div>


</div>


</body>

</html>