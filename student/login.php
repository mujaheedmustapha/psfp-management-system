<?php

/*
|--------------------------------------------------------------------------
| SESSION
|--------------------------------------------------------------------------
|
| Start session only if it has not already been started.
| This prevents:
|
| session_start(): Ignoring session_start() because a session is already active
|
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/*
|--------------------------------------------------------------------------
| DATABASE CONNECTION
|--------------------------------------------------------------------------
*/

$host = "localhost";
$dbname = "psfp";
$username = "root";
$password = "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE =>
                PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE =>
                PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $e) {

    die(
        "Database connection failed: " .
        htmlspecialchars($e->getMessage())
    );

}


/*
|--------------------------------------------------------------------------
| LOGIN PROCESS
|--------------------------------------------------------------------------
*/

$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $admission_no =
        trim(
            $_POST["admission_no"] ?? ""
        );

    $login_password =
        $_POST["password"] ?? "";


    /*
    |--------------------------------------------------------------------------
    | VALIDATE INPUT
    |--------------------------------------------------------------------------
    */

    if (
        $admission_no === "" ||
        $login_password === ""
    ) {

        $error =
            "Please enter your admission number and password.";

    } else {

        try {

            /*
            |--------------------------------------------------------------------------
            | FIND STUDENT
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare("
                SELECT
                    *
                FROM students
                WHERE admission_no = :admission_no
                LIMIT 1
            ");

            $stmt->execute([
                ":admission_no" =>
                    $admission_no
            ]);


            $student =
                $stmt->fetch();


            /*
            |--------------------------------------------------------------------------
            | STUDENT NOT FOUND
            |--------------------------------------------------------------------------
            */

            if (!$student) {

                $error =
                    "Invalid admission number or password.";

            } else {


                /*
                |--------------------------------------------------------------------------
                | VERIFY PASSWORD
                |--------------------------------------------------------------------------
                |
                | Password is stored as a secure password hash.
                |
                */

                if (
                    !empty($student["password"]) &&
                    password_verify(
                        $login_password,
                        $student["password"]
                    )
                ) {


                    /*
                    |--------------------------------------------------------------------------
                    | CHECK STUDENT STATUS
                    |--------------------------------------------------------------------------
                    */

                    if (
                        isset($student["status"]) &&
                        strtolower(
                            trim(
                                $student["status"]
                            )
                        ) !== "active"
                    ) {

                        $error =
                            "Your student account is not active.";

                    } else {


                        /*
                        |--------------------------------------------------------------------------
                        | LOGIN SUCCESS
                        |--------------------------------------------------------------------------
                        */

                        session_regenerate_id(true);


                        /*
                        | Store student information
                        */

                        $_SESSION["student_logged_in"] =
                            true;

                        $_SESSION["student_id"] =
                            $student["id"];

                        $_SESSION["admission_no"] =
                            $student["admission_no"];

                        $_SESSION["student_name"] =
                            $student["fullname"];

                        $_SESSION["student_class"] =
                            $student["class"];


                        /*
                        |--------------------------------------------------------------------------
                        | REDIRECT TO DASHBOARD
                        |--------------------------------------------------------------------------
                        */

                        header(
                            "Location: dashboard.php"
                        );

                        exit;

                    }

                } else {

                    /*
                    |--------------------------------------------------------------------------
                    | INVALID PASSWORD
                    |--------------------------------------------------------------------------
                    */

                    $error =
                        "Invalid admission number or password.";

                }

            }

        } catch (PDOException $e) {

            $error =
                "Database Error: " .
                $e->getMessage();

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
        Student Login - PSFP
    </title>


    <style>

        * {

            box-sizing:
                border-box;

            margin:
                0;

            padding:
                0;

        }


        body {

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background:
                #f3f6f8;

            min-height:
                100vh;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            padding:
                20px;

        }


        .login-container {

            width:
                100%;

            max-width:
                420px;

        }


        .login-card {

            background:
                #ffffff;

            border-radius:
                15px;

            padding:
                35px;

            box-shadow:
                0 10px 30px
                rgba(0, 0, 0, 0.10);

        }


        .logo {

            text-align:
                center;

            margin-bottom:
                20px;

        }


        .logo img {

            width:
                90px;

            height:
                90px;

            object-fit:
                contain;

        }


        .title {

            text-align:
                center;

            margin-bottom:
                8px;

            color:
                #087443;

            font-size:
                28px;

            font-weight:
                bold;

        }


        .subtitle {

            text-align:
                center;

            color:
                #666;

            font-size:
                14px;

            margin-bottom:
                30px;

        }


        .form-group {

            margin-bottom:
                20px;

        }


        label {

            display:
                block;

            margin-bottom:
                8px;

            font-weight:
                bold;

            color:
                #333;

        }


        input {

            width:
                100%;

            padding:
                13px 14px;

            border:
                1px solid #d0d7de;

            border-radius:
                8px;

            font-size:
                15px;

            outline:
                none;

            transition:
                0.2s;

        }


        input:focus {

            border-color:
                #087443;

            box-shadow:
                0 0 0 3px
                rgba(8, 116, 67, 0.10);

        }


        .login-btn {

            width:
                100%;

            padding:
                14px;

            border:
                none;

            border-radius:
                8px;

            background:
                #087443;

            color:
                white;

            font-size:
                16px;

            font-weight:
                bold;

            cursor:
                pointer;

            transition:
                0.2s;

        }


        .login-btn:hover {

            background:
                #065c35;

        }


        .error {

            background:
                #ffe1e1;

            color:
                #a40000;

            border:
                1px solid #ffbcbc;

            padding:
                12px 15px;

            border-radius:
                8px;

            margin-bottom:
                20px;

            font-size:
                14px;

        }


        .info {

            margin-top:
                25px;

            text-align:
                center;

            font-size:
                13px;

            color:
                #777;

        }


        .back {

            display:
                block;

            text-align:
                center;

            margin-top:
                20px;

            color:
                #087443;

            text-decoration:
                none;

            font-size:
                14px;

        }


        .back:hover {

            text-decoration:
                underline;

        }


        @media (max-width: 480px) {

            .login-card {

                padding:
                    25px 20px;

            }


            .title {

                font-size:
                    24px;

            }

        }

    </style>

</head>


<body>


<div class="login-container">


    <div class="login-card">


        <div class="logo">

            <img
                src="../assets/images/psfp-logo.png"
                alt="PSFP Logo"
                onerror="this.style.display='none';"
            >

        </div>


        <h1 class="title">
            Student Login
        </h1>


        <p class="subtitle">
            Premier Science Foundation Programme
        </p>


        <?php if ($error !== ""): ?>

            <div class="error">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            action=""
        >


            <div class="form-group">

                <label for="admission_no">

                    Admission Number

                </label>


                <input
                    type="text"
                    id="admission_no"
                    name="admission_no"
                    placeholder="Enter your admission number"
                    value="<?= htmlspecialchars(
                        $_POST["admission_no"] ?? ""
                    ) ?>"
                    autocomplete="username"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password">

                    Password

                </label>


                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

            </div>


            <button
                type="submit"
                class="login-btn"
            >

                Login

            </button>


        </form>


        <div class="info">

            Use your
            <strong>Admission Number</strong>
            and assigned password to access your student portal.

        </div>


        <a
            href="../index.php"
            class="back"
        >

            ← Back to PSFP Website

        </a>


    </div>


</div>


</body>

</html>
