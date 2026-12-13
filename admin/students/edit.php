<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";

$message = "";
$error = "";

/*
|--------------------------------------------------------------------------
| Check Student ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header("Location: index.php");
    exit();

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

if (!$student) {

    echo '
    <div class="container-fluid">
        <div class="alert alert-danger">
            Student not found.
        </div>
    </div>
    ';

    require_once "../../includes/admin_footer.php";
    exit();

}

/*
|--------------------------------------------------------------------------
| Update Student
|--------------------------------------------------------------------------
*/

if (isset($_POST['update'])) {

    $fullname = trim($_POST['fullname']);
    $gender = trim($_POST['gender']);
    $dob = trim($_POST['dob']);
    $age = trim($_POST['age']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    $school = trim($_POST['school']);
    $class = trim($_POST['class']);
    $science_career = trim($_POST['science_career']);
    $medical_info = trim($_POST['medical_info']);

    $parent_name = trim($_POST['parent_name']);
    $parent_phone = trim($_POST['parent_phone']);
    $parent_address = trim($_POST['parent_address']);

    $status = trim($_POST['status']);

    /*
    |--------------------------------------------------------------------------
    | Keep Existing Passport
    |--------------------------------------------------------------------------
    */

    $passport = $student['passport'];

    /*
    |--------------------------------------------------------------------------
    | Upload New Passport
    |--------------------------------------------------------------------------
    */

    if (
        isset($_FILES['passport']) &&
        $_FILES['passport']['error'] === UPLOAD_ERR_OK
    ) {

        $upload_dir = "../../uploads/students/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $allowed_types = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        $file_type = $_FILES['passport']['type'];

        if (!in_array($file_type, $allowed_types)) {

            $error = "Only JPG, PNG and WEBP images are allowed.";

        } else {

            $extension = strtolower(
                pathinfo(
                    $_FILES['passport']['name'],
                    PATHINFO_EXTENSION
                )
            );

            $new_filename =
                "student_" .
                $id .
                "_" .
                time() .
                "." .
                $extension;

            if (
                move_uploaded_file(
                    $_FILES['passport']['tmp_name'],
                    $upload_dir . $new_filename
                )
            ) {

                /*
                | Delete old passport
                */

                if (
                    !empty($student['passport']) &&
                    file_exists($upload_dir . $student['passport'])
                ) {

                    unlink($upload_dir . $student['passport']);

                }

                $passport = $new_filename;

            } else {

                $error = "Failed to upload passport.";

            }

        }

    }

    /*
    |--------------------------------------------------------------------------
    | Update Database
    |--------------------------------------------------------------------------
    */

    if ($error === "") {

        $update = $pdo->prepare("

            UPDATE students SET

                fullname = ?,
                gender = ?,
                dob = ?,
                age = ?,
                phone = ?,
                email = ?,
                address = ?,
                school = ?,
                class = ?,
                science_career = ?,
                medical_info = ?,
                parent_name = ?,
                parent_phone = ?,
                parent_address = ?,
                passport = ?,
                status = ?

            WHERE id = ?

        ");

        $success = $update->execute([

            $fullname,
            $gender,
            $dob,
            $age,
            $phone,
            $email,
            $address,
            $school,
            $class,
            $science_career,
            $medical_info,
            $parent_name,
            $parent_phone,
            $parent_address,
            $passport,
            $status,
            $id

        ]);

        if ($success) {

            $message = "Student information updated successfully.";

            /*
            | Reload updated student
            */

            $stmt = $pdo->prepare("
                SELECT *
                FROM students
                WHERE id = ?
                LIMIT 1
            ");

            $stmt->execute([$id]);

            $student = $stmt->fetch(PDO::FETCH_ASSOC);

        } else {

            $error = "Unable to update student information.";

        }

    }

}

?>
<div class="container-fluid">

    <!-- Page Header -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">
                <i class="fas fa-user-edit text-success"></i>
                Edit Student
            </h2>

            <p class="text-muted mb-0">
                Update student information
            </p>
        </div>

        <a href="view.php?id=<?= $student['id'] ?>"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>
            Back to Profile

        </a>

    </div>


    <!-- Success Message -->

    <?php if ($message != ""): ?>

        <div class="alert alert-success alert-dismissible fade show">

            <i class="fas fa-check-circle"></i>

            <?= htmlspecialchars($message) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>


    <!-- Error Message -->

    <?php if ($error != ""): ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="fas fa-exclamation-circle"></i>

            <?= htmlspecialchars($error) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>


    <!-- Edit Form -->

    <form method="POST"
          enctype="multipart/form-data">


        <!-- =========================
             STUDENT INFORMATION
        ========================== -->

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">

                    <i class="fas fa-user-graduate"></i>

                    Student Information

                </h5>

            </div>


            <div class="card-body">

                <div class="row">


                    <!-- Admission Number -->

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Admission Number
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="<?= htmlspecialchars($student['admission_no']) ?>"
                            readonly>

                    </div>


                    <!-- Full Name -->

                    <div class="col-md-8 mb-3">

                        <label class="form-label">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="fullname"
                            class="form-control"
                            value="<?= htmlspecialchars($student['fullname']) ?>"
                            required>

                    </div>


                    <!-- Gender -->

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Gender
                        </label>

                        <select
                            name="gender"
                            class="form-select"
                            required>

                            <option value="">
                                Select Gender
                            </option>

                            <option value="Male"
                                <?= $student['gender'] === 'Male' ? 'selected' : '' ?>>
                                Male
                            </option>

                            <option value="Female"
                                <?= $student['gender'] === 'Female' ? 'selected' : '' ?>>
                                Female
                            </option>

                        </select>

                    </div>


                    <!-- Date of Birth -->

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Date of Birth
                        </label>

                        <input
                            type="date"
                            name="dob"
                            id="dob"
                            class="form-control"
                            value="<?= htmlspecialchars($student['dob']) ?>"
                            required>

                    </div>


                    <!-- Age -->

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Age
                        </label>

                        <input
                            type="number"
                            name="age"
                            id="age"
                            class="form-control"
                            value="<?= htmlspecialchars($student['age']) ?>"
                            readonly>

                    </div>


                    <!-- Phone -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Phone Number
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="<?= htmlspecialchars($student['phone']) ?>">

                    </div>


                    <!-- Email -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($student['email']) ?>">

                    </div>


                    <!-- Address -->

                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Home Address
                        </label>

                        <textarea
                            name="address"
                            class="form-control"
                            rows="3"><?= htmlspecialchars($student['address']) ?></textarea>

                    </div>

                </div>

            </div>

        </div>



        <!-- =========================
             ACADEMIC INFORMATION
        ========================== -->

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">

                    <i class="fas fa-school"></i>

                    Academic Information

                </h5>

            </div>


            <div class="card-body">

                <div class="row">


                    <!-- School -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Current School
                        </label>

                        <input
                            type="text"
                            name="school"
                            class="form-control"
                            value="<?= htmlspecialchars($student['school']) ?>">

                    </div>


                    <!-- Class -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Class
                        </label>

                        <select
                            name="class"
                            class="form-select">

                            <option value="JSS3"
                                <?= $student['class'] === 'JSS3' ? 'selected' : '' ?>>
                                JSS3
                            </option>

                            <option value="SS1"
                                <?= $student['class'] === 'SS1' ? 'selected' : '' ?>>
                                SS1
                            </option>

                            <option value="SS2"
                                <?= $student['class'] === 'SS2' ? 'selected' : '' ?>>
                                SS2
                            </option>

                            <option value="SS3"
                                <?= $student['class'] === 'SS3' ? 'selected' : '' ?>>
                                SS3
                            </option>

                        </select>

                    </div>


                    <!-- Science Career -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Preferred Science Career
                        </label>

                        <select
                            name="science_career"
                            class="form-select">

                            <?php

                            $careers = [

                                "Medical Doctor",
                                "Nursing",
                                "Pharmacy",
                                "Medical Laboratory Science",
                                "Engineering",
                                "Computer Science",
                                "Biochemistry",
                                "Microbiology",
                                "Physics",
                                "Chemistry",
                                "Mathematics",
                                "Other"

                            ];

                            foreach ($careers as $career):

                            ?>

                                <option
                                    value="<?= htmlspecialchars($career) ?>"
                                    <?= $student['science_career'] === $career ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($career) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- Medical Information -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Medical Information
                        </label>

                        <input
                            type="text"
                            name="medical_info"
                            class="form-control"
                            value="<?= htmlspecialchars($student['medical_info']) ?>"
                            placeholder="Optional">

                    </div>

                </div>

            </div>

        </div>
        <!-- =========================
     PARENT / GUARDIAN
========================== -->

<div class="card shadow-sm mb-4">

    <div class="card-header bg-success text-white">

        <h5 class="mb-0">
            <i class="fas fa-users"></i>
            Parent / Guardian Information
        </h5>

    </div>

    <div class="card-body">

        <div class="row">

            <!-- Parent Name -->

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Parent / Guardian Name
                </label>

                <input
                    type="text"
                    name="parent_name"
                    class="form-control"
                    value="<?= htmlspecialchars($student['parent_name']) ?>"
                    required>

            </div>


            <!-- Parent Phone -->

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Parent Phone
                </label>

                <input
                    type="text"
                    name="parent_phone"
                    class="form-control"
                    value="<?= htmlspecialchars($student['parent_phone']) ?>"
                    required>

            </div>


            <!-- Parent Address -->

            <div class="col-md-12 mb-3">

                <label class="form-label">
                    Parent Address
                </label>

                <textarea
                    name="parent_address"
                    class="form-control"
                    rows="3"><?= htmlspecialchars($student['parent_address']) ?></textarea>

            </div>

        </div>

    </div>

</div>



<!-- =========================
     PASSPORT
========================== -->

<div class="card shadow-sm mb-4">

    <div class="card-header bg-success text-white">

        <h5 class="mb-0">

            <i class="fas fa-camera"></i>

            Passport Photograph

        </h5>

    </div>


    <div class="card-body">

        <div class="row align-items-center">

            <!-- Current Passport -->

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Current Passport
                </label>

                <div>

                    <?php

                    $passport_path =
                        "../../uploads/students/" .
                        $student['passport'];

                    if (
                        !empty($student['passport']) &&
                        file_exists($passport_path)
                    ):

                    ?>

                        <img
                            src="<?= $passport_path ?>"
                            width="150"
                            height="150"
                            style="
                                object-fit:cover;
                                border-radius:10px;
                                border:2px solid #ddd;
                            "
                            alt="Student Passport">

                    <?php else: ?>

                        <img
                            src="../../assets/images/default_student.png"
                            width="150"
                            height="150"
                            style="
                                object-fit:cover;
                                border-radius:10px;
                                border:2px solid #ddd;
                            "
                            alt="Default Student">

                    <?php endif; ?>

                </div>

            </div>


            <!-- New Passport -->

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Change Passport
                </label>

                <input
                    type="file"
                    name="passport"
                    id="passport"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp">

                <small class="text-muted">
                    JPG, PNG or WEBP only.
                </small>

                <div class="mt-3">

                    <img
                        id="newPassportPreview"
                        src="#"
                        width="120"
                        height="120"
                        style="
                            display:none;
                            object-fit:cover;
                            border-radius:10px;
                            border:2px solid #198754;
                        "
                        alt="New Passport Preview">

                </div>

            </div>

        </div>

    </div>

</div>



<!-- =========================
     ACCOUNT STATUS
========================== -->

<div class="card shadow-sm mb-4">

    <div class="card-header bg-success text-white">

        <h5 class="mb-0">

            <i class="fas fa-toggle-on"></i>

            Student Status

        </h5>

    </div>


    <div class="card-body">

        <div class="row">

            <div class="col-md-6">

                <label class="form-label">
                    Status
                </label>

                <select
                    name="status"
                    class="form-select"
                    required>

                    <option value="Active"
                        <?= $student['status'] === 'Active' ? 'selected' : '' ?>>
                        Active
                    </option>

                    <option value="Pending"
                        <?= $student['status'] === 'Pending' ? 'selected' : '' ?>>
                        Pending
                    </option>

                    <option value="Graduated"
                        <?= $student['status'] === 'Graduated' ? 'selected' : '' ?>>
                        Graduated
                    </option>

                    <option value="Inactive"
                        <?= $student['status'] === 'Inactive' ? 'selected' : '' ?>>
                        Inactive
                    </option>

                </select>

            </div>

        </div>

    </div>

</div>



<!-- =========================
     ACTION BUTTONS
========================== -->

<div class="card shadow-sm mb-5">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center">

            <a
                href="view.php?id=<?= $student['id'] ?>"
                class="btn btn-secondary">

                <i class="fas fa-times"></i>

                Cancel

            </a>


            <button
                type="submit"
                name="update"
                class="btn btn-success btn-lg">

                <i class="fas fa-save"></i>

                Update Student

            </button>

        </div>

    </div>

</div>


</form>


<script>

/* ==========================================
   AUTO AGE CALCULATION
========================================== */

const editDob = document.getElementById("dob");
const editAge = document.getElementById("age");

if (editDob && editAge) {

    editDob.addEventListener("change", function () {

        const birthDate = new Date(this.value);
        const today = new Date();

        let age =
            today.getFullYear() -
            birthDate.getFullYear();

        const month =
            today.getMonth() -
            birthDate.getMonth();

        if (
            month < 0 ||
            (
                month === 0 &&
                today.getDate() < birthDate.getDate()
            )
        ) {
            age--;
        }

        editAge.value = age;

    });

}


/* ==========================================
   NEW PASSPORT PREVIEW
========================================== */

const editPassport =
    document.getElementById("passport");

const newPassportPreview =
    document.getElementById("newPassportPreview");

if (editPassport) {

    editPassport.addEventListener("change", function () {

        const file = this.files[0];

        if (file) {

            const allowedTypes = [
                "image/jpeg",
                "image/png",
                "image/webp"
            ];

            if (!allowedTypes.includes(file.type)) {

                alert(
                    "Please select a JPG, PNG or WEBP image."
                );

                this.value = "";

                newPassportPreview.style.display = "none";

                return;

            }

            newPassportPreview.src =
                URL.createObjectURL(file);

            newPassportPreview.style.display =
                "block";

        }

    });

}

</script>


<?php require_once "../../includes/admin_footer.php"; ?>