<?php

require_once "../../includes/admin_header.php";
require_once "../../includes/admin_sidebar.php";
require_once "../../includes/admin_topbar.php";
require_once "../../config/database.php";

$message = "";
$error = "";


/*
|--------------------------------------------------------------------------
| DELETE SUCCESS MESSAGE
|--------------------------------------------------------------------------
*/

if (isset($_GET['deleted']) && $_GET['deleted'] == 1) {

    $message = "Announcement deleted successfully.";

}


/*
|--------------------------------------------------------------------------
| GET ANNOUNCEMENTS
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->query("
        SELECT
            id,
            title,
            message,
            created_at
        FROM announcements
        ORDER BY id DESC
    ");

    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $error = $e->getMessage();

    $announcements = [];

}

?>


<div class="container-fluid">


    <!-- PAGE HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="mb-1">

                <i class="fas fa-bullhorn text-success"></i>

                Announcements

            </h2>

            <p class="text-muted mb-0">

                Manage PSFP announcements and notifications.

            </p>

        </div>


        <a
            href="add.php"
            class="btn btn-success"
        >

            <i class="fas fa-plus"></i>

            Add Announcement

        </a>

    </div>



    <!-- SUCCESS MESSAGE -->

    <?php if ($message != ""): ?>

        <div class="alert alert-success">

            <i class="fas fa-check-circle"></i>

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>



    <!-- ERROR MESSAGE -->

    <?php if ($error != ""): ?>

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-circle"></i>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>



    <!-- ANNOUNCEMENTS TABLE -->

    <div class="card shadow-sm">


        <div class="card-header bg-success text-white">

            <h5 class="mb-0">

                <i class="fas fa-list"></i>

                All Announcements

            </h5>

        </div>



        <div class="card-body">


            <?php if (!empty($announcements)): ?>


                <div class="table-responsive">

                    <table class="table table-hover align-middle">


                        <thead>

                            <tr>

                                <th width="60">
                                    #
                                </th>

                                <th>
                                    Title
                                </th>

                                <th>
                                    Message
                                </th>

                                <th width="180">
                                    Date
                                </th>

                                <th width="180">
                                    Action
                                </th>

                            </tr>

                        </thead>



                        <tbody>


                            <?php foreach ($announcements as $announcement): ?>


                                <tr>


                                    <!-- ID -->

                                    <td>

                                        <?= (int) $announcement['id'] ?>

                                    </td>



                                    <!-- TITLE -->

                                    <td>

                                        <strong>

                                            <?= htmlspecialchars(
                                                $announcement['title']
                                            ) ?>

                                        </strong>

                                    </td>



                                    <!-- MESSAGE -->

                                    <td>

                                        <?php

                                        $message_text =
                                            $announcement['message'];

                                        if (
                                            strlen($message_text) > 100
                                        ) {

                                            echo htmlspecialchars(
                                                substr(
                                                    $message_text,
                                                    0,
                                                    100
                                                )
                                            ) . "...";

                                        } else {

                                            echo htmlspecialchars(
                                                $message_text
                                            );

                                        }

                                        ?>

                                    </td>



                                    <!-- DATE -->

                                    <td>

                                        <i class="fas fa-calendar"></i>

                                        <?= htmlspecialchars(
                                            $announcement['created_at']
                                        ) ?>

                                    </td>



                                    <!-- ACTION -->

                                    <td>


                                        <!-- EDIT -->

                                        <a
                                            href="edit.php?id=<?= (int)$announcement['id'] ?>"
                                            class="btn btn-sm btn-primary"
                                        >

                                            <i class="fas fa-edit"></i>

                                            Edit

                                        </a>



                                        <!-- DELETE -->

                                        <a
                                            href="delete.php?id=<?= (int)$announcement['id'] ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this announcement?');"
                                        >

                                            <i class="fas fa-trash"></i>

                                            Delete

                                        </a>


                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        </tbody>


                    </table>

                </div>


            <?php else: ?>


                <!-- EMPTY STATE -->

                <div class="text-center py-5">


                    <i
                        class="fas fa-bullhorn fa-3x text-muted mb-3"
                    ></i>


                    <h5>

                        No Announcements Yet

                    </h5>


                    <p class="text-muted">

                        You have not created any announcement yet.

                    </p>


                    <a
                        href="add.php"
                        class="btn btn-success"
                    >

                        <i class="fas fa-plus"></i>

                        Create First Announcement

                    </a>


                </div>


            <?php endif; ?>


        </div>

    </div>


</div>



<?php

require_once "../../includes/admin_footer.php";

?>