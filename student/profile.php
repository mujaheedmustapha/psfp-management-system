<?php

session_start();

require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| Check Student Login
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = (int) $_SESSION['student_id'];


/*
|--------------------------------------------------------------------------
| Get Student Information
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
            medical_info,
            parent_name,
            parent_phone,
            parent_address,
            passport,
            status,
            created_at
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

    die(
        "Database Error: " .
        htmlspecialchars($e->getMessage())
    );

}


/*
|--------------------------------------------------------------------------
| Passport
|--------------------------------------------------------------------------
*/

$passport = trim($student['passport'] ?? '');

if ($passport !== '') {

    $passport_path = "../uploads/students/" . $passport;

} else {

    $passport_path = "../assets/images/default_student.png";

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
        My Profile - PSFP Student Portal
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

        body {

            background: #f4f7f6;

            font-family: Arial, sans-serif;

        }


        /* TOP BAR */

        .topbar {

            background: #087f4f;

            color: white;

            padding: 18px 30px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .topbar h3 {

            margin: 0;

            font-weight: bold;

        }


        /* PAGE */

        .page-container {

            max-width: 1100px;

            margin: 40px auto;

            padding: 0 15px;

        }


        .page-title {

            color: #087f4f;

            font-weight: bold;

        }


        /* PROFILE CARD */

        .profile-card {

            background: white;

            border-radius: 14px;

            box-shadow:
                0 4px 18px rgba(0,0,0,.07);

            overflow: hidden;

            margin-bottom: 25px;

        }


        .profile-header {

            background: #087f4f;

            color: white;

            padding: 30px;

            text-align: center;

        }


        .profile-photo {

            width: 140px;

            height: 140px;

            object-fit: cover;

            border-radius: 50%;

            border: 5px solid white;

            box-shadow:
                0 3px 12px rgba(0,0,0,.2);

            margin-bottom: 15px;

        }


        .profile-header h3 {

            margin-bottom: 5px;

            font-weight: bold;

        }


        .admission {

            opacity: .9;

        }


        /* INFORMATION */

        .section-title {

            color: #087f4f;

            font-weight: bold;

            border-bottom: 2px solid #e7eeee;

            padding-bottom: 10px;

            margin-bottom: 20px;

        }


        .info-box {

            background: #f8faf9;

            border: 1px solid #e5ece8;

            border-radius: 10px;

            padding: 15px;

            margin-bottom: 15px;

            height: 100%;

        }


        .info-label {

            font-size: 13px;

            color: #777;

            margin-bottom: 5px;

        }


        .info-value {

            font-weight: 600;

            color: #222;

            word-break: break-word;

        }


        .status-badge {

            display: inline-block;

            padding: 6px 13px;

            border-radius: 20px;

            background: #198754;

            color: white;

            font-size: 13px;

        }


        .btn-green {

            background: #087f4f;

            color: white;

        }


        .btn-green:hover {

            background: #066b42;

            color: white;

        }


        .footer {

            text-align: center;

            color: #777;

            margin: 35px 0;

            font-size: 14px;

        }


        @media(max-width: 768px) {

            .topbar {

                padding: 15px;

            }

            .topbar h3 {

                font-size: 20px;

            }

            .page-container {

                margin-top: 25px;

            }

        }

    </style>

</head>


<body>


<!-- =========================================================
     TOP BAR
========================================================= -->

<div class="topbar">

    <h3>

        <i class="fas fa-flask"></i>

        PSFP Student Portal

    </h3>


    <a
        href="dashboard.php"
        class="btn btn-outline-light"
    >

        <i class="fas fa-arrow-left"></i>

        Dashboard

    </a>

</div>



<!-- =========================================================
     MAIN CONTENT
========================================================= -->

<div class="page-container">


    <!-- PAGE TITLE -->

    <div class="mb-4">

        <h2 class="page-title">

            <i class="fas fa-user-circle"></i>

            My Profile

        </h2>

        <p class="text-muted">

            View your personal and academic information.

        </p>

    </div>



    <!-- =====================================================
         PROFILE HEADER
    ====================================================== -->

    <div class="profile-card">

        <div class="profile-header">


            <img
                src="<?= htmlspecialchars($passport_path) ?>"
                alt="Student Passport"
                class="profile-photo"
                onerror="this.src='../assets/images/default_student.png';"
            >


            <h3>

                <?= htmlspecialchars(
                    $student['fullname']
                ) ?>

            </h3>


            <div class="admission">

                Admission No:

                <strong>

                    <?= htmlspecialchars(
                        $student['admission_no']
                    ) ?>

                </strong>

            </div>


        </div>


        <div class="card-body p-4">


            <!-- =================================================
                 PERSONAL INFORMATION
            ================================================== -->

            <h5 class="section-title">

                <i class="fas fa-user"></i>

                Personal Information

            </h5>


            <div class="row">


                <!-- Full Name -->

                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Full Name

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['fullname']
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Admission Number -->

                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Admission Number

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['admission_no']
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Gender -->

                <div class="col-md-4 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Gender

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['gender'] ?: 'Not provided'
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Date of Birth -->

                <div class="col-md-4 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Date of Birth

                        </div>

                        <div class="info-value">

                            <?php

                            if (!empty($student['dob'])) {

                                echo date(
                                    "d M Y",
                                    strtotime($student['dob'])
                                );

                            } else {

                                echo "Not provided";

                            }

                            ?>

                        </div>

                    </div>

                </div>


                <!-- Age -->

                <div class="col-md-4 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Age

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['age'] ?: 'Not provided'
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Phone -->

                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Phone Number

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['phone'] ?: 'Not provided'
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Email -->

                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Email Address

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['email'] ?: 'Not provided'
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Address -->

                <div class="col-md-12 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Home Address

                        </div>

                        <div class="info-value">

                            <?= nl2br(
                                htmlspecialchars(
                                    $student['address']
                                    ?: 'Not provided'
                                )
                            ) ?>

                        </div>

                    </div>

                </div>


            </div>



            <!-- =================================================
                 ACADEMIC INFORMATION
            ================================================== -->

            <h5 class="section-title mt-4">

                <i class="fas fa-graduation-cap"></i>

                Academic Information

            </h5>


            <div class="row">


                <!-- School -->

                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Current School

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['school']
                                ?: 'Not provided'
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Class -->

                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Class

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['class']
                                ?: 'Not provided'
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Science Career -->

                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Preferred Science Career

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['science_career']
                                ?: 'Not provided'
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Status -->

                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Student Status

                        </div>

                        <div class="info-value">

                            <span class="status-badge">

                                <?= htmlspecialchars(
                                    $student['status']
                                ) ?>

                            </span>

                        </div>

                    </div>

                </div>


            </div>



            <!-- =================================================
                 PARENT / GUARDIAN
            ================================================== -->

            <h5 class="section-title mt-4">

                <i class="fas fa-users"></i>

                Parent / Guardian Information

            </h5>


            <div class="row">


                <!-- Parent Name -->

                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Parent / Guardian Name

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['parent_name']
                                ?: 'Not provided'
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Parent Phone -->

                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Parent Phone

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['parent_phone']
                                ?: 'Not provided'
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- Parent Address -->

                <div class="col-md-12 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Parent Address

                        </div>

                        <div class="info-value">

                            <?= nl2br(
                                htmlspecialchars(
                                    $student['parent_address']
                                    ?: 'Not provided'
                                )
                            ) ?>

                        </div>

                    </div>

                </div>


            </div>



            <!-- =================================================
                 MEDICAL INFORMATION
            ================================================== -->

            <h5 class="section-title mt-4">

                <i class="fas fa-notes-medical"></i>

                Medical Information

            </h5>


            <div class="row">

                <div class="col-md-12 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            Medical Information

                        </div>

                        <div class="info-value">

                            <?= htmlspecialchars(
                                $student['medical_info']
                                ?: 'No medical information provided'
                            ) ?>

                        </div>

                    </div>

                </div>

            </div>


        </div>

    </div>



    <!-- BACK BUTTON -->

    <div class="text-center">

        <a
            href="dashboard.php"
            class="btn btn-green"
        >

            <i class="fas fa-arrow-left"></i>

            Back to Dashboard

        </a>

    </div>


    <div class="footer">

        Premier Science Foundation Programme

        <br>

        <strong>Building Future Scientists</strong>

    </div>


</div>


</body>

</html>