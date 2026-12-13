<?php

session_start();

require_once __DIR__ . '/../config/database.php';


/*
|--------------------------------------------------------------------------
| CHECK STUDENT LOGIN
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION['student_logged_in']) ||
    $_SESSION['student_logged_in'] !== true ||
    !isset($_SESSION['student_id'])
) {
    header("Location: login.php");
    exit;
}


$error = "";

$announcements = [];


/*
|--------------------------------------------------------------------------
| GET ANNOUNCEMENTS
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->query("
        SELECT
            id,
            title,
            message,
            created_at
        FROM announcements
        ORDER BY id DESC
    ");

    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $error = $e->getMessage();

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
        Announcements | PSFP Student Portal
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #f4f7f5;

            color: #222;

        }


        /* NAVBAR */

        .navbar-custom {

            background: #087443;

            min-height: 70px;

            box-shadow:
                0 2px 10px
                rgba(0,0,0,.10);

        }


        .brand {

            color: white;

            text-decoration: none;

            font-size: 21px;

            font-weight: bold;

        }


        .brand:hover {

            color: white;

        }


        .dashboard-btn {

            color: white;

            border:
                1px solid
                rgba(255,255,255,.5);

            padding: 8px 14px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

        }


        .dashboard-btn:hover {

            background: white;

            color: #087443;

        }


        /* MAIN */

        .main-container {

            max-width: 1000px;

            margin: auto;

            padding: 30px 20px;

        }


        /* HEADER */

        .page-header {

            background: white;

            border-radius: 14px;

            padding: 25px;

            margin-bottom: 25px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,.06);

        }


        .header-icon {

            width: 55px;

            height: 55px;

            border-radius: 12px;

            background: #e9f5ef;

            color: #087443;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 25px;

            flex-shrink: 0;

        }


        .page-title {

            font-size: 25px;

            font-weight: bold;

            margin-bottom: 5px;

        }


        .page-subtitle {

            color: #777;

            margin: 0;

        }


        /* ANNOUNCEMENT */

        .announcement-card {

            background: white;

            border-radius: 12px;

            padding: 23px;

            margin-bottom: 18px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,.06);

            border-left:
                4px solid #087443;

        }


        .announcement-icon {

            width: 48px;

            height: 48px;

            border-radius: 10px;

            background: #e9f5ef;

            color: #087443;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 21px;

            flex-shrink: 0;

        }


        .announcement-title {

            font-size: 19px;

            font-weight: bold;

            margin-bottom: 6px;

        }


        .announcement-date {

            color: #888;

            font-size: 13px;

            margin-bottom: 14px;

        }


        .announcement-message {

            color: #444;

            line-height: 1.7;

            white-space: pre-line;

            margin: 0;

        }


        /* EMPTY */

        .empty-state {

            background: white;

            border-radius: 12px;

            padding: 55px 20px;

            text-align: center;

            color: #777;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,.05);

        }


        .empty-state i {

            font-size: 50px;

            color: #087443;

            margin-bottom: 15px;

        }


        /* FOOTER */

        footer {

            margin-top: 40px;

            padding: 20px;

            text-align: center;

            color: #777;

            font-size: 13px;

        }


        @media (max-width: 576px) {

            .main-container {

                padding: 20px 15px;

            }


            .page-title {

                font-size: 21px;

            }


            .announcement-card {

                padding: 18px;

            }

        }

    </style>

</head>


<body>


<!-- ==========================================================
     NAVBAR
=========================================================== -->

<nav class="navbar-custom">

    <div class="container-fluid px-4 py-3">

        <div
            class="d-flex
                   justify-content-between
                   align-items-center"
        >


            <a
                href="dashboard.php"
                class="brand"
            >

                <i class="fas fa-flask"></i>

                PSFP Student Portal

            </a>


            <a
                href="dashboard.php"
                class="dashboard-btn"
            >

                <i class="fas fa-arrow-left"></i>

                Dashboard

            </a>


        </div>

    </div>

</nav>



<!-- ==========================================================
     MAIN
=========================================================== -->

<div class="main-container">


    <!-- PAGE HEADER -->

    <div class="page-header">


        <div
            class="d-flex
                   align-items-center
                   gap-3"
        >


            <div class="header-icon">

                <i class="fas fa-bullhorn"></i>

            </div>


            <div>

                <div class="page-title">

                    Announcements

                </div>


                <p class="page-subtitle">

                    Latest news and important information
                    from PSFP.

                </p>

            </div>


        </div>


    </div>



    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-circle"></i>

            <strong>
                Database Error:
            </strong>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>



    <!-- ANNOUNCEMENTS -->

    <?php if (!empty($announcements)): ?>


        <?php foreach ($announcements as $announcement): ?>


            <div class="announcement-card">


                <div
                    class="d-flex
                           align-items-start
                           gap-3"
                >


                    <!-- ICON -->

                    <div class="announcement-icon">

                        <i class="fas fa-bullhorn"></i>

                    </div>


                    <!-- CONTENT -->

                    <div class="flex-grow-1">


                        <div class="announcement-title">

                            <?= htmlspecialchars(
                                $announcement['title']
                            ) ?>

                        </div>


                        <div class="announcement-date">

                            <i class="fas fa-calendar-days"></i>

                            <?= htmlspecialchars(
                                $announcement['created_at']
                            ) ?>

                        </div>


                        <p class="announcement-message">

                            <?= nl2br(
                                htmlspecialchars(
                                    $announcement['message']
                                )
                            ) ?>

                        </p>


                    </div>


                </div>


            </div>


        <?php endforeach; ?>


    <?php else: ?>


        <!-- NO ANNOUNCEMENT -->

        <div class="empty-state">


            <i class="fas fa-bullhorn"></i>


            <h5>

                No Announcements Yet

            </h5>


            <p class="mb-0">

                There are currently no announcements
                available.

            </p>


        </div>


    <?php endif; ?>


</div>



<!-- FOOTER -->

<footer>

    Premier Science Foundation Programme

    <br>

    <strong>

        Building Future Scientists

    </strong>

</footer>


</body>

</html>