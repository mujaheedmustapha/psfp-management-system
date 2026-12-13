<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// GET ALL BATCHES
// =====================================================

$stmt = $pdo->query("
    SELECT
        id,
        batch_name,
        start_date,
        end_date,
        duration,
        status
    FROM batches
    ORDER BY id DESC
");

$batches = $stmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================================
// STATISTICS
// =====================================================

$totalBatches = count($batches);

$openBatches = 0;
$closedBatches = 0;

foreach ($batches as $batch) {

    if ($batch['status'] === 'Open') {
        $openBatches++;
    }

    if ($batch['status'] === 'Closed') {
        $closedBatches++;
    }
}


// =====================================================
// SUCCESS / ERROR MESSAGE
// =====================================================

$success = $_GET['success'] ?? '';
$error   = $_GET['error'] ?? '';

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
        Batches - <?= APP_NAME ?>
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


    <!-- =================================================
         SIDEBAR
    ================================================== -->

    <?php require_once "../../includes/admin_sidebar.php"; ?>


    <!-- =================================================
         MAIN CONTENT
    ================================================== -->

    <div class="main-content">


        <!-- =================================================
             TOPBAR
        ================================================== -->

        <?php require_once "../../includes/admin_topbar.php"; ?>


        <div class="container-fluid py-4">


            <!-- =================================================
                 PAGE HEADER
            ================================================== -->

            <div
                class="d-flex
                       justify-content-between
                       align-items-center
                       mb-4"
            >

                <div>

                    <h2 class="fw-bold mb-1">

                        Batches

                    </h2>

                    <p class="text-muted mb-0">

                        Manage PSFP programme batches.

                    </p>

                </div>


                <div>

                    <a
                        href="add.php"
                        class="btn btn-success"
                    >

                        <i class="fas fa-plus"></i>

                        Add Batch

                    </a>

                </div>

            </div>



            <!-- =================================================
                 SUCCESS MESSAGE
            ================================================== -->

            <?php if (!empty($success)): ?>

                <div
                    class="alert
                           alert-success
                           alert-dismissible
                           fade show"
                    role="alert"
                >

                    <i class="fas fa-check-circle"></i>

                    <?= htmlspecialchars($success) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>



            <!-- =================================================
                 ERROR MESSAGE
            ================================================== -->

            <?php if (!empty($error)): ?>

                <div
                    class="alert
                           alert-danger
                           alert-dismissible
                           fade show"
                    role="alert"
                >

                    <i class="fas fa-exclamation-circle"></i>

                    <?= htmlspecialchars($error) ?>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>



            <!-- =================================================
                 STATISTICS CARDS
            ================================================== -->

            <div class="row g-4 mb-4">


                <!-- TOTAL BATCHES -->

                <div class="col-md-4">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               h-100"
                    >

                        <div class="card-body">

                            <div
                                class="d-flex
                                       justify-content-between
                                       align-items-center"
                            >

                                <div>

                                    <h6 class="text-muted">

                                        Total Batches

                                    </h6>

                                    <h2 class="fw-bold mb-0">

                                        <?= $totalBatches ?>

                                    </h2>

                                </div>


                                <div
                                    class="text-success"
                                    style="font-size:42px;"
                                >

                                    <i
                                        class="fas
                                               fa-layer-group"
                                    ></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- OPEN BATCHES -->

                <div class="col-md-4">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               h-100"
                    >

                        <div class="card-body">

                            <div
                                class="d-flex
                                       justify-content-between
                                       align-items-center"
                            >

                                <div>

                                    <h6 class="text-muted">

                                        Open Batches

                                    </h6>

                                    <h2 class="fw-bold mb-0">

                                        <?= $openBatches ?>

                                    </h2>

                                </div>


                                <div
                                    class="text-primary"
                                    style="font-size:42px;"
                                >

                                    <i
                                        class="fas
                                               fa-folder-open"
                                    ></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- CLOSED BATCHES -->

                <div class="col-md-4">

                    <div
                        class="card
                               border-0
                               shadow-sm
                               h-100"
                    >

                        <div class="card-body">

                            <div
                                class="d-flex
                                       justify-content-between
                                       align-items-center"
                            >

                                <div>

                                    <h6 class="text-muted">

                                        Closed Batches

                                    </h6>

                                    <h2 class="fw-bold mb-0">

                                        <?= $closedBatches ?>

                                    </h2>

                                </div>


                                <div
                                    class="text-secondary"
                                    style="font-size:42px;"
                                >

                                    <i
                                        class="fas fa-folder"
                                    ></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


            </div>



            <!-- =================================================
                 BATCH TABLE
            ================================================== -->

            <div
                class="card
                       border-0
                       shadow-sm"
            >


                <!-- CARD HEADER -->

                <div
                    class="card-header
                           bg-white
                           py-3"
                >

                    <div
                        class="d-flex
                               justify-content-between
                               align-items-center"
                    >

                        <h5 class="mb-0 fw-bold">

                            <i
                                class="fas
                                       fa-layer-group
                                       text-success"
                            ></i>

                            Programme Batches

                        </h5>


                        <span class="text-muted">

                            <?= $totalBatches ?>
                            batch(es)

                        </span>

                    </div>

                </div>



                <!-- CARD BODY -->

                <div class="card-body p-0">


                    <?php if (empty($batches)): ?>


                        <!-- NO BATCH -->

                        <div
                            class="text-center
                                   py-5"
                        >

                            <i
                                class="fas
                                       fa-layer-group
                                       text-muted"
                                style="font-size:50px;"
                            ></i>


                            <h5 class="mt-3">

                                No batches found

                            </h5>


                            <p class="text-muted">

                                Create your first PSFP
                                programme batch.

                            </p>


                            <a
                                href="add.php"
                                class="btn btn-success"
                            >

                                <i class="fas fa-plus"></i>

                                Add Batch

                            </a>

                        </div>


                    <?php else: ?>


                        <!-- TABLE -->

                        <div class="table-responsive">


                            <table
                                class="table
                                       table-hover
                                       align-middle
                                       mb-0"
                            >


                                <thead
                                    class="table-light"
                                >

                                    <tr>

                                        <th>
                                            #
                                        </th>

                                        <th>
                                            Batch Name
                                        </th>

                                        <th>
                                            Start Date
                                        </th>

                                        <th>
                                            End Date
                                        </th>

                                        <th>
                                            Duration
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                        <th
                                            class="text-center"
                                        >
                                            Actions
                                        </th>

                                    </tr>

                                </thead>



                                <tbody>


                                <?php foreach (
                                    $batches
                                    as $index => $batch
                                ): ?>


                                    <tr>


                                        <!-- NUMBER -->

                                        <td>

                                            <?= $index + 1 ?>

                                        </td>



                                        <!-- BATCH NAME -->

                                        <td>

                                            <strong>

                                                <?= htmlspecialchars(
                                                    $batch[
                                                        'batch_name'
                                                    ]
                                                ) ?>

                                            </strong>

                                        </td>



                                        <!-- START DATE -->

                                        <td>

                                            <?php

                                            if (
                                                !empty(
                                                    $batch[
                                                        'start_date'
                                                    ]
                                                )
                                            ) {

                                                echo date(
                                                    'd M Y',
                                                    strtotime(
                                                        $batch[
                                                            'start_date'
                                                        ]
                                                    )
                                                );

                                            } else {

                                                echo '-';

                                            }

                                            ?>

                                        </td>



                                        <!-- END DATE -->

                                        <td>

                                            <?php

                                            if (
                                                !empty(
                                                    $batch[
                                                        'end_date'
                                                    ]
                                                )
                                            ) {

                                                echo date(
                                                    'd M Y',
                                                    strtotime(
                                                        $batch[
                                                            'end_date'
                                                        ]
                                                    )
                                                );

                                            } else {

                                                echo '-';

                                            }

                                            ?>

                                        </td>



                                        <!-- DURATION -->

                                        <td>

                                            <?= htmlspecialchars(
                                                $batch[
                                                    'duration'
                                                ] ?? '-'
                                            ) ?>

                                        </td>



                                        <!-- STATUS -->

                                        <td>


                                            <?php if (
                                                $batch['status']
                                                === 'Open'
                                            ): ?>

                                                <span
                                                    class="badge
                                                           bg-success"
                                                >

                                                    <i
                                                        class="fas
                                                               fa-check-circle"
                                                    ></i>

                                                    Open

                                                </span>


                                            <?php else: ?>

                                                <span
                                                    class="badge
                                                           bg-secondary"
                                                >

                                                    <i
                                                        class="fas
                                                               fa-lock"
                                                    ></i>

                                                    Closed

                                                </span>

                                            <?php endif; ?>


                                        </td>



                                        <!-- =================================================
                                             ACTIONS
                                        ================================================== -->

                                        <td
                                            class="text-center"
                                        >


                                            <!-- VIEW -->

                                          <a
    href="<?= BASE_URL ?>admin/batches/view.php?id=<?= urlencode($batch['id']) ?>"
    class="btn btn-sm btn-outline-success"
    title="View Batch"
>
    <i class="fas fa-eye"></i>
</a>



                                            <!-- EDIT -->

                                            <a
                                                href="edit.php?id=<?= (int)$batch['id'] ?>"
                                                class="btn
                                                       btn-sm
                                                       btn-outline-primary"
                                                title="Edit Batch"
                                            >

                                                <i
                                                    class="fas
                                                           fa-edit"
                                                ></i>

                                            </a>



                                            <!-- DELETE -->

                                            <a
                                                href="delete.php?id=<?= (int)$batch['id'] ?>"
                                                class="btn
                                                       btn-sm
                                                       btn-outline-danger"
                                                title="Delete Batch"
                                                onclick="
                                                    return confirm(
                                                        'Are you sure you want to delete this batch?'
                                                    );
                                                "
                                            >

                                                <i
                                                    class="fas
                                                           fa-trash"
                                                ></i>

                                            </a>


                                        </td>


                                    </tr>


                                <?php endforeach; ?>


                                </tbody>


                            </table>


                        </div>


                    <?php endif; ?>


                </div>

            </div>


        </div>

    </div>

</div>



<!-- =====================================================
     BOOTSTRAP JS
====================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>