<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/Student.php";

$isAdmin = $_SESSION["Role"] === "admin";
if ($isAdmin) {
    $search = trim($_GET["search"] ?? "");
    $result = getStudents($search);
} else {
    $student = getStudentByIdNumber($_SESSION["LoggedInId"]);
    if (!$student) { die("Account no longer exists. Log out and register again."); }
}
$message = $_SESSION["AdminMessage"] ?? "";
unset($_SESSION["AdminMessage"]);
?>
<!DOCTYPE html>
<html>
    <head>
        <link rel="icon" href="../assets/imgs/logo.png">
        <title>ADMIN PAGE</title>
        <link rel="stylesheet" href="../assets/event-admin.css">
        <script src="../assets/ajax.js" defer></script>
        <script src="../assets/admin-script.js" defer></script>
    </head>
    <body>
        <h2>Welcome, <?php echo e($_SESSION["LoggedInName"]); ?></h2>
        <p><?php echo e($message); ?></p>
<?php if ($isAdmin) { ?>
        <h1>Registered Students</h1>
        <form action="../View/event-admin.php" method="get">
            <label for="LiveSearch">Search by name or student ID</label>
            <br>
            <input type="text" id="LiveSearch" name="search" maxlength="100" value="<?php echo e($search); ?>">
            <br>
            <button type="submit">Search</button>
            <br>
            <a href="../View/event-admin.php">Show all</a>
        </form>
        <div id="liveResults"></div>
        <table border="1">
            <tr>
                <th>name</th>
                <th>id</th>
                <th>email</th>
                <th>seatno</th>
                <th>actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo e($row["name"]); ?></td>
                <td><?php echo e($row["id_number"]); ?></td>
                <td><?php echo e($row["email"]); ?></td>
                <td><?php echo e($row["seats"]); ?></td>
                <td>
                    <a href="../View/event-edit.php?id=<?php echo e($row["id"]); ?>">Edit</a>
                    <form class="inline" action="../Controller/delete.php" method="post"
                          onsubmit="return confirm('Delete this student?')">
                        <input type="hidden" name="csrf" value="<?php echo e(csrfToken()); ?>">
                        <input type="hidden" name="id" value="<?php echo e($row["id"]); ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
            <?php if ($result->num_rows === 0) { ?>
            <tr><td colspan="5">No registrations found</td></tr>
            <?php } ?>
        </table>
<?php } else { ?>
        <h1>My Registration</h1>
        <table border="1">
            <tr><th>name</th><td><?php echo e($student["name"]); ?></td></tr>
            <tr><th>id</th><td><?php echo e($student["id_number"]); ?></td></tr>
            <tr><th>email</th><td><?php echo e($student["email"]); ?></td></tr>
            <tr><th>seatno</th><td><?php echo e($student["seats"]); ?></td></tr>
            <tr><th>student id card</th><td><?php echo e($student["id_card"]); ?></td></tr>
        </table>
<?php } ?>
        <br><br>
        <div id="back"><a href="../View/event-index.php">Back to Home</a></div>
        <form class="inline" action="../Controller/logout.php" method="post">
            <input type="hidden" name="csrf" value="<?php echo e(csrfToken()); ?>">
            <button type="submit">Logout</button>
        </form>
    </body>
</html>
