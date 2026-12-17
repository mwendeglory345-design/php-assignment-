
function validateForm() {

    let name = document.getElementById("fullname").value;
    let phone = document.getElementById("phone").value;
    let email = document.getElementById("email").value;

    if (name == "" || phone == "" || email == "") {
        alert("Please fill in all fields!");
    }

    else if (!email.includes("@") || !email.includes(".")) {
        alert("Please enter a valid email!");
    }

    else {
        alert("Registration successful!");
    }

}
