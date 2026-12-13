<?php

session_start();

require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| Check Student Login
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = (int) $_SESSION['student_id'];


/*
|--------------------------------------------------------------------------
| Get Student
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            fullname,
            admission_no
        FROM students
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$student_id]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        die("Student account not found.");
    }

} catch (PDOException $e) {

    die("Database Error: " . htmlspecialchars($e->getMessage()));

}


/*
|--------------------------------------------------------------------------
| Get All Results
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            er.id,
            er.exam_id,
            er.score,
            er.grade,
            er.taken_at,

            e.exam_title,
            e.total_marks,
            e.exam_date

        FROM exam_results er

        INNER JOIN exams e
            ON e.id = er.exam_id

        WHERE er.student_id = ?

        ORDER BY er.id DESC
    ");

    $stmt->execute([$student_id]);

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Database Error: " . htmlspecialchars($e->getMessage()));

}

?>
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        My Results - PSFP Student Portal
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <style>

        body {
            background: #f4f7f6;
            font-family: Arial, sans-serif;
        }

        .topbar {
            background: #087f4f;
            color: white;
            padding: 18px 30px;
        }

        .topbar h3 {
            margin: 0;
            font-weight: bold;
        }

        .page-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 15px;
        }

        .page-title {
            color: #087f4f;
            font-weight: bold;
        }

        .student-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
            margin-bottom: 25px;
        }

        .results-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
            overflow: hidden;
        }

        .results-header {
            background: #087f4f;
            color: white;
            padding: 18px 20px;
        }

        .results-header h5 {
            margin: 0;
        }

        .table th {
            white-space: nowrap;
        }

        .grade-badge {
            display: inline-block;
            min-width: 40px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #087f4f;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        .empty-box {
            padding: 60px 20px;
            text-align: center;
            color: #777;
        }

        .empty-box i {
            font-size: 50px;
            color: #aaa;
            margin-bottom: 15px;
        }

        .btn-green {
            background: #087f4f;
            color: white;
        }

        .btn-green:hover {
            background: #066b42;
            color: white;
        }

        @media(max-width:768px) {

            .table-responsive {
                overflow-x: auto;
            }

        }

    </style>

</head>


<body>


<!-- TOP BAR -->

<div class="topbar">

    <h3>

        <i class="fas fa-flask"></i>

        PSFP Student Portal

    </h3>

</div>



<div class="page-container">


    <!-- PAGE TITLE -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="page-title">

                <i class="fas fa-chart-line"></i>

                My Results

            </h2>

            <p class="text-muted mb-0">

                View your CBT examination results.

            </p>

        </div>


        <a
            href="dashboard.php"
            class="btn btn-secondary"
        >

            <i class="fas fa-arrow-left"></i>

            Dashboard

        </a>

    </div>



    <!-- STUDENT INFO -->

    <div class="student-card">

        <div class="row">

            <div class="col-md-6">

                <strong>

                    Student Name

                </strong>

                <div class="mt-1">

                    <?= htmlspecialchars($student['fullname']) ?>

                </div>

            </div>


            <div class="col-md-6 mt-3 mt-md-0">

                <strong>

                    Admission Number

                </strong>

                <div class="mt-1">

                    <?= htmlspecialchars($student['admission_no']) ?>

                </div>

            </div>

        </div>

    </div>



    <!-- RESULTS -->

    <div class="results-card">


        <div class="results-header">

            <h5>

                <i class="fas fa-list-check"></i>

                Examination Results

            </h5>

        </div>



        <?php if (count($results) > 0): ?>


            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Examination</th>

                            <th>Score</th>

                            <th>Percentage</th>

                            <th>Grade</th>

                            <th>Date</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    $number = 1;

                    foreach ($results as $row):

                        $score = (float) $row['score'];

                        $total = (int) $row['total_marks'];

                        $percentage = 0;

                        if ($total > 0) {
                            $percentage = round(
                                ($score / $total) * 100,
                                2
                            );
                        }

                    ?>

                        <tr>

                            <td>

                                <?= $number++ ?>

                            </td>


                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $row['exam_title']
                                    ) ?>

                                </strong>

                            </td>


                            <td>

                                <strong>

                                    <?= htmlspecialchars($score) ?>

                                </strong>

                                /

                                <?= htmlspecialchars($total) ?>

                            </td>


                            <td>

                                <?= $percentage ?>%

                            </td>


                            <td>

                                <span class="grade-badge">

                                    <?= htmlspecialchars(
                                        strtoupper($row['grade'])
                                    ) ?>

                                </span>

                            </td>


                            <td>

                                <?= date(
                                    "d M Y",
                                    strtotime($row['taken_at'])
                                ) ?>

                            </td>


                            <td>

                                <a
                                    href="cbt/result.php?exam_id=<?= (int) $row['exam_id'] ?>"
                                    class="btn btn-sm btn-green"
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


            <div class="empty-box">

                <i class="fas fa-file-circle-xmark"></i>

                <h5>

                    No Results Yet

                </h5>

                <p>

                    You have not completed any examination yet.

                </p>

                <a
                    href="dashboard.php"
                    class="btn btn-green"
                >

                    <i class="fas fa-arrow-left"></i>

                    Back to Dashboard

                </a>

            </div>


        <?php endif; ?>


    </div>


</div>


</body>

</html>