<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name("SimpleLoginSession");
    session_start();
}


$loginError = $errors["Login"] ?? "";

$studentID = $studentID ?? ($_COOKIE["RememberedStudentID"] ?? "");
// ---------- Login Error ----------
if (isset($errors["StudentID"])) {
    $studentID = $studentID ?? "";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="login-page">
    <nav class="navbar">

        <ul class="nav-links">
            
            <li><a href="register.php" class="active">Register</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>

    </nav>
    <h1 class="site-title">Student Registration Form</h1>

    <h2 class="login-title">Student Login</h2>
<p style="color:red">
    <?php echo $loginError;?></p>
   
    <form id="loginForm" action="../Controller/login_validate.php" method="POST">

        Student ID:

        <input
            type="text"
            id="StudentID"
            name="StudentID"
            value="<?php echo htmlspecialchars($studentID); ?>"
        >
        <small id="studentIDError" style="color:red;"></small>

        <br><br>

       
        Password:

        <input
            type="password"
            id="StudentPassword"
            name="StudentPassword"
        >
        <small id="passwordError" style="color:red;"></small>

        

        <br><br>

     
        <label>
            <input
                type="checkbox"
                name="RememberStudentID"
                value="yes">
                
            Remember my Student ID
        </label>

        <br><br>

        <button type="submit">Login</button>

    </form>

    <p class="last-line">
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>
    <script src="../assets/js/loginValidation.js"></script>

</body>
</html>
