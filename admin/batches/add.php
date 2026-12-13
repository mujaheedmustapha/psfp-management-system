<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// FORM SUBMISSION
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $batch_name = trim($_POST['batch_name'] ?? '');
    $start_date = $_POST['start_date'] ?? '';
    $end_date   = $_POST['end_date'] ?? '';
    $duration   = trim($_POST['duration'] ?? '');
    $status     = $_POST['status'] ?? 'Open';


    // =================================================
    // VALIDATION
    // =================================================

    $errors = [];


    if ($batch_name === '') {

        $errors[] = "Batch name is required.";

    }


    if ($start_date === '') {

        $errors[] = "Start date is required.";

    }


    if ($end_date === '') {

        $errors[] = "End date is required.";

    }


    if (
        $start_date !== '' &&
        $end_date !== '' &&
        $end_date < $start_date
    ) {

        $errors[] =
            "End date cannot be before start date.";

    }


    if ($duration === '') {

        $errors[] = "Duration is required.";

    }


    if (!in_array(
        $status,
        ['Open', 'Closed'],
        true
    )) {

        $errors[] = "Invalid batch status.";

    }


    // =================================================
    // CHECK DUPLICATE BATCH
    // =================================================

    if (empty($errors)) {

        $check = $pdo->prepare("
            SELECT id
            FROM batches
            WHERE batch_name = ?
            LIMIT 1
        ");

        $check->execute([$batch_name]);


        if ($check->fetch()) {

            $errors[] =
                "A batch with this name already exists.";

        }

    }


    // =================================================
    // INSERT
    // =================================================

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO batches
                (
                    batch_name,
                    start_date,
                    end_date,
                    duration,
                    status
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?,
                    ?
                )
            ");


            $stmt->execute([
                $batch_name,
                $start_date,
                $end_date,
                $duration,
                $status
            ]);


            header(
                "Location: index.php?success=" .
                urlencode(
                    "Batch created successfully."
                )
            );

            exit;


        } catch (PDOException $e) {

            $errors[] =
                "Unable to create batch. Please try again.";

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
        Add Batch - <?= APP_NAME ?>
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet"
    >


    <!-- Admin CSS -->

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>assets/css/admin.css"
    >

</head>


<body>


<div class="wrapper">


    <!-- SIDEBAR -->

    <?php require_once "../../includes/admin_sidebar.php"; ?>


    <div class="main-content">


        <!-- TOPBAR -->

        <?php require_once "../../includes/admin_topbar.php"; ?>


        <div class="container-fluid py-4">


            <!-- =====================================
                 PAGE HEADER
            ====================================== -->

            <div class="mb-4">

                <h2 class="fw-bold mb-1">

                    Add New Batch

                </h2>

                <p class="text-muted mb-0">

                    Create a new PSFP programme batch.

                </p>

            </div>



            <!-- =====================================
                 ERRORS
            ====================================== -->

            <?php if (!empty($errors)): ?>

                <div class="alert alert-danger">

                    <strong>

                        Please correct the following:

                    </strong>

                    <ul class="mb-0 mt-2">

                        <?php foreach ($errors as $error): ?>

                            <li>

                                <?= htmlspecialchars($error) ?>

                            </li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            <?php endif; ?>



            <!-- =====================================
                 FORM CARD
            ====================================== -->

            <div class="card border-0 shadow-sm">


                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">

                        <i class="fas fa-layer-group"></i>

                        Batch Information

                    </h5>

                </div>


                <div class="card-body">


                    <form
                        method="POST"
                        action=""
                    >


                        <div class="row g-4">


                            <!-- BATCH NAME -->

                            <div class="col-md-6">

                                <label
                                    class="form-label fw-semibold"
                                >

                                    Batch Name
                                    <span class="text-danger">*</span>

                                </label>


                                <input
                                    type="text"
                                    name="batch_name"
                                    class="form-control"
                                    placeholder="e.g. Refresher 2026"
                                    value="<?= htmlspecialchars(
                                        $_POST['batch_name'] ?? ''
                                    ) ?>"
                                    required
                                >


                                <small class="text-muted">

                                    Example:
                                    Refresher 2026

                                </small>

                            </div>



                            <!-- DURATION -->

                            <div class="col-md-6">

                                <label
                                    class="form-label fw-semibold"
                                >

                                    Duration
                                    <span class="text-danger">*</span>

                                </label>


                                <input
                                    type="text"
                                    name="duration"
                                    class="form-control"
                                    placeholder="e.g. 5 Weeks"
                                    value="<?= htmlspecialchars(
                                        $_POST['duration'] ?? ''
                                    ) ?>"
                                    required
                                >


                                <small class="text-muted">

                                    Example:
                                    5 Weeks

                                </small>

                            </div>



                            <!-- START DATE -->

                            <div class="col-md-6">

                                <label
                                    class="form-label fw-semibold"
                                >

                                    Start Date
                                    <span class="text-danger">*</span>

                                </label>


                                <input
                                    type="date"
                                    name="start_date"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $_POST['start_date'] ?? ''
                                    ) ?>"
                                    required
                                >

                            </div>



                            <!-- END DATE -->

                            <div class="col-md-6">

                                <label
                                    class="form-label fw-semibold"
                                >

                                    End Date
                                    <span class="text-danger">*</span>

                                </label>


                                <input
                                    type="date"
                                    name="end_date"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $_POST['end_date'] ?? ''
                                    ) ?>"
                                    required
                                >

                            </div>



                            <!-- STATUS -->

                            <div class="col-md-6">

                                <label
                                    class="form-label fw-semibold"
                                >

                                    Status
                                    <span class="text-danger">*</span>

                                </label>


                                <select
                                    name="status"
                                    class="form-select"
                                    required
                                >

                                    <option
                                        value="Open"
                                        <?= (
                                            ($_POST['status']
                                            ?? 'Open')
                                            === 'Open'
                                        )
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >

                                        Open

                                    </option>


                                    <option
                                        value="Closed"
                                        <?= (
                                            ($_POST['status']
                                            ?? '')
                                            === 'Closed'
                                        )
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >

                                        Closed

                                    </option>

                                </select>


                                <small class="text-muted">

                                    Use Open while the
                                    programme is active.

                                </small>

                            </div>


                        </div>



                        <!-- =================================
                             BUTTONS
                        ================================== -->

                        <div
                            class="mt-4 pt-3 border-top"
                        >

                            <a
                                href="index.php"
                                class="btn btn-secondary"
                            >

                                <i class="fas fa-arrow-left"></i>

                                Back

                            </a>


                            <button
                                type="submit"
                                class="btn btn-success"
                            >

                                <i class="fas fa-save"></i>

                                Create Batch

                            </button>

                        </div>


                    </form>


                </div>

            </div>


        </div>

    </div>

</div>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>