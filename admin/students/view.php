<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";

if(!isset($_GET['id'])){

    header("Location:index.php");
    exit();

}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=? LIMIT 1");

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$student){

    echo "<div class='container-fluid'>";
    echo "<div class='alert alert-danger'>Student not found.</div>";
    echo "</div>";

    require_once "../../includes/admin_footer.php";
    exit();

}

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

<i class="fas fa-user text-success"></i>

Student Profile

</h2>

<a href="index.php" class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>
<div class="row">

    <!-- Passport -->

    <div class="col-lg-4">

        <div class="card shadow-sm mb-4">

            <div class="card-body text-center">

                <?php

                if(!empty($student['passport']) && file_exists("../../uploads/students/".$student['passport'])){

                ?>

                <img src="../../uploads/students/<?= htmlspecialchars($student['passport']) ?>"

                     class="img-fluid rounded"

                     style="width:220px;height:220px;object-fit:cover;">

                <?php

                }else{

                ?>

                <img src="../../assets/images/default_student.png"

                     class="img-fluid rounded"

                     style="width:220px;height:220px;object-fit:cover;">

                <?php } ?>

                <hr>

                <h4><?= htmlspecialchars($student['fullname']) ?></h4>

                <span class="badge bg-success">

                    <?= htmlspecialchars($student['status']) ?>

                </span>

            </div>

        </div>

    </div>

    <!-- Student Details -->

    <div class="col-lg-8">

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">

                    Student Information

                </h5>

            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>

                        <th width="35%">Admission Number</th>

                        <td><?= htmlspecialchars($student['admission_no']) ?></td>

                    </tr>

                    <tr>

                        <th>Full Name</th>

                        <td><?= htmlspecialchars($student['fullname']) ?></td>

                    </tr>

                    <tr>

                        <th>Gender</th>

                        <td><?= htmlspecialchars($student['gender']) ?></td>

                    </tr>

                    <tr>

                        <th>Date of Birth</th>

                        <td><?= htmlspecialchars($student['dob']) ?></td>

                    </tr>

                    <tr>

                        <th>Age</th>

                        <td><?= htmlspecialchars($student['age']) ?></td>

                    </tr>

                    <tr>

                        <th>Phone Number</th>

                        <td><?= htmlspecialchars($student['phone']) ?></td>

                    </tr>

                    <tr>

                        <th>Email Address</th>

                        <td><?= htmlspecialchars($student['email']) ?></td>

                    </tr>

                    <tr>

                        <th>Home Address</th>

                        <td><?= nl2br(htmlspecialchars($student['address'])) ?></td>

                    </tr>

                    <tr>

                        <th>School</th>

                        <td><?= htmlspecialchars($student['school']) ?></td>

                    </tr>

                    <tr>

                        <th>Class</th>

                        <td><?= htmlspecialchars($student['class']) ?></td>

                    </tr>

                    <tr>

                        <th>Science Career</th>

                        <td><?= htmlspecialchars($student['science_career']) ?></td>

                    </tr>

                    <tr>

                        <th>Medical Information</th>

                        <td><?= htmlspecialchars($student['medical_info']) ?></td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>
<!-- Parent Information -->

<div class="card shadow-sm mb-4">

    <div class="card-header bg-success text-white">

        <h5 class="mb-0">

            <i class="fas fa-users"></i>

            Parent / Guardian Information

        </h5>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>

                <th width="35%">Parent / Guardian Name</th>

                <td><?= htmlspecialchars($student['parent_name']) ?></td>

            </tr>

            <tr>

                <th>Phone Number</th>

                <td><?= htmlspecialchars($student['parent_phone']) ?></td>

            </tr>

            <tr>

                <th>Address</th>

                <td><?= nl2br(htmlspecialchars($student['parent_address'])) ?></td>

            </tr>

            <tr>

                <th>Registration Date</th>

                <td><?= date("d M, Y", strtotime($student['created_at'])) ?></td>

            </tr>

        </table>

    </div>

</div>

<!-- Action Buttons -->

<div class="card shadow-sm">

    <div class="card-body text-center">

        <a href="edit.php?id=<?= $student['id'] ?>" class="btn btn-primary btn-lg">

            <i class="fas fa-edit"></i>

            Edit Student

        </a>

        <a href="print.php?id=<?= $student['id'] ?>" target="_blank" class="btn btn-success btn-lg">

            <i class="fas fa-print"></i>

            Print Profile

        </a>

        <a href="delete.php?id=<?= $student['id'] ?>"

           class="btn btn-danger btn-lg"

           onclick="return confirm('Are you sure you want to delete this student?')">

            <i class="fas fa-trash"></i>

            Delete Student

        </a>
        <a
    href="id_card.php?id=<?= $student['id'] ?>"
    class="btn btn-info"
>
    <i class="fas fa-id-card"></i>
    Print ID Card
</a>

    </div>

</div>

</div>

<?php require_once "../../includes/admin_footer.php"; ?>