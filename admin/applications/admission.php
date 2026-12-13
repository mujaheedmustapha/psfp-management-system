<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";

$error = "";
$application = null;


/*
|--------------------------------------------------------------------------
| GET APPLICATION ID
|--------------------------------------------------------------------------
*/

$application_id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($application_id <= 0) {

    $error = "Invalid application ID.";

} else {

    try {

        /*
        |--------------------------------------------------------------------------
        | GET APPROVED APPLICATION + STUDENT
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            SELECT
                a.id,
                a.application_no,
                a.student_id,
                a.fullname,
                a.gender,
                a.dob,
                a.age,
                a.phone,
                a.email,
                a.address,
                a.school,
                a.class,
                a.science_career,
                a.parent_name,
                a.parent_phone,
                a.parent_address,
                a.passport,
                a.status,
                a.approved_at,
                
                s.admission_no,
                s.status AS student_status

            FROM applications a

            LEFT JOIN students s
                ON a.student_id = s.id

            WHERE a.id = ?

            LIMIT 1
        ");

        $stmt->execute([$application_id]);

        $application =
            $stmt->fetch(PDO::FETCH_ASSOC);


        /*
        |--------------------------------------------------------------------------
        | CHECK APPLICATION
        |--------------------------------------------------------------------------
        */

        if (!$application) {

            $error =
                "Application not found.";

        } elseif (
            $application['status'] !== 'Approved'
        ) {

            $error =
                "This application has not been approved yet.";

        } elseif (
            empty($application['student_id'])
        ) {

            $error =
                "No student account is linked to this application.";

        }


    } catch (PDOException $e) {

        $error = $e->getMessage();

    }

}


/*
|--------------------------------------------------------------------------
| PASSPORT
|--------------------------------------------------------------------------
*/

$passport_url = "";

if (
    $application &&
    !empty($application['passport'])
) {

    $passport_url =
        "../../uploads/applications/" .
        rawurlencode(
            $application['passport']
        );
}

?>

