<?php
require_once __DIR__ . "/../auth.php";
$errors = $errors ?? [];
$studentName = $studentName ?? "";
$studentID = $studentID ?? "";
$studentEmail = $studentEmail ?? "";
$seatNo = $seatNo ?? "";
$loginError = $_SESSION["LoginError"] ?? "";
$loginID = $_SESSION["LoginID"] ?? ($_COOKIE["RememberedStudentID"] ?? "");
$remembered = isset($_COOKIE["RememberedStudentID"]);
unset($_SESSION["LoginError"], $_SESSION["LoginID"]);
$message = $_SESSION["RegisterMessage"] ?? "";
unset($_SESSION["RegisterMessage"]);
?>
<!DOCTYPE html>
<html>
    <head>
        <link rel="icon" href="../assets/imgs/logo.png">
        <title>Event Registration</title>
        <link rel="stylesheet" href="../assets/event-style.css">
        <script src="../assets/ajax.js" defer></script>
        <script src="../assets/event-script.js" defer></script>
    </head>
    <body>
            <div id="logo"><img src="../assets/imgs/logo.png" alt="logo" width="250px"></div>
            <div id="header">
                <div class="hbutton"><a class="hlink" href="../../index.html">Home</a></div>
                <div class="hbutton"><a class="hlink" href="#intro">About</a></div>
                <div class="hbutton"><a class="hlink" href="#contact-us">Contact Us</a></div>
                <div class="hbutton"><a class="hlink" href="../View/event-admin.php">Dashboard</a></div>
                <div class="hbutton" id="adminbutton"><p id="admintext">Login</p></div>
            </div>
            <br>
            <h1 id="title">MUSICFEST 2026</h1>
            <br>
        <div id="intro"><p><pre>
MusicFest is coming to AIUB to bring you a night to remember!
Join us on 1st December 2026 and grab your seats to a concert by 6 bands renouned throughout the country!
<b><i>You may only bring 1 person with you per student.</i></b>
<b>Event Date: 1st Decemeber, 2026</b>
<b>8:00 pm - 11:00 pm</b>

        </pre></p></div>
        <br>
        <h1 id="regbtn"><a id="reglink" href="#regform">REGISTER NOW</a></h1>
        <br>
        <h1>FEATURING</h1>
        <div id="grid">
            <div class="features">
                <img src="../assets/imgs/artcell.jpeg" alt="artcell" height="500px">
                <br>
                <h2>Artcell</h2>
            </div>
            <div class="features">
                <img src="../assets/imgs/aurthohin.jpg" alt="" height="500px">
                <br>
                <h2>Aurthohin</h2>
            </div>
            <div class="features">
                <img src="../assets/imgs/chirkutt.jpeg" alt="" height="500px">
                <br>
                <h2>Chirkutt</h2>
            </div>
            <div class="features">
                <img src="../assets/imgs/shironamhin.jpg" alt="" height="500px">
                <br>
                <h2>Shironamhin</h2>
            </div>
            <div class="features">
                <img src="../assets/imgs/shuuno.jpeg" alt="" height="500px">
                <br>
                <h2>Shuuno</h2>
            </div>
            <div class="features">
                <img src="../assets/imgs/black.jpg" alt="" height="500px">
                <br>
                <h2>Black</h2>
            </div>
        </div>
        <br><br>
        <div id="regform">

            <h1>REGISTRATION</h1>
            <p id="success"><?php echo e($message); ?></p>
            <p class="error"><?php echo e($errors["Summary"] ?? ""); ?></p>
            <form action="../Controller/validate.php#regform" method="post"
                  enctype="multipart/form-data" onsubmit="return validateForm()" novalidate>
                <input type="hidden" name="csrf" value="<?php echo e(csrfToken()); ?>">
                <table>
                    <tr>
                        <td><label for="name">Name</label></td>
                        <td>
                            <input type="text" name="name" id="name" placeholder="Enter your full name" value="<?php echo e($studentName); ?>">
                            <p class="error"><?php echo e($errors["name"] ?? ""); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="id">Student ID</label></td>
                        <td>
                            <input type="text" name="id" id="id" placeholder="Enter you student ID" value="<?php echo e($studentID); ?>">
                            <p id="idMessage"></p>
                            <p class="error"><?php echo e($errors["id"] ?? ""); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="email">Email</label></td>
                        <td>
                            <input type="email" name="email" id="email" placeholder="Enter your email" value="<?php echo e($studentEmail); ?>">
                            <p class="error"><?php echo e($errors["email"] ?? ""); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="password">Password</label></td>
                        <td>
                            <input type="password" name="password" id="password" placeholder="Enter a password">
                            <p class="error"><?php echo e($errors["password"] ?? ""); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="seatno">Number of seats</label></td>
                        <td>
                            <select name="seatno" id="seatno">
                                <option value="">--Select Number of Seats--</option>
                                <option value="1" <?php if ($seatNo === "1") echo "selected"; ?>>1</option>
                                <option value="2" <?php if ($seatNo === "2") echo "selected"; ?>>2</option>
                            </select>
                            <p class="error"><?php echo e($errors["seatno"] ?? ""); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="idcard">Student ID card (jpg/png)</label></td>
                        <td>
                            <input type="file" name="idcard" id="idcard" accept="image/jpeg,image/png">
                            <p class="error"><?php echo e($errors["idcard"] ?? ""); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><button id="submit" type="submit">Register</button>
                        <button id="clear" type="reset">Clear</button></td>
                    </tr>
                </table>
            </form>
            <p id="total">Total: 0 TK</p><br>
            <p id="error"><?php echo e($errors["Form"] ?? ""); ?></p>
        </div>
        <div id="contact-us">
            <h1>CONTACT US</h1>
            <h2>Phone</h2>
            <p>01915248742</p>
            <p>01912457486</p>
            <p>01935426845</p>
            <br>
            <h2>Email</h2>
            <p>musicfest2026@gmail.com</p>

        </div>

        <div id="overlay" <?php if ($loginError !== "") echo 'style="display:block"'; ?>>
            <div id="login">
                <h2>LOGIN</h2>
                <form id="loginform" action="../Controller/loginValidation.php" method="post">
                    <input type="hidden" name="csrf" value="<?php echo e(csrfToken()); ?>">
                    <table>
                        <tr>
                            <td>Student ID:</td>
                            <td><input type="text" name="LoginID" id="uname" placeholder="Enter student ID" value="<?php echo e($loginID); ?>"></td>
                        </tr>
                        <tr>
                            <td>Password:</td>
                            <td><input type="password" name="LoginPassword" id="pass" placeholder="Enter password"></td>
                        </tr>
                    </table>
                    <label for="rememberid">
                        <input type="checkbox" name="RememberID" id="rememberid" value="yes" <?php if ($remembered) echo "checked"; ?>>
                        Remember my Student ID
                    </label>
                    <br>
                    <button type="submit" id="loginbutton">Login</button>
                </form>
                <p id="loginerror"><?php echo e($loginError); ?></p>
                <div id="loginexit">X</div>
            </div>
        </div>
    </body>
</html>
