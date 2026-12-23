<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/Student.php";

$id = $id ?? filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
$student = getStudent($id);
if (!$student) { die("Student not found."); }

$studentName = $studentName ?? $student["name"];
$studentID = $studentID ?? $student["id_number"];
$studentEmail = $studentEmail ?? $student["email"];
$seatNo = $seatNo ?? (string) $student["seats"];
$message = $message ?? "";
?>
<!DOCTYPE html>
<html>
    <head>
        <link rel="icon" href="../assets/imgs/logo.png">
        <title>EDIT STUDENT</title>
        <link rel="stylesheet" href="../assets/event-admin.css">
    </head>
    <body>
        <h1>Edit Student</h1>
        <p style="color:red"><?php echo e($message); ?></p>
        <form action="../Controller/update.php" method="post">
            <input type="hidden" name="csrf" value="<?php echo e(csrfToken()); ?>">
            <input type="hidden" name="id" value="<?php echo e($id); ?>">
            <table>
                <tr>
                    <td>Name</td>
                    <td><input type="text" name="name" maxlength="100" value="<?php echo e($studentName); ?>"></td>
                </tr>
                <tr>
                    <td>Student ID</td>
                    <td><input type="text" name="id_number" maxlength="50" value="<?php echo e($studentID); ?>"></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="text" name="email" maxlength="254" value="<?php echo e($studentEmail); ?>"></td>
                </tr>
                <tr>
                    <td>Number of seats</td>
                    <td>
                        <select name="seatno">
                            <option value="1" <?php if ($seatNo === "1") echo "selected"; ?>>1</option>
                            <option value="2" <?php if ($seatNo === "2") echo "selected"; ?>>2</option>
                        </select>
                    </td>
                </tr>
            </table>
            <br>
            <button type="submit">Update</button>
        </form>
        <br>
        <div id="back"><a href="../View/event-admin.php">Cancel</a></div>
    </body>
</html>
