```php
<?php

session_start();

require_once __DIR__ . '/config/database.php';

$error = "";
$success = false;
$application_no = "";


/*
|--------------------------------------------------------------------------
| GENERATE APPLICATION NUMBER
|--------------------------------------------------------------------------
*/

function generateApplicationNumber(PDO $pdo): string
{
    do {

        $number =
            'PSFP-' .
            date('Y') .
            '-' .
            strtoupper(
                substr(
                    str_shuffle(
                        'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'
                    ),
                    0,
                    6
                )
            );

        $stmt = $pdo->prepare("
            SELECT id
            FROM applications
            WHERE application_no = ?
            LIMIT 1
        ");

        $stmt->execute([$number]);

    } while ($stmt->fetch());

    return $number;
}


/*
|--------------------------------------------------------------------------
| SUBMIT APPLICATION
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname       = trim($_POST['fullname'] ?? '');
    $gender         = trim($_POST['gender'] ?? '');
    $dob            = trim($_POST['dob'] ?? '');
    $age            = (int) ($_POST['age'] ?? 0);
    $phone          = trim($_POST['phone'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $address        = trim($_POST['address'] ?? '');
    $school         = trim($_POST['school'] ?? '');
    $class          = trim($_POST['class'] ?? '');
    $science_career = trim($_POST['science_career'] ?? '');
    $medical_info   = trim($_POST['medical_info'] ?? '');
    $parent_name    = trim($_POST['parent_name'] ?? '');
    $parent_phone   = trim($_POST['parent_phone'] ?? '');
    $parent_address = trim($_POST['parent_address'] ?? '');

    $passport_name = null;


    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if ($fullname === '') {

        $error = "Please enter the applicant's full name.";

    } elseif ($gender === '') {

        $error = "Please select gender.";

    } elseif ($dob === '') {

        $error = "Please select date of birth.";

    } elseif ($phone === '') {

        $error = "Please enter phone number.";

    } elseif ($address === '') {

        $error = "Please enter residential address.";

    } elseif ($school === '') {

        $error = "Please enter school name.";

    } elseif ($class === '') {

        $error = "Please select class.";

    } elseif ($parent_name === '') {

        $error = "Please enter parent/guardian name.";

    } elseif ($parent_phone === '') {

        $error = "Please enter parent/guardian phone number.";

    }


    /*
    |--------------------------------------------------------------------------
    | PASSPORT UPLOAD
    |--------------------------------------------------------------------------
    */

    if ($error === '') {

        if (
            !isset($_FILES['passport']) ||
            $_FILES['passport']['error'] === UPLOAD_ERR_NO_FILE
        ) {

            $error = "Please upload the applicant's passport photograph.";

        } elseif (
            $_FILES['passport']['error'] !== UPLOAD_ERR_OK
        ) {

            $error = "There was a problem uploading the passport.";

        } else {

            $tmp_name = $_FILES['passport']['tmp_name'];

            $file_size = $_FILES['passport']['size'];

            /*
            |--------------------------------------------------------------------------
            | CHECK FILE TYPE
            |--------------------------------------------------------------------------
            */

            $allowed_types = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            $file_type = mime_content_type($tmp_name);

            if (!isset($allowed_types[$file_type])) {

                $error =
                    "Invalid passport format. Please upload JPG, PNG or WEBP.";

            } elseif ($file_size > 2 * 1024 * 1024) {

                $error =
                    "Passport image must not exceed 2MB.";

            } else {

                /*
                |--------------------------------------------------------------------------
                | CREATE APPLICATION UPLOAD FOLDER
                |--------------------------------------------------------------------------
                */

                $upload_dir =
                    __DIR__ .
                    '/uploads/applications/';

                if (!is_dir($upload_dir)) {

                    if (!mkdir($upload_dir, 0755, true)) {

                        $error =
                            "Unable to create application upload folder.";
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | GENERATE UNIQUE PASSPORT NAME
                |--------------------------------------------------------------------------
                */

                if ($error === '') {

                    $extension =
                        $allowed_types[$file_type];

                    $passport_name =
                        'application_' .
                        date('YmdHis') .
                        '_' .
                        bin2hex(
                            random_bytes(5)
                        ) .
                        '.' .
                        $extension;

                    $destination =
                        $upload_dir .
                        $passport_name;


                    /*
                    |--------------------------------------------------------------------------
                    | MOVE IMAGE
                    |--------------------------------------------------------------------------
                    */

                    if (
                        !move_uploaded_file(
                            $tmp_name,
                            $destination
                        )
                    ) {

                        $error =
                            "Unable to save passport image.";

                    }

                }

            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | SAVE APPLICATION
    |--------------------------------------------------------------------------
    */

    if ($error === '') {

        try {

            /*
            |--------------------------------------------------------------------------
            | CHECK DUPLICATE PENDING PHONE
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare("
                SELECT id
                FROM applications
                WHERE phone = ?
                AND status = 'Pending'
                LIMIT 1
            ");

            $stmt->execute([$phone]);

            if ($stmt->fetch()) {

                $error =
                    "An application with this phone number is already pending.";

            }


            /*
            |--------------------------------------------------------------------------
            | INSERT APPLICATION
            |--------------------------------------------------------------------------
            */

            if ($error === '') {

                $application_no =
                    generateApplicationNumber($pdo);


                $stmt = $pdo->prepare("

                    INSERT INTO applications (

                        student_id,
                        application_no,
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
                        status

                    ) VALUES (

                        NULL,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        'Pending'

                    )

                ");


                $stmt->execute([

                    $application_no,

                    $fullname,

                    $gender,

                    $dob,

                    $age > 0
                        ? $age
                        : null,

                    $phone,

                    $email !== ''
                        ? $email
                        : null,

                    $address,

                    $school,

                    $class,

                    $science_career !== ''
                        ? $science_career
                        : null,

                    $medical_info !== ''
                        ? $medical_info
                        : null,

                    $parent_name,

                    $parent_phone,

                    $parent_address !== ''
                        ? $parent_address
                        : null,

                    $passport_name

                ]);


                $success = true;

            }


        } catch (PDOException $e) {


            /*
            |--------------------------------------------------------------------------
            | DELETE IMAGE IF DATABASE INSERT FAILS
            |--------------------------------------------------------------------------
            */

            if (
                !empty($passport_name)
            ) {

                $uploaded_file =
                    __DIR__ .
                    '/uploads/applications/' .
                    $passport_name;

                if (
                    file_exists($uploaded_file)
                ) {

                    unlink($uploaded_file);

                }

            }


            $error =
                "Unable to submit application. Please try again.";

        }

    }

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
        Apply Now | PSFP
    </title>


    <!-- BOOTSTRAP -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            background: #f3f7f5;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            color: #222;

        }


        .topbar {

            background: #087443;

            color: white;

            padding: 18px 0;

            box-shadow:
                0 3px 12px
                rgba(0,0,0,.12);

        }


        .brand {

            display: flex;

            align-items: center;

            gap: 12px;

            color: white;

            text-decoration: none;

            font-weight: bold;

            font-size: 21px;

        }


        .brand img {

            width: 50px;

            height: 50px;

            object-fit: contain;

            background: white;

            border-radius: 50%;

            padding: 3px;

        }


        .hero {

            text-align: center;

            padding:
                35px
                15px
                20px;

        }


        .hero h1 {

            font-size: 30px;

            font-weight: 700;

            color: #087443;

            margin-bottom: 8px;

        }


        .hero p {

            color: #666;

            margin: 0;

        }


        .form-wrapper {

            max-width: 1050px;

            margin:
                0 auto
                50px;

            padding:
                0 15px;

        }


        .form-card {

            background: white;

            border-radius: 16px;

            box-shadow:
                0 5px 25px
                rgba(0,0,0,.07);

            overflow: hidden;

        }


        .section-header {

            background: #087443;

            color: white;

            padding:
                14px 20px;

            font-weight: bold;

            font-size: 17px;

        }


        .section-header i {

            margin-right: 8px;

        }


        .section-body {

            padding: 25px;

        }


        .form-label {

            font-weight: 600;

            font-size: 14px;

            margin-bottom: 7px;

        }


        .form-control,
        .form-select {

            min-height: 45px;

            border-radius: 7px;

            border:
                1px solid
                #d8dfdb;

        }


        .form-control:focus,
        .form-select:focus {

            border-color: #087443;

            box-shadow:
                0 0 0 .2rem
                rgba(8,116,67,.12);

        }


        textarea.form-control {

            min-height: 100px;

        }


        .passport-box {

            border:
                2px dashed
                #b9cfc4;

            border-radius: 10px;

            padding: 18px;

            text-align: center;

            background: #f8fbf9;

        }


        .passport-box i {

            font-size: 40px;

            color: #087443;

            margin-bottom: 10px;

        }


        .submit-area {

            padding: 25px;

            background: #f8faf9;

            border-top:
                1px solid
                #e5e9e7;

        }


        .submit-btn {

            width: 100%;

            border: none;

            background: #087443;

            color: white;

            padding: 14px;

            border-radius: 8px;

            font-size: 17px;

            font-weight: bold;

        }


        .submit-btn:hover {

            background: #065c35;

        }


        .success-box {

            max-width: 650px;

            margin:
                70px auto;

            background: white;

            border-radius: 18px;

            padding:
                45px 30px;

            text-align: center;

            box-shadow:
                0 5px 25px
                rgba(0,0,0,.08);

        }


        .success-icon {

            width: 80px;

            height: 80px;

            margin:
                0 auto 20px;

            border-radius: 50%;

            background: #e7f6ee;

            color: #087443;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 40px;

        }


        .application-number {

            display: inline-block;

            margin: 18px 0;

            padding:
                12px 20px;

            background: #e9f5ef;

            color: #087443;

            border:
                1px solid
                #b8dbc8;

            border-radius: 8px;

            font-size: 20px;

            font-weight: bold;

            letter-spacing: 1px;

        }


        .note {

            font-size: 14px;

            color: #666;

        }


        footer {

            text-align: center;

            padding: 25px;

            color: #777;

            font-size: 13px;

        }


        @media (max-width: 576px) {

            .hero h1 {

                font-size: 24px;

            }


            .section-body {

                padding: 18px;

            }


            .brand {

                font-size: 17px;

            }

        }

    </style>

</head>


<body>


<!-- =========================================================
     TOPBAR
========================================================= -->

<div class="topbar">

    <div class="container">

        <a
            href="index.php"
            class="brand"
        >

            <img
                src="assets/images/logo.png"
                alt="PSFP Logo"
                onerror="this.style.display='none';"
            >

            <span>

                Premier Science Foundation Programme

            </span>

        </a>

    </div>

</div>



<?php if ($success): ?>


<!-- =========================================================
     SUCCESS
========================================================= -->

<div class="container">

    <div class="success-box">

        <div class="success-icon">

            <i class="fas fa-check"></i>

        </div>


        <h2 class="text-success">

            Application Submitted Successfully!

        </h2>


        <p>

            Thank you for applying to the

            <strong>
                Premier Science Foundation Programme
            </strong>.

        </p>


        <p>

            Your application has been received and is
            currently awaiting administrative review.

        </p>


        <div class="application-number">

            <?= htmlspecialchars($application_no) ?>

        </div>


        <p class="note">

            <strong>
                Please save your Application Number.
            </strong>

            You will need it to check your application
            status later.

        </p>


        <a
            href="apply.php"
            class="btn btn-success px-4 mt-3"
        >

            <i class="fas fa-plus"></i>

            Submit Another Application

        </a>


        <a
            href="index.php"
            class="btn btn-outline-secondary px-4 mt-3"
        >

            Back to Home

        </a>

    </div>

</div>


<?php else: ?>


<!-- =========================================================
     HERO
========================================================= -->

<div class="hero">

    <h1>

        PSFP Admission Application

    </h1>


    <p>

        Complete the form below to apply for admission.

    </p>

</div>



<div class="form-wrapper">


    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <i class="fas fa-circle-exclamation"></i>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>



    <!-- =====================================================
         FORM
    ====================================================== -->

    <form
        method="POST"
        enctype="multipart/form-data"
        class="form-card"
    >


        <!-- PERSONAL INFORMATION -->

        <div class="section-header">

            <i class="fas fa-user"></i>

            Personal Information

        </div>


        <div class="section-body">

            <div class="row g-3">


                <div class="col-md-8">

                    <label class="form-label">
                        Full Name *
                    </label>

                    <input
                        type="text"
                        name="fullname"
                        class="form-control"
                        value="<?= htmlspecialchars(
                            $_POST['fullname'] ?? ''
                        ) ?>"
                        placeholder="Enter full name"
                        required
                    >

                </div>


                <div class="col-md-4">

                    <label class="form-label">
                        Gender *
                    </label>

                    <select
                        name="gender"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select Gender
                        </option>

                        <option
                            value="Male"
                            <?= (
                                ($_POST['gender'] ?? '')
                                === 'Male'
                            )
                                ? 'selected'
                                : '' ?>
                        >
                            Male
                        </option>

                        <option
                            value="Female"
                            <?= (
                                ($_POST['gender'] ?? '')
                                === 'Female'
                            )
                                ? 'selected'
                                : '' ?>
                        >
                            Female
                        </option>

                    </select>

                </div>


                <div class="col-md-4">

                    <label class="form-label">
                        Date of Birth *
                    </label>

                    <input
                        type="date"
                        name="dob"
                        class="form-control"
                        value="<?= htmlspecialchars(
                            $_POST['dob'] ?? ''
                        ) ?>"
                        required
                    >

                </div>


                <div class="col-md-2">

                    <label class="form-label">
                        Age
                    </label>

                    <input
                        type="number"
                        name="age"
                        class="form-control"
                        min="1"
                        max="100"
                        value="<?= htmlspecialchars(
                            $_POST['age'] ?? ''
                        ) ?>"
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Phone Number *
                    </label>

                    <input
                        type="tel"
                        name="phone"
                        class="form-control"
                        value="<?= htmlspecialchars(
                            $_POST['phone'] ?? ''
                        ) ?>"
                        placeholder="080XXXXXXXX"
                        required
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= htmlspecialchars(
                            $_POST['email'] ?? ''
                        ) ?>"
                        placeholder="example@email.com"
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        School *
                    </label>

                    <input
                        type="text"
                        name="school"
                        class="form-control"
                        value="<?= htmlspecialchars(
                            $_POST['school'] ?? ''
                        ) ?>"
                        placeholder="Current / Previous School"
                        required
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Applying Class *
                    </label>

                    <select
                        name="class"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select Class
                        </option>

                        <?php

                        $classes = [
                            'JSS3',
                            'SS1',
                            'SS2',
                            'SS3'
                        ];

                        foreach (
                            $classes
                            as
                            $class_option
                        ):

                        ?>

                            <option
                                value="<?= $class_option ?>"
                                <?= (
                                    ($_POST['class'] ?? '')
                                    === $class_option
                                )
                                    ? 'selected'
                                    : '' ?>
                            >

                                <?= $class_option ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="col-12">

                    <label class="form-label">
                        Residential Address *
                    </label>

                    <textarea
                        name="address"
                        class="form-control"
                        placeholder="Enter residential address"
                        required
                    ><?= htmlspecialchars(
                        $_POST['address'] ?? ''
                    ) ?></textarea>

                </div>

            </div>

        </div>



        <!-- SCIENCE -->

        <div class="section-header">

            <i class="fas fa-flask"></i>

            Science & Academic Information

        </div>


        <div class="section-body">

            <div class="row g-3">


                <div class="col-md-6">

                    <label class="form-label">

                        Preferred Science Career

                    </label>


                    <select
                        name="science_career"
                        class="form-select"
                    >

                        <option value="">
                            Select Career
                        </option>

                        <option value="Medical Doctor">
                            Medical Doctor
                        </option>

                        <option value="Nursing">
                            Nursing
                        </option>

                        <option value="Pharmacist">
                            Pharmacist
                        </option>

                        <option value="Medical Laboratory Science">
                            Medical Laboratory Science
                        </option>

                        <option value="Engineering">
                            Engineering
                        </option>

                        <option value="Computer Science">
                            Computer Science
                        </option>

                        <option value="Biochemistry">
                            Biochemistry
                        </option>

                        <option value="Microbiology">
                            Microbiology
                        </option>

                        <option value="Science Teacher">
                             Science Teacher
                        </option>

                        <option value="Other">
                            Other
                        </option>

                    </select>

                </div>



                <!-- PASSPORT -->

                <div class="col-md-6">

                    <label class="form-label">

                        Passport Photograph *

                    </label>


                    <div class="passport-box">

                        <i class="fas fa-camera"></i>


                        <input
                            type="file"
                            name="passport"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >


                        <small class="text-muted">

                            JPG, PNG or WEBP —
                            Maximum 2MB

                        </small>

                    </div>

                </div>



                <div class="col-12">

                    <label class="form-label">

                        Medical Information

                    </label>


                    <textarea
                        name="medical_info"
                        class="form-control"
                        placeholder="Any medical condition, allergy or important information (optional)"
                    ><?= htmlspecialchars(
                        $_POST['medical_info'] ?? ''
                    ) ?></textarea>

                </div>

            </div>

        </div>



        <!-- PARENT -->

        <div class="section-header">

            <i class="fas fa-users"></i>

            Parent / Guardian Information

        </div>


        <div class="section-body">

            <div class="row g-3">


                <div class="col-md-6">

                    <label class="form-label">

                        Parent / Guardian Name *

                    </label>


                    <input
                        type="text"
                        name="parent_name"
                        class="form-control"
                        value="<?= htmlspecialchars(
                            $_POST['parent_name'] ?? ''
                        ) ?>"
                        placeholder="Full name"
                        required
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">

                        Parent / Guardian Phone *

                    </label>


                    <input
                        type="tel"
                        name="parent_phone"
                        class="form-control"
                        value="<?= htmlspecialchars(
                            $_POST['parent_phone'] ?? ''
                        ) ?>"
                        placeholder="080XXXXXXXX"
                        required
                    >

                </div>


                <div class="col-12">

                    <label class="form-label">

                        Parent / Guardian Address

                    </label>


                    <textarea
                        name="parent_address"
                        class="form-control"
                        placeholder="Enter parent / guardian address"
                    ><?= htmlspecialchars(
                        $_POST['parent_address'] ?? ''
                    ) ?></textarea>

                </div>

            </div>

        </div>



        <!-- SUBMIT -->

        <div class="submit-area">


            <div class="alert alert-warning">

                <i class="fas fa-circle-info"></i>

                <strong>Important:</strong>

                Your application will first be reviewed
                by the PSFP administration.

                Admission will only be generated after
                your application has been approved.

            </div>


            <button
                type="submit"
                class="submit-btn"
            >

                <i class="fas fa-paper-plane"></i>

                Submit Application

            </button>

        </div>


    </form>

</div>


<?php endif; ?>



<footer>

    Premier Science Foundation Programme

    <br>

    <strong>
        Building Future Scientists
    </strong>

</footer>


</body>

</html>

