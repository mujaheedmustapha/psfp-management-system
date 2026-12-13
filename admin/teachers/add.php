<?php

// =====================================================
// CONFIG & AUTH
// =====================================================

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// VARIABLES
// =====================================================

$errors = [];

$fullname = '';
$gender = '';
$phone = '';
$email = '';
$qualification = '';
$specialization = '';


// =====================================================
// GENERATE STAFF NUMBER
// =====================================================

$nextIdStmt = $pdo->query("
    SELECT AUTO_INCREMENT
    FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'teachers'
");

$nextId = $nextIdStmt->fetchColumn();

if (!$nextId) {
    $nextId = 1;
}

$staffNo = 'PSFP-T-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);


// =====================================================
// FORM SUBMISSION
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    // -------------------------------------------------
    // GET FORM VALUES
    // -------------------------------------------------

    $fullname = trim($_POST['fullname'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';


    // -------------------------------------------------
    // VALIDATION
    // -------------------------------------------------

    if ($fullname === '') {

        $errors[] = 'Teacher full name is required.';

    }


    if ($gender === '') {

        $errors[] = 'Please select gender.';

    }


    if ($phone === '') {

        $errors[] = 'Phone number is required.';

    }


    if ($qualification === '') {

        $errors[] = 'Qualification is required.';

    }


    if ($specialization === '') {

        $errors[] = 'Specialization is required.';

    }


    if ($password === '') {

        $errors[] = 'Password is required.';

    }


    if ($password !== $confirmPassword) {

        $errors[] = 'Passwords do not match.';

    }


    // -------------------------------------------------
    // EMAIL VALIDATION
    // -------------------------------------------------

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors[] = 'Please enter a valid email address.';

    }


    // -------------------------------------------------
    // CHECK STAFF NUMBER
    // -------------------------------------------------

    $checkStaff = $pdo->prepare("
        SELECT id
        FROM teachers
        WHERE staff_no = ?
        LIMIT 1
    ");

    $checkStaff->execute([$staffNo]);

    if ($checkStaff->fetch()) {

        $errors[] = 'Staff number already exists. Please try again.';

    }


    // -------------------------------------------------
    // CHECK PHONE
    // -------------------------------------------------

    if ($phone !== '') {

        $checkPhone = $pdo->prepare("
            SELECT id
            FROM teachers
            WHERE phone = ?
            LIMIT 1
        ");

        $checkPhone->execute([$phone]);

        if ($checkPhone->fetch()) {

            $errors[] = 'This phone number is already registered.';

        }

    }


    // -------------------------------------------------
    // CHECK EMAIL
    // -------------------------------------------------

    if ($email !== '') {

        $checkEmail = $pdo->prepare("
            SELECT id
            FROM teachers
            WHERE email = ?
            LIMIT 1
        ");

        $checkEmail->execute([$email]);

        if ($checkEmail->fetch()) {

            $errors[] = 'This email address is already registered.';

        }

    }


    // =================================================
    // PHOTO UPLOAD
    // =================================================

    $passportName = null;


    if (
        isset($_FILES['passport']) &&
        $_FILES['passport']['error'] !== UPLOAD_ERR_NO_FILE
    ) {


        if ($_FILES['passport']['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'There was a problem uploading the teacher photo.';

        } else {


            $allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];


            $fileType = mime_content_type(
                $_FILES['passport']['tmp_name']
            );


            if (!in_array($fileType, $allowedTypes, true)) {

                $errors[] = 'Photo must be JPG, PNG or WEBP.';

            }


            if ($_FILES['passport']['size'] > 2 * 1024 * 1024) {

                $errors[] = 'Photo size must not exceed 2MB.';

            }


            if (empty($errors)) {


                $extension = strtolower(
                    pathinfo(
                        $_FILES['passport']['name'],
                        PATHINFO_EXTENSION
                    )
                );


                $passportName =
                    'teacher_' .
                    time() .
                    '_' .
                    bin2hex(random_bytes(4)) .
                    '.' .
                    $extension;


                $uploadDirectory =
                    __DIR__ .
                    '/../../assets/images/uploads/';


                if (!is_dir($uploadDirectory)) {

                    mkdir(
                        $uploadDirectory,
                        0755,
                        true
                    );

                }


                $uploadPath =
                    $uploadDirectory .
                    $passportName;


                if (
                    !move_uploaded_file(
                        $_FILES['passport']['tmp_name'],
                        $uploadPath
                    )
                ) {

                    $errors[] =
                        'Unable to save the teacher photo.';

                    $passportName = null;

                }

            }

        }

    }


    // =================================================
    // INSERT TEACHER
    // =================================================

    if (empty($errors)) {


        try {


            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            $stmt = $pdo->prepare("
                INSERT INTO teachers (
                    staff_no,
                    fullname,
                    gender,
                    phone,
                    email,
                    qualification,
                    specialization,
                    passport,
                    password,
                    status
                )

                VALUES (
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    1
                )
            ");


            $stmt->execute([

                $staffNo,
                $fullname,
                $gender,
                $phone,
                $email !== '' ? $email : null,
                $qualification,
                $specialization,
                $passportName,
                $hashedPassword

            ]);


            // Redirect after successful registration

            header(
                "Location: index.php?success=" .
                urlencode(
                    "Teacher registered successfully. Staff No: " .
                    $staffNo
                )
            );

            exit;


        } catch (PDOException $e) {


            // Remove uploaded photo if database insertion fails

            if (
                $passportName &&
                file_exists(
                    __DIR__ .
                    '/../../assets/images/uploads/' .
                    $passportName
                )
            ) {

                unlink(
                    __DIR__ .
                    '/../../assets/images/uploads/' .
                    $passportName
                );

            }


            $errors[] =
                'Unable to register teacher. Please try again.';

        }

    }

}


// =====================================================
// HEADER
// =====================================================

require_once "../../includes/admin_header.php";

require_once "../../includes/admin_sidebar.php";

require_once "../../includes/admin_topbar.php";

?>



<!-- =====================================================
     MAIN CONTENT
====================================================== -->

<div class="container-fluid">


    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">


        <div>

            <h2 class="fw-bold">

                <i class="fas fa-user-plus text-success"></i>

                Add Teacher

            </h2>

            <p class="text-muted mb-0">

                Register a new PSFP teacher

            </p>

        </div>


        <a
            href="index.php"
            class="btn btn-secondary"
        >

            <i class="fas fa-arrow-left"></i>

            Back to Teachers

        </a>


    </div>



    <!-- ERRORS -->

    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">

            <h6 class="fw-bold">

                Please correct the following:

            </h6>


            <ul class="mb-0">

                <?php foreach ($errors as $error): ?>

                    <li>

                        <?= htmlspecialchars($error) ?>

                    </li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>



    <!-- FORM -->

    <div class="card shadow-sm">


        <div class="card-header">

            <h5 class="mb-0">

                <i class="fas fa-chalkboard-teacher text-success"></i>

                Teacher Information

            </h5>

        </div>


        <div class="card-body">


            <form
                method="POST"
                enctype="multipart/form-data"
            >


                <div class="row g-4">


                    <!-- =========================
                         STAFF NUMBER
                    ========================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Staff Number

                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="<?= htmlspecialchars($staffNo) ?>"
                            readonly
                        >

                        <small class="text-muted">

                            Staff number is generated automatically.

                        </small>

                    </div>



                    <!-- =========================
                         FULL NAME
                    ========================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Full Name
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="fullname"
                            class="form-control"
                            placeholder="Enter teacher full name"
                            value="<?= htmlspecialchars($fullname) ?>"
                            required
                        >

                    </div>



                    <!-- =========================
                         GENDER
                    ========================== -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Gender
                            <span class="text-danger">*</span>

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
                                <?= $gender === 'Male' ? 'selected' : '' ?>
                            >

                                Male

                            </option>


                            <option
                                value="Female"
                                <?= $gender === 'Female' ? 'selected' : '' ?>
                            >

                                Female

                            </option>

                        </select>

                    </div>



                    <!-- =========================
                         PHONE
                    ========================== -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Phone
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            placeholder="08012345678"
                            value="<?= htmlspecialchars($phone) ?>"
                            required
                        >

                    </div>



                    <!-- =========================
                         EMAIL
                    ========================== -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Email

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="teacher@example.com"
                            value="<?= htmlspecialchars($email) ?>"
                        >

                    </div>



                    <!-- =========================
                         QUALIFICATION
                    ========================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Qualification
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="qualification"
                            class="form-control"
                            placeholder="e.g. NCE, B.Sc, B.Ed"
                            value="<?= htmlspecialchars($qualification) ?>"
                            required
                        >

                    </div>



                    <!-- =========================
                         SPECIALIZATION
                    ========================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Specialization
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="specialization"
                            class="form-control"
                            placeholder="e.g. Chemistry, Biology, Mathematics"
                            value="<?= htmlspecialchars($specialization) ?>"
                            required
                        >

                    </div>



                    <!-- =========================
                         PHOTO
                    ========================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Teacher Photo

                        </label>

                        <input
                            type="file"
                            name="passport"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-muted">

                            JPG, PNG or WEBP. Maximum 2MB.

                        </small>

                    </div>



                    <!-- =========================
                         PASSWORD
                    ========================== -->

                    <div class="col-md-3">

                        <label class="form-label fw-semibold">

                            Password
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Password"
                            required
                        >

                    </div>



                    <!-- =========================
                         CONFIRM PASSWORD
                    ========================== -->

                    <div class="col-md-3">

                        <label class="form-label fw-semibold">

                            Confirm Password
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="password"
                            name="confirm_password"
                            class="form-control"
                            placeholder="Confirm password"
                            required
                        >

                    </div>


                </div>



                <hr class="my-4">



                <!-- BUTTONS -->

                <div class="d-flex gap-2">


                    <button
                        type="submit"
                        class="btn btn-success"
                    >

                        <i class="fas fa-save"></i>

                        Register Teacher

                    </button>


                    <a
                        href="index.php"
                        class="btn btn-secondary"
                    >

                        Cancel

                    </a>


                </div>


            </form>

        </div>

    </div>


</div>



<?php require_once "../../includes/admin_footer.php"; ?>