const overlay = document.getElementById("overlay");
const openPopup = document.getElementById("openPopup");
const closePopup = document.getElementById("closePopup");
const loginForm = document.getElementById("loginForm");
const registerForm = document.getElementById("registerForm");
const showRegister = document.getElementById("showRegister")
const showLogin = document.getElementById("showLogin");
if (openPopup) {
    openPopup.onclick = () => {
        overlay.style.display = "flex";
    };
}
if (closePopup) {
    closePopup.onclick = () => {
        overlay.style.display = "none";
    };
}
if (showRegister) {
    showRegister.onclick = function (e) {
        e.preventDefault();
        loginForm.style.display = "none";
        registerForm.style.display = "block";
    };
}
if (showLogin) {
    showLogin.onclick = function (e) {
        e.preventDefault();
        registerForm.style.display = "none";
        loginForm.style.display = "block";
    };
}



// ==============================
// Register
// ==============================

const registerBtn = document.getElementById("registerBtn");
if (registerBtn) {
    registerBtn.addEventListener("click", function () {
        const name = document.getElementById("registerName").value.trim();
        const email = document.getElementById("registerEmail").value.trim();
        const password = document.getElementById("registerPassword").value.trim();
        const confirmPassword = document.getElementById("confirmPassword").value.trim();
        if (name === "" || email === "" || password === "" || confirmPassword === "") {
            alert("Please fill all fields.");
            return;
        }
        if (password !== confirmPassword) {
            alert("Passwords do not match.");
            return;
        }
        const xhr = new XMLHttpRequest();
        xhr.open(
            "POST",
            "auth/register_oop.php",
            true
        );
        xhr.setRequestHeader(
            "Content-Type",
            "application/x-www-form-urlencoded"
        );
        xhr.onload = function () {
            const response = JSON.parse(this.responseText);
            if (response.status === "success") {
                alert(response.message);
                document.getElementById("registerName").value = "";
                document.getElementById("registerEmail").value = "";
                document.getElementById("registerPassword").value = "";
                document.getElementById("confirmPassword").value = "";
                document.getElementById("registerForm").style.display = "none";
                document.getElementById("loginForm").style.display = "block";
            } else {
                alert(response.message);
            }
        };
        xhr.send(
            "name=" + encodeURIComponent(name) +
            "&email=" + encodeURIComponent(email) +
            "&password=" + encodeURIComponent(password)
        );
    });
}


// ==============================
// Login
// ==============================

const loginBtn = document.getElementById("loginBtn");
if (loginBtn) {
    loginBtn.addEventListener("click", function () {
        const email = document
            .getElementById("loginEmail")
            .value
            .trim();
        const password = document
            .getElementById("loginPassword")
            .value
            .trim();
        if (email === "" || password === "") {
            alert("Please fill all fields.");
            return;
        }
        const xhr = new XMLHttpRequest();
        xhr.open(
            "POST",
            "auth/login_oop.php",
            true
        );
        xhr.setRequestHeader(
            "Content-Type",
            "application/x-www-form-urlencoded"
        );
        xhr.onload = function () {
            const response = JSON.parse(this.responseText);
            if (response.status === "success") {
                alert(response.message);
                document.getElementById("loginEmail").value = "";
                document.getElementById("loginPassword").value = "";
                document.getElementById("overlay").style.display = "none";
                location.reload();
            } else {
                alert(response.message);
            }
        };
        xhr.send(
            "email=" + encodeURIComponent(email) +
            "&password=" + encodeURIComponent(password)
        );
    });
}


// ==============================
// Logout
// ==============================

// don't need use this for logout because logout have personal file for session distroy.

const logoutBtn = document.getElementById("logoutBtn");
if (logoutBtn) {
    logoutBtn.addEventListener("click", function () {
        if (!confirm("Are you sure you want to logout?")) {
            return;
        }
        const xhr = new XMLHttpRequest();
        xhr.open(
            "POST",
            "auth/logout_oop.php",
            true
        );
        xhr.onload = function () {
            const response = JSON.parse(this.responseText);
            if (response.status === "success") {
                location.reload();
            } else {
                alert(response.message);
            }
        };
        xhr.send();
    });
}