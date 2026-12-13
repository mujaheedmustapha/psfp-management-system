<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// GET VALUES
// =====================================================

$batchId = isset($_GET['batch_id'])
    ? (int) $_GET['batch_id']
    : 0;

$enrollmentId = isset($_GET['enrollment_id'])
    ? (int) $_GET['enrollment_id']
    : 0;


// =====================================================
// VALIDATE
// =====================================================

if ($batchId <= 0 || $enrollmentId <= 0) {

    header(
        "Location: index.php?error=Invalid request."
    );

    exit;
}


// =====================================================
// CHECK ENROLLMENT BELONGS TO THIS BATCH
// =====================================================

$check = $pdo->prepare("
    SELECT
        se.id,
        se.student_id,
        se.batch_id,
        s.fullname,
        b.batch_name
    FROM student_enrollments se

    INNER JOIN students s
        ON s.id = se.student_id

    INNER JOIN batches b
        ON b.id = se.batch_id

    WHERE se.id = :enrollment_id
    AND se.batch_id = :batch_id

    LIMIT 1
");

$check->execute([
    ':enrollment_id' => $enrollmentId,
    ':batch_id'     => $batchId
]);

$enrollment = $check->fetch(PDO::FETCH_ASSOC);


// =====================================================
// CHECK EXISTS
// =====================================================

if (!$enrollment) {

    header(
        "Location: view.php?id=" .
        $batchId .
        "&error=Enrollment not found."
    );

    exit;
}


// =====================================================
// REMOVE ENROLLMENT
// =====================================================

$delete = $pdo->prepare("
    DELETE FROM student_enrollments
    WHERE id = :enrollment_id
    AND batch_id = :batch_id
    LIMIT 1
");

$delete->execute([
    ':enrollment_id' => $enrollmentId,
    ':batch_id'      => $batchId
]);


// =====================================================
// SUCCESS
// =====================================================

header(
    "Location: view.php?id=" .
    $batchId .
    "&success=Student removed from batch successfully."
);

exit;