<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";


// =====================================================
// SEARCH
// =====================================================

$search = trim($_GET['search'] ?? '');


// =====================================================
// TEACHER STATISTICS
// =====================================================

// Total teachers
$totalStmt = $pdo->query("
    SELECT COUNT(*)
    FROM teachers
");

$totalTeachers = (int) $totalStmt->fetchColumn();


// Active teachers
$activeStmt = $pdo->query("
    SELECT COUNT(*)
    FROM teachers
    WHERE status = 1
");

$activeTeachers = (int) $activeStmt->fetchColumn();


// Inactive teachers
$inactiveStmt = $pdo->query("
    SELECT COUNT(*)
    FROM teachers
    WHERE status = 0
");

$inactiveTeachers = (int) $inactiveStmt->fetchColumn();


// =====================================================
// GET TEACHERS
// =====================================================

$sql = "
    SELECT *
    FROM teachers
    WHERE 1=1
";

$params = [];


if ($search !== '') {

    $sql .= "
        AND (
            fullname LIKE ?
            OR staff_no LIKE ?
            OR phone LIKE ?
            OR specialization LIKE ?
        )
    ";

    $searchValue = "%{$search}%";

    $params[] = $searchValue;
    $params[] = $searchValue;
    $params[] = $searchValue;
    $params[] = $searchValue;
}


$sql .= "
    ORDER BY id DESC
";


$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>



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

                <i class="fas fa-chalkboard-teacher text-success"></i>

                Teachers

            </h2>

            <p class="text-muted mb-0">

                Manage PSFP teachers

            </p>

        </div>


        <a
            href="add.php"
            class="btn btn-success"
        >

            <i class="fas fa-plus"></i>

            Add Teacher

        </a>

    </div>



    <!-- =================================================
         SUCCESS MESSAGES
    ================================================== -->

    <?php if (isset($_GET['success'])): ?>

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >

            <i class="fas fa-check-circle"></i>

            <?= htmlspecialchars($_GET['success']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    <?php endif; ?>



    <!-- =================================================
         TEACHER STATISTICS
    ================================================== -->

    <div class="row g-3 mb-4">


        <!-- TOTAL TEACHERS -->

        <div class="col-md-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h6 class="text-muted mb-2">

                                Total Teachers

                            </h6>

                            <h2 class="fw-bold mb-0">

                                <?= $totalTeachers ?>

                            </h2>

                        </div>


                        <div class="text-success fs-1">

                            <i class="fas fa-users"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- ACTIVE -->

        <div class="col-md-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h6 class="text-muted mb-2">

                                Active Teachers

                            </h6>

                            <h2 class="fw-bold mb-0">

                                <?= $activeTeachers ?>

                            </h2>

                        </div>


                        <div class="text-success fs-1">

                            <i class="fas fa-user-check"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- INACTIVE -->

        <div class="col-md-4">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h6 class="text-muted mb-2">

                                Inactive Teachers

                            </h6>

                            <h2 class="fw-bold mb-0">

                                <?= $inactiveTeachers ?>

                            </h2>

                        </div>


                        <div class="text-danger fs-1">

                            <i class="fas fa-user-times"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


    </div>



    <!-- =================================================
         SEARCH
    ================================================== -->

    <div class="card shadow-sm mb-4">


        <div class="card-header">

            <h5 class="mb-0">

                <i class="fas fa-search text-success"></i>

                Search Teachers

            </h5>

        </div>


        <div class="card-body">


            <form
                method="GET"
                action="index.php"
            >

                <div class="row g-3">


                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by name, staff number, phone or specialization..."
                            value="<?= htmlspecialchars($search) ?>"
                        >

                    </div>


                    <div class="col-md-2">

                        <button
                            type="submit"
                            class="btn btn-success w-100"
                        >

                            <i class="fas fa-search"></i>

                            Search

                        </button>

                    </div>


                </div>


                <?php if ($search !== ''): ?>

                    <div class="mt-3">

                        <a
                            href="index.php"
                            class="btn btn-sm btn-secondary"
                        >

                            <i class="fas fa-times"></i>

                            Clear Search

                        </a>

                    </div>

                <?php endif; ?>


            </form>

        </div>

    </div>



    <!-- =================================================
         TEACHER LIST
    ================================================== -->

    <div class="card shadow-sm">


        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="fas fa-chalkboard-teacher text-success"></i>

                Teacher List

            </h5>


            <span class="badge bg-success">

                <?= count($teachers) ?>

                Teachers

            </span>

        </div>



        <div class="card-body p-0">


            <div class="table-responsive">


                <table class="table table-hover table-bordered mb-0">


                    <thead class="table-success">

                        <tr>

                            <th>#</th>

                            <th>Photo</th>

                            <th>Staff No.</th>

                            <th>Full Name</th>

                            <th>Gender</th>

                            <th>Phone</th>

                            <th>Qualification</th>

                            <th>Specialization</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>



                    <tbody>


                    <?php if (!empty($teachers)): ?>


                        <?php foreach ($teachers as $teacher): ?>


                            <?php

                            // =================================================
                            // TEACHER PHOTO
                            // =================================================

                            $photo = BASE_URL . "assets/images/default_teacher.png";


                            if (!empty($teacher['passport'])) {

                                $photo =
                                    BASE_URL .
                                    "assets/images/uploads/" .
                                    $teacher['passport'];

                            }


                            // =================================================
                            // STATUS
                            // =================================================

                            if ((int)$teacher['status'] === 1) {

                                $statusBadge = 'bg-success';

                                $statusText = 'Active';

                            } else {

                                $statusBadge = 'bg-danger';

                                $statusText = 'Inactive';

                            }

                            ?>


                            <tr>


                                <!-- ID -->

                                <td>

                                    <?= (int)$teacher['id'] ?>

                                </td>



                                <!-- PHOTO -->

                                <td>

                                    <img
                                        src="<?= htmlspecialchars($photo) ?>"
                                        width="45"
                                        height="45"
                                        style="
                                            object-fit:cover;
                                            border-radius:50%;
                                            border:2px solid #198754;
                                        "
                                        alt="Teacher Photo"
                                        onerror="
                                            this.src='<?= BASE_URL ?>assets/images/default_teacher.png';
                                        "
                                    >

                                </td>



                                <!-- STAFF NUMBER -->

                                <td>

                                    <strong>

                                        <?= htmlspecialchars(
                                            $teacher['staff_no'] ?? ''
                                        ) ?>

                                    </strong>

                                </td>



                                <!-- NAME -->

                                <td>

                                    <?= htmlspecialchars(
                                        $teacher['fullname'] ?? ''
                                    ) ?>

                                </td>



                                <!-- GENDER -->

                                <td>

                                    <?= htmlspecialchars(
                                        $teacher['gender'] ?? ''
                                    ) ?>

                                </td>



                                <!-- PHONE -->

                                <td>

                                    <?= htmlspecialchars(
                                        $teacher['phone'] ?? ''
                                    ) ?>

                                </td>



                                <!-- QUALIFICATION -->

                                <td>

                                    <?= htmlspecialchars(
                                        $teacher['qualification'] ?? ''
                                    ) ?>

                                </td>



                                <!-- SPECIALIZATION -->

                                <td>

                                    <?= htmlspecialchars(
                                        $teacher['specialization'] ?? ''
                                    ) ?>

                                </td>



                                <!-- STATUS -->

                                <td>

                                    <span
                                        class="badge <?= $statusBadge ?>"
                                    >

                                        <?= $statusText ?>

                                    </span>

                                </td>



                                <!-- ACTIONS -->

                                <td>

                                    <div class="d-flex gap-1 flex-wrap">


                                        <!-- VIEW -->

                                        <a
                                            href="view.php?id=<?= (int)$teacher['id'] ?>"
                                            class="btn btn-sm btn-primary"
                                            title="View Teacher"
                                        >

                                            <i class="fas fa-eye"></i>

                                        </a>



                                        <!-- EDIT -->

                                        <a
                                            href="edit.php?id=<?= (int)$teacher['id'] ?>"
                                            class="btn btn-sm btn-warning"
                                            title="Edit Teacher"
                                        >

                                            <i class="fas fa-edit"></i>

                                        </a>



                                        <!-- PRINT -->

                                        <a
                                            href="print.php?id=<?= (int)$teacher['id'] ?>"
                                            class="btn btn-sm btn-dark"
                                            title="Print Teacher"
                                        >

                                            <i class="fas fa-print"></i>

                                        </a>



                                        <!-- DELETE -->

                                        <a
    href="delete.php?id=<?= (int)$teacher['id'] ?>"
    class="btn btn-danger"
    onclick="return confirm('Are you sure you want to delete this teacher?');"
>
    <i class="fas fa-trash"></i>
    Delete
</a>


                                    </div>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="10"
                                class="text-center py-5"
                            >

                                <i
                                    class="fas fa-user-slash fa-2x text-muted mb-3"
                                ></i>


                                <p class="mb-0 text-muted">

                                    No teachers found.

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