<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../config/session.php";

require_once "../../includes/functions.php";
require_once "../../includes/auth.php";


// =====================================================
// ONLY POST REQUEST
// =====================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: index.php?error=Invalid request.");
    exit;

}


// =====================================================
// GET DATA
// =====================================================

$batchId = isset($_POST['batch_id'])
    ? (int) $_POST['batch_id']
    : 0;

$attendanceDate = $_POST['attendance_date']
    ?? '';

$statuses = $_POST['status'] ?? [];


// =====================================================
// VALIDATE BATCH
// =====================================================

if ($batchId <= 0) {

    header("Location: index.php?error=Invalid batch ID.");
    exit;

}


// =====================================================
// VALIDATE DATE
// =====================================================

$dateObject = DateTime::createFromFormat(
    'Y-m-d',
    $attendanceDate
);

if (
    !$dateObject ||
    $dateObject->format('Y-m-d') !== $attendanceDate
) {

    header("Location: take.php?batch_id=$batchId&error=Invalid attendance date.");
    exit;

}


// =====================================================
// CHECK BATCH EXISTS
// =====================================================

$batchStmt = $pdo->prepare("
    SELECT id, batch_name
    FROM batches
    WHERE id = :id
    LIMIT 1
");

$batchStmt->execute([
    ':id' => $batchId
]);

$batch = $batchStmt->fetch(PDO::FETCH_ASSOC);


if (!$batch) {

    header("Location: index.php?error=Batch not found.");
    exit;

}


// =====================================================
// CHECK STUDENTS WERE SUBMITTED
// =====================================================

if (empty($statuses) || !is_array($statuses)) {

    header(
        "Location: take.php?batch_id=$batchId"
        . "&date=" . urlencode($attendanceDate)
        . "&error=No attendance data was submitted."
    );

    exit;

}


// =====================================================
// PREPARE QUERIES
// =====================================================


// Check whether attendance already exists
$checkAttendance = $pdo->prepare("
    SELECT id
    FROM attendance
    WHERE student_id = :student_id
      AND batch_id = :batch_id
      AND attendance_date = :attendance_date
    LIMIT 1
");


// Update existing attendance
$updateAttendance = $pdo->prepare("
    UPDATE attendance

    SET status = :status

    WHERE id = :id
");


// Insert new attendance
$insertAttendance = $pdo->prepare("
    INSERT INTO attendance
    (
        student_id,
        batch_id,
        attendance_date,
        status
    )

    VALUES
    (
        :student_id,
        :batch_id,
        :attendance_date,
        :status
    )
");


// =====================================================
// TRANSACTION
// =====================================================

try {

    $pdo->beginTransaction();


    $savedCount = 0;


    // =================================================
    // PROCESS EACH STUDENT
    // =================================================

    foreach ($statuses as $studentId => $status) {


        $studentId = (int) $studentId;


        // ---------------------------------------------
        // VALID STATUS
        // ---------------------------------------------

        $allowedStatuses = [
            'Present',
            'Absent',
            'Late'
        ];


        if (!in_array(
            $status,
            $allowedStatuses,
            true
        )) {

            continue;

        }


        // ---------------------------------------------
        // IMPORTANT:
        // VERIFY STUDENT BELONGS TO THIS BATCH
        // ---------------------------------------------

        $studentCheck = $pdo->prepare("
            SELECT se.id

            FROM student_enrollments se

            INNER JOIN students s
                ON s.id = se.student_id

            WHERE se.student_id = :student_id

              AND se.batch_id = :batch_id

            LIMIT 1
        ");


        $studentCheck->execute([
            ':student_id' => $studentId,
            ':batch_id' => $batchId
        ]);


        $enrollment = $studentCheck->fetch(
            PDO::FETCH_ASSOC
        );


        // Student does not belong to this batch
        if (!$enrollment) {

            continue;

        }


        // ---------------------------------------------
        // CHECK EXISTING ATTENDANCE
        // ---------------------------------------------

        $checkAttendance->execute([
            ':student_id' => $studentId,
            ':batch_id' => $batchId,
            ':attendance_date' => $attendanceDate
        ]);


        $existing = $checkAttendance->fetch(
            PDO::FETCH_ASSOC
        );


        // ---------------------------------------------
        // UPDATE
        // ---------------------------------------------

        if ($existing) {

            $updateAttendance->execute([
                ':status' => $status,
                ':id' => $existing['id']
            ]);

        }


        // ---------------------------------------------
        // INSERT
        // ---------------------------------------------

        else {

            $insertAttendance->execute([
                ':student_id' => $studentId,
                ':batch_id' => $batchId,
                ':attendance_date' => $attendanceDate,
                ':status' => $status
            ]);

        }


        $savedCount++;

    }


    // =================================================
    // COMMIT
    // =================================================

    $pdo->commit();


    // =================================================
    // SUCCESS
    // =================================================

    $message =
        $savedCount
        . " student attendance record(s) saved successfully.";


    header(
        "Location: take.php?batch_id=$batchId"
        . "&date=" . urlencode($attendanceDate)
        . "&success=" . urlencode($message)
    );

    exit;


} catch (Exception $e) {


    // =================================================
    // ROLLBACK
    // =================================================

    if ($pdo->inTransaction()) {

        $pdo->rollBack();

    }


    // =================================================
    // ERROR
    // =================================================

    header(
        "Location: take.php?batch_id=$batchId"
        . "&date=" . urlencode($attendanceDate)
        . "&error="
        . urlencode(
            "Unable to save attendance. "
            . $e->getMessage()
        )
    );

    exit;

}