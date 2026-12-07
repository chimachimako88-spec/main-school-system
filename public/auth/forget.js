
// ==========================================
// FORGOT PASSWORD JAVASCRIPT
// ==========================================

const forgotForm = document.getElementById("forgotForm");

const forgotEmail = document.getElementById("forgotEmail");

const forgotEmailError =
    document.getElementById("forgotEmailError");

const resetBtn =
    document.getElementById("resetBtn");

const resetText =
    document.getElementById("resetText");

const resetLoader =
    document.getElementById("resetLoader");


// ==========================================
// CLEAR ERROR
// ==========================================

forgotEmail.addEventListener("input", function () {

    forgotEmailError.textContent = "";

});


// ==========================================
// FORM SUBMISSION
// ==========================================

forgotForm.addEventListener("submit", function (event) {

    event.preventDefault();

    forgotEmailError.textContent = "";


    // VALIDATE EMAIL

    if (forgotEmail.value.trim() === "") {

        forgotEmailError.textContent =
            "Please enter your email address.";

        return;

    }


    if (!isValidEmail(forgotEmail.value.trim())) {

        forgotEmailError.textContent =
            "Please enter a valid email address.";

        return;

    }


    // LOADING

    resetBtn.disabled = true;

    resetText.style.display = "none";

    resetLoader.style.display = "inline-block";


    // DEMO REQUEST

    setTimeout(function () {

        resetBtn.disabled = false;

        resetText.style.display = "inline";

        resetLoader.style.display = "none";


        /*
            Replace this with your backend request.

            Example:

            fetch("/forgot-password", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    email: forgotEmail.value
                })
            });
        */


        alert(
            "If an account exists with this email, " +
            "a password reset link has been sent."
        );


    }, 1200);

});


// ==========================================
// EMAIL VALIDATION
// ==========================================

function isValidEmail(email) {

    const emailPattern =
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    return emailPattern.test(email);

}
