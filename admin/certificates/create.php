<?php

/*
|--------------------------------------------------------------------------
| OUTPUT BUFFERING
|--------------------------------------------------------------------------
| Wannan yana hana "Cannot modify header information" saboda
| admin_header.php / admin_sidebar.php sun riga sun fara output.
|--------------------------------------------------------------------------
*/
ob_start();

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";

$message = "";
$error = "";

$students = [];

try {

    /*
    |--------------------------------------------------------------------------
    | GET STUDENTS
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->query("
        SELECT
            id,
            admission_no,
            fullname,
            class,
            school,
            science_career,
            status
        FROM students
        ORDER BY fullname ASC
    ");

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);


    /*
    |--------------------------------------------------------------------------
    | GENERATE CERTIFICATE
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['generate'])) {

        $student_id = (int)($_POST['student_id'] ?? 0);

        $grade = trim($_POST['grade'] ?? '');

        $issue_date = trim(
            $_POST['issue_date'] ?? date('Y-m-d')
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        if ($student_id <= 0) {

            throw new Exception(
                "Please select a student."
            );

        }


        if ($grade === "") {

            throw new Exception(
                "Please select a grade."
            );

        }


        /*
        |--------------------------------------------------------------------------
        | VALIDATE ISSUE DATE
        |--------------------------------------------------------------------------
        */

        if (
            !preg_match(
                '/^\d{4}-\d{2}-\d{2}$/',
                $issue_date
            )
        ) {

            throw new Exception(
                "Invalid issue date."
            );

        }


        /*
        |--------------------------------------------------------------------------
        | CHECK STUDENT
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            SELECT
                id,
                admission_no,
                fullname
            FROM students
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([
            $student_id
        ]);

        $student = $stmt->fetch(
            PDO::FETCH_ASSOC
        );


        if (!$student) {

            throw new Exception(
                "Selected student was not found."
            );

        }


        /*
        |--------------------------------------------------------------------------
        | CHECK EXISTING CERTIFICATE
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            SELECT
                id,
                certificate_no
            FROM certificates
            WHERE student_id = ?
            LIMIT 1
        ");

        $stmt->execute([
            $student_id
        ]);

        $existing = $stmt->fetch(
            PDO::FETCH_ASSOC
        );


        if ($existing) {

            throw new Exception(
                "This student already has a certificate."
            );

        }


        /*
        |--------------------------------------------------------------------------
        | GENERATE CERTIFICATE NUMBER
        |--------------------------------------------------------------------------
        */

        $year = date("Y");


        $stmt = $pdo->query("
            SELECT COUNT(*) AS total
            FROM certificates
        ");

        $count_data = $stmt->fetch(
            PDO::FETCH_ASSOC
        );


        $next_number =
            ((int)$count_data['total']) + 1;


        $certificate_no =
            "PSFP-CERT-" .
            $year .
            "-" .
            str_pad(
                $next_number,
                4,
                "0",
                STR_PAD_LEFT
            );


        /*
        |--------------------------------------------------------------------------
        | CREATE QR VALUE
        |--------------------------------------------------------------------------
        |
        | For now we store the certificate number.
        | Later this can be connected to QR verification.
        |
        */

        $qr_code = $certificate_no;


        /*
        |--------------------------------------------------------------------------
        | INSERT CERTIFICATE
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            INSERT INTO certificates
            (
                certificate_no,
                student_id,
                issue_date,
                grade,
                qr_code
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?,
                ?
            )
        ");


        $stmt->execute([
            $certificate_no,
            $student_id,
            $issue_date,
            $grade,
            $qr_code
        ]);


        /*
        |--------------------------------------------------------------------------
        | GET GENERATED CERTIFICATE ID
        |--------------------------------------------------------------------------
        */

        $certificate_id =
            (int)$pdo->lastInsertId();


        if ($certificate_id <= 0) {

            throw new Exception(
                "Certificate was created, but its ID could not be retrieved."
            );

        }


        /*
        |--------------------------------------------------------------------------
        | REDIRECT TO VIEW
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        | ob_start() at the top of this file allows this header
        | to work even though the sidebar has already produced output.
        |
        */

        header(
            "Location: view.php?id=" .
            $certificate_id
        );

        exit;

    }


} catch (PDOException $e) {

    $error =
        "Database Error: " .
        $e->getMessage();

} catch (Exception $e) {

    $error =
        $e->getMessage();

}

