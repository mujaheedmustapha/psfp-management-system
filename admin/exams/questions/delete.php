<?php

require_once "../../../config/config.php";
require_once "../../../config/database.php";
require_once "../../../config/session.php";

require_once "../../../includes/functions.php";
require_once "../../../includes/auth.php";


// ======================================================
// GET QUESTION ID
// ======================================================

$question_id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;


// ======================================================
// VALIDATE QUESTION ID
// ======================================================

if ($question_id <= 0) {

    header(
        "Location: index.php?error=" .
        urlencode("Invalid question ID.")
    );

    exit;
}


try {

    // ==================================================
    // GET QUESTION + EXAM ID
    // ==================================================

    $stmt = $pdo->prepare("
        SELECT
            id,
            exam_id
        FROM exam_questions
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([
        $question_id
    ]);

    $question = $stmt->fetch(PDO::FETCH_ASSOC);


    // ==================================================
    // QUESTION NOT FOUND
    // ==================================================

    if (!$question) {

        header(
            "Location: index.php?error=" .
            urlencode("Question not found.")
        );

        exit;
    }


    $exam_id = (int) $question['exam_id'];


    // ==================================================
    // DELETE QUESTION
    // ==================================================

    $pdo->beginTransaction();


    /*
     * Delete options first.
     *
     * This prevents foreign-key problems if
     * exam_options.question_id references
     * exam_questions.id.
     */

    $stmt = $pdo->prepare("
        DELETE FROM exam_options
        WHERE question_id = ?
    ");

    $stmt->execute([
        $question_id
    ]);


    // ==================================================
    // DELETE QUESTION
    // ==================================================

    $stmt = $pdo->prepare("
        DELETE FROM exam_questions
        WHERE id = ?
    ");

    $stmt->execute([
        $question_id
    ]);


    // ==================================================
    // COMMIT
    // ==================================================

    $pdo->commit();


    // ==================================================
    // RETURN TO QUESTIONS LIST
    // ==================================================

    header(
        "Location: index.php?exam_id=" .
        $exam_id .
        "&success=" .
        urlencode(
            "Question deleted successfully."
        )
    );

    exit;


} catch (PDOException $e) {


    // ==================================================
    // ROLLBACK
    // ==================================================

    if ($pdo->inTransaction()) {

        $pdo->rollBack();

    }


    // ==================================================
    // SHOW ERROR
    // ==================================================

    header(
        "Location: index.php?exam_id=" .
        ($exam_id ?? 0) .
        "&error=" .
        urlencode(
            "Unable to delete question: " .
            $e->getMessage()
        )
    );

    exit;

}