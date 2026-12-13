```php
<?php

require_once "../../config/database.php";
session_start();

/*
|--------------------------------------------------------------------------
| GET APPLICATION ID
|--------------------------------------------------------------------------
*/

$application_id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($application_id <= 0) {
    die("Invalid application ID.");
}

try {

    /*
    |--------------------------------------------------------------------------
    | START TRANSACTION
    |--------------------------------------------------------------------------
    */

    $pdo->beginTransaction();


    /*
    |--------------------------------------------------------------------------
    | GET APPLICATION
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        SELECT *
        FROM applications
        WHERE id = ?
        LIMIT 1
        FOR UPDATE
    ");

    $stmt->execute([
        $application_id
    ]);

    $application = $stmt->fetch(PDO::FETCH_ASSOC);


    if (!$application) {
        throw new Exception("Application not found.");
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK APPLICATION STATUS
    |--------------------------------------------------------------------------
    */

    if (
        strtolower(
            trim(
                $application['status'] ?? ''
            )
        ) !== 'pending'
    ) {
        throw new Exception(
            "This application has already been processed."
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK IF ALREADY LINKED TO STUDENT
    |--------------------------------------------------------------------------
    */

    if (!empty($application['student_id'])) {
        throw new Exception(
            "This application is already linked to a student."
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STUDENT NAME
    |--------------------------------------------------------------------------
    */

    $fullname = trim(
        $application['fullname'] ?? ''
    );

    if ($fullname === '') {
        throw new Exception(
            "Student full name is missing."
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DEFAULT PASSWORD
    |--------------------------------------------------------------------------
    |
    | Every newly approved student gets:
    |
    | Password = 123456
    |
    */

    $default_password = "123456";

    $hashed_password = password_hash(
        $default_password,
        PASSWORD_DEFAULT
    );


    /*
    |--------------------------------------------------------------------------
    | CREATE STUDENT
    |--------------------------------------------------------------------------
    */

    $student_stmt = $pdo->prepare("
        INSERT INTO students
        (
            admission_no,
            fullname,
            gender,
            dob,
            age,
            phone,
            email,
            address,
            school,
            class,
            science_career,
            medical_info,
            parent_name,
            parent_phone,
            parent_address,
            passport,
            password,
            status
        )
        VALUES
        (
            NULL,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            'Active'
        )
    ");


    $student_stmt->execute([

        $application['fullname'],

        $application['gender'] ?? null,

        !empty($application['dob'])
            ? $application['dob']
            : null,

        !empty($application['age'])
            ? $application['age']
            : null,

        $application['phone'] ?? null,

        $application['email'] ?? null,

        $application['address'] ?? null,

        $application['school'] ?? null,

        $application['class'] ?? null,

        $application['science_career'] ?? null,

        $application['medical_info'] ?? null,

        $application['parent_name'] ?? null,

        $application['parent_phone'] ?? null,

        $application['parent_address'] ?? null,

        $application['passport'] ?? null,

        $hashed_password

    ]);


    /*
    |--------------------------------------------------------------------------
    | GET STUDENT ID
    |--------------------------------------------------------------------------
    */

    $student_id = (int) $pdo->lastInsertId();

    if ($student_id <= 0) {
        throw new Exception(
            "Unable to create student record."
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GENERATE ADMISSION NUMBER
    |--------------------------------------------------------------------------
    |
    | Example:
    |
    | ID 1  -> PSFP/2026/001
    | ID 12 -> PSFP/2026/012
    | ID 125 -> PSFP/2026/125
    |
    |--------------------------------------------------------------------------
    */

    $admission_no =
        "PSFP/" .
        date('Y') .
        "/" .
        str_pad(
            $student_id,
            3,
            '0',
            STR_PAD_LEFT
        );


    /*
    |--------------------------------------------------------------------------
    | SAVE ADMISSION NUMBER
    |--------------------------------------------------------------------------
    */

    $update_student = $pdo->prepare("
        UPDATE students
        SET admission_no = ?
        WHERE id = ?
    ");

    $update_student->execute([
        $admission_no,
        $student_id
    ]);


    /*
    |--------------------------------------------------------------------------
    | COPY PASSPORT
    |--------------------------------------------------------------------------
    */

    $passport_filename = trim(
        $application['passport'] ?? ''
    );

    if ($passport_filename !== '') {

        $source =
            __DIR__ .
            "/../../uploads/applications/" .
            $passport_filename;

        $student_upload_dir =
            __DIR__ .
            "/../../uploads/students/";


        if (!is_dir($student_upload_dir)) {

            if (!mkdir(
                $student_upload_dir,
                0777,
                true
            )) {

                throw new Exception(
                    "Unable to create student upload directory."
                );

            }
        }


        $extension = pathinfo(
            $passport_filename,
            PATHINFO_EXTENSION
        );


        $student_passport =
            "student_" .
            $student_id .
            "_" .
            time() .
            "." .
            $extension;


        $destination =
            $student_upload_dir .
            $student_passport;


        if (file_exists($source)) {

            if (!copy(
                $source,
                $destination
            )) {

                throw new Exception(
                    "Unable to copy student passport."
                );

            }


            $passport_update = $pdo->prepare("
                UPDATE students
                SET passport = ?
                WHERE id = ?
            ");

            $passport_update->execute([
                $student_passport,
                $student_id
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE APPLICATION
    |--------------------------------------------------------------------------
    */

    $application_update = $pdo->prepare("
        UPDATE applications
        SET
            student_id = ?,
            status = 'Approved',
            approved_at = NOW()
        WHERE id = ?
    ");

    $application_update->execute([
        $student_id,
        $application_id
    ]);


    /*
    |--------------------------------------------------------------------------
    | COMMIT
    |--------------------------------------------------------------------------
    */

    $pdo->commit();


    /*
    |--------------------------------------------------------------------------
    | REDIRECT
    |--------------------------------------------------------------------------
    */

    header(
        "Location: view.php?id=" .
        $application_id .
        "&approved=1&admission=" .
        urlencode($admission_no)
    );

    exit;


} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die(
        "Approval failed: " .
        htmlspecialchars(
            $e->getMessage()
        )
    );
}
?>