<?php
require_once __DIR__ . "/../auth.php";

if (
    isset($_SESSION["LoggedInId"]) &&
    strtolower(trim($_SESSION["Role"] ?? "")) === "admin"
) {
    header("Location: dashboard.php");
    exit;
}

$loginError = $_SESSION["LoginError"] ?? "";

$adminUsername = $_SESSION["LoginUsername"] ?? "";

unset(
    $_SESSION["LoginError"],
    $_SESSION["LoginUsername"]
);

require __DIR__ . "/header.php";

?>

<section
    class="form-container"
    style="
        width: 100%;
        padding: 30px 15px;
        box-sizing: border-box;
    "
>

    <div
        class="form-box"
        style="
            width: 100%;
            max-width: 500px;
            margin: 50px auto;
            padding: 35px;
            box-sizing: border-box;
        "
    >

        <h2 style="
            text-align: center;
            margin-bottom: 12px;
        ">
            Administrator Login
        </h2>


        <p class="form-description" style="
            text-align: center;
            margin-bottom: 28px;
        ">
            Login to access the administration panel.
        </p>

        <?php if ($loginError !== "") { ?>

            <div class="error-message">
                <?= e($loginError) ?>
            </div>

        <?php } ?>

        <form
            action="../Controller/loginValidation.php"
            method="POST"
            style="width: 100%;"
        >
            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrfToken()) ?>"
            >

            <input
                type="hidden"
                name="AccountType"
                value="admin"
            >

            <div style="margin-bottom: 20px;">

                <label
                    for="StudentUsername"
                    style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 600;
                    "
                >
                    Administrator Username
                </label>

                <input
                    type="text"
                    id="StudentUsername"
                    name="StudentUsername"
                    placeholder="Enter administrator username"
                    value="<?= e($adminUsername) ?>"
                    required
                    style="
                        display: block;
                        width: 100%;
                        padding: 12px;
                        box-sizing: border-box;
                    "
                >

            </div>

            <div style="margin-bottom: 25px;">

                <label
                    for="StudentPassword"
                    style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 600;
                    "
                >
                    Password
                </label>

                <input
                    type="password"
                    id="StudentPassword"
                    name="StudentPassword"
                    placeholder="Enter administrator password"
                    required
                    style="
                        display: block;
                        width: 100%;
                        padding: 12px;
                        box-sizing: border-box;
                    "
                >

            </div>

            <button
                type="submit"
                class="submit-btn"
                style="
                    display: block;
                    width: 100%;
                "
            >
                Admin Login
            </button>

        </form>

        <p class="form-footer" style="
            text-align: center;
            margin-top: 25px;
        ">

            Are you a student?

            <a href="login.php">
                Student Login
            </a>

        </p>

    </div>

</section>


<?php require __DIR__ . "/footer.php"; ?>
