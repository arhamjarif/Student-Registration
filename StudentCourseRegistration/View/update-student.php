<?php
require_once __DIR__ . "/../auth.php";

requireAdmin();

require_once __DIR__ . "/../Model/Student.php";

$studentID = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$studentID) {

    header("Location: students.php");
    exit;

}

$student = getStudent($studentID);

if (!$student) {

    header("Location: students.php");
    exit;

}

$studentMessage = $_SESSION["StudentMessage"] ?? "";
$studentError = $_SESSION["StudentError"] ?? "";

unset($_SESSION["StudentMessage"]);
unset($_SESSION["StudentError"]);

require_once __DIR__ . "/header.php";

?>

<section class="content-section">

    <h2>Update Student Information</h2>

    <p class="dashboard-description">
        Edit the selected student's information.
    </p>


    <?php if ($studentMessage !== "") { ?>

        <div class="success-message">
            <?= e($studentMessage) ?>
        </div>

    <?php } ?>


    <?php if ($studentError !== "") { ?>

        <div class="error-message">
            <?= e($studentError) ?>
        </div>

    <?php } ?>


    <div class="form-container">

        <div class="form-box">

            <h2>Student Information</h2>

            <form action="../Controller/updateStudent.php" method="POST">

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(csrfToken()) ?>"
                >

                <input
                    type="hidden"
                    name="studentID"
                    value="<?= (int) $student["id"] ?>"
                >

                <div class="form-group">

                    <label for="studentName">
                        Student Name
                    </label>

                    <input
                        type="text"
                        id="studentName"
                        name="studentName"
                        value="<?= e($student["name"]) ?>"
                        required
                        maxlength="100"
                    >

                </div>

                <div class="form-group">

                    <label for="studentCode">
                        Student ID
                    </label>

                    <input
                        type="text"
                        id="studentCode"
                        name="studentCode"
                        value="<?= e($student["student_id"]) ?>"
                        required
                        maxlength="50"
                    >

                </div>

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        value="<?= e($student["email"]) ?>"
                        readonly
                    >

                </div>

                <div class="form-group">

                    <label for="username">
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        value="<?= e($student["username"]) ?>"
                        readonly
                    >

                </div>


                <button type="submit" class="submit-btn">
                    Update Student
                </button>

            </form>


            <div class="form-footer">

                <a href="students.php">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</section>


<?php

require_once __DIR__ . "/footer.php";

?>

