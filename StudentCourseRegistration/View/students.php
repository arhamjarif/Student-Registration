<?php
require_once __DIR__ . "/../auth.php";

requireAdmin();

require_once __DIR__ . "/../Model/Student.php";
$students = getStudents();

$studentMessage = $_SESSION["StudentMessage"] ?? "";
$studentError = $_SESSION["StudentError"] ?? "";

unset($_SESSION["StudentMessage"]);
unset($_SESSION["StudentError"]);

require_once __DIR__ . "/header.php";

?>

<section class="content-section">

    <h2>Manage Students</h2>

    <p class="dashboard-description">
        View and manage all registered student information.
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

    <div class="student-table-container">

        <table class="student-table">

            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($students)) { ?>

                    <?php foreach ($students as $student) { ?>

                        <tr>

                            <td>
                                <?= e($student["student_id"]) ?>
                            </td>

                            <td>
                                <?= e($student["name"]) ?>
                            </td>

                            <td>
                                <?= e($student["email"]) ?>
                            </td>

                            <td>
                                <?= e($student["username"]) ?>
                            </td>

                            <td>
                                <?= e($student["department"]) ?>
                            </td>

                            <td>

                                <div class="student-actions">

                                    <a
                                        href="update-student.php?id=<?= (int) $student["id"] ?>"
                                        class="student-edit-btn"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="../Controller/deleteStudent.php"
                                        method="POST"
                                        class="student-delete-form"
                                        onsubmit="return confirm('Are you sure you want to delete this student?');"
                                    >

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

                                        <button
                                            type="submit"
                                            class="student-delete-btn"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="6" class="student-empty">
                            No registered students found.
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

    <div class="student-back-container">

        <a href="dashboard.php" class="button-link">
            Back to Dashboard
        </a>

    </div>

</section>

<?php

require_once __DIR__ . "/footer.php";

?>
