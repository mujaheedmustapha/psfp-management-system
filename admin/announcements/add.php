<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";
require_once "../../config/database.php";

$message = "";
$error = "";

if (isset($_POST['save'])) {

    $title = trim($_POST['title'] ?? '');
    $announcement_message = trim($_POST['message'] ?? '');

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if ($title === "") {

        $error = "Please enter announcement title.";

    } elseif ($announcement_message === "") {

        $error = "Please enter announcement message.";

    } else {

        try {

            /*
            |--------------------------------------------------------------------------
            | INSERT ANNOUNCEMENT
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare("
                INSERT INTO announcements (
                    title,
                    message
                )
                VALUES (
                    ?,
                    ?
                )
            ");

            if ($stmt->execute([
                $title,
                $announcement_message
            ])) {

                $message = "Announcement published successfully.";

                /*
                | Clear form after successful submission
                */

                $title = "";
                $announcement_message = "";

            } else {

                $error = "Failed to publish announcement.";

            }

        } catch (PDOException $e) {

            $error = $e->getMessage();

        }

    }

}

?>

<div class="container-fluid">

    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="mb-1">

                <i class="fas fa-bullhorn text-success"></i>

                Add Announcement

            </h2>

            <p class="text-muted mb-0">

                Create a new announcement for PSFP students.

            </p>

        </div>


        <a
            href="index.php"
            class="btn btn-secondary"
        >

            <i class="fas fa-arrow-left"></i>

            Back

        </a>

    </div>


    <!-- SUCCESS MESSAGE -->

    <?php if ($message !== ""): ?>

        <div class="alert alert-success">

            <i class="fas fa-check-circle"></i>

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>


    <!-- ERROR MESSAGE -->

    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-circle"></i>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <!-- FORM -->

    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">

            <h5 class="mb-0">

                <i class="fas fa-pen"></i>

                Create Announcement

            </h5>

        </div>


        <div class="card-body">

            <form method="POST">


                <!-- TITLE -->

                <div class="mb-4">

                    <label
                        for="title"
                        class="form-label fw-bold"
                    >

                        Announcement Title

                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="form-control form-control-lg"
                        placeholder="Enter announcement title"
                        value="<?= htmlspecialchars($title ?? '') ?>"
                        required
                    >

                </div>


                <!-- MESSAGE -->

                <div class="mb-4">

                    <label
                        for="message"
                        class="form-label fw-bold"
                    >

                        Announcement Message

                    </label>

                    <textarea
                        name="message"
                        id="message"
                        class="form-control"
                        rows="8"
                        placeholder="Write your announcement here..."
                        required
                    ><?= htmlspecialchars($announcement_message ?? '') ?></textarea>

                    <div class="form-text">

                        Write a clear and informative message for students.

                    </div>

                </div>


                <!-- BUTTONS -->

                <div class="d-flex justify-content-end gap-2">

                    <a
                        href="index.php"
                        class="btn btn-secondary"
                    >

                        <i class="fas fa-times"></i>

                        Cancel

                    </a>


                    <button
                        type="submit"
                        name="save"
                        class="btn btn-success"
                    >

                        <i class="fas fa-paper-plane"></i>

                        Publish Announcement

                    </button>

                </div>


            </form>

        </div>

    </div>

</div>


<?php

require_once "../../includes/admin_footer.php";

?>