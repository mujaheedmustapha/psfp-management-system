<?php

require_once "../../config/database.php";

$admission_no = "PSFP/2026/012";
$new_password = "123456";

$hashed_password = password_hash(
    $new_password,
    PASSWORD_DEFAULT
);

$stmt = $pdo->prepare("
    UPDATE students
    SET password = ?
    WHERE admission_no = ?
");

$stmt->execute([
    $hashed_password,
    $admission_no
]);

if ($stmt->rowCount() > 0) {

    echo "Password reset successfully.<br>";
    echo "Admission Number: " . htmlspecialchars($admission_no) . "<br>";
    echo "New Password: 123456";

} else {

    echo "Student not found or password was not changed.";

}