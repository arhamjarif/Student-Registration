<?php
require_once __DIR__ . "/../auth.php";

if (isset($_SESSION["LoggedInId"])) {
    header("Location: dashboard.php");
    exit;
}

$savedUsername = $_COOKIE["remember_username"] ?? "";

$loginError = $_SESSION["LoginError"] ?? "";
$oldUsername = $_SESSION["LoginUsername"] ?? "";

unset($_SESSION["LoginError"]);
unset($_SESSION["LoginUsername"]);

$displayUsername = ($savedUsername !== "")
    ? $savedUsername
    : $oldUsername;

require_once __DIR__ . "/header.php";

?>

<section class="form-box login-form-box">

    <h2 class="login-title">
        Student Login
    </h2>

    <p class="login-description">
        Please login to access your dashboard.
    </p>

    <?php if ($loginError !== "") { ?>

        <div class="error-message">
            <?= e($loginError) ?>
        </div>

    <?php } ?>

    <form
        action="../Controller/loginValidation.php"
        method="POST"
        class="login-form"
    >

        <input
            type="hidden"
            name="csrf"
            value="<?= e(csrfToken()) ?>"
        >
        <input
            type="hidden"
            name="AccountType"
            value="student"
        >

        <div class="login-form-group">

            <label for="username">
                Username
            </label>

            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter your username"
                value="<?= e($displayUsername) ?>"
                required
            >

        </div>

        <div class="login-form-group">

            <label for="password">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

        </div>
        <div class="login-remember">

            <label>

                <input
                    type="checkbox"
                    name="rememberUsername"
                    value="1"
                    <?= $savedUsername !== "" ? "checked" : "" ?>
                >

                <span>Remember My Username</span>

            </label>

        </div>
        <button
            type="submit"
            class="submit-btn login-submit-btn"
        >
            Login
        </button>

    </form>

    <p class="login-register-link">

        Don't have an account?

        <a href="register.php">
            Register Here
        </a>

    </p>

</section>

<?php

require_once __DIR__ . "/footer.php";

?>
