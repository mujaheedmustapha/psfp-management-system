<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";


/*
|--------------------------------------------------------------------------
| Check Student ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    header("Location: index.php");
    exit();

}

$id = (int) $_GET['id'];


/*
|--------------------------------------------------------------------------
| Get Student
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM students
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| Student Not Found
|--------------------------------------------------------------------------
*/

if (!$student) {

    echo '

    <div class="container-fluid">

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-circle"></i>

            Student not found.

        </div>

        <a href="index.php"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Back to Students

        </a>

    </div>

    ';

    require_once "../../includes/admin_footer.php";

    exit();

}


/*
|--------------------------------------------------------------------------
| Delete Student
|--------------------------------------------------------------------------
*/

try {

    /*
    |--------------------------------------------------------------------------
    | Delete Passport File
    |--------------------------------------------------------------------------
    */

    if (!empty($student['passport'])) {

        $passport_path =
            "../../uploads/students/" .
            $student['passport'];

        if (file_exists($passport_path)) {

            unlink($passport_path);

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Delete Database Record
    |--------------------------------------------------------------------------
    */

    $delete = $pdo->prepare("
        DELETE FROM students
        WHERE id = ?
    ");

    $delete->execute([$id]);


    /*
    |--------------------------------------------------------------------------
    | Redirect
    |--------------------------------------------------------------------------
    */

    header("Location: index.php?deleted=1");

    exit();


} catch (PDOException $e) {

    echo '

    <div class="container-fluid">

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-triangle"></i>

            Unable to delete student.

        </div>

        <a href="index.php"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Back to Students

        </a>

    </div>

    ';

}

?>