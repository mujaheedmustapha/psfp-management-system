<?php

session_start();

require_once "../../config/database.php";

/*
|--------------------------------------------------------------------------
| PSFP STUDENT CBT - SUBMIT EXAM
|--------------------------------------------------------------------------
|
| This file:
| 1. Receives student's answers
| 2. Loads correct answers
| 3. Marks every question
| 4. Saves answers
| 5. Calculates score
| 6. Calculates percentage
| 7. Calculates grade
| 8. Saves result
| 9. Redirects to result.php
|
|--------------------------------------------------------------------------
*/


// =========================================================
// CHECK STUDENT LOGIN
// =========================================================

if (
    !isset($_SESSION['student_logged_in']) ||
    $_SESSION['student_logged_in'] !== true ||
    !isset($_SESSION['student_id'])
) {

    header("Location: ../login.php");
    exit;
}

$student_id = (int) $_SESSION['student_id'];


// =========================================================
// ONLY POST REQUEST
// =========================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: ../dashboard.php");
    exit;
}


// =========================================================
// GET EXAM ID
// =========================================================

$exam_id = filter_input(
    INPUT_POST,
    'exam_id',
    FILTER_VALIDATE_INT
);

if (!$exam_id || $exam_id <= 0) {

    die("Invalid examination ID.");
}


// =========================================================
// GET STUDENT ANSWERS
// =========================================================

$answers = [];

if (
    isset($_POST['answers']) &&
    is_array($_POST['answers'])
) {

    $answers = $_POST['answers'];
}


// =========================================================
// NORMALIZE ANSWER
// =========================================================

function normalizeAnswer(
    $answer,
    $optionA = '',
    $optionB = '',
    $optionC = '',
    $optionD = ''
) {

    $answer = trim((string) $answer);

    if ($answer === '') {
        return '';
    }


    // -----------------------------------------------------
    // ORIGINAL VALUE
    // -----------------------------------------------------

    $original = $answer;


    // -----------------------------------------------------
    // UPPERCASE
    // -----------------------------------------------------

    $normalized = strtoupper($answer);


    // -----------------------------------------------------
    // REMOVE EXTRA SPACES / SYMBOLS
    // -----------------------------------------------------

    $normalized = preg_replace(
        '/[\s\.\:\-\_\(\)]+/',
        ' ',
        $normalized
    );

    $normalized = trim($normalized);


    // =====================================================
    // DIRECT A / B / C / D
    // =====================================================

    if (
        in_array(
            $normalized,
            ['A', 'B', 'C', 'D'],
            true
        )
    ) {

        return $normalized;
    }


    // =====================================================
    // OPTION A / OPTION B / OPTION C / OPTION D
    // =====================================================

    if (
        preg_match(
            '/^(?:OPTION|ANSWER)\s*([ABCD])$/i',
            $normalized,
            $matches
        )
    ) {

        return strtoupper($matches[1]);
    }


    // =====================================================
    // OPTION_A / OPTION_B / OPTION_C / OPTION_D
    // =====================================================

    if (
        preg_match(
            '/^(?:OPTION|ANSWER)[\s_]*([ABCD])$/i',
            $original,
            $matches
        )
    ) {

        return strtoupper($matches[1]);
    }


    // =====================================================
    // NUMERIC ANSWER
    //
    // 1 = A
    // 2 = B
    // 3 = C
    // 4 = D
    // =====================================================

    if (
        in_array(
            $normalized,
            ['1', '2', '3', '4'],
            true
        )
    ) {

        $numericMap = [
            '1' => 'A',
            '2' => 'B',
            '3' => 'C',
            '4' => 'D'
        ];

        return $numericMap[$normalized];
    }


    // =====================================================
    // FULL OPTION TEXT
    // =====================================================

    $options = [

        'A' => trim((string) $optionA),

        'B' => trim((string) $optionB),

        'C' => trim((string) $optionC),

        'D' => trim((string) $optionD)

    ];


    foreach ($options as $letter => $text) {

        if ($text === '') {
            continue;
        }


        if (
            strcasecmp(
                trim($original),
                trim($text)
            ) === 0
        ) {

            return $letter;
        }
    }


    // =====================================================
    // UNKNOWN ANSWER
    // =====================================================

    return '';
}


// =========================================================
// GET EXAM INFORMATION
// =========================================================

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            exam_title,
            duration,
            total_marks,
            exam_date,
            status
        FROM exams
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([
        $exam_id
    ]);

    $exam = $stmt->fetch(
        PDO::FETCH_ASSOC
    );


    if (!$exam) {

        die("Examination not found.");
    }


} catch (PDOException $e) {

    error_log(
        "Submit Exam - Exam Fetch Error: " .
        $e->getMessage()
    );

    die("Unable to load examination.");
}


// =========================================================
// CHECK EXAM STATUS
// =========================================================

$status = strtolower(
    trim(
        $exam['status'] ?? ''
    )
);


if (
    !in_array(
        $status,
        [
            'open',
            'active',
            'published'
        ],
        true
    )
) {

    die(
        "This examination is currently closed."
    );
}


// =========================================================
// CHECK EXISTING RESULT
// =========================================================

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            score,
            grade
        FROM exam_results
        WHERE student_id = ?
        AND exam_id = ?
        ORDER BY id DESC
        LIMIT 1
    ");

    $stmt->execute([
        $student_id,
        $exam_id
    ]);

    $existing_result =
        $stmt->fetch(
            PDO::FETCH_ASSOC
        );


    if ($existing_result) {

        header(
            "Location: result.php?exam_id=" .
            $exam_id
        );

        exit;
    }


} catch (PDOException $e) {

    error_log(
        "Submit Exam - Existing Result Error: " .
        $e->getMessage()
    );

    die("Unable to check previous result.");
}


