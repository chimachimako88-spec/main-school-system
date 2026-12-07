
// ==========================================
// LOGIN PAGE JAVASCRIPT
// ==========================================

const loginForm = document.getElementById("loginForm");

const email = document.getElementById("email");
const password = document.getElementById("password");

const emailError = document.getElementById("emailError");
const passwordError = document.getElementById("passwordError");

const passwordToggle = document.getElementById("passwordToggle");

const loginBtn = document.getElementById("loginBtn");
const loginText = document.getElementById("loginText");
const loginLoader = document.getElementById("loginLoader");


// ==========================================
// SHOW / HIDE PASSWORD
// ==========================================

passwordToggle.addEventListener("click", function () {

    if (password.type === "password") {

        password.type = "text";

        passwordToggle.innerHTML =
            '<i class="fa-regular fa-eye-slash"></i>';

        passwordToggle.setAttribute(
            "aria-label",
            "Hide password"
        );

    } else {

        password.type = "password";

        passwordToggle.innerHTML =
            '<i class="fa-regular fa-eye"></i>';

        passwordToggle.setAttribute(
            "aria-label",
            "Show password"
        );
    }

});


// ==========================================
// CLEAR ERROR WHEN TYPING
// ==========================================

email.addEventListener("input", function () {
    emailError.textContent = "";
});

password.addEventListener("input", function () {
    passwordError.textContent = "";
});


// ==========================================
// LOGIN FORM
// ==========================================

loginForm.addEventListener("submit", function (event) {

    event.preventDefault();

    let valid = true;

    emailError.textContent = "";
    passwordError.textContent = "";


    // EMAIL VALIDATION

    if (email.value.trim() === "") {

        emailError.textContent =
            "Please enter your email address.";

        valid = false;

    } else if (!isValidEmail(email.value.trim())) {

        emailError.textContent =
            "Please enter a valid email address.";

        valid = false;
    }


    // PASSWORD VALIDATION

    if (password.value.trim() === "") {

        passwordError.textContent =
            "Please enter your password.";

        valid = false;

    } else if (password.value.length < 6) {

        passwordError.textContent =
            "Password must contain at least 6 characters.";

        valid = false;
    }


    if (!valid) {
        return;
    }


    // LOADING STATE

    loginBtn.disabled = true;

    loginText.style.display = "none";

    loginLoader.style.display = "inline-block";


    // DEMO LOGIN REQUEST

    setTimeout(function () {

        loginBtn.disabled = false;

        loginText.style.display = "inline";

        loginLoader.style.display = "none";


        /*
            IMPORTANT:

            Replace this section with your backend
            authentication request.

            Example:

            fetch("/login", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    email: email.value,
                    password: password.value
                })
            });
        */

        alert("Login successful!");

    }, 1200);

});


// ==========================================
// EMAIL VALIDATION FUNCTION
// ==========================================

function isValidEmail(email) {

    const emailPattern =
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    return emailPattern.test(email);
}