<style>

    .admission-wrapper {
        max-width: 1050px;
        margin: 0 auto;
    }

    .admission-card {
        background: #fff;
        border: 1px solid #dfe7e2;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0,0,0,.08);
    }

    .admission-header {
        background: #087443;
        color: white;
        padding: 28px 35px;
        position: relative;
    }

    .admission-header::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 5px;
        background: #d4af37;
    }

    .school-title {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: .4px;
        margin: 0;
    }

    .school-motto {
        margin-top: 4px;
        opacity: .9;
        font-size: 14px;
    }

    .admission-title {
        font-size: 28px;
        font-weight: 800;
        text-align: center;
        margin: 0;
    }

    .admission-body {
        padding: 38px;
    }

    .admission-number {
        display: inline-block;
        padding: 9px 18px;
        border-radius: 8px;
        background: #e9f5ef;
        color: #087443;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .passport-box {
        width: 125px;
        height: 145px;
        border: 3px solid #087443;
        border-radius: 8px;
        overflow: hidden;
        background: #f1f5f3;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: auto;
    }

    .passport-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .passport-placeholder {
        font-size: 48px;
        color: #087443;
    }

    .info-section {
        border: 1px solid #e2e8e5;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 25px;
    }

    .info-section-title {
        background: #f0f7f3;
        color: #087443;
        padding: 12px 16px;
        font-size: 16px;
        font-weight: 800;
        border-bottom: 1px solid #e2e8e5;
    }

    .info-section-body {
        padding: 18px;
    }

    .info-label {
        color: #777;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .info-value {
        font-weight: 700;
        font-size: 15px;
        color: #222;
    }

    .letter-text {
        font-size: 15px;
        line-height: 1.8;
        color: #333;
    }

    .signature-line {
        width: 220px;
        border-top: 1px solid #333;
        margin-top: 45px;
        padding-top: 8px;
        font-size: 13px;
    }

    .footer-note {
        margin-top: 30px;
        padding-top: 18px;
        border-top: 1px solid #ddd;
        text-align: center;
        color: #777;
        font-size: 12px;
    }

    @media print {

        body {
            background: white !important;
        }

        .no-print,
        #sidebar,
        .main-header,
        .navbar,
        header,
        aside {
            display: none !important;
        }

        .content-wrapper,
        .main-content,
        .container-fluid {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        .admission-wrapper {
            max-width: none;
            width: 100%;
        }

        .admission-card {
            box-shadow: none;
            border: 1px solid #999;
        }

        .admission-header {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .info-section-title,
        .admission-number {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        @page {
            size: A4;
            margin: 12mm;
        }
    }

</style>


<div class="container-fluid py-4">


    <!-- PAGE CONTROLS -->

    <div class="admission-wrapper no-print mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>

                <h3 class="fw-bold mb-1">

                    <i class="fas fa-graduation-cap text-success"></i>

                    Admission

                </h3>

                <p class="text-muted mb-0">

                    Student admission details.

                </p>

            </div>


            <div class="d-flex gap-2">

                <a
                    href="view.php?id=<?= $application_id ?>"
                    class="btn btn-outline-secondary"
                >

                    <i class="fas fa-arrow-left"></i>

                    Back

                </a>


                <?php if ($application): ?>

                    <button
                        type="button"
                        onclick="window.print()"
                        class="btn btn-success"
                    >

                        <i class="fas fa-print"></i>

                        Print Admission

                    </button>

                <?php endif; ?>

            </div>

        </div>

    </div>


    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="admission-wrapper">

            <div class="alert alert-danger shadow-sm">

                <i class="fas fa-circle-exclamation"></i>

                <?= htmlspecialchars($error) ?>

            </div>

        </div>

    <?php endif; ?>


    <?php if ($application && $error === ""): ?>

        <div class="admission-wrapper">

            <div class="admission-card">


                <!-- HEADER -->

                <div class="admission-header">

                    <div class="row align-items-center">

                        <div class="col-md-8">

                            <h1 class="school-title">

                                PREMIER SCIENCE FOUNDATION PROGRAMME

                            </h1>

                            <div class="school-motto">

                                Building Future Scientists

                            </div>

                        </div>


                        <div class="col-md-4 mt-3 mt-md-0">

                            <div class="admission-title">

                                ADMISSION LETTER

                            </div>

                        </div>

                    </div>

                </div>


                <!-- BODY -->

                <div class="admission-body">


                    <!-- ADMISSION NUMBER -->

                    <div class="text-center mb-4">

                        <div class="admission-number">

                            ADMISSION NO:

                            <?= htmlspecialchars(
                                $application['admission_no']
                            ) ?>

                        </div>

                    </div>


                    <!-- STUDENT BASIC INFORMATION -->

                    <div class="row align-items-center">

                        <div class="col-md-9">

                            <p class="letter-text">

                                Dear

                                <strong>

                                    <?= htmlspecialchars(
                                        $application['parent_name']
                                        ?: 'Parent/Guardian'
                                    ) ?>

                                </strong>,

                            </p>

                            <p class="letter-text">

                                We are pleased to inform you that

                                <strong>

                                    <?= htmlspecialchars(
                                        $application['fullname']
                                    ) ?>

                                </strong>

                                has been successfully admitted into the

                                <strong>
                                    Premier Science Foundation Programme (PSFP)
                                </strong>

                                for the current programme session.

                            </p>

                        </div>


                        <!-- PASSPORT -->

                        <div class="col-md-3">

                            <div class="passport-box">

                                <?php if ($passport_url !== ""): ?>

                                    <img
                                        src="<?= htmlspecialchars(
                                            $passport_url
                                        ) ?>"
                                        alt="Student Passport"
                                        onerror="
                                            this.style.display='none';
                                            this.parentElement.innerHTML='<i class=\'fas fa-user passport-placeholder\'></i>';
                                        "
                                    >

                                <?php else: ?>

                                    <i class="fas fa-user passport-placeholder"></i>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>


                    <!-- STUDENT INFORMATION -->

                    <div class="info-section">

                        <div class="info-section-title">

                            <i class="fas fa-user-graduate"></i>

                            Student Information

                        </div>


                        <div class="info-section-body">

                            <div class="row g-4">

                                <div class="col-md-6">

                                    <div class="info-label">
                                        Full Name
                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $application['fullname']
                                        ) ?>

                                    </div>

                                </div>


                                <div class="col-md-3">

                                    <div class="info-label">
                                        Gender
                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $application['gender']
                                            ?? 'N/A'
                                        ) ?>

                                    </div>

                                </div>


                                <div class="col-md-3">

                                    <div class="info-label">
                                        Age
                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $application['age']
                                            ?? 'N/A'
                                        ) ?>

                                    </div>

                                </div>


                                <div class="col-md-4">

                                    <div class="info-label">
                                        Admission Number
                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $application['admission_no']
                                        ) ?>

                                    </div>

                                </div>


                                <div class="col-md-4">

                                    <div class="info-label">
                                        Class
                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $application['class']
                                            ?? 'N/A'
                                        ) ?>

                                    </div>

                                </div>


                                <div class="col-md-4">

                                    <div class="info-label">
                                        Science Career
                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $application['science_career']
                                            ?? 'N/A'
                                        ) ?>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="info-label">
                                        Previous School
                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $application['school']
                                            ?? 'N/A'
                                        ) ?>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="info-label">
                                        Application Number
                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $application['application_no']
                                        ) ?>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- PROGRAMME INFORMATION -->

                    <div class="info-section">

                        <div class="info-section-title">

                            <i class="fas fa-flask"></i>

                            Programme Information

                        </div>


                        <div class="info-section-body">

                            <p class="letter-text mb-0">

                                The above-named student has been admitted to
                                participate in the

                                <strong>
                                    Premier Science Foundation Programme (PSFP)
                                </strong>.

                                The programme is designed to build a strong
                                foundation in Science and Mathematics and to
                                prepare students for future academic and
                                professional careers in science-related fields.

                            </p>

                        </div>

                    </div>


                    <!-- PARENT INFORMATION -->

                    <div class="info-section">

                        <div class="info-section-title">

                            <i class="fas fa-user-shield"></i>

                            Parent / Guardian Information

                        </div>


                        <div class="info-section-body">

                            <div class="row g-4">

                                <div class="col-md-6">

                                    <div class="info-label">
                                        Parent / Guardian
                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $application['parent_name']
                                            ?? 'N/A'
                                        ) ?>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="info-label">
                                        Phone Number
                                    </div>

                                    <div class="info-value">

                                        <?= htmlspecialchars(
                                            $application['parent_phone']
                                            ?? 'N/A'
                                        ) ?>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- CLOSING -->

                    <div class="mt-4">

                        <p class="letter-text">

                            We congratulate the student on this admission
                            and look forward to a successful and rewarding
                            learning experience.

                        </p>

                        <p class="letter-text">

                            Please keep this admission document safely for
                            future reference.

                        </p>

                    </div>


                    <!-- SIGNATURE -->

                    <div class="row mt-4">

                        <div class="col-md-6">

                            <div class="signature-line">

                                Programme Coordinator

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="signature-line">

                                Authorized Signature

                            </div>

                        </div>

                    </div>


                    <!-- FOOTER -->

                    <div class="footer-note">

                        <strong>
                            PREMIER SCIENCE FOUNDATION PROGRAMME
                        </strong>

                        <br>

                        Building Future Scientists

                        <br>

                        Admission No:

                        <?= htmlspecialchars(
                            $application['admission_no']
                        ) ?>

                    </div>

                </div>

            </div>

        </div>

    <?php endif; ?>

</div>