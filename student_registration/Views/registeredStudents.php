<?php
require_once __DIR__ . "/../Controller/registeredStudents_validate.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>
    
    <link rel="stylesheet" href="../assets/css/style.css">
    
</head>
<body class="registered-page">
    
<nav class="navbar">
    <ul class="nav-links">
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="../Controller/logout.php">Logout</a></li>
    </ul>
</nav>

<h2 class="registered-title">Registered Students</h2>

<form method="get" action="RegisteredStudents.php">
    <input type="text" id="LiveSearch" name="search" placeholder="Search by name or Student ID"
       value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    <a href="RegisteredStudents.php">Show all</a>
</form>
<div id="liveResults"></div>

<p>Total: <?php echo $total; ?> student(s)</p>


<table>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Student ID</th>
        <th>Email</th>
        <th>DOB</th>
        <th>Gender</th>
        <th>Phone</th>
        <th>Country</th>
        <th>Department</th>
        <th>Address</th>
        <th>Photo</th>
        <th>Actions</th>
    </tr>

    <?php if ($total === 0) { ?>
    <tr>
        <td colspan="12" class="empty">No students found.</td>
    </tr>
    <?php } ?>

    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row["id"]); ?></td>
        <td><?php echo htmlspecialchars($row["name"]); ?></td>
        <td><?php echo htmlspecialchars($row["student_id"]); ?></td>
        <td><?php echo htmlspecialchars($row["email"]); ?></td>
        <td><?php echo htmlspecialchars($row["dob"]); ?></td>
        <td><?php echo htmlspecialchars(ucfirst($row["gender"])); ?></td>
        <td><?php echo htmlspecialchars($row["phone"]); ?></td>
        <td><?php echo htmlspecialchars($row["country"]); ?></td>
        <td><?php echo htmlspecialchars($row["department"]); ?></td>
        <td><?php echo htmlspecialchars($row["address"]); ?></td>
        <td>
            <?php echo $row["photo"] !== "" ? htmlspecialchars($row["photo"]) : "Not uploaded"; ?>
        </td>
        <td>
            <a href="edit.php?id=<?php echo htmlspecialchars($row["id"]); ?>">Edit</a>

            <form action="../Controller/delete.php" method="post" style="display:inline"
                onsubmit="return confirm('Delete this student?')">

                <input type="hidden" name="csrf" value="<?php echo e(csrfToken()); ?>">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($row["id"]); ?>">

                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>
<script src="../assets/js/livesearch.js"></script>
</body>
</html>