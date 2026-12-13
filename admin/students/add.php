<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";

$message = "";
$error = "";

/*
|--------------------------------------------------------------------------
| Generate Admission Number
|--------------------------------------------------------------------------
*/

$admission_no = "PSFP" . date("Y") . rand(1000,9999);

if(isset($_POST['save'])){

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

    $status = "Active";

    $password = password_hash("123456",PASSWORD_DEFAULT);

    $passport = "";

    if(isset($_FILES['passport']) && $_FILES['passport']['error']==0){

        $filename = time()."_".$_FILES['passport']['name'];

        move_uploaded_file(
            $_FILES['passport']['tmp_name'],
            "../../uploads/students/".$filename
        );

        $passport = $filename;

    }

    $stmt = $pdo->prepare("

    INSERT INTO students(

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

    status

    )

    VALUES(

    ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?

    )

    ");

    if($stmt->execute([

        $admission_no,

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

        $password,

        $status

    ])){

        $message = "Student Registered Successfully.";

        $admission_no = "PSFP".date("Y").rand(1000,9999);

    }else{

        $error = "Registration Failed.";

    }

}

?>
<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

<i class="fas fa-user-plus text-success"></i>

Register Student

</h2>

<a href="index.php" class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

<?php if($message!=""){ ?>

<div class="alert alert-success">

<?= $message ?>

</div>

<?php } ?>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php } ?>
<form method="POST" enctype="multipart/form-data">

<div class="card shadow-sm mb-4">

<div class="card-header bg-success text-white">

<h5 class="mb-0">

<i class="fas fa-user-graduate"></i>

Student Information

</h5>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-4 mb-3">

<label>Admission Number</label>

<input type="text"

class="form-control"

value="<?= $admission_no ?>"

readonly>

</div>

<div class="col-md-8 mb-3">

<label>Full Name</label>

<input type="text"

name="fullname"

class="form-control"

required>

</div>

<div class="col-md-4 mb-3">

<label>Gender</label>

<select name="gender"

class="form-control"

required>

<option value="">Select Gender</option>

<option>Male</option>

<option>Female</option>

</select>

</div>

<div class="col-md-4 mb-3">

<label>Date of Birth</label>

<input type="date"

name="dob"

id="dob"

class="form-control"

required>

</div>

<div class="col-md-4 mb-3">

<label>Age</label>

<input type="number"

name="age"

id="age"

class="form-control"

readonly>

</div>

<div class="col-md-6 mb-3">

<label>Phone Number</label>

<input type="text"

name="phone"

class="form-control">

</div>

<div class="col-md-6 mb-3">

<label>Email Address</label>

<input type="email"

name="email"

class="form-control">

</div>

<div class="col-md-12 mb-3">

<label>Home Address</label>

<textarea

name="address"

class="form-control"

rows="3"></textarea>

</div>

</div>

</div>

</div>


<div class="card shadow-sm mb-4">

<div class="card-header bg-success text-white">

<h5 class="mb-0">

<i class="fas fa-school"></i>

Academic Information

</h5>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-6 mb-3">

<label>Current School</label>

<input

type="text"

name="school"

class="form-control">

</div>

<div class="col-md-6 mb-3">

<label>Class</label>

<select

name="class"

class="form-control">

<option>JSS3</option>

<option>SS1</option>

<option>SS2</option>

<option>SS3</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Preferred Science Career</label>

<select

name="science_career"

class="form-control">

<option>Medical Doctor</option>

<option>Nursing</option>

<option>Pharmacy</option>

<option>Medical Laboratory Science</option>

<option>Engineering</option>

<option>Computer Science</option>

<option>Biochemistry</option>

<option>Microbiology</option>

<option>Physics</option>

<option>Chemistry</option>

<option>Mathematics</option>

<option>Other</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Medical Information</label>

<input

type="text"

name="medical_info"

class="form-control"

placeholder="Optional">

</div>

</div>

</div>

</div>
<div class="card shadow-sm mb-4">

    <div class="card-header bg-success text-white">

        <h5 class="mb-0">

            <i class="fas fa-users"></i>

            Parent / Guardian Information

        </h5>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">

                <label>Parent / Guardian Name</label>

                <input
                type="text"
                name="parent_name"
                class="form-control"
                required>

            </div>

            <div class="col-md-6 mb-3">

                <label>Parent Phone</label>

                <input
                type="text"
                name="parent_phone"
                class="form-control"
                required>

            </div>

            <div class="col-md-12 mb-3">

                <label>Parent Address</label>

                <textarea
                name="parent_address"
                class="form-control"
                rows="3"></textarea>

            </div>

        </div>

    </div>

</div>

<!-- Passport -->

<div class="card shadow-sm mb-4">

    <div class="card-header bg-success text-white">

        <h5 class="mb-0">

            <i class="fas fa-camera"></i>

            Passport Photograph

        </h5>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">

                <label>Select Passport</label>

                <input
                type="file"
                name="passport"
                id="passport"
                class="form-control"
                accept="image/*">

            </div>

            <div class="col-md-6 text-center">

                <img
                id="preview"
                src="../../assets/images/default_student.png"
                width="140"
                height="140"
                style="border-radius:10px;
                object-fit:cover;
                border:2px solid #ddd;">

            </div>

        </div>

    </div>

</div>

<div class="text-end mb-5">

    <button
    type="submit"
    name="save"
    class="btn btn-success btn-lg">

        <i class="fas fa-save"></i>

        Register Student

    </button>

</div>

</form>
<?php require_once "../../includes/admin_footer.php"; ?>