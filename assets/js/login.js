
// show the popup

const openBtn = document.getElementById("openPopup");
const overlay = document.getElementById("overlay");
const closeBtn = document.getElementById("closePopup");

if (openBtn && overlay && closeBtn) {

    openBtn.onclick = () => {
        overlay.style.display = "flex";
    };

    closeBtn.onclick = () => {
        overlay.style.display = "none";
    };

    window.onclick = (e) => {
        if (e.target === overlay) {
            overlay.style.display = "none";
        }
    };

}


// Switch to Register
document.getElementById("showRegister").onclick = () => {

    document.getElementById("loginForm").style.display = "none";

    document.getElementById("registerForm").style.display = "block";

};

// Switch to Login
document.getElementById("showLogin").onclick = () => {

    document.getElementById("registerForm").style.display = "none";

    document.getElementById("loginForm").style.display = "block";

};


// Register User

document.getElementById("registerBtn").addEventListener("click", function () {

    const name = document.getElementById("registerName").value.trim();
    const email = document.getElementById("registerEmail").value.trim();
    const password = document.getElementById("registerPassword").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    // Validation

    if (name === "" || email === "" || password === "" || confirmPassword === "") {

        alert("Please fill all fields.");

        return;
    }

    if (password !== confirmPassword) {

        alert("Passwords do not match.");

        return;
    }

    // XMLHttpRequest is js object that send the request to the server(PHP)

    const xhr = new XMLHttpRequest();

    xhr.open("POST", "ajax/register.php", true);

    xhr.setRequestHeader(
        "Content-type",
        "application/x-www-form-urlencoded"
    );

    xhr.onload = function () {

        const response = JSON.parse(this.responseText);

        if (response.status === "success") {

            alert(response.message);

            // Clear Form

            document.getElementById("registerName").value = "";
            document.getElementById("registerEmail").value = "";
            document.getElementById("registerPassword").value = "";
            document.getElementById("confirmPassword").value = "";

            // Switch to Login

            document.getElementById("registerForm").style.display = "none";
            document.getElementById("loginForm").style.display = "block";

        }

        else if (response.status === "exists") {

            alert(response.message);

        }

        else {

            alert(response.message);

        }

    };

    xhr.send(

        "name=" + encodeURIComponent(name) +

        "&email=" + encodeURIComponent(email) +

        "&password=" + encodeURIComponent(password)

    );

});



document.getElementById("loginBtn").addEventListener("click", function () {

    let email = document.getElementById("loginEmail").value.trim();

    let password = document.getElementById("loginPassword").value.trim();

    if (email == "" || password == "") {
        alert("Please fill all fields.");
        return;
    }

    let xhr = new XMLHttpRequest();

    xhr.open("POST", "ajax/login.php", true);

    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {

        let response = JSON.parse(this.responseText);

        if (response.status == "success") {

            alert("Login Successful");

            window.location = "index.php";

        }

        else if (response.status == "wrong_password") {

            alert("Wrong Password");

        }

        else {

            alert("Email not found");

        }

    }

    xhr.send(

        "email=" + encodeURIComponent(email) +
        "&password=" + encodeURIComponent(password)

    );

});







