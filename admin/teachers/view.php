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


// =====================================================
// CHECK TEACHER EXISTS
// =====================================================

if (!$teacher) {
    header("Location: index.php?error=" . urlencode("Teacher not found."));
    exit;
}


// =====================================================
// PHOTO
// =====================================================

$photo = BASE_URL . "assets/images/default_teacher.png";

if (!empty($teacher['passport'])) {

    $photo =
        BASE_URL .
        "assets/images/uploads/" .
        $teacher['passport'];
}


// =====================================================
// STATUS
// =====================================================

if ((int)$teacher['status'] === 1) {

    $statusText = "Active";
    $statusClass = "bg-success";

} else {

    $statusText = "Inactive";
    $statusClass = "bg-danger";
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

                <i class="fas fa-user text-success"></i>

                Teacher Profile

            </h2>

            <p class="text-muted mb-0">

                View teacher information

            </p>

        </div>


        <div class="d-flex gap-2">

            <a
                href="index.php"
                class="btn btn-secondary"
            >

                <i class="fas fa-arrow-left"></i>

                Back

            </a>


            <a
                href="edit.php?id=<?= (int)$teacher['id'] ?>"
                class="btn btn-warning"
            >

                <i class="fas fa-edit"></i>

                Edit

            </a>


            <a
                href="print.php?id=<?= (int)$teacher['id'] ?>"
                class="btn btn-dark"
            >

                <i class="fas fa-print"></i>

                Print

            </a>

        </div>

    </div>



    <!-- =================================================
         PROFILE
    ================================================== -->

    <div class="row g-4">


        <!-- =================================================
             LEFT PROFILE CARD
        ================================================== -->

        <div class="col-lg-4">


            <div class="card shadow-sm border-0">


                <!-- GREEN HEADER -->

                <div
                    class="card-header bg-success text-white text-center py-4"
                >

                    <img
                        src="<?= htmlspecialchars($photo) ?>"
                        alt="Teacher Photo"
                        width="130"
                        height="130"
                        class="rounded-circle border border-4 border-white"
                        style="object-fit: cover;"
                        onerror="
                            this.src='<?= BASE_URL ?>assets/images/default_teacher.png';
                        "
                    >


                    <h4 class="mt-3 mb-1 fw-bold">

                        <?= htmlspecialchars(
                            $teacher['fullname'] ?? ''
                        ) ?>

                    </h4>


                    <div>

                        <?= htmlspecialchars(
                            $teacher['staff_no'] ?? ''
                        ) ?>

                    </div>

                </div>



                <!-- PROFILE BODY -->

                <div class="card-body text-center">


                    <div class="mb-3">

                        <span
                            class="badge <?= $statusClass ?> px-3 py-2"
                        >

                            <i class="fas fa-circle"></i>

                            <?= $statusText ?>

                        </span>

                    </div>


                    <hr>


                    <p class="mb-2">

                        <i class="fas fa-phone text-success me-2"></i>

                        <strong>Phone:</strong>

                    </p>

                    <p class="text-muted">

                        <?= htmlspecialchars(
                            $teacher['phone'] ?? '-'
                        ) ?>

                    </p>


                    <p class="mb-2">

                        <i class="fas fa-envelope text-success me-2"></i>

                        <strong>Email:</strong>

                    </p>

                    <p class="text-muted">

                        <?= htmlspecialchars(
                            $teacher['email'] ?? '-'
                        ) ?>

                    </p>


                </div>


            </div>


        </div>



        <!-- =================================================
             RIGHT INFORMATION
        ================================================== -->

        <div class="col-lg-8">


            <!-- PERSONAL INFORMATION -->

            <div class="card shadow-sm border-0 mb-4">


                <div class="card-header bg-white">

                    <h5 class="mb-0 fw-bold">

                        <i class="fas fa-user text-success me-2"></i>

                        Personal Information

                    </h5>

                </div>


                <div class="card-body">


                    <div class="row g-4">


                        <!-- STAFF NUMBER -->

                        <div class="col-md-6">

                            <label class="text-muted small">

                                Staff Number

                            </label>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $teacher['staff_no'] ?? '-'
                                ) ?>

                            </div>

                        </div>


                        <!-- FULL NAME -->

                        <div class="col-md-6">

                            <label class="text-muted small">

                                Full Name

                            </label>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $teacher['fullname'] ?? '-'
                                ) ?>

                            </div>

                        </div>


                        <!-- GENDER -->

                        <div class="col-md-6">

                            <label class="text-muted small">

                                Gender

                            </label>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $teacher['gender'] ?? '-'
                                ) ?>

                            </div>

                        </div>


                        <!-- PHONE -->

                        <div class="col-md-6">

                            <label class="text-muted small">

                                Phone

                            </label>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $teacher['phone'] ?? '-'
                                ) ?>

                            </div>

                        </div>


                        <!-- EMAIL -->

                        <div class="col-md-6">

                            <label class="text-muted small">

                                Email

                            </label>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $teacher['email'] ?? '-'
                                ) ?>

                            </div>

                        </div>


                        <!-- STATUS -->

                        <div class="col-md-6">

                            <label class="text-muted small">

                                Status

                            </label>

                            <div>

                                <span
                                    class="badge <?= $statusClass ?>"
                                >

                                    <?= $statusText ?>

                                </span>

                            </div>

                        </div>


                    </div>


                </div>

            </div>



            <!-- PROFESSIONAL INFORMATION -->

            <div class="card shadow-sm border-0 mb-4">


                <div class="card-header bg-white">

                    <h5 class="mb-0 fw-bold">

                        <i class="fas fa-graduation-cap text-success me-2"></i>

                        Professional Information

                    </h5>

                </div>


                <div class="card-body">


                    <div class="row g-4">


                        <!-- QUALIFICATION -->

                        <div class="col-md-6">

                            <label class="text-muted small">

                                Qualification

                            </label>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $teacher['qualification'] ?? '-'
                                ) ?>

                            </div>

                        </div>


                        <!-- SPECIALIZATION -->

                        <div class="col-md-6">

                            <label class="text-muted small">

                                Specialization

                            </label>

                            <div class="fw-semibold">

                                <?= htmlspecialchars(
                                    $teacher['specialization'] ?? '-'
                                ) ?>

                            </div>

                        </div>


                    </div>


                </div>

            </div>



            <!-- ACCOUNT INFORMATION -->

            <div class="card shadow-sm border-0">


                <div class="card-header bg-white">

                    <h5 class="mb-0 fw-bold">

                        <i class="fas fa-info-circle text-success me-2"></i>

                        Account Information

                    </h5>

                </div>


                <div class="card-body">


                    <div class="row g-4">


                        <!-- ID -->

                        <div class="col-md-6">

                            <label class="text-muted small">

                                Teacher ID

                            </label>

                            <div class="fw-semibold">

                                #<?= (int)$teacher['id'] ?>

                            </div>

                        </div>


                        <!-- CREATED DATE -->

                        <div class="col-md-6">

                            <label class="text-muted small">

                                Registered On

                            </label>

                            <div class="fw-semibold">

                                <?php

                                if (!empty($teacher['created_at'])) {

                                    echo date(
                                        'd M Y, h:i A',
                                        strtotime(
                                            $teacher['created_at']
                                        )
                                    );

                                } else {

                                    echo '-';

                                }

                                ?>

                            </div>

                        </div>


                    </div>


                </div>

            </div>


        </div>


    </div>


</div>


<?php require_once "../../includes/admin_footer.php"; ?>