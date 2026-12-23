<?php
require_once __DIR__ . "/../auth.php";

requireAdmin();

require_once __DIR__ . "/../Model/Course.php";

$courseID = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$courseID) {
    header("Location: courses.php");
    exit;
}

$course = getCourse($courseID);

if (!$course) {
    header("Location: courses.php");
    exit;
}

$courseMessage = $_SESSION["CourseMessage"] ?? "";
$courseError = $_SESSION["CourseError"] ?? "";

unset($_SESSION["CourseMessage"]);
unset($_SESSION["CourseError"]);

require_once __DIR__ . "/header.php";

?>

<section class="content-section">

    <h2>Update Course</h2>

    <p class="dashboard-description">
        Edit the information of the selected course.
    </p>


    <?php if ($courseMessage !== "") { ?>

        <div class="success-message">
            <?= e($courseMessage) ?>
        </div>

    <?php } ?>


    <?php if ($courseError !== "") { ?>

        <div class="error-message">
            <?= e($courseError) ?>
        </div>

    <?php } ?>


    <div class="form-container">

        <div class="form-box">

            <h2>Course Information</h2>

            <form action="../Controller/update.php" method="POST">

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(csrfToken()) ?>"
                >

                <input
                    type="hidden"
                    name="courseID"
                    value="<?= (int) $course["id"] ?>"
                >

                <div class="form-group">

                    <label for="courseCode">
                        Course Code
                    </label>

                    <input
                        type="text"
                        id="courseCode"
                        name="courseCode"
                        value="<?= e($course["course_code"]) ?>"
                        required
                        maxlength="20"
                    >

                </div>

                <div class="form-group">

                    <label for="courseName">
                        Course Name
                    </label>

                    <input
                        type="text"
                        id="courseName"
                        name="courseName"
                        value="<?= e($course["course_name"]) ?>"
                        required
                        maxlength="100"
                    >

                </div>

                <div class="form-group">

                    <label for="department">
                        Department
                    </label>

                    <select
                        id="department"
                        name="department"
                        required
                    >

                        <option value="CSE"
                            <?= $course["department"] === "CSE" ? "selected" : "" ?>>
                            CSE
                        </option>

                        <option value="EEE"
                            <?= $course["department"] === "EEE" ? "selected" : "" ?>>
                            EEE
                        </option>

                        <option value="BBA"
                            <?= $course["department"] === "BBA" ? "selected" : "" ?>>
                            BBA
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label for="credit">
                        Credit
                    </label>

                    <input
                        type="number"
                        id="credit"
                        name="credit"
                        min="1"
                        max="6"
                        value="<?= (int) $course["credit"] ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="availableSeats">
                        Available Seats
                    </label>

                    <input
                        type="number"
                        id="availableSeats"
                        name="availableSeats"
                        min="0"
                        max="500"
                        value="<?= (int) $course["available_seats"] ?>"
                        required
                    >

                </div>


                <button type="submit" class="submit-btn">
                    Update Course
                </button>

            </form>


            <div class="form-footer">

                <a href="courses.php">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</section>


<?php

require_once __DIR__ . "/footer.php";

?>

