document.addEventListener("DOMContentLoaded", function () {

    // Name 
    const nameInput = document.getElementById("StudentName");
    const nameError = document.getElementById("nameError");

    function validateName() {
        const value = nameInput.value.trim();

        if (value === "") {
            nameError.textContent = "Name is required.";
            return false;
        }
        if (value.length < 4) {
            nameError.textContent = "Name must be at least 4 characters.";
            return false;
        }
        if (!/^[\p{L} '-]+$/u.test(value)) {
            nameError.textContent = "Only letters, spaces, ' and - allowed.";
            return false;
        }

        nameError.textContent = "";
        return true;
    }

   nameInput.addEventListener("blur", validateName);
nameInput.addEventListener("input", validateName);
       


    //  Student ID 
    const idInput = document.getElementById("StudentID");
    const idError = document.getElementById("idError");

    function validateID() {
        const value = idInput.value.trim();

        if (value === "") {
            idError.textContent = "Student ID is required.";
            return false;
        }
        if (!/^[0-9-]+$/.test(value)) {
            idError.textContent = "Only digits and hyphen (-) allowed.";
            return false;
        }
        if (value.length < 4) {
            idError.textContent = "ID must be at least 4 characters.";
            return false;
        }

        idError.textContent = "";
        return true;
    }

    idInput.addEventListener("blur", validateID);
    idInput.addEventListener("input", validateID);


    //  Email 
    const emailInput = document.getElementById("StudentEmail");
    const emailError = document.getElementById("emailError");

    function validateEmail() {
        const value = emailInput.value.trim();

        if (value === "") {
            emailError.textContent = "Email is required.";
            return false;
        }
        if (/\s/.test(value)) {
            emailError.textContent = "Email cannot contain spaces.";
            return false;
        }
        if (!/^[A-Za-z0-9._%+@-]+$/.test(value)) {
            emailError.textContent = "Invalid character in email.";
            return false;
        }
        if (!/[A-Za-z]/.test(value)) {
            emailError.textContent = "Email must contain a letter.";
            return false;
        }
        if (!/[0-9]/.test(value)) {
            emailError.textContent = "Email must contain at least one digit.";
            return false;
        }
        if (!value.includes("@")) {
            emailError.textContent = "Email must contain @ symbol.";
            return false;
        }

        const parts = value.split("@");
        if (parts.length !== 2 || parts[0] === "") {
            emailError.textContent = "Invalid email address.";
            return false;
        }
        if (!/^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z]{2,})+$/.test(value)) {
            emailError.textContent = "Invalid email address.";
            return false;
        }

        emailError.textContent = "";
        return true;
    }

    emailInput.addEventListener("blur", validateEmail);
    emailInput.addEventListener("input", validateEmail);


    //  Date of Birth 
    const dobInput = document.getElementById("StudentDOB");
    const dobError = document.getElementById("dobError");

    function validateDOB() {
        const value = dobInput.value;

        if (value === "") {
            dobError.textContent = "Date of birth is required.";
            return false;
        }

        const parts = value.split("-");
        const year = parseInt(parts[0], 10);
        const month = parseInt(parts[1], 10);
        const day = parseInt(parts[2], 10);

        if (year === 0 || month === 0 || day === 0) {
            dobError.textContent = "Day, month and year cannot be 0.";
            return false;
        }

        
        if (year < 1900) {
            dobError.textContent = "Please enter a valid year (1900 or later).";
            return false;
        }

        const now = new Date();
        const today = now.getFullYear() + "-" +
            String(now.getMonth() + 1).padStart(2, "0") + "-" +
            String(now.getDate()).padStart(2, "0");

        if (value > today) {
            dobError.textContent = "Date of birth cannot be in the future.";
            return false;
        }

        dobError.textContent = "";
        return true;
    }

    dobInput.addEventListener("focusout", validateDOB);
    dobInput.addEventListener("change", validateDOB);

    
    const fieldsAfterDOB = document.querySelectorAll(
        'input[name="StudentGender"], #StudentPhone, #StudentAddress, #StudentPhoto, #StudentCountry, #StudentDepartment, #StudentPassword, #StudentConfirmPassword'
    );

    fieldsAfterDOB.forEach(function (field) {
        field.addEventListener("focus", function () {
            validateDOB();
        });
    });


    // Gender 
    const genderInputs = document.querySelectorAll('input[name="StudentGender"]');
    const genderError = document.getElementById("genderError");

    function validateGender() {
        const selected = document.querySelector('input[name="StudentGender"]:checked');

        if (!selected) {
            genderError.textContent = "Select a gender.";
            return false;
        }

        genderError.textContent = "";
        return true;
    }

    genderInputs.forEach(function (radio) {
        radio.addEventListener("blur", function () {
            setTimeout(function () {
                const stillInGroup = Array.from(genderInputs).includes(document.activeElement);
                if (!stillInGroup) validateGender();
            }, 0);
        });

        radio.addEventListener("change", validateGender);
    });


    //  Phone 
    const phoneInput = document.getElementById("StudentPhone");
    const phoneError = document.getElementById("phoneError");

    function validatePhone() {
        const value = phoneInput.value.trim();

        if (value === "") {
            phoneError.textContent = "Phone number is required.";
            return false;
        }
        if (!/^\d+$/.test(value)) {
            phoneError.textContent = "Only digits allowed.";
            return false;
        }
        if (value.length !== 11) {
            phoneError.textContent = "Phone number must be exactly 11 digits.";
            return false;
        }

        phoneError.textContent = "";
        return true;
    }

    phoneInput.addEventListener("blur", validatePhone);
    phoneInput.addEventListener("input", function () {
        if (phoneInput.value !== "") validatePhone();
    });


    // Address 
    const addressInput = document.getElementById("StudentAddress");
    const addressError = document.getElementById("addressError");

    function validateAddress() {
        const value = addressInput.value.trim();

        if (value === "") {
            addressError.textContent = "Address is required.";
            return false;
        }

        addressError.textContent = "";
        return true;
    }

    addressInput.addEventListener("blur", validateAddress);
    addressInput.addEventListener("input", function () {
        if (addressInput.value !== "") validateAddress();
    });

    
    document.querySelectorAll(
        '#StudentPhoto, #StudentCountry, #StudentDepartment, #StudentPassword, #StudentConfirmPassword'
    ).forEach(function (field) {
        field.addEventListener("focus", validateAddress);
    });


    //  Country 
    const countryInput = document.getElementById("StudentCountry");
    const countryError = document.getElementById("countryError");

    function validateCountry() {
        if (countryInput.value === "") {
            countryError.textContent = "Select a country.";
            return false;
        }

        countryError.textContent = "";
        return true;
    }

    countryInput.addEventListener("focusout", validateCountry);
    countryInput.addEventListener("change", validateCountry);


    //  Photo (optional) 
    const photoInput = document.getElementById("StudentPhoto");
    const photoError = document.getElementById("photoError");

    function validatePhoto() {
        if (photoInput.files.length === 0) {
            photoError.textContent = "";
            return true;
        }

        const file = photoInput.files[0];

        if (file.size > 2 * 1024 * 1024) {
            photoError.textContent = "Maximum size is 2 MB.";
            return false;
        }
        if (file.type !== "image/jpeg" && file.type !== "image/png") {
            photoError.textContent = "Only JPG or PNG allowed.";
            return false;
        }

        photoError.textContent = "";
        return true;
    }

    photoInput.addEventListener("change", validatePhoto);


    //  Department 
    const departmentInput = document.getElementById("StudentDepartment");
    const departmentError = document.getElementById("departmentError");

    function validateDepartment() {
        if (departmentInput.value === "") {
            departmentError.textContent = "Select a department.";
            return false;
        }

        departmentError.textContent = "";
        return true;
    }

    departmentInput.addEventListener("focusout", validateDepartment);
    departmentInput.addEventListener("change", validateDepartment);

   
    document.querySelectorAll('#StudentPassword, #StudentConfirmPassword')
        .forEach(function (field) {
            field.addEventListener("focus", validateDepartment);
        });

 
// Password 
const passwordInput = document.getElementById("StudentPassword");
const passwordError = document.getElementById("passwordError");

function validatePassword() {
    const value = passwordInput.value;

    if (value === "") {
        passwordError.textContent = "Password is required.";
        return false;
    }

    if (value.length < 8) {
        passwordError.textContent = "Password must be at least 8 characters.";
        return false;
    }

    if (!/[A-Z]/.test(value)) {
        passwordError.textContent = "Password must contain an uppercase letter.";
        return false;
    }

    if (!/[a-z]/.test(value)) {
        passwordError.textContent = "Password must contain a lowercase letter.";
        return false;
    }

    if (!/[0-9]/.test(value)) {
        passwordError.textContent = "Password must contain a digit.";
        return false;
    }

    if (!/[^A-Za-z0-9]/.test(value)) {
        passwordError.textContent = "Password must contain a special character.";
        return false;
    }

    passwordError.textContent = "";
    return true;
}

// Real-time validation
passwordInput.addEventListener("input", validatePassword);
passwordInput.addEventListener("blur", validatePassword);
   
    //  Confirm Password 
const confirmInput = document.getElementById("StudentConfirmPassword");
const confirmError = document.getElementById("confirmPasswordError");

function validateConfirmPassword() {
    const value = confirmInput.value;

    if (value === "") {
        confirmError.textContent = "Please confirm your password.";
        return false;
    }

    if (value !== passwordInput.value) {
        confirmError.textContent = "Passwords do not match.";
        return false;
    }

    confirmError.textContent = "";
    return true;
}

// Real-time validation
confirmInput.addEventListener("input", validateConfirmPassword);


passwordInput.addEventListener("input", function () {
    if (confirmInput.value !== "") {
        validateConfirmPassword();
    }
});

    
    confirmInput.addEventListener("focus", validatePassword);


    //  Form Submit 
    const form = nameInput.closest("form");

    const validators = [
        validateName,
        validateID,
        validateEmail,
        validateDOB,
        validateGender,
        validatePhone,
        validateAddress,
        validateCountry,
        validatePhoto,
        validateDepartment,
        validatePassword,
        validateConfirmPassword
    ];

    form.addEventListener("submit", function (e) {
        let allValid = true;

        
        validators.forEach(function (validate) {
            if (!validate()) allValid = false;
        });


        if (!allValid) {
            e.preventDefault();
        }
    });
        
        //  Live count: Student ID / Email 
    function requestJSON(url, onSuccess, onError) {
        let xhr = new XMLHttpRequest();
        xhr.open("GET", url, true);
        xhr.onload = function () {
            if (xhr.status !== 200) { onError(); return; }
            let data;
            try { data = JSON.parse(xhr.responseText); }
            catch (error) { onError(); return; }
            onSuccess(data);
        };
        xhr.onerror = onError;
        xhr.send();
    }

    function liveCount(input, messageBox, field) {
        let timer;
        let requestNumber = 0;

        input.addEventListener("input", function () {
            let value = input.value.trim();
            let current = ++requestNumber;
            clearTimeout(timer);
            messageBox.textContent = "";
            
            if (value === "") return;

            timer = setTimeout(function () {
                requestJSON(
                    "../Controller/check_id.php?field=" + field +
                    "&value=" + encodeURIComponent(value),
                    function (data) {
                        if (current !== requestNumber) return;
                       if (data.count > 0) {
                      messageBox.textContent = "Not available. Already registered.";
                      } else {
                       messageBox.textContent = "Available.";
                       }
                    },
                    function () {
                        if (current === requestNumber) messageBox.textContent = " Could not check.";
                    }
                );
            }, 250);
        });
    }
        
    
    liveCount(idInput, document.getElementById("idCount"), "id");
    liveCount(emailInput, document.getElementById("emailCount"), "email");

    
});
