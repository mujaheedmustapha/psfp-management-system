<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// GET TEACHER ID
// =====================================================

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}


// =====================================================
// GET TEACHER
// =====================================================

$stmt = $pdo->prepare("
    SELECT *
    FROM teachers
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$teacher = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$teacher) {

    header(
        "Location: index.php?error=" .
        urlencode("Teacher not found.")
    );

    exit;
}


// =====================================================
// VARIABLES
// =====================================================

$fullname = $teacher['fullname'] ?? '';
$gender = $teacher['gender'] ?? '';
$phone = $teacher['phone'] ?? '';
$email = $teacher['email'] ?? '';
$qualification = $teacher['qualification'] ?? '';
$specialization = $teacher['specialization'] ?? '';
$status = isset($teacher['status'])
    ? (int)$teacher['status']
    : 1;

$errors = [];


// =====================================================
// FORM SUBMISSION
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $fullname = trim($_POST['fullname'] ?? '');

    $gender = trim($_POST['gender'] ?? '');

    $phone = trim($_POST['phone'] ?? '');

    $email = trim($_POST['email'] ?? '');

    $qualification =
        trim($_POST['qualification'] ?? '');

    $specialization =
        trim($_POST['specialization'] ?? '');

    $status =
        isset($_POST['status'])
        ? (int)$_POST['status']
        : 1;

    $password =
        $_POST['password'] ?? '';

    $confirmPassword =
        $_POST['confirm_password'] ?? '';


    // =================================================
    // VALIDATION
    // =================================================

    if ($fullname === '') {

        $errors[] =
            "Teacher full name is required.";

    }


    if ($gender === '') {

        $errors[] =
            "Please select gender.";

    }


    if ($phone === '') {

        $errors[] =
            "Phone number is required.";

    }


    if ($qualification === '') {

        $errors[] =
            "Qualification is required.";

    }


    if ($specialization === '') {

        $errors[] =
            "Specialization is required.";

    }


    // =================================================
    // EMAIL VALIDATION
    // =================================================

    if (
        $email !== '' &&
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $errors[] =
            "Please enter a valid email address.";

    }


    // =================================================
    // CHECK PHONE
    // =================================================

    if ($phone !== '') {

        $checkPhone = $pdo->prepare("
            SELECT id
            FROM teachers
            WHERE phone = ?
            AND id != ?
            LIMIT 1
        ");

        $checkPhone->execute([
            $phone,
            $id
        ]);

        if ($checkPhone->fetch()) {

            $errors[] =
                "This phone number is already used by another teacher.";

        }

    }


    // =================================================
    // CHECK EMAIL
    // =================================================

    if ($email !== '') {

        $checkEmail = $pdo->prepare("
            SELECT id
            FROM teachers
            WHERE email = ?
            AND id != ?
            LIMIT 1
        ");

        $checkEmail->execute([
            $email,
            $id
        ]);

        if ($checkEmail->fetch()) {

            $errors[] =
                "This email address is already used by another teacher.";

        }

    }


    // =================================================
    // PASSWORD VALIDATION
    // =================================================

    if ($password !== '') {

        if ($password !== $confirmPassword) {

            $errors[] =
                "Passwords do not match.";

        }

    }


    // =================================================
    // PHOTO
    // =================================================

    $newPassportName =
        $teacher['passport'] ?? null;


    if (
        isset($_FILES['passport']) &&
        $_FILES['passport']['error']
        !== UPLOAD_ERR_NO_FILE
    ) {


        if (
            $_FILES['passport']['error']
            !== UPLOAD_ERR_OK
        ) {

            $errors[] =
                "There was a problem uploading the photo.";

        } else {


            $allowedTypes = [

                'image/jpeg',
                'image/png',
                'image/webp'

            ];


            $fileType =
                mime_content_type(
                    $_FILES['passport']['tmp_name']
                );


            if (
                !in_array(
                    $fileType,
                    $allowedTypes,
                    true
                )
            ) {

                $errors[] =
                    "Photo must be JPG, PNG or WEBP.";

            }


            if (
                $_FILES['passport']['size']
                > 2 * 1024 * 1024
            ) {

                $errors[] =
                    "Photo size must not exceed 2MB.";

            }


            if (empty($errors)) {


                $extension =
                    strtolower(
                        pathinfo(
                            $_FILES['passport']['name'],
                            PATHINFO_EXTENSION
                        )
                    );


                $newPassportName =
                    'teacher_' .
                    time() .
                    '_' .
                    bin2hex(
                        random_bytes(4)
                    ) .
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
                    $newPassportName;


                if (
                    !move_uploaded_file(
                        $_FILES['passport']['tmp_name'],
                        $uploadPath
                    )
                ) {

                    $errors[] =
                        "Unable to save the new photo.";

                    $newPassportName =
                        $teacher['passport'] ?? null;

                }

            }

        }

    }


    // =================================================
    // UPDATE DATABASE
    // =================================================

    if (empty($errors)) {


        try {


            // -----------------------------------------
            // PASSWORD INCLUDED
            // -----------------------------------------

            if ($password !== '') {


                $hashedPassword =
                    password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );


                $update = $pdo->prepare("
                    UPDATE teachers

                    SET
                        fullname = ?,
                        gender = ?,
                        phone = ?,
                        email = ?,
                        qualification = ?,
                        specialization = ?,
                        passport = ?,
                        password = ?,
                        status = ?

                    WHERE id = ?
                ");


                $update->execute([

                    $fullname,
                    $gender,
                    $phone,
                    $email !== ''
                        ? $email
                        : null,
                    $qualification,
                    $specialization,
                    $newPassportName,
                    $hashedPassword,
                    $status,
                    $id

                ]);

            }


            // -----------------------------------------
            // PASSWORD NOT CHANGED
            // -----------------------------------------

            else {


                $update = $pdo->prepare("
                    UPDATE teachers

                    SET
                        fullname = ?,
                        gender = ?,
                        phone = ?,
                        email = ?,
                        qualification = ?,
                        specialization = ?,
                        passport = ?,
                        status = ?

                    WHERE id = ?
                ");


                $update->execute([

                    $fullname,
                    $gender,
                    $phone,
                    $email !== ''
                        ? $email
                        : null,
                    $qualification,
                    $specialization,
                    $newPassportName,
                    $status,
                    $id

                ]);

            }


            // =================================================
            // DELETE OLD PHOTO
            // =================================================

            if (
                !empty($newPassportName) &&
                $newPassportName !==
                ($teacher['passport'] ?? '')
            ) {


                $oldPhoto =
                    __DIR__ .
                    '/../../assets/images/uploads/' .
                    $teacher['passport'];


                if (
                    !empty($teacher['passport']) &&
                    file_exists($oldPhoto)
                ) {

                    unlink($oldPhoto);

                }

            }


            // =================================================
            // SUCCESS
            // =================================================

            header(
                "Location: view.php?id=" .
                $id .
                "&success=" .
                urlencode(
                    "Teacher information updated successfully."
                )
            );

            exit;


        } catch (PDOException $e) {


            // Delete new photo if update fails

            if (
                !empty($newPassportName) &&
                $newPassportName !==
                ($teacher['passport'] ?? '')
            ) {


                $newPhoto =
                    __DIR__ .
                    '/../../assets/images/uploads/' .
                    $newPassportName;


                if (file_exists($newPhoto)) {

                    unlink($newPhoto);

                }

            }


            $errors[] =
                "Unable to update teacher. Please try again.";

        }

    }

}


// =====================================================
// PHOTO
// =====================================================

$photo =
    BASE_URL .
    "assets/images/default_teacher.png";


if (!empty($teacher['passport'])) {

    $photo =
        BASE_URL .
        "assets/images/uploads/" .
        $teacher['passport'];

}


// =====================================================
// HEADER
// =====================================================

require_once "../../includes/admin_header.php";

require_once "../../includes/admin_sidebar.php";

require_once "../../includes/admin_topbar.php";

?>


<div class="container-fluid">


    <!-- =================================================
         PAGE HEADER
    ================================================== -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                <i class="fas fa-user-edit text-success"></i>

                Edit Teacher

            </h2>

            <p class="text-muted mb-0">

                Update teacher information

            </p>

        </div>


        <a
            href="view.php?id=<?= (int)$teacher['id'] ?>"
            class="btn btn-secondary"
        >

            <i class="fas fa-arrow-left"></i>

            Back to Profile

        </a>

    </div>



    <!-- =================================================
         ERRORS
    ================================================== -->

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



    <!-- =================================================
         FORM CARD
    ================================================== -->

    <div class="card shadow-sm border-0">

        <div class="card-header bg-success text-white">

            <h5 class="mb-0">

                <i class="fas fa-chalkboard-teacher"></i>

                Teacher Information

            </h5>

        </div>


        <div class="card-body">


            <form
                method="POST"
                enctype="multipart/form-data"
            >


                <div class="row g-4">


                    <!-- =================================
                         CURRENT PHOTO
                    ================================== -->

                    <div class="col-12 text-center">

                        <img
                            src="<?= htmlspecialchars($photo) ?>"
                            alt="Teacher Photo"
                            width="130"
                            height="130"
                            class="rounded-circle border border-4 border-success"
                            style="object-fit: cover;"
                            onerror="
                                this.src='<?= BASE_URL ?>assets/images/default_teacher.png';
                            "
                        >

                        <div class="mt-2 text-muted">

                            Current Photo

                        </div>

                    </div>



                    <!-- =================================
                         STAFF NUMBER
                    ================================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Staff Number

                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $teacher['staff_no']
                            ) ?>"
                            readonly
                        >

                    </div>



                    <!-- =================================
                         FULL NAME
                    ================================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Full Name
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="fullname"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $fullname
                            ) ?>"
                            required
                        >

                    </div>



                    <!-- =================================
                         GENDER
                    ================================== -->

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
                                <?= $gender === 'Male'
                                    ? 'selected'
                                    : '' ?>
                            >

                                Male

                            </option>

                            <option
                                value="Female"
                                <?= $gender === 'Female'
                                    ? 'selected'
                                    : '' ?>
                            >

                                Female

                            </option>

                        </select>

                    </div>



                    <!-- =================================
                         PHONE
                    ================================== -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Phone
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $phone
                            ) ?>"
                            required
                        >

                    </div>



                    <!-- =================================
                         EMAIL
                    ================================== -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Email

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $email
                            ) ?>"
                        >

                    </div>



                    <!-- =================================
                         QUALIFICATION
                    ================================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Qualification
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="qualification"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $qualification
                            ) ?>"
                            required
                        >

                    </div>



                    <!-- =================================
                         SPECIALIZATION
                    ================================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Specialization
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="specialization"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $specialization
                            ) ?>"
                            required
                        >

                    </div>



                    <!-- =================================
                         NEW PHOTO
                    ================================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Change Photo

                        </label>

                        <input
                            type="file"
                            name="passport"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-muted">

                            Leave empty to keep current photo.
                            Maximum 2MB.

                        </small>

                    </div>



                    <!-- =================================
                         STATUS
                    ================================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Status

                        </label>

                        <select
                            name="status"
                            class="form-select"
                        >

                            <option
                                value="1"
                                <?= $status === 1
                                    ? 'selected'
                                    : '' ?>
                            >

                                Active

                            </option>

                            <option
                                value="0"
                                <?= $status === 0
                                    ? 'selected'
                                    : '' ?>
                            >

                                Inactive

                            </option>

                        </select>

                    </div>



                    <!-- =================================
                         PASSWORD
                    ================================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            New Password

                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Leave empty to keep current password"
                        >

                        <small class="text-muted">

                            Only fill this if you want to change the password.

                        </small>

                    </div>



                    <!-- =================================
                         CONFIRM PASSWORD
                    ================================== -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Confirm New Password

                        </label>

                        <input
                            type="password"
                            name="confirm_password"
                            class="form-control"
                            placeholder="Repeat new password"
                        >

                    </div>


                </div>



                <hr class="my-4">



                <!-- =================================
                     BUTTONS
                ================================== -->

                <div class="d-flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-success"
                    >

                        <i class="fas fa-save"></i>

                        Save Changes

                    </button>


                    <a
                        href="view.php?id=<?= (int)$teacher['id'] ?>"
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