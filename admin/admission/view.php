```php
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
| GET ADMITTED STUDENT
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
            password,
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

    $student = $stmt->fetch(
        PDO::FETCH_ASSOC
    );


    if (!$student) {
        die("Admitted student not found.");
    }


} catch (PDOException $e) {

    die(
        "Database error: " .
        htmlspecialchars(
            $e->getMessage()
        )
    );

}


/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

function h($value)
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}


function formatDate($date)
{
    if (
        empty($date) ||
        $date === '0000-00-00' ||
        $date === '0000-00-00 00:00:00'
    ) {
        return 'N/A';
    }

    $time = strtotime($date);

    if (!$time) {
        return 'N/A';
    }

    return date(
        'd F Y',
        $time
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
| STATUS
|--------------------------------------------------------------------------
*/

$status = strtolower(
    trim(
        $student['status'] ?? ''
    )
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
    Admission Details |
    <?= h($student['fullname']) ?>
</title>


<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>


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

* {
    box-sizing: border-box;
}


body {

    margin: 0;

    background:
        #f4f7f6;

    color:
        #263238;

    font-family:
        Arial,
        Helvetica,
        sans-serif;

}


.page-wrapper {

    max-width:
        1200px;

    margin:
        30px auto;

    padding:
        0 20px;

}


/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

.page-header {

    background:
        linear-gradient(
            135deg,
            #064e3b,
            #087f5b
        );

    color:
        white;

    border-radius:
        18px;

    padding:
        24px 28px;

    margin-bottom:
        22px;

    box-shadow:
        0 10px 30px
        rgba(0,0,0,.10);

}


.header-content {

    display:
        flex;

    align-items:
        center;

    justify-content:
        space-between;

    gap:
        20px;

}


.brand {

    display:
        flex;

    align-items:
        center;

    gap:
        15px;

}


.logo {

    width:
        68px;

    height:
        68px;

    object-fit:
        contain;

    background:
        white;

    border-radius:
        50%;

    padding:
        5px;

}


.brand h1 {

    margin:
        0;

    font-size:
        23px;

    font-weight:
        800;

}


.brand p {

    margin:
        4px 0 0;

    color:
        #d1fae5;

    font-size:
        13px;

}


.header-actions {

    display:
        flex;

    gap:
        9px;

    flex-wrap:
        wrap;

}


.header-btn {

    display:
        inline-flex;

    align-items:
        center;

    gap:
        7px;

    padding:
        10px 15px;

    border-radius:
        9px;

    text-decoration:
        none;

    font-weight:
        700;

    font-size:
        13px;

}


.back-btn {

    background:
        white;

    color:
        #064e3b;

}


.print-btn {

    background:
        #d4af37;

    color:
        #1f2937;

}


.header-btn:hover {

    transform:
        translateY(-1px);

}


/*
|--------------------------------------------------------------------------
| PROFILE CARD
|--------------------------------------------------------------------------
*/

.profile-card {

    background:
        white;

    border-radius:
        18px;

    overflow:
        hidden;

    box-shadow:
        0 10px 35px
        rgba(0,0,0,.08);

    margin-bottom:
        22px;

}


.profile-top {

    padding:
        30px;

    display:
        flex;

    gap:
        28px;

    align-items:
        center;

    border-bottom:
        1px solid #e5e7eb;

    position:
        relative;

}


.passport-wrapper {

    width:
        150px;

    min-width:
        150px;

    height:
        180px;

    border:
        3px solid #d4af37;

    border-radius:
        12px;

    overflow:
        hidden;

    background:
        #f8fafc;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

}


.passport {

    width:
        100%;

    height:
        100%;

    object-fit:
        cover;

}


.no-photo {

    text-align:
        center;

    color:
        #94a3b8;

    font-size:
        12px;

}


.profile-info {

    flex:
        1;

}


.admission-label {

    color:
        #b08a18;

    font-size:
        12px;

    font-weight:
        800;

    letter-spacing:
        .8px;

    margin-bottom:
        7px;

}


.student-name {

    margin:
        0 0 10px;

    color:
        #064e3b;

    font-size:
        30px;

    font-weight:
        800;

}


.profile-meta {

    display:
        flex;

    flex-wrap:
        wrap;

    gap:
        8px 20px;

    color:
        #64748b;

    font-size:
        13px;

}


.profile-meta strong {

    color:
        #334155;

}


/*
|--------------------------------------------------------------------------
| STATUS
|--------------------------------------------------------------------------
*/

.status-badge {

    position:
        absolute;

    top:
        25px;

    right:
        28px;

    padding:
        8px 14px;

    border-radius:
        50px;

    font-size:
        11px;

    font-weight:
        800;

}


.status-active {

    background:
        #d1fae5;

    color:
        #047857;

}


.status-inactive {

    background:
        #fee2e2;

    color:
        #b91c1c;

}


.status-other {

    background:
        #f1f5f9;

    color:
        #475569;

}


/*
|--------------------------------------------------------------------------
| CONTENT
|--------------------------------------------------------------------------
*/

.content {

    padding:
        28px 30px;

}


/*
|--------------------------------------------------------------------------
| SECTION
|--------------------------------------------------------------------------
*/

.section {

    margin-bottom:
        30px;

}


.section-title {

    display:
        flex;

    align-items:
        center;

    gap:
        9px;

    color:
        #064e3b;

    font-size:
        17px;

    font-weight:
        800;

    padding-bottom:
        10px;

    margin-bottom:
        16px;

    border-bottom:
        2px solid #d4af37;

}


.info-grid {

    display:
        grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap:
        13px;

}


.info-item {

    background:
        #f8fafc;

    border:
        1px solid #e5e7eb;

    border-radius:
        10px;

    padding:
        14px 16px;

}


.info-label {

    display:
        block;

    color:
        #64748b;

    font-size:
        10px;

    font-weight:
        800;

    text-transform:
        uppercase;

    letter-spacing:
        .5px;

    margin-bottom:
        5px;

}


.info-value {

    color:
        #111827;

    font-size:
        14px;

    font-weight:
        600;

    word-break:
        break-word;

}


/*
|--------------------------------------------------------------------------
| TEXT BOX
|--------------------------------------------------------------------------
*/

.text-box {

    background:
        #f8fafc;

    border:
        1px solid #e5e7eb;

    border-radius:
        10px;

    padding:
        15px 17px;

    color:
        #374151;

    font-size:
        14px;

    line-height:
        1.7;

}


/*
|--------------------------------------------------------------------------
| ADMISSION BOX
|--------------------------------------------------------------------------
*/

.admission-box {

    background:
        linear-gradient(
            135deg,
            #ecfdf5,
            #f7fffb
        );

    border:
        1px solid #a7f3d0;

    border-left:
        5px solid #198754;

    border-radius:
        11px;

    padding:
        20px;

}


.admission-box-title {

    color:
        #064e3b;

    font-weight:
        800;

    margin-bottom:
        14px;

}


.admission-number {

    font-size:
        21px;

    color:
        #064e3b;

    font-weight:
        800;

    letter-spacing:
        .5px;

}


/*
|--------------------------------------------------------------------------
| FOOTER ACTIONS
|--------------------------------------------------------------------------
*/

.bottom-actions {

    background:
        #fafafa;

    border-top:
        1px solid #e5e7eb;

    padding:
        20px 30px;

    display:
        flex;

    justify-content:
        space-between;

    align-items:
        center;

    gap:
        15px;

}


.application-id {

    color:
        #64748b;

    font-size:
        12px;

}


.action-group {

    display:
        flex;

    gap:
        9px;

}


.action-btn {

    display:
        inline-flex;

    align-items:
        center;

    gap:
        7px;

    padding:
        10px 16px;

    border-radius:
        9px;

    text-decoration:
        none;

    font-size:
        13px;

    font-weight:
        700;

}


.action-back {

    background:
        #f1f5f9;

    color:
        #475569;

}


.action-print {

    background:
        #064e3b;

    color:
        white;

}


.action-btn:hover {

    transform:
        translateY(-1px);

}


/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media (max-width: 768px) {

    .header-content {

        flex-direction:
            column;

        align-items:
            flex-start;

    }


    .profile-top {

        flex-direction:
            column;

        align-items:
            flex-start;

    }


    .status-badge {

        position:
            static;

        align-self:
            flex-start;

        margin-top:
            5px;

    }


    .student-name {

        font-size:
            24px;

    }


    .info-grid {

        grid-template-columns:
            1fr;

    }


    .bottom-actions {

        flex-direction:
            column;

        align-items:
            stretch;

    }


    .action-group {

        width:
            100%;

        flex-direction:
            column;

    }


    .action-btn {

        justify-content:
            center;

    }

}

</style>

</head>


<body>


<div class="page-wrapper">


<!-- ==========================================================
     HEADER
     ========================================================== -->

<div class="page-header">

    <div class="header-content">


        <div class="brand">


            <img
                src="../../assets/images/logo.png"
                class="logo"
                alt="PSFP Logo"
                onerror="this.style.display='none';"
            >


            <div>

                <h1>

                    Admission Details

                </h1>


                <p>

                    Premier Science Foundation Programme
                    &nbsp; • &nbsp;
                    Building Future Scientists

                </p>

            </div>


        </div>



        <div class="header-actions">


            <a
                href="index.php"
                class="header-btn back-btn"
            >

                <i class="fas fa-arrow-left"></i>

                Back

            </a>


            <a
                href="print.php?id=<?= (int)$student['id'] ?>"
                class="header-btn print-btn"
                target="_blank"
            >

                <i class="fas fa-print"></i>

                Print Admission

            </a>


        </div>


    </div>

</div>



<!-- ==========================================================
     PROFILE CARD
     ========================================================== -->

<div class="profile-card">


    <div class="profile-top">


        <!-- PASSPORT -->

        <div class="passport-wrapper">


            <?php if (
                $passport !== '' &&
                file_exists($passport_file)
            ): ?>


                <img
                    src="<?= h($passport_path) ?>"
                    class="passport"
                    alt="Student Passport"
                >


            <?php else: ?>


                <div class="no-photo">

                    <i
                        class="fas fa-user fa-3x"
                    ></i>

                    <br><br>

                    No Passport Photo

                </div>


            <?php endif; ?>


        </div>



        <!-- PROFILE INFO -->

        <div class="profile-info">


            <div class="admission-label">

                ADMITTED STUDENT

            </div>


            <h2 class="student-name">

                <?= h(
                    $student['fullname']
                ) ?>

            </h2>


            <div class="profile-meta">


                <div>

                    <strong>
                        Admission No:
                    </strong>

                    <?= h(
                        $student['admission_no']
                    ) ?>

                </div>


                <div>

                    <strong>
                        Gender:
                    </strong>

                    <?= h(
                        $student['gender'] ??
                        'N/A'
                    ) ?>

                </div>


                <div>

                    <strong>
                        Class:
                    </strong>

                    <?= h(
                        $student['class'] ??
                        'N/A'
                    ) ?>

                </div>


            </div>


        </div>



        <!-- STATUS -->

        <?php if (
            $status === 'active'
        ): ?>


            <span class="status-badge status-active">

                <i class="fas fa-circle-check"></i>

                ACTIVE

            </span>


        <?php elseif (
            $status === 'inactive'
        ): ?>


            <span class="status-badge status-inactive">

                <i class="fas fa-circle-xmark"></i>

                INACTIVE

            </span>


        <?php else: ?>


            <span class="status-badge status-other">

                <?= h(
                    strtoupper(
                        $student['status'] ??
                        'N/A'
                    )
                ) ?>

            </span>


        <?php endif; ?>


    </div>



    <!-- ======================================================
         CONTENT
         ====================================================== -->

    <div class="content">



        <!-- ==================================================
             ADMISSION INFORMATION
             ================================================== -->

        <div class="section">


            <div class="section-title">

                <i class="fas fa-graduation-cap"></i>

                Admission Information

            </div>


            <div class="admission-box">


                <div class="admission-box-title">

                    <i class="fas fa-certificate"></i>

                    Official Admission

                </div>


                <div class="info-grid">


                    <div>

                        <span class="info-label">

                            Admission Number

                        </span>


                        <div class="admission-number">

                            <?= h(
                                $student['admission_no']
                            ) ?>

                        </div>

                    </div>


                    <div>

                        <span class="info-label">

                            Admission Date

                        </span>


                        <div class="info-value">

                            <?= formatDate(
                                $student['created_at']
                            ) ?>

                        </div>

                    </div>


                </div>


            </div>


        </div>



        <!-- ==================================================
             PERSONAL INFORMATION
             ================================================== -->

        <div class="section">


            <div class="section-title">

                <i class="fas fa-user"></i>

                Personal Information

            </div>


            <div class="info-grid">


                <div class="info-item">

                    <span class="info-label">

                        Full Name

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['fullname']
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Gender

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['gender'] ??
                            'N/A'
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Date of Birth

                    </span>


                    <div class="info-value">

                        <?= formatDate(
                            $student['dob'] ??
                            null
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Age

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['age'] ??
                            'N/A'
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Phone

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['phone'] ??
                            'N/A'
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Email

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['email'] ??
                            'N/A'
                        ) ?>

                    </div>

                </div>


            </div>


        </div>



        <!-- ==================================================
             ACADEMIC INFORMATION
             ================================================== -->

        <div class="section">


            <div class="section-title">

                <i class="fas fa-school"></i>

                Academic Information

            </div>


            <div class="info-grid">


                <div class="info-item">

                    <span class="info-label">

                        Previous School

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['school'] ??
                            'N/A'
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Current Class

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['class'] ??
                            'N/A'
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Science Career

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['science_career'] ??
                            'N/A'
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Student Status

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['status'] ??
                            'N/A'
                        ) ?>

                    </div>

                </div>


            </div>


        </div>



        <!-- ==================================================
             ADDRESS
             ================================================== -->

        <div class="section">


            <div class="section-title">

                <i class="fas fa-location-dot"></i>

                Address Information

            </div>


            <div class="info-grid">


                <div class="info-item">

                    <span class="info-label">

                        Student Address

                    </span>


                    <div class="info-value">

                        <?= nl2br(
                            h(
                                $student['address'] ??
                                'N/A'
                            )
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Parent / Guardian Address

                    </span>


                    <div class="info-value">

                        <?= nl2br(
                            h(
                                $student['parent_address'] ??
                                'N/A'
                            )
                        ) ?>

                    </div>

                </div>


            </div>


        </div>



        <!-- ==================================================
             PARENT INFORMATION
             ================================================== -->

        <div class="section">


            <div class="section-title">

                <i class="fas fa-users"></i>

                Parent / Guardian Information

            </div>


            <div class="info-grid">


                <div class="info-item">

                    <span class="info-label">

                        Parent / Guardian Name

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['parent_name'] ??
                            'N/A'
                        ) ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Parent Phone

                    </span>


                    <div class="info-value">

                        <?= h(
                            $student['parent_phone'] ??
                            'N/A'
                        ) ?>

                    </div>

                </div>


            </div>


        </div>



        <!-- ==================================================
             MEDICAL INFORMATION
             ================================================== -->

        <?php if (
            !empty(
                trim(
                    $student['medical_info'] ??
                    ''
                )
            )
        ): ?>


            <div class="section">


                <div class="section-title">

                    <i class="fas fa-heart-pulse"></i>

                    Medical Information

                </div>


                <div class="text-box">

                    <?= nl2br(
                        h(
                            $student['medical_info']
                        )
                    ) ?>

                </div>


            </div>


        <?php endif; ?>



        <!-- ==================================================
             RECORD INFORMATION
             ================================================== -->

        <div class="section">


            <div class="section-title">

                <i class="fas fa-clock-rotate-left"></i>

                Student Record

            </div>


            <div class="info-grid">


                <div class="info-item">

                    <span class="info-label">

                        Student ID

                    </span>


                    <div class="info-value">

                        #<?= (int)$student['id'] ?>

                    </div>

                </div>


                <div class="info-item">

                    <span class="info-label">

                        Record Created

                    </span>


                    <div class="info-value">

                        <?= formatDate(
                            $student['created_at']
                        ) ?>

                    </div>

                </div>


            </div>


        </div>


    </div>



    <!-- ======================================================
         BOTTOM ACTIONS
         ====================================================== -->

    <div class="bottom-actions">


        <div class="application-id">

            Student ID:

            <strong>

                #<?= (int)$student['id'] ?>

            </strong>

            &nbsp; • &nbsp;

            Admission:

            <strong>

                <?= h(
                    $student['admission_no']
                ) ?>

            </strong>

        </div>


        <div class="action-group">


            <a
                href="index.php"
                class="action-btn action-back"
            >

                <i class="fas fa-arrow-left"></i>

                Back to Admissions

            </a>


            <a
                href="print.php?id=<?= (int)$student['id'] ?>"
                class="action-btn action-print"
                target="_blank"
            >

                <i class="fas fa-print"></i>

                Print Admission Letter

            </a>


        </div>


    </div>


</div>


</div>


</body>

</html>
```
