<?php
require_once __DIR__ . "/../auth.php";

requireLogin();

$userName = $_SESSION["LoggedInUsername"] ?? "User";
$userRole = $_SESSION["Role"] ?? "student";

require_once __DIR__ . "/header.php";

?>

<section class="content-section">

    <h2 class="dashboard-title">
        Welcome, <?= e($userName) ?>!
    </h2>

    <p class="dashboard-description">
        Welcome to your Student Course Registration System dashboard.
    </p>


    <?php if ($userRole === "student") { ?>


        <div class="dashboard-grid">

            <div class="dashboard-card">

                <h3>Available Courses</h3>

                <p>
                    Explore the courses available for registration.
                </p>

                <a href="courses.php" class="button-link">
                    View Courses
                </a>

            </div>


            <div class="dashboard-card">

                <h3>Course Registration</h3>

                <p>
                    Register for your preferred courses.
                </p>

                <a href="register-courses.php" class="button-link">
                    Register Courses
                </a>

            </div>

            <div class="dashboard-card">

                <h3>My Registered Courses</h3>

                <p>
                    View the courses you have already registered for.
                </p>

                <a href="register-courses.php#myCourses"
                   class="button-link">

                    My Courses

                </a>

            </div>

        </div>


    <?php } elseif ($userRole === "admin") { ?>


        <div class="dashboard-grid">

            <div class="dashboard-card">

                <h3>Manage Courses</h3>

                <p>
                    View and manage all courses in the system.
                </p>

                <a href="courses.php" class="button-link">
                    View Courses
                </a>

                <br><br>

                <a href="add-course.php" class="button-link">
                    Add New Course
                </a>

            </div>

            <div class="dashboard-card">

                <h3>Manage Students</h3>

                <p>
                    View, update, and delete student records.
                </p>

                <a href="students.php" class="button-link">
                    Manage Students
                </a>

            </div>


        </div>


    <?php } ?>


</section>


<?php

require_once __DIR__ . "/footer.php";

?>
