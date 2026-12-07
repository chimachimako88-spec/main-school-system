// variable declaration
const form = document.getElementById("form");
const resetbtn = document.getElementById("resetbtn");
const emailInput = document.getElementById("email");
const loginspan = document.getElementById("login");
const passwordInput = document.getElementById("password");
const newPassword = document.getElementById("new-password");
const submitbtn = document.getElementById("submit");
const newpassError = document.getElementById("newPasswordError");
const passError = document.getElementById("passwordError");
const passwordToggle = document.getElementById("passwordToggle");
const passwordToggleFirst = document.getElementById("passwordToggleFirst");
const formError = document.getElementById("formError");

// show/hide password (confirm field)
passwordToggle.addEventListener("click", () => {
    const show = passwordInput.type === "password";
    passwordInput.type = show ? "text" : "password";
    passwordToggle.innerHTML = show
        ? `<i class="far fa-eye-slash"></i>`
        : `<i class="fa-regular fa-eye"></i>`;
    passwordToggle.setAttribute("aria-label", show ? "Hide password" : "Show password");
});

// show/hide password (new password field)
passwordToggleFirst.addEventListener("click", () => {
    const show = newPassword.type === "password";
    newPassword.type = show ? "text" : "password";
    passwordToggleFirst.innerHTML = show
        ? `<i class="far fa-eye-slash"></i>`
        : `<i class="fa-regular fa-eye"></i>`;
    passwordToggleFirst.setAttribute("aria-label", show ? "Hide password" : "Show password");
});

// clear errors while typing
newPassword.addEventListener("input", () => {
    newpassError.textContent = "";
    newPassword.classList.remove("bodd");
});
passwordInput.addEventListener("input", () => {
    passError.textContent = "";
    passwordInput.classList.remove("bodd");
});

// form submit
form.addEventListener("submit", (e) => {
    e.preventDefault();

    let valid = true;
    newpassError.textContent = "";
    passError.textContent = "";
    formError.textContent = "";

    // new password validation
    if (newPassword.value.trim() === "") {
        newpassError.textContent = "Password field cannot be empty";
        newPassword.classList.add("bodd");
        valid = false;
    } else if (newPassword.value.trim().length < 8) {
        newpassError.textContent = "Password must be 8 characters or above";
        newPassword.classList.add("bodd");
        valid = false;
    }

    // confirm password validation
    if (passwordInput.value !== newPassword.value) {
        passError.textContent = "Confirm password must match new password";
        passwordInput.classList.add("bodd");
        valid = false;
    }

    if (!valid) return;

    // loading state
    resetbtn.disabled = true;
    loginspan.innerHTML = `<span>Processing password <i id="icon" class="fa-solid fa-spinner"></i></span>`;

    setTimeout(() => {
        loginspan.innerHTML = `<span>Saving Password <i id="icon" class="fa-solid fa-spinner"></i></span>`;
        // presumably followed by your actual API call / redirect,
        // then re-enable: resetbtn.disabled = false;
    }, 2000);
});