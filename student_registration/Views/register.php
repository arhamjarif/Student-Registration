<?php
// Variables

$studentName       = $studentName ?? "";
$studentID         = $studentID ?? "";
$studentEmail      = $studentEmail ?? "";
$studentDOB        = $studentDOB ?? "";
$studentGender     = $studentGender ?? "";
$studentPhone      = $studentPhone ?? "";
$studentAddress    = $studentAddress ?? "";
$studentCountry    = $studentCountry ?? "";
$studentDepartment = $studentDepartment ?? "";

$errors  = $errors ?? [];
$success = "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration Form</title>

     <link rel="stylesheet" href="../assets/css/style.css"> 
</head>

<body>
 
    <!-- Navigation Bar -->
    <nav class="navbar">

        <ul class="nav-links">
            
            <li><a href="register.php" class="active">Register</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>

    </nav>

    <h2 class="registration-title">Student Registration Form</h2>
    <p style="color:red"><?php echo htmlspecialchars($errors["General"] ?? ""); ?></p>

    <p class="form-description">
        Enter your details to create your account.
    </p>

    <p class="required-note">Fields marked * are required.</p>

    <form action="../Controller/register_validate.php"
          method="POST"
          enctype="multipart/form-data"
          novalidate>

        <!-- Personal Information -->
        <fieldset>

            <legend>Personal Information</legend>

            Student Name *:
            <input type="text"
                   id="StudentName"
                   name="StudentName"
                   placeholder="Enter your full name" required
                   value="<?php echo htmlspecialchars($studentName); ?>">
                  
            <span id="nameError" style="color:red">
                <?php echo $errors["StudentName"] ?? ""; ?>
            </span>

            <br><br>


            Student ID *:
            <input type="text"
                   id="StudentID"
                   name="StudentID"
                   placeholder="Enter your Student ID" required
                   value="<?php echo htmlspecialchars($studentID); ?>">

            <span id="idError"style="color:red">
                <?php echo $errors["StudentID"] ?? ""; ?>
            </span>
            <span id="idCount"></span>

            <br><br>


            Email Address *:
                  <input type="text"
                   id="StudentEmail"
                   name="StudentEmail"
                   placeholder="Enter your Email" required
                   value="<?php echo htmlspecialchars($studentEmail); ?>">

                   
            <span id="emailError" style="color:red">
                <?php echo $errors["StudentEmail"] ?? ""; ?>
            </span>
            <span id="emailCount"></span>

            <br><br>


            Date of Birth *:
            <input type="date"
                   id="StudentDOB"
                   name="StudentDOB"
                   value="<?php echo htmlspecialchars($studentDOB); ?>">

            <span id="dobError"style="color:red">
                <?php echo $errors["StudentDOB"] ?? ""; ?>
            </span>

            <br><br>


            Gender *:

                 <label>
             <input type="radio"
            name="StudentGender"
           value="male"
           <?php if ($studentGender === "male") echo "checked"; ?>>
                 Male
              </label>

                  <label>
                    <input type="radio"
                     name="StudentGender"
                    value="female"
                      <?php if ($studentGender === "female") echo "checked"; ?>>
                        Female
                </label>

                <label>
              <input type="radio"
           name="StudentGender"
           value="other"
           <?php if ($studentGender === "other") echo "checked"; ?>>
                  Other
                    </label>

                 <span id="genderError" style="color:red">
                    <?php echo $errors["StudentGender"] ?? ""; ?>
            </span>

               <br><br>

            Phone Number *:
            <input type="text"
                   id="StudentPhone"
                   name="StudentPhone"
                   placeholder="Enter your Phone number" required
                   value="<?php echo htmlspecialchars($studentPhone); ?>">

            <span id="phoneError" style="color:red">
                <?php echo $errors["StudentPhone"] ?? ""; ?>
            </span>

            <br><br>


            Address *:
            <textarea name="StudentAddress"
                      id="StudentAddress"
                      placeholder="Enter your Address" required
                      rows="3"><?php echo htmlspecialchars($studentAddress); ?></textarea>

            <span id="addressError" style="color:red">
                <?php echo $errors["StudentAddress"] ?? ""; ?>
            </span>

            <br><br>


            Country *:
            <select name="StudentCountry" id="StudentCountry">

                <option value="">Select Country</option>

                <option value="Bangladesh"
                    <?php if ($studentCountry === "Bangladesh") echo "selected"; ?>>
                    Bangladesh
                </option>

                <option value="India"
                    <?php if ($studentCountry === "India") echo "selected"; ?>>
                    India
                </option>

                <option value="Other"
                    <?php if ($studentCountry === "Other") echo "selected"; ?>>
                    Other
                </option>

            </select>

            <span id="countryError"style="color:red">
                <?php echo $errors["StudentCountry"] ?? ""; ?>
            </span>

            <br><br>


            Photo (optional, JPG/PNG, max 2 MB):
            <input type="file" name="StudentPhoto" id="StudentPhoto" accept="image/jpeg,image/png">

              <span id="photoError" style="color:red">
             <?php echo $errors["StudentPhoto"] ?? ""; ?>
              </span><br><br>


            Department *:
            <select name="StudentDepartment" id="StudentDepartment">

                <option value="">Select Department</option>

                <option value="CSE"
                    <?php if ($studentDepartment === "CSE") echo "selected"; ?>>
                    CSE
                </option>

                <option value="EEE"
                    <?php if ($studentDepartment === "EEE") echo "selected"; ?>>
                    EEE
                </option>

                <option value="BBA"
                    <?php if ($studentDepartment === "BBA") echo "selected"; ?>>
                    BBA
                </option>

                <option value="English"
                    <?php if ($studentDepartment === "English") echo "selected"; ?>>
                    English
                </option>

            </select>

            <span id="departmentError" style="color:red">
                <?php echo $errors["StudentDepartment"] ?? ""; ?>
            </span>

            <br><br>

        </fieldset>


        <!-- Account Information -->
        <fieldset>

            <legend>Account Information</legend>

            Password *:
            <input type="password"
                   id="StudentPassword"
                   name="StudentPassword"
                   placeholder="Enter your password"
                   autocomplete="new-password"
                    required> 

            <span id="passwordError" style="color:red">
                <?php echo $errors["StudentPassword"] ?? ""; ?>
            </span>

            <br><br>


            Confirm Password *:
            <input type="password"
                   id="StudentConfirmPassword"
                   name="StudentConfirmPassword"
                   placeholder="Re-enter your password" required>

            <span id="confirmPasswordError" style="color:red">
                <?php echo $errors["StudentConfirmPassword"] ?? ""; ?>
            </span>

            <br><br>

        </fieldset>


        <!-- Form Buttons -->
        <div class="form-buttons">

            <button type="submit">Register</button>

            <button type="reset" class="reset-btn">
                Clear Form
            </button>

        </div>


        <!-- Login Link -->
        <p class="login-link">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </form>
    <script src="../assets/js/registerValidation.js"></script>
</body>
</html>