?>

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div
        class="d-flex
               justify-content-between
               align-items-center
               mb-4"
    >

        <div>

            <h2 class="mb-1">

                <i class="fas fa-certificate text-success"></i>

                Generate Certificate

            </h2>

            <p class="text-muted mb-0">

                Generate a certificate for a PSFP student.

            </p>

        </div>


        <div>

            <a
                href="index.php"
                class="btn btn-secondary"
            >

                <i class="fas fa-arrow-left"></i>

                Back to Certificates

            </a>

        </div>

    </div>


    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-circle"></i>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <!-- SUCCESS -->

    <?php if ($message !== ""): ?>

        <div class="alert alert-success">

            <i class="fas fa-check-circle"></i>

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>


    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-sm">

                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">

                        <i class="fas fa-award"></i>

                        Certificate Information

                    </h5>

                </div>


                <div class="card-body">

                    <form
                        method="POST"
                        id="certificateForm"
                    >


                        <!-- STUDENT -->

                        <div class="mb-4">

                            <label
                                class="form-label fw-bold"
                            >

                                Student

                                <span class="text-danger">

                                    *

                                </span>

                            </label>


                            <select
                                name="student_id"
                                id="student_id"
                                class="form-select"
                                required
                            >

                                <option value="">

                                    -- Select Student --

                                </option>


                                <?php foreach (
                                    $students
                                    as $student
                                ): ?>

                                    <option
                                        value="<?= (int)$student['id'] ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $student['fullname']
                                        ) ?>

                                        —

                                        <?= htmlspecialchars(
                                            $student['admission_no']
                                        ) ?>

                                        —

                                        <?= htmlspecialchars(
                                            $student['class']
                                        ) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>


                            <div class="form-text">

                                Select the student who has completed
                                the PSFP programme.

                            </div>

                        </div>


                        <!-- STUDENT PREVIEW -->

                        <div
                            id="studentPreview"
                            class="alert alert-light border d-none mb-4"
                        >

                            <div class="row">

                                <div class="col-md-6">

                                    <strong>

                                        Student:

                                    </strong>

                                    <span id="previewName">

                                        -

                                    </span>

                                </div>


                                <div class="col-md-6">

                                    <strong>

                                        Admission No:

                                    </strong>

                                    <span id="previewAdmission">

                                        -

                                    </span>

                                </div>

                            </div>

                        </div>


                        <!-- GRADE -->

                        <div class="mb-4">

                            <label
                                class="form-label fw-bold"
                            >

                                Certificate Grade

                                <span class="text-danger">

                                    *

                                </span>

                            </label>


                            <select
                                name="grade"
                                class="form-select"
                                required
                            >

                                <option value="">

                                    -- Select Grade --

                                </option>

                                <option value="Distinction">

                                    Distinction

                                </option>

                                <option value="Excellent">

                                    Excellent

                                </option>

                                <option value="Very Good">

                                    Very Good

                                </option>

                                <option value="Good">

                                    Good

                                </option>

                                <option value="Pass">

                                    Pass

                                </option>

                            </select>

                        </div>


                        <!-- ISSUE DATE -->

                        <div class="mb-4">

                            <label
                                class="form-label fw-bold"
                            >

                                Issue Date

                            </label>


                            <input
                                type="date"
                                name="issue_date"
                                class="form-control"
                                value="<?= date('Y-m-d') ?>"
                                required
                            >

                        </div>


                        <!-- INFORMATION -->

                        <div class="alert alert-info">

                            <i class="fas fa-info-circle"></i>

                            <strong>

                                Important:

                            </strong>

                            A certificate can only be generated
                            once for each student.

                        </div>


                        <!-- BUTTONS -->

                        <div
                            class="d-flex
                                   justify-content-end
                                   gap-2"
                        >

                            <a
                                href="index.php"
                                class="btn btn-secondary"
                            >

                                Cancel

                            </a>


                            <button
                                type="submit"
                                name="generate"
                                class="btn btn-success"
                                onclick="
                                    return confirm(
                                        'Generate certificate for this student?'
                                    );
                                "
                            >

                                <i class="fas fa-certificate"></i>

                                Generate Certificate

                            </button>

                        </div>


                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<script>

/*
|--------------------------------------------------------------------------
| STUDENT PREVIEW
|--------------------------------------------------------------------------
*/

const students =
    <?= json_encode(
        $students,
        JSON_UNESCAPED_UNICODE
    ) ?>;


const studentSelect =
    document.getElementById(
        "student_id"
    );


const preview =
    document.getElementById(
        "studentPreview"
    );


const previewName =
    document.getElementById(
        "previewName"
    );


const previewAdmission =
    document.getElementById(
        "previewAdmission"
    );


if (studentSelect) {

    studentSelect.addEventListener(
        "change",
        function () {

            const id = this.value;


            if (!id) {

                preview.classList.add(
                    "d-none"
                );

                return;

            }


            const student =
                students.find(
                    item =>
                        String(item.id) ===
                        String(id)
                );


            if (student) {

                previewName.textContent =
                    student.fullname || "-";


                previewAdmission.textContent =
                    student.admission_no || "-";


                preview.classList.remove(
                    "d-none"
                );

            }

        }
    );

}

</script>


<?php

require_once "../../includes/admin_footer.php";

/*
|--------------------------------------------------------------------------
| FLUSH OUTPUT BUFFER
|--------------------------------------------------------------------------
*/

ob_end_flush();

?>