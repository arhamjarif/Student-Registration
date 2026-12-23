<?php
require_once __DIR__ . "/../auth.php";
$errors = $errors ?? [];

$studentName = $studentName ?? "";
$studentID = $studentID ?? "";
$studentUsername = $studentUsername ?? "";
$studentEmail = $studentEmail ?? "";
$studentDepartment = $studentDepartment ?? "";
require __DIR__ . "/header.php";

?>

<section class="form-container register-container">

    <div class="form-box register-form-box">

        <h2 class="register-title">
            Student Registration
        </h2>

        <p class="form-description register-description">
            Create your student account to access the course registration system.
        </p>

        <p class="error" id="jsErrors"></p>

        <p class="error">
            <?= e($errors["Form"] ?? "") ?>
        </p>

        <form
            action="../Controller/validate.php"
            method="POST"
            onsubmit="return validateForm()"
            novalidate
            class="register-form"
        >
            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrfToken()) ?>"
            >
            <div class="register-form-group">

                <label for="StudentName">
                    Full Name
                </label>

                <input
                    type="text"
                    id="StudentName"
                    name="StudentName"
                    placeholder="Enter your full name"
                    maxlength="100"
                    value="<?= e($studentName) ?>"
                >

                <span class="error">
                    <?= e($errors["StudentName"] ?? "") ?>
                </span>

            </div>

            <div class="register-form-group">

                <label for="StudentID">
                    Student ID
                </label>

                <input
                    type="text"
                    id="StudentID"
                    name="StudentID"
                    placeholder="Example: 24-57323-2"
                    maxlength="50"
                    value="<?= e($studentID) ?>"
                >

                <span id="idMessage"></span>

                <span class="error">
                    <?= e($errors["StudentID"] ?? "") ?>
                </span>

            </div>

            <div class="register-form-group">

                <label for="StudentUsername">
                    Username
                </label>

                <input
                    type="text"
                    id="StudentUsername"
                    name="StudentUsername"
                    placeholder="Choose a username"
                    maxlength="50"
                    value="<?= e($studentUsername) ?>"
                >

                <span id="usernameMessage"></span>

                <span class="error">
                    <?= e($errors["StudentUsername"] ?? "") ?>
                </span>

            </div>
            <div class="register-form-group">

                <label for="StudentEmail">
                    Email Address
                </label>

                <input
                    type="email"
                    id="StudentEmail"
                    name="StudentEmail"
                    placeholder="Enter your email"
                    maxlength="254"
                    value="<?= e($studentEmail) ?>"
                >

                <span class="error">
                    <?= e($errors["StudentEmail"] ?? "") ?>
                </span>

            </div>

            <div class="register-form-group">

                <label for="StudentPassword">
                    Password
                </label>

                <input
                    type="password"
                    id="StudentPassword"
                    name="StudentPassword"
                    placeholder="Create a password"
                    maxlength="72"
                >

                <span class="error">
                    <?= e($errors["StudentPassword"] ?? "") ?>
                </span>

            </div>

            <div class="register-department-group">

                <label for="StudentDepartment">
                    Department
                </label>

                <select
                    id="StudentDepartment"
                    name="StudentDepartment"
                >

                    <option value="">
                        Select your department
                    </option>

                    <option
                        value="CSE"
                        <?= $studentDepartment === "CSE" ? "selected" : "" ?>
                    >
                        Computer Science and Engineering (CSE)
                    </option>

                    <option
                        value="EEE"
                        <?= $studentDepartment === "EEE" ? "selected" : "" ?>
                    >
                        Electrical and Electronic Engineering (EEE)
                    </option>

                    <option
                        value="BBA"
                        <?= $studentDepartment === "BBA" ? "selected" : "" ?>
                    >
                        Business Administration (BBA)
                    </option>

                </select>

                <span class="error">
                    <?= e($errors["StudentDepartment"] ?? "") ?>
                </span>

            </div>

            <div class="register-submit-container">

                <button
                    type="submit"
                    class="submit-btn register-submit-btn"
                >
                    Create Account
                </button>

            </div>

        </form>

        <p class="form-footer register-footer">

            Already have an account?

            <a href="login.php">
                Login here
            </a>

        </p>

    </div>

</section>

<?php require __DIR__ . "/footer.php"; ?>
