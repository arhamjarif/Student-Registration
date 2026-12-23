<?php
require_once __DIR__ . "/../auth.php";

requireLogin();

require_once __DIR__ . "/../Model/Course.php";

$courses = getCourses();

$isAdmin = strtolower(trim($_SESSION["Role"] ?? "")) === "admin";

$courseMessage = $_SESSION["CourseMessage"] ?? "";
$courseError = $_SESSION["CourseError"] ?? "";

unset($_SESSION["CourseMessage"]);
unset($_SESSION["CourseError"]);

require_once __DIR__ . "/header.php";

?>

<section class="content-section">

    <h2>
        <?= $isAdmin ? "Manage Courses" : "Available Courses" ?>
    </h2>

    <p class="dashboard-description">
        Search and explore the courses available in the system.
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

    <input
        type="text"
        id="courseSearch"
        class="search-box"
        placeholder="Search courses by code, name or department..."
        autocomplete="off"
    >

    <div id="searchMessage" class="search-results"></div>

    <div id="courseResults" class="course-grid">

        <?php if (!empty($courses)) { ?>

            <?php foreach ($courses as $course) { ?>

                <?php

                $seats = (int) $course["available_seats"];

                $status = $seats > 0 ? "Available" : "Full";

                $statusClass = $seats > 0
                    ? "status-available"
                    : "status-full";

                ?>

                <div class="course-card">

                    <h3>
                        <?= e($course["course_name"]) ?>
                    </h3>

                    <p>
                        <strong>Course Code:</strong>
                        <?= e($course["course_code"]) ?>
                    </p>

                    <p>
                        <strong>Department:</strong>
                        <?= e($course["department"]) ?>
                    </p>

                    <p>
                        <strong>Credit:</strong>
                        <?= e($course["credit"]) ?>
                    </p>

                    <p>
                        <strong>Available Seats:</strong>
                        <?= $seats ?>
                    </p>

                    <span class="course-status <?= $statusClass ?>">
                        <?= e($status) ?>
                    </span>

                    <?php if ($isAdmin) { ?>

                        <div class="course-actions">

                            <a
                                href="update-course.php?id=<?= (int) $course["id"] ?>"
                                class="course-edit-btn"
                            >
                                Edit
                            </a>

                            <form
                                action="../Controller/delete.php"
                                method="POST"
                                class="course-delete-form"
                                onsubmit="return confirm('Are you sure you want to delete this course?');"
                            >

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

                                <button
                                    type="submit"
                                    class="course-delete-btn"
                                >
                                    Delete
                                </button>

                            </form>

                        </div>

                    <?php } ?>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No courses found.</p>

        <?php } ?>

    </div>

    <div class="course-back-container">

        <a href="dashboard.php" class="button-link">
            Back to Dashboard
        </a>

    </div>

</section>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("courseSearch");

    const courseResults = document.getElementById("courseResults");

    const searchMessage = document.getElementById("searchMessage");

    const isAdmin = <?= $isAdmin ? "true" : "false" ?>;

    const csrfToken = <?= json_encode(csrfToken()) ?>;

    let searchTimer;

    searchInput.addEventListener("input", function () {

        clearTimeout(searchTimer);

        const searchText = searchInput.value.trim();

        searchTimer = setTimeout(function () {

            searchCourses(searchText);

        }, 300);

    });

    function searchCourses(searchText) {

        searchMessage.textContent = "Searching...";

        fetch("../Controller/search.php?q=" + encodeURIComponent(searchText))

            .then(function (response) {

                if (!response.ok) {
                    throw new Error("Unable to load courses.");
                }

                return response.json();

            })

            .then(function (courses) {

                courseResults.innerHTML = "";

                searchMessage.textContent = "";

                if (courses.length === 0) {

                    searchMessage.textContent = "No matching courses found.";

                    return;

                }

                courses.forEach(function (course) {

                    const card = document.createElement("div");

                    card.className = "course-card";

                    const title = document.createElement("h3");

                    title.textContent = course.course_name;

                    const code = document.createElement("p");

                    const codeLabel = document.createElement("strong");

                    codeLabel.textContent = "Course Code: ";

                    code.appendChild(codeLabel);

                    code.appendChild(
                        document.createTextNode(course.course_code)
                    );

                    const department = document.createElement("p");

                    const departmentLabel = document.createElement("strong");

                    departmentLabel.textContent = "Department: ";

                    department.appendChild(departmentLabel);

                    department.appendChild(
                        document.createTextNode(course.department)
                    );

                    const credit = document.createElement("p");

                    const creditLabel = document.createElement("strong");

                    creditLabel.textContent = "Credit: ";

                    credit.appendChild(creditLabel);

                    credit.appendChild(
                        document.createTextNode(course.credit)
                    );

                    const seats = document.createElement("p");

                    const seatsLabel = document.createElement("strong");

                    seatsLabel.textContent = "Available Seats: ";

                    seats.appendChild(seatsLabel);

                    seats.appendChild(
                        document.createTextNode(course.available_seats)
                    );

                    const status = document.createElement("span");

                    status.className = "course-status " +
                        (course.status === "Available"
                            ? "status-available"
                            : "status-full");

                    status.textContent = course.status;

                    card.appendChild(title);

                    card.appendChild(code);

                    card.appendChild(department);

                    card.appendChild(credit);

                    card.appendChild(seats);

                    card.appendChild(status);

                    if (isAdmin) {

                        const actions = document.createElement("div");

                        actions.className = "course-actions";

                        const editLink = document.createElement("a");

                        editLink.href = "update-course.php?id=" +
                            encodeURIComponent(course.id);

                        editLink.className = "course-edit-btn";

                        editLink.textContent = "Edit";

                        const deleteForm = document.createElement("form");

                        deleteForm.action = "../Controller/delete.php";

                        deleteForm.method = "POST";

                        deleteForm.className = "course-delete-form";

                        deleteForm.addEventListener("submit", function (event) {

                            if (!confirm("Are you sure you want to delete this course?")) {

                                event.preventDefault();

                            }

                        });

                        const csrfInput = document.createElement("input");

                        csrfInput.type = "hidden";

                        csrfInput.name = "csrf";

                        csrfInput.value = csrfToken;

                        const courseIDInput = document.createElement("input");

                        courseIDInput.type = "hidden";

                        courseIDInput.name = "courseID";

                        courseIDInput.value = course.id;

                        const deleteButton = document.createElement("button");

                        deleteButton.type = "submit";

                        deleteButton.className = "course-delete-btn";

                        deleteButton.textContent = "Delete";

                        deleteForm.appendChild(csrfInput);

                        deleteForm.appendChild(courseIDInput);

                        deleteForm.appendChild(deleteButton);

                        actions.appendChild(editLink);

                        actions.appendChild(deleteForm);

                        card.appendChild(actions);

                    }

                    courseResults.appendChild(card);

                });

            })

            .catch(function (error) {

                courseResults.innerHTML = "";

                searchMessage.textContent = error.message;

            });

    }

});

</script>

<?php

require_once __DIR__ . "/footer.php";

?>
