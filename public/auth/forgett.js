
// ==========================================
// FORGOT PASSWORD JAVASCRIPT
// ==========================================

const forgotForm = document.getElementById("forgetForm");

const forgotEmail = document.getElementById("forgetEmail");

const forgotEmailError =  document.getElementById("forgetEmailError");

const resetBtn =  document.getElementById("resetbtn");

const resetText =   document.getElementById("resetText");
let submitting = false;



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


    // Validate the email address or student number.

    if (forgotEmail.value.trim() === "") {

        forgotEmailError.textContent =
            "Please enter your email address or student number.";
            forgotEmail.classList.add("bodd");
            removemailError()

        return;

    }


    if (submitting) return;
    submitting = true;
    resetBtn.disabled = true;
    resetText.innerHTML = `
        Sending reset link <i id="icon" class="fa-solid fa-spinner" aria-hidden="true"></i>
    `;
    forgotForm.submit();

});


// ==========================================
function removemailError(){
    forgotEmail.addEventListener("input", ()=>{
        forgotEmail.classList.remove("bodd");
    })
}