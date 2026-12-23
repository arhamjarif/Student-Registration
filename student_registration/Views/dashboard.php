<?php
require_once __DIR__ . "/../Controller/dashboard_validate.php";
$isAdmin = ($student["role"] === "admin");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>

     <link rel="stylesheet" href="../assets/css/style.css"> 
</head>

<body class="dashboard-page">

    
    <nav class="navbar">

        <ul class="nav-links">
            
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="../Controller/logout.php">Logout</a></li>
        </ul>

    </nav>


    <h2 class="dashboard-title">
    Welcome, <?php echo htmlspecialchars($student["name"]); ?>!
</h2>
    <p>You have logged in successfully.</p>
    <p>Role: <?php echo htmlspecialchars(ucfirst($student["role"])); ?></p>

    <br><br>
<h3>Student Information</h3>
    <?php
   
    if (
        !empty($student["photo"]) &&
        file_exists(__DIR__ . "/../uploads/" . $student["photo"])
    ):
    ?>
   
        <img
            src="../uploads/<?php echo htmlspecialchars($student["photo"]); ?>"
            alt="Student Photo"
            width="120"
        >

      

    <?php else: ?>
        <p>No photo uploaded.</p>
    <?php endif; ?>

    
    <div class="student-info">

        <p><strong>Student Name:</strong>
            <?php echo htmlspecialchars($student["name"]); ?>
        </p>

        <p><strong>Student ID:</strong>
            <?php echo htmlspecialchars($student["student_id"]); ?>
        </p>

        <p><strong>Email:</strong>
            <?php echo htmlspecialchars($student["email"]); ?>
        </p>

        <p><strong>Date of Birth:</strong>
            <?php echo htmlspecialchars($student["dob"]); ?>
        </p>

        <p><strong>Gender:</strong>
            <?php echo htmlspecialchars($student["gender"]); ?>
        </p>

        <p><strong>Phone:</strong>
            <?php echo htmlspecialchars($student["phone"]); ?>
        </p>

        <p><strong>Address:</strong>
            <?php echo htmlspecialchars($student["address"]); ?>
        </p>

        <p><strong>Country:</strong>
            <?php echo htmlspecialchars($student["country"]); ?>
        </p>

        <p><strong>Department:</strong>
            <?php echo htmlspecialchars($student["department"]); ?>
        </p>

    </div>

   
    <?php if ($isAdmin) { ?>

        <br>
        <button type="button" onclick="window.location.href='RegisteredStudents.php'">
    View Registered Students</button>
        <?php } ?>

   

</body>
</html>