// =========================================================
// GET QUESTIONS + OPTIONS + CORRECT ANSWERS
// =========================================================

try {

    $stmt = $pdo->prepare("
        SELECT
            q.id AS question_id,

            o.option_a,
            o.option_b,
            o.option_c,
            o.option_d,

            o.correct_answer

        FROM exam_questions q

        INNER JOIN exam_options o
            ON o.question_id = q.id

        WHERE q.exam_id = ?

        ORDER BY q.id ASC
    ");

    $stmt->execute([
        $exam_id
    ]);

    $questions =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );


} catch (PDOException $e) {

    error_log(
        "Submit Exam - Questions Error: " .
        $e->getMessage()
    );

    die("Unable to load examination questions.");
}


// =========================================================
// CHECK QUESTIONS
// =========================================================

if (count($questions) === 0) {

    die(
        "No questions found for this examination."
    );
}


$total_questions =
    count($questions);


// =========================================================
// INITIAL SCORE
// =========================================================

$score = 0;


// =========================================================
// START TRANSACTION
// =========================================================

try {

    $pdo->beginTransaction();


    // =====================================================
    // DOUBLE CHECK RESULT
    // =====================================================

    $checkResult = $pdo->prepare("
        SELECT id
        FROM exam_results
        WHERE student_id = ?
        AND exam_id = ?
        LIMIT 1
    ");

    $checkResult->execute([
        $student_id,
        $exam_id
    ]);


    if ($checkResult->fetch()) {

        $pdo->rollBack();

        header(
            "Location: result.php?exam_id=" .
            $exam_id
        );

        exit;
    }


    // =====================================================
    // DELETE OLD ANSWERS FOR THIS ATTEMPT
    // =====================================================
    //
    // Normally there should be none because result does not
    // exist. This protects against duplicate answer records.
    //

    $deleteOldAnswers = $pdo->prepare("
        DELETE FROM exam_answers
        WHERE student_id = ?
        AND exam_id = ?
    ");

    $deleteOldAnswers->execute([
        $student_id,
        $exam_id
    ]);


    // =====================================================
    // INSERT ANSWER STATEMENT
    // =====================================================

    $insertAnswer = $pdo->prepare("
        INSERT INTO exam_answers
        (
            student_id,
            exam_id,
            question_id,
            selected_answer,
            is_correct,
            marks
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?
        )
    ");


    // =====================================================
    // PROCESS EVERY QUESTION
    // =====================================================

    foreach ($questions as $question) {


        $question_id =
            (int) $question['question_id'];


        // -------------------------------------------------
        // CORRECT ANSWER
        // -------------------------------------------------

        $correct_answer =
            normalizeAnswer(
                $question['correct_answer'],
                $question['option_a'],
                $question['option_b'],
                $question['option_c'],
                $question['option_d']
            );


        // -------------------------------------------------
        // STUDENT ANSWER
        // -------------------------------------------------

        $selected_answer = '';


        if (
            isset(
                $answers[$question_id]
            )
        ) {

            $selected_answer =
                normalizeAnswer(
                    $answers[$question_id],
                    $question['option_a'],
                    $question['option_b'],
                    $question['option_c'],
                    $question['option_d']
                );
        }


        // -------------------------------------------------
        // DEFAULT
        // -------------------------------------------------

        $is_correct = 0;

        $marks = 0;


        // -------------------------------------------------
        // MARK ANSWER
        // -------------------------------------------------

        if (
            $selected_answer !== '' &&
            $correct_answer !== '' &&
            $selected_answer === $correct_answer
        ) {

            $is_correct = 1;

            $marks = 1;

            $score++;
        }


        // -------------------------------------------------
        // SAVE ANSWER
        // -------------------------------------------------

        $insertAnswer->execute([

            $student_id,

            $exam_id,

            $question_id,

            $selected_answer !== ''
                ? $selected_answer
                : null,

            $is_correct,

            $marks

        ]);
    }


    // =====================================================
    // CALCULATE PERCENTAGE
    // =====================================================

    $percentage = 0;


    if ($total_questions > 0) {

        $percentage =
            (
                $score /
                $total_questions
            ) * 100;
    }


    // Round percentage
    $percentage =
        round($percentage, 2);


    // =====================================================
    // DETERMINE GRADE
    // =====================================================

    if ($percentage >= 70) {

        $grade = 'A';

    } elseif ($percentage >= 60) {

        $grade = 'B';

    } elseif ($percentage >= 50) {

        $grade = 'C';

    } elseif ($percentage >= 45) {

        $grade = 'D';

    } elseif ($percentage >= 40) {

        $grade = 'E';

    } else {

        $grade = 'F';
    }


    // =====================================================
    // INSERT RESULT
    // =====================================================

    $insertResult = $pdo->prepare("
        INSERT INTO exam_results
        (
            student_id,
            exam_id,
            score,
            grade
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?
        )
    ");


    $insertResult->execute([

        $student_id,

        $exam_id,

        $score,

        $grade

    ]);


    // =====================================================
    // COMMIT
    // =====================================================

    $pdo->commit();


    // =====================================================
    // REDIRECT TO RESULT
    // =====================================================

    header(
        "Location: result.php?exam_id=" .
        $exam_id
    );

    exit;


} catch (PDOException $e) {


    // -----------------------------------------------------
    // ROLLBACK
    // -----------------------------------------------------

    if (
        $pdo->inTransaction()
    ) {

        $pdo->rollBack();
    }


    error_log(
        "Submit Exam Error: " .
        $e->getMessage()
    );


    die(
        "Unable to submit examination. Please try again."
    );
}