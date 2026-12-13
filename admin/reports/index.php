<?php
// PSFP - Reports Dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports | PSFP Admin</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7f6;
            color: #263238;
        }

        .page {
            max-width: 1250px;
            margin: auto;
            padding: 30px;
        }

        /* HEADER */
        .page-header {
            background: linear-gradient(135deg, #075e3a, #0b7a4b);
            color: white;
            padding: 28px 30px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .page-header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-header p {
            opacity: .9;
            font-size: 14px;
        }

        /* BREADCRUMB */
        .breadcrumb {
            margin-bottom: 20px;
            font-size: 14px;
            color: #667085;
        }

        .breadcrumb a {
            color: #087443;
            text-decoration: none;
            font-weight: 600;
        }

        /* SECTION */
        .section-title {
            margin: 25px 0 15px;
        }

        .section-title h2 {
            font-size: 20px;
            color: #075e3a;
        }

        .section-title p {
            margin-top: 5px;
            color: #667085;
            font-size: 14px;
        }

        /* GRID */
        .reports-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        /* CARD */
        .report-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            min-height: 210px;
            border: 1px solid #e6ebe8;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .05);
            transition: .25s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .report-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .09);
            border-color: #0b7a4b;
        }

        .icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            background: #e8f5ef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 15px;
        }

        .report-card h3 {
            color: #075e3a;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .report-card p {
            color: #667085;
            font-size: 13px;
            line-height: 1.6;
        }

        .report-btn {
            display: inline-block;
            margin-top: 18px;
            padding: 10px 15px;
            background: #087443;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            transition: .2s;
        }

        .report-btn:hover {
            background: #064d31;
        }

        /* QUICK INFO */
        .info-box {
            background: white;
            border-left: 5px solid #c9a227;
            border-radius: 12px;
            padding: 18px 20px;
            margin-top: 28px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        }

        .info-box h3 {
            color: #075e3a;
            margin-bottom: 6px;
            font-size: 16px;
        }

        .info-box p {
            color: #667085;
            font-size: 13px;
            line-height: 1.6;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .reports-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .page {
                padding: 15px;
            }

            .page-header {
                padding: 22px;
            }

            .page-header h1 {
                font-size: 23px;
            }

            .reports-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <!-- HEADER -->
    <div class="page-header">
        <h1>Reports & Analytics</h1>
        <p>
            View, analyse and print important PSFP administrative reports.
        </p>
    </div>

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="../index.php">Dashboard</a>
        &nbsp;/&nbsp;
        Reports
    </div>

    <!-- REPORTS -->
    <div class="section-title">
        <h2>Available Reports</h2>
        <p>Select a report category below.</p>
    </div>

    <div class="reports-grid">

        <!-- STUDENT REPORT -->
        <div class="report-card">

            <div>
                <div class="icon">👨‍🎓</div>

                <h3>Student Reports</h3>

                <p>
                    View student statistics, students by batch,
                    gender statistics and other student information.
                </p>
            </div>

            <a href="students.php" class="report-btn">
                View Student Reports →
            </a>

        </div>


        <!-- ADMISSION REPORT -->
        <div class="report-card">

            <div>
                <div class="icon">📝</div>

                <h3>Admission Reports</h3>

                <p>
                    Analyse admission applications, approved applications,
                    rejected applications and admission statistics.
                </p>
            </div>

            <a href="admissions.php" class="report-btn">
                View Admission Reports →
            </a>

        </div>


        <!-- ATTENDANCE REPORT -->
        <div class="report-card">

            <div>
                <div class="icon">📅</div>

                <h3>Attendance Reports</h3>

                <p>
                    View attendance records, present and absent statistics,
                    and attendance performance by batch.
                </p>
            </div>

            <a href="attendance.php" class="report-btn">
                View Attendance Reports →
            </a>

        </div>


        <!-- EXAM REPORT -->
        <div class="report-card">

            <div>
                <div class="icon">💻</div>

                <h3>CBT / Exam Reports</h3>

                <p>
                    View examination participation, scores,
                    pass and fail statistics and exam performance.
                </p>
            </div>

            <a href="exams.php" class="report-btn">
                View Exam Reports →
            </a>

        </div>


        <!-- CERTIFICATE REPORT -->
        <div class="report-card">

            <div>
                <div class="icon">🎓</div>

                <h3>Certificate Reports</h3>

                <p>
                    View issued certificates, certificate statistics
                    and certificate records by batch.
                </p>
            </div>

            <a href="certificates.php" class="report-btn">
                View Certificate Reports →
            </a>

        </div>


        <!-- SYSTEM SUMMARY -->
        <div class="report-card">

            <div>
                <div class="icon">📊</div>

                <h3>System Summary</h3>

                <p>
                    Get an overall summary of students, admissions,
                    attendance, examinations and certificates.
                </p>
            </div>

            <a href="summary.php" class="report-btn">
                View System Summary →
            </a>

        </div>

    </div>


    <!-- INFO -->
    <div class="info-box">

        <h3>PSFP Reporting Centre</h3>

        <p>
            Reports displayed here will use the existing data from the
            PSFP system. No separate database records will be created
            for reports.
        </p>

    </div>

</div>

</body>
</html>