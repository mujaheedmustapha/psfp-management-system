<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// GET TEACHER ID
// =====================================================

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {

    header("Location: index.php");
    exit;

}


// =====================================================
// GET TEACHER
// =====================================================

$stmt = $pdo->prepare("
    SELECT *
    FROM teachers
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$teacher = $stmt->fetch(PDO::FETCH_ASSOC);


// =====================================================
// CHECK TEACHER
// =====================================================

if (!$teacher) {

    header(
        "Location: index.php?error=" .
        urlencode("Teacher not found.")
    );

    exit;

}


// =====================================================
// DELETE TEACHER
// =====================================================

try {

    $pdo->beginTransaction();


    // -----------------------------------------------
    // DELETE TEACHER
    // -----------------------------------------------

    $delete = $pdo->prepare("
        DELETE FROM teachers
        WHERE id = ?
    ");

    $delete->execute([$id]);


    // -----------------------------------------------
    // DELETE PHOTO
    // -----------------------------------------------

    if (!empty($teacher['passport'])) {

        $photoPath =
            __DIR__ .
            "/../../assets/images/uploads/" .
            $teacher['passport'];


        if (file_exists($photoPath)) {

            unlink($photoPath);

        }

    }


    $pdo->commit();


    // -----------------------------------------------
    // SUCCESS
    // -----------------------------------------------

    header(
        "Location: index.php?success=" .
        urlencode(
            "Teacher deleted successfully."
        )
    );

    exit;


} catch (PDOException $e) {


    if ($pdo->inTransaction()) {

        $pdo->rollBack();

    }


    header(
        "Location: index.php?error=" .
        urlencode(
            "Unable to delete teacher."
        )
    );

    exit;

}