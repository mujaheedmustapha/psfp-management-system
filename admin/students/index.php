<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// SEARCH & FILTER VALUES
// =====================================================

$search = trim($_GET['search'] ?? '');
$class  = trim($_GET['class'] ?? '');
$status = trim($_GET['status'] ?? '');


// =====================================================
// STUDENT STATISTICS
// =====================================================

$totalStmt = $pdo->query("
    SELECT COUNT(*)
    FROM students
");

$totalStudents = (int) $totalStmt->fetchColumn();


$activeStmt = $pdo->query("
    SELECT COUNT(*)
    FROM students
    WHERE status = 'Active'
");

$activeStudents = (int) $activeStmt->fetchColumn();


$pendingStmt = $pdo->query("
    SELECT COUNT(*)
    FROM students
    WHERE status = 'Pending'
");

$pendingStudents = (int) $pendingStmt->fetchColumn();


$graduatedStmt = $pdo->query("
    SELECT COUNT(*)
    FROM students
    WHERE status = 'Graduated'
");

$graduatedStudents = (int) $graduatedStmt->fetchColumn();


// =====================================================
// GET STUDENTS
// =====================================================

$sql = "
    SELECT *
    FROM students
    WHERE 1=1
";

$params = [];


// Search by name or admission number

if ($search !== '') {

    $sql .= "
        AND (
            fullname LIKE ?
            OR admission_no LIKE ?
        )
    ";

    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}


// Filter by class

if ($class !== '') {

    $sql .= "
        AND class = ?
    ";

    $params[] = $class;
}


// Filter by status

if ($status !== '') {

    $sql .= "
        AND status = ?
    ";

    $params[] = $status;
}


$sql .= "
    ORDER BY id DESC
";


// Execute query

$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>



<?php require_once "../../includes/admin_header.php"; ?>

<?php require_once "../../includes/admin_sidebar.php"; ?>

<?php require_once "../../includes/admin_topbar.php"; ?>



<!-- =====================================================
     MAIN CONTENT
====================================================== -->

<div class="container-fluid">


    <!-- =================================================
         PAGE HEADER
    ================================================== -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                <i class="fas fa-user-graduate text-success"></i>

                Students

            </h2>

            <p class="text-muted mb-0">

                Manage PSFP students

            </p>

        </div>


        <a
            href="add.php"
            class="btn btn-success"
        >

            <i class="fas fa-plus"></i>

            Add Student

        </a>

    </div>



    <!-- =================================================
         SUCCESS MESSAGE
    ================================================== -->

    <?php if (isset($_GET['deleted']) && $_GET['deleted'] == '1'): ?>

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >

            <i class="fas fa-check-circle"></i>

            <strong>Success!</strong>

            Student deleted successfully.

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>



    <!-- =================================================
         STUDENT STATISTICS
    ================================================== -->

    <div class="row g-3 mb-4">


        <!-- TOTAL STUDENTS -->

        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h6 class="text-muted mb-2">

                                Total Students

                            </h6>

                            <h2 class="fw-bold mb-0">

                                <?= $totalStudents ?>

                            </h2>

                        </div>


                        <div class="text-success fs-1">

                            <i class="fas fa-users"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- ACTIVE STUDENTS -->

        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h6 class="text-muted mb-2">

                                Active

                            </h6>

                            <h2 class="fw-bold mb-0">

                                <?= $activeStudents ?>

                            </h2>

                        </div>


                        <div class="text-success fs-1">

                            <i class="fas fa-user-check"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- PENDING STUDENTS -->

        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h6 class="text-muted mb-2">

                                Pending

                            </h6>

                            <h2 class="fw-bold mb-0">

                                <?= $pendingStudents ?>

                            </h2>

                        </div>


                        <div class="text-warning fs-1">

                            <i class="fas fa-user-clock"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- GRADUATED STUDENTS -->

        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h6 class="text-muted mb-2">

                                Graduated

                            </h6>

                            <h2 class="fw-bold mb-0">

                                <?= $graduatedStudents ?>

                            </h2>

                        </div>


                        <div class="text-primary fs-1">

                            <i class="fas fa-graduation-cap"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


    </div>



    <!-- =================================================
         SEARCH & FILTER
    ================================================== -->

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">

                <i class="fas fa-search text-success"></i>

                Search & Filter Students

            </h5>

        </div>


        <div class="card-body">


            <form
                method="GET"
                action="index.php"
            >


                <div class="row g-3">


                    <!-- SEARCH -->

                    <div class="col-md-4">

                        <label class="form-label">

                            Search Student

                        </label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Name or Admission Number"
                            value="<?= htmlspecialchars($search) ?>"
                        >

                    </div>



                    <!-- CLASS -->

                    <div class="col-md-3">

                        <label class="form-label">

                            Class

                        </label>


                        <select
                            name="class"
                            class="form-select"
                        >

                            <option value="">

                                All Classes

                            </option>


                            <option
                                value="JSS3"
                                <?= $class === 'JSS3' ? 'selected' : '' ?>
                            >

                                JSS3

                            </option>


                            <option
                                value="SS1"
                                <?= $class === 'SS1' ? 'selected' : '' ?>
                            >

                                SS1

                            </option>


                            <option
                                value="SS2"
                                <?= $class === 'SS2' ? 'selected' : '' ?>
                            >

                                SS2

                            </option>


                            <option
                                value="SS3"
                                <?= $class === 'SS3' ? 'selected' : '' ?>
                            >

                                SS3

                            </option>

                        </select>

                    </div>



                    <!-- STATUS -->

                    <div class="col-md-3">

                        <label class="form-label">

                            Status

                        </label>


                        <select
                            name="status"
                            class="form-select"
                        >

                            <option value="">

                                All Status

                            </option>


                            <option
                                value="Pending"
                                <?= $status === 'Pending' ? 'selected' : '' ?>
                            >

                                Pending

                            </option>


                            <option
                                value="Active"
                                <?= $status === 'Active' ? 'selected' : '' ?>
                            >

                                Active

                            </option>


                            <option
                                value="Graduated"
                                <?= $status === 'Graduated' ? 'selected' : '' ?>
                            >

                                Graduated

                            </option>


                            <option
                                value="Inactive"
                                <?= $status === 'Inactive' ? 'selected' : '' ?>
                            >

                                Inactive

                            </option>

                        </select>

                    </div>



                    <!-- SEARCH BUTTON -->

                    <div class="col-md-2 d-flex align-items-end">

                        <button
                            type="submit"
                            class="btn btn-success w-100"
                        >

                            <i class="fas fa-search"></i>

                            Search

                        </button>

                    </div>


                </div>



                <!-- CLEAR FILTERS -->

                <?php if (
                    $search !== '' ||
                    $class !== '' ||
                    $status !== ''
                ): ?>

                    <div class="mt-3">

                        <a
                            href="index.php"
                            class="btn btn-sm btn-secondary"
                        >

                            <i class="fas fa-times"></i>

                            Clear Filters

                        </a>

                    </div>

                <?php endif; ?>


            </form>

        </div>

    </div>



    <!-- =================================================
         STUDENT LIST
    ================================================== -->

    <div class="card shadow-sm">


        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="fas fa-users text-success"></i>

                Student List

            </h5>


            <span class="badge bg-success">

                <?= count($students) ?>

                Students

            </span>

        </div>



        <div class="card-body p-0">


            <div class="table-responsive">


                <table class="table table-hover table-bordered mb-0">


                    <thead class="table-success">

                        <tr>

                            <th>#</th>

                            <th>Passport</th>

                            <th>Admission No.</th>

                            <th>Full Name</th>

                            <th>Gender</th>

                            <th>Class</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>



                    <tbody>


                    <?php if (!empty($students)): ?>


                        <?php foreach ($students as $student): ?>


                            <?php

                            /*
                            |--------------------------------------------------------------------------
                            | Passport
                            |--------------------------------------------------------------------------
                            */

                            $passport =
                                "../../assets/images/default_student.png";


                            if (
                                !empty($student['passport']) &&
                                file_exists(
                                    "../../uploads/students/" .
                                    $student['passport']
                                )
                            ) {

                                $passport =
                                    "../../uploads/students/" .
                                    $student['passport'];

                            }


                            /*
                            |--------------------------------------------------------------------------
                            | Status Badge
                            |--------------------------------------------------------------------------
                            */

                            $statusClass = 'bg-secondary';


                            if ($student['status'] === 'Active') {

                                $statusClass = 'bg-success';

                            }

                            elseif ($student['status'] === 'Pending') {

                                $statusClass = 'bg-warning text-dark';

                            }

                            elseif ($student['status'] === 'Graduated') {

                                $statusClass = 'bg-primary';

                            }

                            elseif ($student['status'] === 'Inactive') {

                                $statusClass = 'bg-danger';

                            }

                            ?>


                            <tr>


                                <!-- ID -->

                                <td>

                                    <?= (int) $student['id'] ?>

                                </td>



                                <!-- PASSPORT -->

                                <td>

                                    <img
                                        src="<?= htmlspecialchars($passport) ?>"
                                        width="45"
                                        height="45"
                                        style="
                                            object-fit:cover;
                                            border-radius:50%;
                                            border:2px solid #198754;
                                        "
                                        alt="Student Passport"
                                    >

                                </td>



                                <!-- ADMISSION -->

                                <td>

                                    <?= htmlspecialchars(
                                        $student['admission_no']
                                    ) ?>

                                </td>



                                <!-- NAME -->

                                <td>

                                    <strong>

                                        <?= htmlspecialchars(
                                            $student['fullname']
                                        ) ?>

                                    </strong>

                                </td>



                                <!-- GENDER -->

                                <td>

                                    <?= htmlspecialchars(
                                        $student['gender']
                                    ) ?>

                                </td>



                                <!-- CLASS -->

                                <td>

                                    <span class="badge bg-secondary">

                                        <?= htmlspecialchars(
                                            $student['class']
                                        ) ?>

                                    </span>

                                </td>



                                <!-- STATUS -->

                                <td>

                                    <span
                                        class="badge <?= $statusClass ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $student['status']
                                        ) ?>

                                    </span>

                                </td>



                                <!-- ACTIONS -->

                                <td>

                                    <div class="d-flex gap-1 flex-wrap">


                                        <!-- VIEW -->

                                        <a
                                            href="view.php?id=<?= (int) $student['id'] ?>"
                                            class="btn btn-sm btn-primary"
                                            title="View Student"
                                        >

                                            <i class="fas fa-eye"></i>

                                        </a>



                                        <!-- EDIT -->

                                        <a
                                            href="edit.php?id=<?= (int) $student['id'] ?>"
                                            class="btn btn-sm btn-warning"
                                            title="Edit Student"
                                        >

                                            <i class="fas fa-edit"></i>

                                        </a>



                                        <!-- ID CARD -->

                                        <a
                                            href="id_card.php?id=<?= (int) $student['id'] ?>"
                                            class="btn btn-sm btn-info"
                                            title="Student ID Card"
                                        >

                                            <i class="fas fa-id-card"></i>

                                        </a>



                                        <!-- PRINT -->

                                        <a
                                            href="print.php?id=<?= (int) $student['id'] ?>"
                                            class="btn btn-sm btn-dark"
                                            title="Print Student Profile"
                                        >

                                            <i class="fas fa-print"></i>

                                        </a>



                                        <!-- DELETE -->

                                        <a
                                            href="delete.php?id=<?= (int) $student['id'] ?>"
                                            class="btn btn-sm btn-danger"
                                            title="Delete Student"
                                            onclick="
                                                return confirm(
                                                    'Are you sure you want to delete this student?'
                                                );
                                            "
                                        >

                                            <i class="fas fa-trash"></i>

                                        </a>


                                    </div>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="8"
                                class="text-center py-5"
                            >

                                <i
                                    class="fas fa-user-slash fa-2x text-muted mb-3"
                                ></i>


                                <p class="mb-0 text-muted">

                                    No students found.

                                </p>

                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>

                </table>

            </div>

        </div>

    </div>


</div>



<?php require_once "../../includes/admin_footer.php"; ?>