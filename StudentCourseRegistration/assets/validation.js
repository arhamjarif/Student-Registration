function validateForm() {

    let errors = [];

    let name = document.getElementById("StudentName").value.trim();

    let studentID = document.getElementById("StudentID").value.trim();

    let username = document.getElementById("StudentUsername").value.trim();

    let email = document.getElementById("StudentEmail").value.trim();

    let password = document.getElementById("StudentPassword").value;

    let department = document.getElementById("StudentDepartment").value;


    let namePattern = /^[\p{L} '-]+$/u;

    if (name === "" || name.length > 100 || !namePattern.test(name)) {

        errors.push("Please enter a valid name.");

    }

    let idPattern = /^[A-Za-z0-9-]{1,50}$/;

    if (!idPattern.test(studentID)) {

        errors.push("Please enter a valid Student ID.");

    }

    let usernamePattern = /^[A-Za-z0-9_]{3,50}$/;

    if (!usernamePattern.test(username)) {

        errors.push("Username must contain 3-50 letters, numbers or underscores.");

    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email) || email.length > 254) {

        errors.push("Please enter a valid email address.");

    }

    if (password.length < 8 || password.length > 72) {

        errors.push("Password must be 8-72 characters.");

    }

    if (department === "") {

        errors.push("Please select your department.");

    }

    let errorBox = document.getElementById("jsErrors");

    errorBox.textContent = "";

    if (errors.length > 0) {

        errorBox.textContent = errors.join(" ");

        return false;

    }


    return true;

}

function requestJSON(url, successCallback, errorCallback) {

    fetch(url)

        .then(function(response) {

            if (!response.ok) {

                throw new Error("Request failed");

            }

            return response.json();

        })

        .then(function(data) {

            successCallback(data);

        })

        .catch(function(error) {

            if (errorCallback) {

                errorCallback(error);

            }

        });

}

function checkAvailability(inputID, messageID, fieldName) {

    let input = document.getElementById(inputID);

    let message = document.getElementById(messageID);

    if (!input || !message) {

        return;

    }

    let timer;

    let requestNumber = 0;

    input.addEventListener("input", function() {

        let value = input.value.trim();

        let current = ++requestNumber;

        clearTimeout(timer);

        message.textContent = "";


        if (value === "") {

            return;

        }


        timer = setTimeout(function() {

            let url = "../Controller/check_id.php?field="

                + encodeURIComponent(fieldName)

                + "&value="

                + encodeURIComponent(value);


            requestJSON(

                url,

                function(data) {

                    if (current !== requestNumber) {

                        return;

                    }

                    if (data.exists) {

                        message.textContent = "Already exists.";

                    } else {

                        message.textContent = "Available.";

                    }

                },

                function() {

                    if (current === requestNumber) {

                        message.textContent = "Could not check.";

                    }

                }

            );

        }, 300);

    });

}
checkAvailability(
    "StudentID",
    "idMessage",
    "id"
);

checkAvailability(
    "StudentUsername",
    "usernameMessage",
    "username"
);
