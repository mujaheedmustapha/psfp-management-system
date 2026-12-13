<?php
session_start();

require_once '../../config/database.php';

/*
|--------------------------------------------------------------------------
| ADMIN AUTHENTICATION
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| SETTINGS TABLE
|--------------------------------------------------------------------------
*/

try {

    // Get existing settings
    $stmt = $pdo->query("
        SELECT *
        FROM settings
        ORDER BY id ASC
        LIMIT 1
    ");

    $settings = $stmt->fetch(PDO::FETCH_ASSOC);


    /*
    |--------------------------------------------------------------------------
    | CREATE DEFAULT SETTINGS RECORD IF NONE EXISTS
    |--------------------------------------------------------------------------
    */

    if (!$settings) {

        $insert = $pdo->prepare("
            INSERT INTO settings
            (site_name, logo, email, phone, address)
            VALUES
            (?, ?, ?, ?, ?)
        ");

        $insert->execute([
            'Premier Science Foundation Programme',
            'assets/images/uploads/psfp_logo.png',
            '',
            '',
            ''
        ]);

        $stmt = $pdo->query("
            SELECT *
            FROM settings
            ORDER BY id ASC
            LIMIT 1
        ");

        $settings = $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE SETTINGS
    |--------------------------------------------------------------------------
    */

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $site_name = trim($_POST['site_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $address   = trim($_POST['address'] ?? '');

        $current_logo = $settings['logo'] ?? '';

        $logo_path = $current_logo;


        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        if ($site_name === '') {

            throw new Exception(
                "Site/Programme name is required."
            );
        }


        /*
        |--------------------------------------------------------------------------
        | EMAIL VALIDATION
        |--------------------------------------------------------------------------
        */

        if (
            $email !== '' &&
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {

            throw new Exception(
                "Please enter a valid email address."
            );
        }


        /*
        |--------------------------------------------------------------------------
        | LOGO UPLOAD
        |--------------------------------------------------------------------------
        */

        if (
            isset($_FILES['logo']) &&
            $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if (
                $_FILES['logo']['error'] !== UPLOAD_ERR_OK
            ) {

                throw new Exception(
                    "There was an error uploading the logo."
                );
            }


            $allowed_extensions = [
                'jpg',
                'jpeg',
                'png',
                'webp'
            ];


            $file_name =
                $_FILES['logo']['name'];

            $file_tmp =
                $_FILES['logo']['tmp_name'];

            $file_size =
                $_FILES['logo']['size'];


            $extension =
                strtolower(
                    pathinfo(
                        $file_name,
                        PATHINFO_EXTENSION
                    )
                );


            /*
            |--------------------------------------------------------------------------
            | FILE TYPE CHECK
            |--------------------------------------------------------------------------
            */

            if (
                !in_array(
                    $extension,
                    $allowed_extensions,
                    true
                )
            ) {

                throw new Exception(
                    "Only JPG, JPEG, PNG and WEBP logo files are allowed."
                );
            }


            /*
            |--------------------------------------------------------------------------
            | FILE SIZE CHECK
            |--------------------------------------------------------------------------
            */

            if ($file_size > 2 * 1024 * 1024) {

                throw new Exception(
                    "Logo size must not exceed 2MB."
                );
            }


            /*
            |--------------------------------------------------------------------------
            | VERIFY ACTUAL IMAGE
            |--------------------------------------------------------------------------
            */

            $image_info =
                getimagesize($file_tmp);

            if ($image_info === false) {

                throw new Exception(
                    "The uploaded file is not a valid image."
                );
            }


            /*
            |--------------------------------------------------------------------------
            | UPLOAD DIRECTORY
            |--------------------------------------------------------------------------
            */

            $upload_dir =
                '../../assets/images/uploads/';


            if (!is_dir($upload_dir)) {

                if (
                    !mkdir(
                        $upload_dir,
                        0755,
                        true
                    )
                ) {

                    throw new Exception(
                        "Unable to create upload directory."
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | CREATE UNIQUE FILE NAME
            |--------------------------------------------------------------------------
            */

            $new_file_name =
                'psfp_logo_' .
                time() .
                '_' .
                bin2hex(
                    random_bytes(4)
                ) .
                '.' .
                $extension;


            $destination =
                $upload_dir .
                $new_file_name;


            /*
            |--------------------------------------------------------------------------
            | MOVE FILE
            |--------------------------------------------------------------------------
            */

            if (
                !move_uploaded_file(
                    $file_tmp,
                    $destination
                )
            ) {

                throw new Exception(
                    "Unable to save the uploaded logo."
                );
            }


            /*
            |--------------------------------------------------------------------------
            | DATABASE PATH
            |--------------------------------------------------------------------------
            */

            $logo_path =
                'assets/images/uploads/' .
                $new_file_name;


            /*
            |--------------------------------------------------------------------------
            | DELETE OLD LOGO
            |--------------------------------------------------------------------------
            */

            if (
                !empty($current_logo) &&
                $current_logo !==
                'assets/images/uploads/psfp_logo.png'
            ) {

                $old_logo =
                    '../../' .
                    ltrim(
                        $current_logo,
                        '/'
                    );


                if (
                    file_exists($old_logo) &&
                    is_file($old_logo)
                ) {

                    @unlink($old_logo);
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE DATABASE
        |--------------------------------------------------------------------------
        */

        $update = $pdo->prepare("
            UPDATE settings
            SET
                site_name = ?,
                logo = ?,
                email = ?,
                phone = ?,
                address = ?
            WHERE id = ?
        ");


        $update->execute([
            $site_name,
            $logo_path,
            $email,
            $phone,
            $address,
            $settings['id']
        ]);


        /*
        |--------------------------------------------------------------------------
        | SUCCESS
        |--------------------------------------------------------------------------
        */

        $_SESSION['settings_success'] =
            "Settings updated successfully.";

        header("Location: index.php");

        exit;
    }


} catch (Exception $e) {

    $error =
        $e->getMessage();

} catch (PDOException $e) {

    $error =
        "Database error. Please try again.";
}


/*
|--------------------------------------------------------------------------
| SUCCESS MESSAGE
|--------------------------------------------------------------------------
*/

$success =
    $_SESSION['settings_success'] ?? '';

unset(
    $_SESSION['settings_success']
);


/*
|--------------------------------------------------------------------------
| LOGO DISPLAY
|--------------------------------------------------------------------------
*/

$display_logo =
    !empty($settings['logo'])
        ? '../../' . ltrim(
            $settings['logo'],
            '/'
        )
        : '../../assets/images/uploads/psfp_logo.png';

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Settings | PSFP Admin
    </title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #f4f7f5;

            color: #26332c;
        }


        .page {

            max-width: 1050px;

            margin: 0 auto;

            padding: 30px 20px 60px;
        }


        /* HEADER */

        .page-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            margin-bottom: 25px;
        }


        .page-header h1 {

            color: #087443;

            font-size: 28px;

            margin-bottom: 5px;
        }


        .page-header p {

            color: #758078;

            font-size: 14px;
        }


        .back-btn {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            padding: 10px 16px;

            border-radius: 8px;

            background: #ffffff;

            border: 1px solid #dce5df;

            color: #087443;

            text-decoration: none;

            font-size: 13px;

            font-weight: 700;
        }


        .back-btn:hover {

            background: #eef8f2;
        }


        /* ALERT */

        .alert {

            padding: 14px 17px;

            border-radius: 9px;

            margin-bottom: 20px;

            font-size: 14px;

            font-weight: 600;
        }


        .alert-success {

            background: #eaf8ef;

            color: #087443;

            border:
                1px solid #ccebd7;
        }


        .alert-error {

            background: #fff0f0;

            color: #a62b2b;

            border:
                1px solid #f1cccc;
        }


        /* MAIN CARD */

        .settings-card {

            background: #ffffff;

            border:
                1px solid #e1e9e4;

            border-radius: 16px;

            box-shadow:
                0 8px 25px
                rgba(0,0,0,.04);

            overflow: hidden;
        }


        .card-header {

            padding: 22px 25px;

            border-bottom:
                1px solid #edf1ee;

            background: #fbfdfc;
        }


        .card-header h2 {

            font-size: 19px;

            color: #17251f;
        }


        .card-header p {

            margin-top: 5px;

            color: #7a8580;

            font-size: 13px;
        }


        .form-body {

            padding: 30px;
        }


        /* GRID */

        .form-grid {

            display: grid;

            grid-template-columns:
                1fr 1fr;

            gap: 24px;
        }


        .form-group {

            display: flex;

            flex-direction: column;

            gap: 8px;
        }


        .full {

            grid-column:
                1 / -1;
        }


        label {

            color: #34433c;

            font-size: 13px;

            font-weight: 800;
        }


        label span {

            color: #d04444;

        }


        input,
        textarea {

            width: 100%;

            border:
                1px solid #dce5df;

            border-radius: 9px;

            padding: 12px 14px;

            font-family: inherit;

            font-size: 14px;

            color: #26332c;

            background: #ffffff;

            outline: none;

            transition: .2s;
        }


        input:focus,
        textarea:focus {

            border-color: #087443;

            box-shadow:
                0 0 0 3px
                rgba(8,116,67,.08);
        }


        textarea {

            min-height: 110px;

            resize: vertical;
        }


        .help-text {

            color: #8a938e;

            font-size: 11px;

            line-height: 1.5;
        }


        /* LOGO */

        .logo-section {

            display: grid;

            grid-template-columns:
                170px 1fr;

            gap: 28px;

            align-items: center;

            margin-bottom: 30px;

            padding-bottom: 30px;

            border-bottom:
                1px solid #edf1ee;
        }


        .logo-preview {

            width: 150px;

            height: 150px;

            border-radius: 15px;

            border:
                1px solid #e0e8e3;

            background: #f8fbf9;

            display: grid;

            place-items: center;

            overflow: hidden;
        }


        .logo-preview img {

            width: 90%;

            height: 90%;

            object-fit: contain;
        }


        .logo-upload h3 {

            font-size: 17px;

            margin-bottom: 7px;

            color: #17251f;
        }


        .logo-upload p {

            color: #7a8580;

            font-size: 13px;

            margin-bottom: 14px;

            line-height: 1.6;
        }


        .file-input {

            padding: 9px;

            background: #f8faf9;
        }


        /* BUTTON */

        .form-actions {

            display: flex;

            justify-content: flex-end;

            align-items: center;

            gap: 12px;

            margin-top: 30px;

            padding-top: 25px;

            border-top:
                1px solid #edf1ee;
        }


        .save-btn {

            border: none;

            cursor: pointer;

            padding:
                12px 24px;

            border-radius: 8px;

            background: #087443;

            color: #ffffff;

            font-size: 14px;

            font-weight: 800;

            box-shadow:
                0 7px 18px
                rgba(8,116,67,.16);

            transition: .2s;
        }


        .save-btn:hover {

            background: #075f37;

            transform:
                translateY(-1px);
        }


        .reset-btn {

            padding:
                11px 20px;

            border-radius: 8px;

            background: #ffffff;

            border:
                1px solid #dce5df;

            color: #5f6b64;

            font-size: 13px;

            font-weight: 700;

            cursor: pointer;
        }


        .reset-btn:hover {

            background: #f4f7f5;
        }


        /* RESPONSIVE */

        @media (max-width: 700px) {

            .page {

                padding:
                    20px 14px 40px;
            }


            .page-header {

                align-items: flex-start;

                flex-direction: column;
            }


            .form-grid {

                grid-template-columns: 1fr;
            }


            .full {

                grid-column:
                    auto;
            }


            .logo-section {

                grid-template-columns: 1fr;

                text-align: center;
            }


            .logo-preview {

                margin: auto;
            }


            .form-body {

                padding: 20px;
            }


            .form-actions {

                flex-direction: column-reverse;

                align-items: stretch;
            }


            .save-btn,
            .reset-btn {

                width: 100%;

                text-align: center;
            }

        }

    </style>

</head>


<body>


<div class="page">


    <!-- PAGE HEADER -->

    <div class="page-header">

        <div>

            <h1>
                ⚙️ Settings
            </h1>

            <p>
                Manage your PSFP website information and branding.
            </p>

        </div>


        <a
            href="../dashboard.php"
            class="back-btn">

            ← Back to Dashboard

        </a>

    </div>



    <!-- SUCCESS -->

    <?php if (!empty($success)): ?>

        <div class="alert alert-success">

            ✓
            <?php
            echo htmlspecialchars(
                $success,
                ENT_QUOTES,
                'UTF-8'
            );
            ?>

        </div>

    <?php endif; ?>



    <!-- ERROR -->

    <?php if (!empty($error)): ?>

        <div class="alert alert-error">

            ✕
            <?php
            echo htmlspecialchars(
                $error,
                ENT_QUOTES,
                'UTF-8'
            );
            ?>

        </div>

    <?php endif; ?>



    <!-- SETTINGS CARD -->

    <div class="settings-card">


        <div class="card-header">

            <h2>
                General Website Settings
            </h2>

            <p>
                Update the basic information displayed
                across your PSFP website.
            </p>

        </div>



        <form
            method="POST"
            enctype="multipart/form-data">


            <div class="form-body">


                <!-- LOGO -->

                <div class="logo-section">


                    <div class="logo-preview">

                        <img
                            src="<?php
                            echo htmlspecialchars(
                                $display_logo,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>"
                            alt="Current PSFP Logo">

                    </div>


                    <div class="logo-upload">

                        <h3>
                            Website Logo
                        </h3>

                        <p>

                            Upload the logo that should be
                            displayed throughout the website.

                            <br>

                            Recommended formats:
                            PNG, JPG, JPEG or WEBP.
                            Maximum size: 2MB.

                        </p>


                        <input
                            type="file"
                            name="logo"
                            class="file-input"
                            accept=".jpg,.jpeg,.png,.webp">

                    </div>


                </div>



                <!-- FORM GRID -->

                <div class="form-grid">


                    <!-- SITE NAME -->

                    <div class="form-group full">

                        <label for="site_name">

                            Site / Programme Name
                            <span>*</span>

                        </label>


                        <input
                            type="text"
                            id="site_name"
                            name="site_name"
                            maxlength="150"
                            required
                            value="<?php
                            echo htmlspecialchars(
                                $settings['site_name'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>"
                            placeholder="Premier Science Foundation Programme">


                        <div class="help-text">

                            This is the main name of your
                            programme/website.

                        </div>

                    </div>



                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">

                            Email Address

                        </label>


                        <input
                            type="email"
                            id="email"
                            name="email"
                            maxlength="100"
                            value="<?php
                            echo htmlspecialchars(
                                $settings['email'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>"
                            placeholder="example@email.com">

                    </div>



                    <!-- PHONE -->

                    <div class="form-group">

                        <label for="phone">

                            Phone Number

                        </label>


                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            maxlength="20"
                            value="<?php
                            echo htmlspecialchars(
                                $settings['phone'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>"
                            placeholder="08012345678">

                    </div>



                    <!-- ADDRESS -->

                    <div class="form-group full">

                        <label for="address">

                            Address / Location

                        </label>


                        <textarea
                            id="address"
                            name="address"
                            placeholder="Enter programme location or office address"><?php
                            echo htmlspecialchars(
                                $settings['address'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?></textarea>

                    </div>


                </div>



                <!-- ACTIONS -->

                <div class="form-actions">


                    <button
                        type="reset"
                        class="reset-btn">

                        Reset

                    </button>


                    <button
                        type="submit"
                        class="save-btn">

                        💾 Save Settings

                    </button>


                </div>


            </div>


        </form>


    </div>


</div>


</body>

</html>