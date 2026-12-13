<?php

require_once "../../config/database.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

try {

    $stmt = $pdo->prepare("
        DELETE FROM announcements
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    header("Location: index.php?deleted=1");
    exit;

} catch (PDOException $e) {

    die("Database Error: " . $e->getMessage());

}