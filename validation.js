
document.addEventListener("DOMContentLoaded", function () {
   
    const registerForm = document.getElementById("registerForm");
    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            let isValid = true;

            const username = document.getElementById("username").value.trim();
            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value;
            const role = document.getElementById("role_id").value;
            const regCode = document.getElementById("reg_code").value.trim();

           
            document.querySelectorAll(".error-text").forEach(el => el.textContent = "");

           
            if (username.length < 3) {
                document.getElementById("usernameError").textContent = "Username must be at least 3 characters.";
                isValid = false;
            }

           
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                document.getElementById("emailError").textContent = "Please enter a valid email address.";
                isValid = false;
            }

           
            if (password.length < 6) {
                document.getElementById("passwordError").textContent = "Password must be at least 6 characters.";
                isValid = false;
            }

           
            if (role !== "1" && role !== "2") {
                document.getElementById("roleError").textContent = "Please select a valid role.";
                isValid = false;
            }

            
            if (regCode === "") {
                document.getElementById("codeError").textContent = "Library registration code is required.";
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

   
    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            let isValid = true;

            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value;

            document.querySelectorAll(".error-text").forEach(el => el.textContent = "");

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                document.getElementById("emailError").textContent = "Please enter a valid email address.";
                isValid = false;
            }

            if (password === "") {
                document.getElementById("passwordError").textContent = "Password cannot be empty.";
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    }
});