```php
<?php

require_once "../../config/database.php";

session_start();

/*
|--------------------------------------------------------------------------
| SEARCH & FILTER
|--------------------------------------------------------------------------
*/

$search = trim($_GET['search'] ?? '');
$class_filter = trim($_GET['class'] ?? '');
$status_filter = trim($_GET['status'] ?? '');


/*
|--------------------------------------------------------------------------
| BUILD QUERY
|--------------------------------------------------------------------------
*/

$where = [
    "admission_no IS NOT NULL",
    "admission_no != ''"
];

$params = [];


if ($search !== '') {

    $where[] = "
        (
            fullname LIKE ?
            OR admission_no LIKE ?
            OR phone LIKE ?
            OR email LIKE ?
        )
    ";

    $search_value = "%{$search}%";

    $params[] = $search_value;
    $params[] = $search_value;
    $params[] = $search_value;
    $params[] = $search_value;
}


if ($class_filter !== '') {

    $where[] = "class = ?";

    $params[] = $class_filter;
}


if ($status_filter !== '') {

    $where[] = "status = ?";

    $params[] = $status_filter;
}


$where_sql = implode(
    " AND ",
    $where
);


/*
|--------------------------------------------------------------------------
| GET ADMISSIONS
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            admission_no,
            fullname,
            gender,
            age,
            phone,
            email,
            school,
            class,
            science_career,
            passport,
            status,
            created_at

        FROM students

        WHERE {$where_sql}

        ORDER BY id DESC
    ");

    $stmt->execute($params);

    $students = $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );


} catch (PDOException $e) {

    die(
        "Database error: " .
        htmlspecialchars(
            $e->getMessage()
        )
    );

}


/*
|--------------------------------------------------------------------------
| STATISTICS
|--------------------------------------------------------------------------
*/

try {

    $total_admissions = $pdo->query("
        SELECT COUNT(*)
        FROM students
        WHERE admission_no IS NOT NULL
        AND admission_no != ''
    ")->fetchColumn();


    $active_students = $pdo->query("
        SELECT COUNT(*)
        FROM students
        WHERE admission_no IS NOT NULL
        AND admission_no != ''
        AND status = 'Active'
    ")->fetchColumn();


    $male_students = $pdo->query("
        SELECT COUNT(*)
        FROM students
        WHERE admission_no IS NOT NULL
        AND admission_no != ''
        AND LOWER(gender) = 'male'
    ")->fetchColumn();


    $female_students = $pdo->query("
        SELECT COUNT(*)
        FROM students
        WHERE admission_no IS NOT NULL
        AND admission_no != ''
        AND LOWER(gender) = 'female'
    ")->fetchColumn();


} catch (PDOException $e) {

    $total_admissions = 0;
    $active_students = 0;
    $male_students = 0;
    $female_students = 0;

}


/*
|--------------------------------------------------------------------------
| GET CLASSES
|--------------------------------------------------------------------------
*/

try {

    $class_stmt = $pdo->query("
        SELECT DISTINCT class
        FROM students
        WHERE admission_no IS NOT NULL
        AND admission_no != ''
        AND class IS NOT NULL
        AND class != ''
        ORDER BY class ASC
    ");

    $classes = $class_stmt->fetchAll(
        PDO::FETCH_COLUMN
    );

} catch (PDOException $e) {

    $classes = [];

}


/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

function h($value)
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}


function formatDate($date)
{
    if (
        empty($date) ||
        $date === '0000-00-00' ||
        $date === '0000-00-00 00:00:00'
    ) {
        return 'N/A';
    }

    $time = strtotime($date);

    if (!$time) {
        return 'N/A';
    }

    return date(
        'd M Y',
        $time
    );
}


function passportPath($passport)
{
    if (
        empty($passport)
    ) {
        return '';
    }

    $file =
        __DIR__ .
        "/../../uploads/students/" .
        $passport;

    if (!file_exists($file)) {
        return '';
    }

    return "../../uploads/students/" .
        $passport;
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
    Admissions |
    PSFP Admin
</title>


<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>


<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>


<style>

/*
|--------------------------------------------------------------------------
| GENERAL
|--------------------------------------------------------------------------
*/

* {
    box-sizing: border-box;
}


body {

    margin: 0;

    background:
        #f4f7f6;

    color:
        #263238;

    font-family:
        Arial,
        Helvetica,
        sans-serif;

}


/*
|--------------------------------------------------------------------------
| PAGE
|--------------------------------------------------------------------------
*/

.page-wrapper {

    max-width:
        1400px;

    margin:
        30px auto;

    padding:
        0 20px;

}


/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

.page-header {

    background:
        linear-gradient(
            135deg,
            #064e3b,
            #087f5b
        );

    color:
        white;

    border-radius:
        18px;

    padding:
        24px 28px;

    margin-bottom:
        22px;

    box-shadow:
        0 10px 30px
        rgba(0,0,0,.10);

}


.header-content {

    display:
        flex;

    align-items:
        center;

    justify-content:
        space-between;

    gap:
        20px;

}


.brand {

    display:
        flex;

    align-items:
        center;

    gap:
        15px;

}


.brand-logo {

    width:
        68px;

    height:
        68px;

    object-fit:
        contain;

    background:
        white;

    border-radius:
        50%;

    padding:
        5px;

}


.brand-title {

    margin:
        0;

    font-size:
        24px;

    font-weight:
        800;

}


.brand-subtitle {

    margin:
        4px 0 0;

    color:
        #d1fae5;

    font-size:
        13px;

}


.back-btn {

    background:
        white;

    color:
        #064e3b;

    text-decoration:
        none;

    border-radius:
        9px;

    padding:
        11px 17px;

    font-weight:
        700;

}


.back-btn:hover {

    background:
        #ecfdf5;

    color:
        #064e3b;

}


/*
|--------------------------------------------------------------------------
| STATISTICS
|--------------------------------------------------------------------------
*/

.stats-grid {

    display:
        grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap:
        18px;

    margin-bottom:
        22px;

}


.stat-card {

    background:
        white;

    border-radius:
        15px;

    padding:
        20px;

    box-shadow:
        0 7px 25px
        rgba(0,0,0,.06);

    border:
        1px solid #e8eeee;

    display:
        flex;

    align-items:
        center;

    gap:
        15px;

}


.stat-icon {

    width:
        52px;

    height:
        52px;

    border-radius:
        13px;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    font-size:
        21px;

}


.icon-green {

    background:
        #d1fae5;

    color:
        #047857;

}


.icon-gold {

    background:
        #fef3c7;

    color:
        #a16207;

}


.icon-blue {

    background:
        #dbeafe;

    color:
        #1d4ed8;

}


.icon-red {

    background:
        #fee2e2;

    color:
        #b91c1c;

}


.stat-number {

    font-size:
        25px;

    font-weight:
        800;

    color:
        #064e3b;

}


.stat-label {

    font-size:
        12px;

    color:
        #6b7280;

    margin-top:
        2px;

}


/*
|--------------------------------------------------------------------------
| MAIN CARD
|--------------------------------------------------------------------------
*/

.main-card {

    background:
        white;

    border-radius:
        18px;

    box-shadow:
        0 10px 35px
        rgba(0,0,0,.07);

    overflow:
        hidden;

}


/*
|--------------------------------------------------------------------------
| CARD HEADER
|--------------------------------------------------------------------------
*/

.card-header-custom {

    padding:
        20px 24px;

    background:
        #ecfdf5;

    border-bottom:
        1px solid #d1fae5;

    display:
        flex;

    align-items:
        center;

    justify-content:
        space-between;

    gap:
        15px;

}


.card-header-custom h3 {

    margin:
        0;

    color:
        #064e3b;

    font-size:
        19px;

    font-weight:
        800;

}


.card-header-custom p {

    margin:
        5px 0 0;

    color:
        #6b7280;

    font-size:
        12px;

}


/*
|--------------------------------------------------------------------------
| FILTER AREA
|--------------------------------------------------------------------------
*/

.filter-area {

    padding:
        20px 24px;

    border-bottom:
        1px solid #eeeeee;

}


.filter-form {

    display:
        grid;

    grid-template-columns:
        2fr 1fr 1fr auto;

    gap:
        12px;

}


.form-control,
.form-select {

    min-height:
        44px;

    border:
        1px solid #d9e1df;

    border-radius:
        9px;

}


.form-control:focus,
.form-select:focus {

    border-color:
        #087f5b;

    box-shadow:
        0 0 0 3px
        rgba(8,127,91,.10);

}


.search-btn {

    background:
        #064e3b;

    color:
        white;

    border:
        none;

    border-radius:
        9px;

    padding:
        0 20px;

    font-weight:
        700;

}


.search-btn:hover {

    background:
        #087f5b;

}


.clear-btn {

    background:
        #f3f4f6;

    color:
        #374151;

    border:
        1px solid #e5e7eb;

    border-radius:
        9px;

    padding:
        10px 15px;

    text-decoration:
        none;

    font-weight:
        600;

}


/*
|--------------------------------------------------------------------------
| TABLE
|--------------------------------------------------------------------------
*/

.table-container {

    overflow-x:
        auto;

}


table {

    width:
        100%;

    border-collapse:
        collapse;

    min-width:
        1000px;

}


thead th {

    background:
        #f8fafc;

    color:
        #475569;

    font-size:
        11px;

    text-transform:
        uppercase;

    letter-spacing:
        .5px;

    padding:
        15px 12px;

    border-bottom:
        2px solid #e5e7eb;

    white-space:
        nowrap;

}


tbody td {

    padding:
        13px 12px;

    border-bottom:
        1px solid #edf0f0;

    vertical-align:
        middle;

    font-size:
        13px;

}


tbody tr:hover {

    background:
        #f9fdfb;

}


/*
|--------------------------------------------------------------------------
| STUDENT
|--------------------------------------------------------------------------
*/

.student-cell {

    display:
        flex;

    align-items:
        center;

    gap:
        11px;

    min-width:
        210px;

}


.student-photo {

    width:
        44px;

    height:
        52px;

    object-fit:
        cover;

    border-radius:
        7px;

    border:
        2px solid #d4af37;

}


.no-photo {

    width:
        44px;

    height:
        52px;

    border-radius:
        7px;

    background:
        #f1f5f9;

    color:
        #94a3b8;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    border:
        1px solid #e2e8f0;

}


.student-name {

    font-weight:
        700;

    color:
        #064e3b;

}


.admission-no {

    font-size:
        11px;

    color:
        #b08a18;

    margin-top:
        3px;

    font-weight:
        700;

}


/*
|--------------------------------------------------------------------------
| BADGES
|--------------------------------------------------------------------------
*/

.badge-custom {

    display:
        inline-block;

    padding:
        6px 10px;

    border-radius:
        50px;

    font-size:
        10px;

    font-weight:
        800;

}


.badge-active {

    background:
        #d1fae5;

    color:
        #047857;

}


.badge-inactive {

    background:
        #fee2e2;

    color:
        #b91c1c;

}


.badge-other {

    background:
        #f1f5f9;

    color:
        #475569;

}


/*
|--------------------------------------------------------------------------
| ACTIONS
|--------------------------------------------------------------------------
*/

.actions {

    display:
        flex;

    gap:
        6px;

    white-space:
        nowrap;

}


.action-btn {

    width:
        34px;

    height:
        34px;

    display:
        inline-flex;

    align-items:
        center;

    justify-content:
        center;

    border-radius:
        8px;

    text-decoration:
        none;

    font-size:
        13px;

}


.view-btn {

    background:
        #dbeafe;

    color:
        #1d4ed8;

}


.print-btn {

    background:
        #d1fae5;

    color:
        #047857;

}


.action-btn:hover {

    transform:
        translateY(-1px);

}


/*
|--------------------------------------------------------------------------
| EMPTY
|--------------------------------------------------------------------------
*/

.empty-state {

    padding:
        65px 20px;

    text-align:
        center;

    color:
        #6b7280;

}


.empty-icon {

    font-size:
        45px;

    color:
        #cbd5e1;

    margin-bottom:
        12px;

}


.empty-state h4 {

    margin:
        0 0 6px;

    color:
        #475569;

}


/*
|--------------------------------------------------------------------------
| FOOTER
|--------------------------------------------------------------------------
*/

.table-footer {

    padding:
        16px 24px;

    background:
        #fafafa;

    border-top:
        1px solid #eeeeee;

    color:
        #6b7280;

    font-size:
        12px;

}


/*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

@media (max-width: 900px) {

    .stats-grid {

        grid-template-columns:
            repeat(2, 1fr);

    }


    .filter-form {

        grid-template-columns:
            1fr 1fr;

    }

}


@media (max-width: 600px) {

    .page-wrapper {

        margin-top:
            15px;

        padding:
            0 10px;

    }


    .header-content {

        flex-direction:
            column;

        align-items:
            flex-start;

    }


    .stats-grid {

        grid-template-columns:
            1fr;

    }


    .filter-form {

        grid-template-columns:
            1fr;

    }


    .search-btn {

        min-height:
            44px;

    }

}

</style>

</head>


<body>


<div class="page-wrapper">


<!-- ==========================================================
     HEADER
     ========================================================== -->

<div class="page-header">

    <div class="header-content">


        <div class="brand">

            <img
                src="../../assets/images/logo.png"
                class="brand-logo"
                alt="PSFP Logo"
                onerror="this.style.display='none';"
            >


            <div>

                <h1 class="brand-title">

                    Admissions

                </h1>


                <p class="brand-subtitle">

                    Premier Science Foundation Programme
                    &nbsp; • &nbsp;
                    Building Future Scientists

                </p>

            </div>

        </div>


        <a
            href="../dashboard.php"
            class="back-btn"
        >

            <i class="fas fa-arrow-left"></i>

            Dashboard

        </a>


    </div>

</div>



<!-- ==========================================================
     STATISTICS
     ========================================================== -->

<div class="stats-grid">


    <div class="stat-card">

        <div class="stat-icon icon-green">

            <i class="fas fa-user-graduate"></i>

        </div>


        <div>

            <div class="stat-number">

                <?= number_format(
                    (int)$total_admissions
                ) ?>

            </div>

            <div class="stat-label">

                Total Admissions

            </div>

        </div>

    </div>



    <div class="stat-card">

        <div class="stat-icon icon-gold">

            <i class="fas fa-circle-check"></i>

        </div>


        <div>

            <div class="stat-number">

                <?= number_format(
                    (int)$active_students
                ) ?>

            </div>

            <div class="stat-label">

                Active Students

            </div>

        </div>

    </div>



    <div class="stat-card">

        <div class="stat-icon icon-blue">

            <i class="fas fa-mars"></i>

        </div>


        <div>

            <div class="stat-number">

                <?= number_format(
                    (int)$male_students
                ) ?>

            </div>

            <div class="stat-label">

                Male Students

            </div>

        </div>

    </div>



    <div class="stat-card">

        <div class="stat-icon icon-red">

            <i class="fas fa-venus"></i>

        </div>


        <div>

            <div class="stat-number">

                <?= number_format(
                    (int)$female_students
                ) ?>

            </div>

            <div class="stat-label">

                Female Students

            </div>

        </div>

    </div>


</div>



<!-- ==========================================================
     MAIN CARD
     ========================================================== -->

<div class="main-card">


    <div class="card-header-custom">


        <div>

            <h3>

                <i class="fas fa-users"></i>

                Admitted Students

            </h3>


            <p>

                Students whose applications have been
                approved and admission numbers assigned.

            </p>

        </div>


        <div>

            <span class="badge-custom badge-active">

                <?= count($students) ?>

                Result(s)

            </span>

        </div>


    </div>



    <!-- ======================================================
         FILTER
         ====================================================== -->

    <div class="filter-area">


        <form
            method="GET"
            class="filter-form"
        >


            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search name, admission no, phone or email..."
                value="<?= h($search) ?>"
            >


            <select
                name="class"
                class="form-select"
            >

                <option value="">

                    All Classes

                </option>


                <?php foreach ($classes as $class): ?>

                    <option
                        value="<?= h($class) ?>"
                        <?= $class_filter === $class
                            ? 'selected'
                            : '' ?>
                    >

                        <?= h($class) ?>

                    </option>

                <?php endforeach; ?>

            </select>



            <select
                name="status"
                class="form-select"
            >

                <option value="">

                    All Status

                </option>


                <option
                    value="Active"
                    <?= $status_filter === 'Active'
                        ? 'selected'
                        : '' ?>
                >

                    Active

                </option>


                <option
                    value="Inactive"
                    <?= $status_filter === 'Inactive'
                        ? 'selected'
                        : '' ?>
                >

                    Inactive

                </option>

            </select>



            <div style="display:flex; gap:8px;">

                <button
                    type="submit"
                    class="search-btn"
                >

                    <i class="fas fa-search"></i>

                    Search

                </button>


                <?php if (
                    $search !== '' ||
                    $class_filter !== '' ||
                    $status_filter !== ''
                ): ?>

                    <a
                        href="index.php"
                        class="clear-btn"
                    >

                        <i class="fas fa-times"></i>

                    </a>

                <?php endif; ?>

            </div>


        </form>

    </div>



    <!-- ======================================================
         TABLE
         ====================================================== -->

    <div class="table-container">


    <?php if (!empty($students)): ?>


        <table>


            <thead>

            <tr>

                <th>
                    Student
                </th>

                <th>
                    Gender
                </th>

                <th>
                    School / Class
                </th>

                <th>
                    Science Career
                </th>

                <th>
                    Admission Date
                </th>

                <th>
                    Status
                </th>

                <th>
                    Actions
                </th>

            </tr>

            </thead>


            <tbody>


            <?php foreach ($students as $student): ?>


                <?php

                $photo =
                    passportPath(
                        $student['passport']
                    );

                ?>


                <tr>


                    <!-- STUDENT -->

                    <td>

                        <div class="student-cell">


                            <?php if ($photo !== ''): ?>

                                <img
                                    src="<?= h($photo) ?>"
                                    class="student-photo"
                                    alt="Passport"
                                >

                            <?php else: ?>

                                <div class="no-photo">

                                    <i class="fas fa-user"></i>

                                </div>

                            <?php endif; ?>


                            <div>

                                <div class="student-name">

                                    <?= h(
                                        $student['fullname']
                                    ) ?>

                                </div>


                                <div class="admission-no">

                                    <?= h(
                                        $student['admission_no']
                                    ) ?>

                                </div>

                            </div>


                        </div>

                    </td>



                    <!-- GENDER -->

                    <td>

                        <?= h(
                            $student['gender'] ??
                            'N/A'
                        ) ?>

                    </td>



                    <!-- SCHOOL / CLASS -->

                    <td>

                        <strong>

                            <?= h(
                                $student['school'] ??
                                'N/A'
                            ) ?>

                        </strong>

                        <br>

                        <small
                            style="color:#6b7280;"
                        >

                            <?= h(
                                $student['class'] ??
                                'N/A'
                            ) ?>

                        </small>

                    </td>



                    <!-- SCIENCE CAREER -->

                    <td>

                        <?= h(
                            $student['science_career'] ??
                            'N/A'
                        ) ?>

                    </td>



                    <!-- DATE -->

                    <td>

                        <?= formatDate(
                            $student['created_at'] ??
                            null
                        ) ?>

                    </td>



                    <!-- STATUS -->

                    <td>


                        <?php

                        $student_status =
                            strtolower(
                                trim(
                                    $student['status'] ??
                                    ''
                                )
                            );

                        ?>


                        <?php if (
                            $student_status ===
                            'active'
                        ): ?>

                            <span
                                class="badge-custom badge-active"
                            >

                                Active

                            </span>

                        <?php elseif (
                            $student_status ===
                            'inactive'
                        ): ?>

                            <span
                                class="badge-custom badge-inactive"
                            >

                                Inactive

                            </span>

                        <?php else: ?>

                            <span
                                class="badge-custom badge-other"
                            >

                                <?= h(
                                    $student['status'] ??
                                    'N/A'
                                ) ?>

                            </span>

                        <?php endif; ?>


                    </td>



                    <!-- ACTIONS -->

                    <td>


                        <div class="actions">


                            <!-- VIEW -->

                            <a
                                href="view.php?id=<?= (int)$student['id'] ?>"
                                class="action-btn view-btn"
                                title="View Admission"
                            >

                                <i class="fas fa-eye"></i>

                            </a>


                            <!-- PRINT -->

                            <a
                                href="print.php?id=<?= (int)$student['id'] ?>"
                                class="action-btn print-btn"
                                title="Print Admission Letter"
                                target="_blank"
                            >

                                <i class="fas fa-print"></i>

                            </a>


                        </div>


                    </td>


                </tr>


            <?php endforeach; ?>


            </tbody>


        </table>


    <?php else: ?>


        <div class="empty-state">


            <div class="empty-icon">

                <i class="fas fa-user-graduate"></i>

            </div>


            <h4>

                No admitted students found

            </h4>


            <p>

                There are currently no admission records
                matching your search or filter.

            </p>


        </div>


    <?php endif; ?>


    </div>



    <!-- ======================================================
         FOOTER
         ====================================================== -->

    <div class="table-footer">

        Showing

        <strong>

            <?= count($students) ?>

        </strong>

        admitted student(s).

        <?php if (
            $search !== '' ||
            $class_filter !== '' ||
            $status_filter !== ''
        ): ?>

            &nbsp; Filtered results are being displayed.

        <?php endif; ?>

    </div>


</div>


</div>


</body>

</html>
```
