
const loginForm = document.getElementById("loginForm");

const studentID = document.getElementById("StudentID");
const password = document.getElementById("StudentPassword");

const studentIDError = document.getElementById("studentIDError");
const passwordError = document.getElementById("passwordError");

// Student ID Validation
function validateStudentID() {
    if (studentID.value.trim() === "") {
        studentIDError.textContent = "Student ID field is required.";
        return false;
    } else {
        studentIDError.textContent = "";
        return true;
    }
}

// Password Validation
function validatePassword() {
    if (password.value.trim() === "") {
        passwordError.textContent = "Password field is required.";
        return false;
    } else {
        passwordError.textContent = "";
        return true;
    }
}


studentID.addEventListener("input", validateStudentID);
password.addEventListener("input", validatePassword);

// Login button click
loginForm.addEventListener("submit", function (event) {

    const isStudentIDValid = validateStudentID();
    const isPasswordValid = validatePassword();

    if (!isStudentIDValid || !isPasswordValid) {
        event.preventDefault();
    }

});
