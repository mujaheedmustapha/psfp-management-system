<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";

$error = "";
$certificates = [];

try {

    /*
    |--------------------------------------------------------------------------
    | GET ALL CERTIFICATES
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->query("
        SELECT
            c.id,
            c.certificate_no,
            c.student_id,
            c.issue_date,
            c.grade,
            c.qr_code,

            s.fullname,
            s.admission_no,
            s.class,
            s.school

        FROM certificates c

        LEFT JOIN students s
            ON c.student_id = s.id

        ORDER BY c.id DESC
    ");

    $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $error = $e->getMessage();

}

?>

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="mb-1">

                <i class="fas fa-certificate text-success"></i>

                Certificates

            </h2>

            <p class="text-muted mb-0">

                Manage student certificates

            </p>

        </div>

        <div>

            <a
                href="create.php"
                class="btn btn-success"
            >

                <i class="fas fa-plus"></i>

                Generate Certificate

            </a>

        </div>

    </div>


    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-circle"></i>

            <strong>Database Error:</strong>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <!-- STATISTICS -->

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-success text-white rounded p-3 me-3"
                        >

                            <i class="fas fa-certificate fa-2x"></i>

                        </div>

                        <div>

                            <div class="text-muted small">

                                Total Certificates

                            </div>

                            <h3 class="mb-0">

                                <?= count($certificates) ?>

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-primary text-white rounded p-3 me-3"
                        >

                            <i class="fas fa-user-graduate fa-2x"></i>

                        </div>

                        <div>

                            <div class="text-muted small">

                                Students Certified

                            </div>

                            <h3 class="mb-0">

                                <?php

                                $unique_students = [];

                                foreach ($certificates as $certificate) {

                                    if (!empty($certificate['student_id'])) {

                                        $unique_students[
                                            $certificate['student_id']
                                        ] = true;

                                    }

                                }

                                echo count($unique_students);

                                ?>

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-warning text-dark rounded p-3 me-3"
                        >

                            <i class="fas fa-calendar fa-2x"></i>

                        </div>

                        <div>

                            <div class="text-muted small">

                                Current Year

                            </div>

                            <h3 class="mb-0">

                                <?= date("Y") ?>

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- CERTIFICATES TABLE -->

    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0">

                    <i class="fas fa-list"></i>

                    Certificate Records

                </h5>

                <span class="badge bg-light text-success">

                    <?= count($certificates) ?> Records

                </span>

            </div>

        </div>


        <div class="card-body">

            <?php if (!empty($certificates)): ?>

                <div class="table-responsive">

                    <table
                        class="table table-hover table-bordered align-middle"
                    >

                        <thead class="table-light">

                            <tr>

                                <th>#</th>

                                <th>Certificate No.</th>

                                <th>Student</th>

                                <th>Admission No.</th>

                                <th>Class</th>

                                <th>Grade</th>

                                <th>Issue Date</th>

                                <th class="text-center">

                                    Actions

                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach (
                                $certificates
                                as $index => $certificate
                            ): ?>

                                <tr>

                                    <td>

                                        <?= $index + 1 ?>

                                    </td>


                                    <td>

                                        <strong class="text-success">

                                            <?= htmlspecialchars(
                                                $certificate[
                                                    'certificate_no'
                                                ]
                                            ) ?>

                                        </strong>

                                    </td>


                                    <td>

                                        <div class="fw-bold">

                                            <?= htmlspecialchars(
                                                $certificate[
                                                    'fullname'
                                                ] ?? 'Unknown Student'
                                            ) ?>

                                        </div>

                                        <?php if (
                                            !empty(
                                                $certificate['school']
                                            )
                                        ): ?>

                                            <small class="text-muted">

                                                <?= htmlspecialchars(
                                                    $certificate[
                                                        'school'
                                                    ]
                                                ) ?>

                                            </small>

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $certificate[
                                                'admission_no'
                                            ] ?? 'N/A'
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $certificate[
                                                'class'
                                            ] ?? 'N/A'
                                        ) ?>

                                    </td>


                                    <td>

                                        <?php

                                        $grade =
                                            trim(
                                                $certificate['grade']
                                                ?? ''
                                            );

                                        $badge_class =
                                            "bg-success";

                                        if (
                                            in_array(
                                                strtoupper($grade),
                                                ['F', 'FAIL'],
                                                true
                                            )
                                        ) {

                                            $badge_class =
                                                "bg-danger";

                                        } elseif (
                                            in_array(
                                                strtoupper($grade),
                                                ['C', 'PASS'],
                                                true
                                            )
                                        ) {

                                            $badge_class =
                                                "bg-warning text-dark";

                                        }

                                        ?>

                                        <span
                                            class="badge <?= $badge_class ?>"
                                        >

                                            <?= htmlspecialchars(
                                                $grade !== ''
                                                    ? $grade
                                                    : 'N/A'
                                            ) ?>

                                        </span>

                                    </td>


                                    <td>

                                        <?php

                                        if (
                                            !empty(
                                                $certificate[
                                                    'issue_date'
                                                ]
                                            )
                                        ) {

                                            echo date(
                                                "d M Y",
                                                strtotime(
                                                    $certificate[
                                                        'issue_date'
                                                    ]
                                                )
                                            );

                                        } else {

                                            echo "N/A";

                                        }

                                        ?>

                                    </td>


                                    <td>

                                        <div
                                            class="d-flex
                                                   justify-content-center
                                                   gap-1"
                                        >

                                            <!-- VIEW -->

                                            <a
                                                href="view.php?id=<?= (int)$certificate['id'] ?>"
                                                class="btn btn-sm btn-info text-white"
                                                title="View Certificate"
                                            >

                                                <i
                                                    class="fas fa-eye"
                                                ></i>

                                            </a>


                                            <!-- PRINT -->

                                            <a
                                                href="print.php?id=<?= (int)$certificate['id'] ?>"
                                                target="_blank"
                                                class="btn btn-sm btn-success"
                                                title="Print Certificate"
                                            >

                                                <i
                                                    class="fas fa-print"
                                                ></i>

                                            </a>


                                            <!-- DELETE -->

                                            <a
                                                href="delete.php?id=<?= (int)$certificate['id'] ?>"
                                                class="btn btn-sm btn-danger"
                                                title="Delete Certificate"
                                                onclick="
                                                    return confirm(
                                                        'Are you sure you want to delete this certificate?'
                                                    );
                                                "
                                            >

                                                <i
                                                    class="fas fa-trash"
                                                ></i>

                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <!-- EMPTY STATE -->

                <div class="text-center py-5">

                    <div
                        class="mb-3 text-success"
                        style="font-size:60px;"
                    >

                        <i class="fas fa-certificate"></i>

                    </div>

                    <h4>

                        No Certificates Found

                    </h4>

                    <p class="text-muted">

                        No student certificate has been generated yet.

                    </p>

                    <a
                        href="create.php"
                        class="btn btn-success"
                    >

                        <i class="fas fa-plus"></i>

                        Generate First Certificate

                    </a>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<?php

require_once "../../includes/admin_footer.php";

?>