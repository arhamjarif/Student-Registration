<?php
require_once __DIR__ . "/../auth.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Course Registration System</title>

    <link rel="stylesheet"
          href="../assets/style.css">

    <script src="../assets/validation.js" defer></script>
</head>

<body>

    <header class="main-header">

        <h1>Student Course Registration System</h1>

        <nav class="navbar">

            <a href="../View/register.php">Student Registration</a>

            <?php if (isset($_SESSION["LoggedInId"])) { ?>

                <a href="../View/dashboard.php">Dashboard</a>

                <form action="../Controller/logout.php" method="POST">

                    <input type="hidden"
                           name="csrf"
                           value="<?= e(csrfToken()) ?>">

                    <button type="submit">Logout</button>

                </form>

            <?php } else { ?>

                <a href="../View/login.php">Student Login</a>

                <a href="../View/admin-login.php">Admin Login</a>

            <?php } ?>

        </nav>

    </header>

    <main class="main-content">
