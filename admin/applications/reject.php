<?php

require_once "../../config/database.php";
session_start();

$application_id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($application_id <= 0) {
    die("Invalid application ID.");
}

try {

    $stmt = $pdo->prepare("
        SELECT id, status
        FROM applications
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$application_id]);

    $application = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$application) {
        die("Application not found.");
    }

    if (
        strtolower(trim($application['status'])) !== 'pending'
    ) {
        die("This application has already been processed.");
    }

    $update = $pdo->prepare("
        UPDATE applications
        SET
            status = 'Rejected',
            rejected_at = NOW()
        WHERE id = ?
        AND status = 'Pending'
    ");

    $update->execute([
        $application_id
    ]);

    header(
        "Location: view.php?id=" .
        $application_id .
        "&rejected=1"
    );

    exit;

} catch (PDOException $e) {

    die(
        "Rejection failed: " .
        htmlspecialchars($e->getMessage())
    );

}