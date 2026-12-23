document.getElementById("seatno").addEventListener("change",changetotal);
document.getElementById("adminbutton").addEventListener("click", displaylogin);
document.getElementById("loginexit").addEventListener("click",closelogin);
document.getElementById("clear").addEventListener("click",resettotal);
function changetotal(){
    let seats = document.getElementById("seatno").value;
    let total = seats * 500;

    document.getElementById("total").innerHTML = "Total: " + total + " TK";
}

function validateForm(){
    let name = document.getElementById("name").value;
    let id = document.getElementById("id").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let seatno = document.getElementById("seatno").value;
    let idcard = document.getElementById("idcard").value;
    let message = document.getElementById("error");
    let emailmod = /@(gmail|yahoo)\.com$/;
    let idmod = /^\d{2}-\d{5}-\d$/;
    if(name === "" || id === "" || email === "" || password === "" || seatno === "" || idcard === ""){
        message.innerHTML = "Please fill up all fields";
        return false;
    }
    if(!emailmod.test(email)){
        message.innerHTML = "Please input a valid email";
        return false;
    }
    if(!idmod.test(id)){
        message.innerHTML = "Please input valid student ID";
        return false;
    }
    if(password.length < 6){
        message.innerHTML = "Password must be at least 6 characters";
        return false;
    }
}

function displaylogin(){
    document.getElementById("overlay").style.display = "block";
}

function closelogin(){
    document.getElementById("overlay").style.display = "none";
}

function resettotal(){
    document.getElementById("total").innerHTML = "Total: 0 TK";
}

// Check the student ID with AJAX when the user leaves the textbox
// AJAX checking
let idInput = document.getElementById("id");
let idMessage = document.getElementById("idMessage");
let requestNumber = 0;

idInput.addEventListener("input", function () {
    requestNumber++;
    idMessage.textContent = "";
});

idInput.addEventListener("blur", function () {
    let value = idInput.value.trim();
    let current = ++requestNumber;
    if (!/^\d{2}-\d{5}-\d$/.test(value)) return;
    requestJSON("../Controller/check_id.php?value=" + encodeURIComponent(value), function (data) {
        if (current !== requestNumber) return;
        if (data.exists) {
            idMessage.className = "error";
            idMessage.textContent = "This student ID is already registered.";
        } else {
            idMessage.className = "available";
            idMessage.textContent = "Student ID is available.";
        }
    }, function () {
        if (current === requestNumber) {
            idMessage.className = "error";
            idMessage.textContent = "Could not check.";
        }
    });
});
