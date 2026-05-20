document.addEventListener("DOMContentLoaded", function () {
    const loginForm    = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");

    // Clear individual field error when user starts retyping
    const inputs = document.querySelectorAll(".input-field");
    inputs.forEach(input => {
        input.addEventListener("input", function () {
            const errorEl = this.nextElementSibling;
            if (errorEl && errorEl.classList.contains("error-msg")) {
                errorEl.textContent = "";
            }
        });
    });

    // --- LOGIN FORM VALIDATION ---
    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            let isValid = true;
            const username = document.getElementById("username");
            const password = document.getElementById("password");

            if (username.value.trim() === "") {
                document.getElementById("usernameError").textContent = "Username is required.";
                isValid = false;
            }
            if (password.value.trim() === "") {
                document.getElementById("passwordError").textContent = "Password is required.";
                isValid = false;
            }

            if (!isValid) e.preventDefault();
        });
    }

    // --- REGISTRATION FORM VALIDATION ---
    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            let isValid = true;
            const fullname        = document.getElementById("fullname");
            const username        = document.getElementById("username");
            const password        = document.getElementById("password");
            const confirmPassword = document.getElementById("confirm_password");

            if (fullname.value.trim() === "") {
                document.getElementById("fullnameError").textContent = "Full name is required.";
                isValid = false;
            }
            if (username.value.trim().length < 4) {
                document.getElementById("usernameError").textContent = "Username must be at least 4 characters.";
                isValid = false;
            }
            // BUG FIX: was `password.value.value` (double .value) — corrected to `password.value`
            if (password.value === "" || password.value.length < 6) {
                document.getElementById("passwordError").textContent = "Password must be at least 6 characters.";
                isValid = false;
            }
            if (password.value !== confirmPassword.value) {
                document.getElementById("confirmPasswordError").textContent = "Passwords do not match.";
                isValid = false;
            }

            if (!isValid) e.preventDefault();
        });
    }
});
