<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";
require_once "../../config/database.php";

$error = "";
$success = "";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET ANNOUNCEMENT
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            title,
            message,
            created_at
        FROM announcements
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$id]);

    $announcement = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$announcement) {

        header("Location: index.php");
        exit;
    }

} catch (PDOException $e) {

    $error = $e->getMessage();

    $announcement = null;
}


/*
|--------------------------------------------------------------------------
| UPDATE ANNOUNCEMENT
|--------------------------------------------------------------------------
*/

if (isset($_POST['update'])) {

    $title = trim($_POST['title'] ?? '');
    $announcement_message = trim($_POST['message'] ?? '');

    if ($title === "") {

        $error = "Please enter announcement title.";

    } elseif ($announcement_message === "") {

        $error = "Please enter announcement message.";

    } else {

        try {

            $stmt = $pdo->prepare("
                UPDATE announcements
                SET
                    title = ?,
                    message = ?
                WHERE id = ?
            ");

            if ($stmt->execute([
                $title,
                $announcement_message,
                $id
            ])) {

                $success = "Announcement updated successfully.";

                /*
                | Update displayed values
                */

                $announcement['title'] = $title;
                $announcement['message'] = $announcement_message;

            } else {

                $error = "Failed to update announcement.";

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

                <i class="fas fa-edit text-primary"></i>

                Edit Announcement

            </h2>

            <p class="text-muted mb-0">

                Update announcement information.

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


    <!-- SUCCESS -->

    <?php if ($success !== ""): ?>

        <div class="alert alert-success">

            <i class="fas fa-check-circle"></i>

            <?= htmlspecialchars($success) ?>

        </div>

    <?php endif; ?>


    <!-- ERROR -->

    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-circle"></i>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <?php if ($announcement): ?>

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">

                    <i class="fas fa-bullhorn"></i>

                    Update Announcement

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
                            value="<?= htmlspecialchars(
                                $announcement['title']
                            ) ?>"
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
                            required
                        ><?= htmlspecialchars(
                            $announcement['message']
                        ) ?></textarea>

                    </div>


                    <!-- DATE -->

                    <div class="mb-4">

                        <label class="form-label fw-bold">

                            Created At

                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $announcement['created_at']
                            ) ?>"
                            readonly
                        >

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
                            name="update"
                            class="btn btn-primary"
                        >

                            <i class="fas fa-save"></i>

                            Update Announcement

                        </button>

                    </div>


                </form>

            </div>

        </div>

    <?php endif; ?>

</div>


<?php

require_once "../../includes/admin_footer.php";

?>