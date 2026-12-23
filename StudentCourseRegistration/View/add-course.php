<?php
require_once __DIR__ . "/../auth.php";

requireAdmin();

$courseMessage = $_SESSION["CourseMessage"] ?? "";
$courseError = $_SESSION["CourseError"] ?? "";

unset($_SESSION["CourseMessage"]);
unset($_SESSION["CourseError"]);

require_once __DIR__ . "/header.php";

?>

<section class="content-section">

    <h2>Add New Course</h2>

    <p class="dashboard-description">
        Enter the course information to add a new course to the system.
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

            <form
                action="../Controller/addCourse.php"
                method="POST"
            >
                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(csrfToken()) ?>"
                >

                <div class="form-group">

                    <label for="courseCode">
                        Course Code
                    </label>

                    <input
                        type="text"
                        id="courseCode"
                        name="courseCode"
                        placeholder="Enter course code"
                    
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
                        placeholder="Enter course name"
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

                        <option value="">
                            -- Select Department --
                        </option>

                        <option value="CSE">CSE</option>

                        <option value="EEE">EEE</option>

                        <option value="BBA">BBA</option>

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
                        placeholder="Enter course credit"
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
                        min="1"
                        max="500"
                        placeholder="Enter available seats"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="submit-btn"
                >
                    Add Course
                </button>

            </form>

            <div class="form-footer">

                <a href="dashboard.php">
                    Back to Dashboard
                </a>

            </div>

        </div>

    </div>

</section>


<?php

require_once __DIR__ . "/footer.php";

?>
