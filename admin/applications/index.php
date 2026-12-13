```php
<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";

$error = "";
$applications = [];

$status = trim($_GET['status'] ?? '');
$search = trim($_GET['search'] ?? '');

try {

    $sql = "
        SELECT
            a.id,
            a.student_id,
            a.application_no,
            a.fullname,
            a.gender,
            a.dob,
            a.age,
            a.phone,
            a.email,
            a.school,
            a.class,
            a.science_career,
            a.passport,
            a.status,
            a.approved_at,
            a.rejected_at,
            a.created_at
        FROM applications a
        WHERE 1=1
    ";

    $params = [];


    /* STATUS FILTER */

    if (
        $status !== '' &&
        in_array(
            $status,
            ['Pending', 'Approved', 'Rejected'],
            true
        )
    ) {

        $sql .= " AND a.status = ? ";

        $params[] = $status;
    }


    /* SEARCH */

    if ($search !== '') {

        $sql .= "
            AND (
                a.application_no LIKE ?
                OR a.fullname LIKE ?
                OR a.phone LIKE ?
                OR a.school LIKE ?
                OR a.class LIKE ?
            )
        ";

        $search_value = "%" . $search . "%";

        $params[] = $search_value;
        $params[] = $search_value;
        $params[] = $search_value;
        $params[] = $search_value;
        $params[] = $search_value;
    }


    $sql .= "
        ORDER BY a.id DESC
    ";


    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);


    /* COUNTS */

    $stmt = $pdo->query("
        SELECT
            COUNT(*) AS total,
            SUM(status = 'Pending') AS pending,
            SUM(status = 'Approved') AS approved,
            SUM(status = 'Rejected') AS rejected
        FROM applications
    ");

    $counts = $stmt->fetch(PDO::FETCH_ASSOC);

    $total_count =
        (int) ($counts['total'] ?? 0);

    $pending_count =
        (int) ($counts['pending'] ?? 0);

    $approved_count =
        (int) ($counts['approved'] ?? 0);

    $rejected_count =
        (int) ($counts['rejected'] ?? 0);


} catch (PDOException $e) {

    $error = $e->getMessage();

}

?>


<style>

.application-photo {

    width: 55px;
    height: 65px;

    object-fit: cover;

    border-radius: 7px;

    border: 2px solid #198754;

    background: #f1f3f5;

}

.application-photo-placeholder {

    width: 55px;
    height: 65px;

    border-radius: 7px;

    border: 2px solid #dee2e6;

    background: #f8f9fa;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #adb5bd;

    font-size: 22px;

}

</style>


<div class="container-fluid">


    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="h3 mb-1">

                <i class="fas fa-file-signature text-success"></i>

                Applications

            </h1>

            <p class="text-muted mb-0">

                Manage student admission applications.

            </p>

        </div>

    </div>


    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <i class="fas fa-circle-exclamation"></i>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <!-- STATISTICS -->

    <div class="row g-3 mb-4">


        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted small">
                                Total Applications
                            </div>

                            <h3 class="mb-0">
                                <?= $total_count ?>
                            </h3>

                        </div>

                        <div
                            class="rounded-circle bg-success bg-opacity-10
                            text-success d-flex align-items-center
                            justify-content-center"
                            style="width:50px;height:50px;"
                        >

                            <i class="fas fa-file-lines fa-lg"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted small">
                                Pending
                            </div>

                            <h3 class="mb-0 text-warning">
                                <?= $pending_count ?>
                            </h3>

                        </div>

                        <div
                            class="rounded-circle bg-warning bg-opacity-10
                            text-warning d-flex align-items-center
                            justify-content-center"
                            style="width:50px;height:50px;"
                        >

                            <i class="fas fa-clock fa-lg"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted small">
                                Approved
                            </div>

                            <h3 class="mb-0 text-success">
                                <?= $approved_count ?>
                            </h3>

                        </div>

                        <div
                            class="rounded-circle bg-success bg-opacity-10
                            text-success d-flex align-items-center
                            justify-content-center"
                            style="width:50px;height:50px;"
                        >

                            <i class="fas fa-circle-check fa-lg"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="text-muted small">
                                Rejected
                            </div>

                            <h3 class="mb-0 text-danger">
                                <?= $rejected_count ?>
                            </h3>

                        </div>

                        <div
                            class="rounded-circle bg-danger bg-opacity-10
                            text-danger d-flex align-items-center
                            justify-content-center"
                            style="width:50px;height:50px;"
                        >

                            <i class="fas fa-circle-xmark fa-lg"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- FILTER -->

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form
                method="GET"
                class="row g-3 align-items-end"
            >


                <div class="col-md-5">

                    <label class="form-label fw-semibold">

                        Search

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="fas fa-search"></i>

                        </span>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Application no, name, phone, school..."
                            value="<?= htmlspecialchars($search) ?>"
                        >

                    </div>

                </div>


                <div class="col-md-3">

                    <label class="form-label fw-semibold">

                        Status

                    </label>

                    <select
                        name="status"
                        class="form-select"
                    >

                        <option value="">
                            All Applications
                        </option>

                        <option
                            value="Pending"
                            <?= $status === 'Pending'
                                ? 'selected'
                                : '' ?>
                        >
                            Pending
                        </option>

                        <option
                            value="Approved"
                            <?= $status === 'Approved'
                                ? 'selected'
                                : '' ?>
                        >
                            Approved
                        </option>

                        <option
                            value="Rejected"
                            <?= $status === 'Rejected'
                                ? 'selected'
                                : '' ?>
                        >
                            Rejected
                        </option>

                    </select>

                </div>


                <div class="col-md-4">

                    <div class="d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-success"
                        >

                            <i class="fas fa-filter"></i>

                            Filter

                        </button>


                        <a
                            href="index.php"
                            class="btn btn-outline-secondary"
                        >

                            <i class="fas fa-rotate-left"></i>

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- TABLE -->

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0">

                    <i class="fas fa-users text-success"></i>

                    Admission Applications

                </h5>

                <span class="badge bg-success">

                    <?= count($applications) ?>

                    Records

                </span>

            </div>

        </div>


        <div class="card-body p-0">


            <?php if (!empty($applications)): ?>


                <div class="table-responsive">

                    <table
                        class="table table-hover align-middle mb-0"
                    >

                        <thead class="table-light">

                            <tr>

                                <th>#</th>

                                <th>Passport</th>

                                <th>Application No.</th>

                                <th>Applicant</th>

                                <th>Class</th>

                                <th>School</th>

                                <th>Phone</th>

                                <th>Status</th>

                                <th>Date</th>

                                <th class="text-center">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach (
                                $applications
                                as
                                $index => $application
                            ): ?>


                                <?php

                                /*
                                |--------------------------------------------------------------------------
                                | APPLICATION PASSPORT
                                |--------------------------------------------------------------------------
                                */

                                $passport =
                                    trim(
                                        $application['passport'] ?? ''
                                    );

                                $passport_url = '';

                                if ($passport !== '') {

                                    $passport_url =
                                        "../../uploads/applications/" .
                                        rawurlencode($passport);

                                }

                                ?>


                                <tr>


                                    <!-- NUMBER -->

                                    <td>

                                        <?= $index + 1 ?>

                                    </td>


                                    <!-- PASSPORT -->

                                    <td>

                                        <?php if (
                                            $passport_url !== ''
                                        ): ?>

                                            <img
                                                src="<?= htmlspecialchars($passport_url) ?>"
                                                class="application-photo"
                                                alt="Passport"
                                                onerror="
                                                    this.style.display='none';
                                                    this.nextElementSibling.style.display='flex';
                                                "
                                            >


                                            <div
                                                class="application-photo-placeholder"
                                                style="display:none;"
                                            >

                                                <i class="fas fa-user"></i>

                                            </div>

                                        <?php else: ?>

                                            <div
                                                class="application-photo-placeholder"
                                            >

                                                <i class="fas fa-user"></i>

                                            </div>

                                        <?php endif; ?>

                                    </td>


                                    <!-- APPLICATION NUMBER -->

                                    <td>

                                        <strong class="text-success">

                                            <?= htmlspecialchars(
                                                $application['application_no']
                                            ) ?>

                                        </strong>

                                    </td>


                                    <!-- APPLICANT -->

                                    <td>

                                        <div class="fw-semibold">

                                            <?= htmlspecialchars(
                                                $application['fullname']
                                            ) ?>

                                        </div>

                                        <small class="text-muted">

                                            <?= htmlspecialchars(
                                                $application['gender'] ?? ''
                                            ) ?>

                                            <?php if (
                                                !empty(
                                                    $application['age']
                                                )
                                            ): ?>

                                                •

                                                <?= (int)
                                                    $application['age'] ?>

                                                years

                                            <?php endif; ?>

                                        </small>

                                    </td>


                                    <!-- CLASS -->

                                    <td>

                                        <span class="badge bg-secondary">

                                            <?= htmlspecialchars(
                                                $application['class']
                                                ?? 'N/A'
                                            ) ?>

                                        </span>

                                    </td>


                                    <!-- SCHOOL -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $application['school']
                                            ?? 'N/A'
                                        ) ?>

                                    </td>


                                    <!-- PHONE -->

                                    <td>

                                        <?= htmlspecialchars(
                                            $application['phone']
                                            ?? 'N/A'
                                        ) ?>

                                    </td>


                                    <!-- STATUS -->

                                    <td>

                                        <?php

                                        $app_status =
                                            strtolower(
                                                trim(
                                                    $application['status']
                                                    ?? ''
                                                )
                                            );

                                        ?>


                                        <?php if (
                                            $app_status === 'pending'
                                        ): ?>

                                            <span
                                                class="badge bg-warning text-dark"
                                            >

                                                <i class="fas fa-clock"></i>

                                                Pending

                                            </span>


                                        <?php elseif (
                                            $app_status === 'approved'
                                        ): ?>

                                            <span
                                                class="badge bg-success"
                                            >

                                                <i class="fas fa-check"></i>

                                                Approved

                                            </span>


                                        <?php elseif (
                                            $app_status === 'rejected'
                                        ): ?>

                                            <span
                                                class="badge bg-danger"
                                            >

                                                <i class="fas fa-xmark"></i>

                                                Rejected

                                            </span>


                                        <?php else: ?>

                                            <span
                                                class="badge bg-secondary"
                                            >

                                                <?= htmlspecialchars(
                                                    $application['status']
                                                ) ?>

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- DATE -->

                                    <td>

                                        <?php

                                        $date =
                                            $application['created_at']
                                            ?? null;

                                        echo $date
                                            ? htmlspecialchars(
                                                date(
                                                    'd M Y',
                                                    strtotime($date)
                                                )
                                            )
                                            : 'N/A';

                                        ?>

                                    </td>


                                    <!-- ACTION -->

                                    <td class="text-center">

                                        <a
                                            href="view.php?id=<?= (int) $application['id'] ?>"
                                            class="btn btn-sm btn-outline-success"
                                        >

                                            <i class="fas fa-eye"></i>

                                            View

                                        </a>

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <div class="text-center py-5">

                    <div
                        class="mb-3 text-muted"
                        style="font-size:50px;"
                    >

                        <i class="fas fa-folder-open"></i>

                    </div>

                    <h5>
                        No Applications Found
                    </h5>

                    <p class="text-muted mb-0">

                        There are no applications matching
                        your current filter.

                    </p>

                </div>


            <?php endif; ?>


        </div>

    </div>


</div>


<?php

require_once "../../includes/admin_footer.php";

?>
```
