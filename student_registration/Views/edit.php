<?php
require_once __DIR__ . "/../Controller/edit_validate.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="edit-page">

<h1 class="site-title">Student Registration Form</h1>

<nav class="navbar">
    <ul class="nav-links">
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="RegisteredStudents.php">Registered Students</a></li>
        <li><a href="../Controller/logout.php">Logout</a></li>
    </ul>
</nav>

<div class="edit-container">

    <h2 class="edit-title">Edit Student</h2>

    <p class="general-error">
        <?php echo htmlspecialchars($errors["General"] ?? ""); ?>
    </p>

    <form class="edit-form" action="../Controller/update.php?id=<?php echo htmlspecialchars($id); ?>" method="post">

        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="StudentName" maxlength="100"
                   value="<?php echo htmlspecialchars($name); ?>">
            <span class="error"><?php echo htmlspecialchars($errors["StudentName"] ?? ""); ?></span>
        </div>

        <div class="form-group">
            <label>Student ID:</label>
            <input type="text" name="StudentID" maxlength="50"
                   value="<?php echo htmlspecialchars($studentID); ?>">
            <span class="error"><?php echo htmlspecialchars($errors["StudentID"] ?? ""); ?></span>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="text" name="StudentEmail" maxlength="254"
                   value="<?php echo htmlspecialchars($email); ?>">
            <span class="error"><?php echo htmlspecialchars($errors["StudentEmail"] ?? ""); ?></span>
        </div>

        <div class="form-group">
            <label>Phone:</label>
            <input type="text" name="StudentPhone" maxlength="11"
                   value="<?php echo htmlspecialchars($phone); ?>">
            <span class="error"><?php echo htmlspecialchars($errors["StudentPhone"] ?? ""); ?></span>
        </div>

        <div class="form-group">
            <label>Address:</label>
            <textarea name="StudentAddress" rows="3"><?php echo htmlspecialchars($address); ?></textarea>
            <span class="error"><?php echo htmlspecialchars($errors["StudentAddress"] ?? ""); ?></span>
        </div>

        <div class="form-group">
            <label>Country:</label>
            <select name="StudentCountry">
                <option value="">Select Country</option>
                <?php foreach (["Bangladesh", "India", "Other"] as $c) { ?>
                    <option value="<?php echo $c; ?>" <?php if ($country === $c) echo "selected"; ?>>
                        <?php echo $c; ?>
                    </option>
                <?php } ?>
            </select>
            <span class="error"><?php echo htmlspecialchars($errors["StudentCountry"] ?? ""); ?></span>
        </div>

        <div class="form-group">
            <label>Department:</label>
            <select name="StudentDepartment">
                <option value="">Select Department</option>
                <?php foreach (["CSE", "EEE", "BBA", "English"] as $d) { ?>
                    <option value="<?php echo $d; ?>" <?php if ($department === $d) echo "selected"; ?>>
                        <?php echo $d; ?>
                    </option>
                <?php } ?>
            </select>
            <span class="error"><?php echo htmlspecialchars($errors["StudentDepartment"] ?? ""); ?></span>
        </div>

        <div class="form-buttons">
            <button type="submit">Update</button>
            <a href="RegisteredStudents.php">Cancel</a>
        </div>

    </form>
</div>

</body>
</html>


