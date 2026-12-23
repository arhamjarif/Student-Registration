<?php
require_once __DIR__ . "/../auth.php";

requireStudent();

require_once __DIR__ . "/../Model/Course.php";

$studentID = (int) $_SESSION["LoggedInId"];

$courses = getCourses();

$registeredCourses = getRegisteredCourses($studentID);

$registrationMessage = $_SESSION["RegistrationMessage"] ?? "";
$registrationError = $_SESSION["RegistrationError"] ?? "";

unset($_SESSION["RegistrationMessage"]);
unset($_SESSION["RegistrationError"]);

require_once __DIR__ . "/header.php";

?>

<section class="content-section">

    <h2>Course Registration</h2>

    <p class="dashboard-description">
        Select your preferred course and complete the registration form.
    </p>


    <?php if ($registrationMessage !== "") { ?>

        <div class="success-message">
            <?= e($registrationMessage) ?>
        </div>

    <?php } ?>

    <?php if ($registrationError !== "") { ?>

        <div class="error-message">
            <?= e($registrationError) ?>
        </div>

    <?php } ?>


    <div class="form-container">

        <div class="form-box">

            <h2>Register a Course</h2>

            <form action="../Controller/courseRegistration.php"
                  method="POST">

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(csrfToken()) ?>"
                >


                <div class="form-group">

                    <label for="courseID">Select Course</label>

                    <select name="courseID" id="courseID" required>

                        <option value="">-- Select a Course --</option>

                        <?php foreach ($courses as $course) { ?>

                            <?php if ((int) $course["available_seats"] > 0) { ?>

                                <option value="<?= (int) $course["id"] ?>">

                                    <?= e($course["course_code"]) ?>
                                    -
                                    <?= e($course["course_name"]) ?>

                                </option>

                            <?php } ?>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">

                    <label for="semester">Semester</label>

                    <select name="semester" id="semester" required>

                        <option value="">-- Select Semester --</option>

                        <option value="Spring 2026">Spring 2026</option>

                        <option value="Summer 2026">Summer 2026</option>

                        <option value="Fall 2026">Fall 2026</option>

                    </select>

                </div>

                <div class="form-group">

                    <label for="section">Section</label>

                    <select name="section" id="section" required>

                        <option value="">-- Select Section --</option>

                        <option value="A">Section A</option>

                        <option value="B">Section B</option>

                        <option value="C">Section C</option>

                    </select>

                </div>

                <div class="form-group">

                    <label for="classType">Class Type</label>

                    <select name="classType" id="classType" required>

                        <option value="">-- Select Class Type --</option>

                        <option value="Regular">Regular</option>

                        <option value="Retake">Retake</option>

                        <option value="Improvement">Improvement</option>

                    </select>

                </div>


                <button type="submit" class="submit-btn">

                    Register Course

                </button>

            </form>

        </div>

    </div>

</section>



<section class="content-section" id="myCourses">

    <h2>My Registered Courses</h2>

    <p class="dashboard-description">
        Here you can view all the courses you have registered for.
    </p>


    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>Course Code</th>

                    <th>Course Name</th>

                    <th>Semester</th>

                    <th>Section</th>

                    <th>Class Type</th>

                </tr>

            </thead>


            <tbody>

                <?php if (!empty($registeredCourses)) { ?>

                    <?php foreach ($registeredCourses as $course) { ?>

                        <tr>

                            <td>
                                <?= e($course["course_code"]) ?>
                            </td>

                            <td>
                                <?= e($course["course_name"]) ?>
                            </td>

                            <td>
                                <?= e($course["semester"]) ?>
                            </td>

                            <td>
                                <?= e($course["section"]) ?>
                            </td>

                            <td>
                                <?= e($course["class_type"]) ?>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="5">
                            You have not registered for any courses yet.
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>


    <div style="margin-top: 20px;">

        <a href="dashboard.php" class="button-link">
            Back to Dashboard
        </a>

    </div>

</section>


<?php

require_once __DIR__ . "/footer.php";

?>
