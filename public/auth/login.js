    // variable declaration

    const form =document.getElementById("form") 
    const logbtn =document.getElementById("submit") 
    const identifierInput = document.getElementById("identifier");
    const loginspan = document.getElementById("login");
    const passwordnput = document.getElementById("password");
    const identifierError = document.getElementById("identifierError");
    const passError = document.getElementById("passwordError");
    const passwordToggle = document.getElementById("passwordToggle");
    const formError = document.getElementById("formError");
    let submitting = false;



    

    // show and hide password
   passwordToggle.addEventListener("click", ()=>{
    if(passwordnput.type === "password"){
        passwordnput.type = "text";
        passwordToggle.innerHTML = `
        <i class="far fa-eye-slash"></i>
        `
         passwordToggle.setAttribute(
            "aria-label",
            "Hide password"
        );
    }
    else{
        
        passwordnput.type = "password";

        passwordToggle.innerHTML =
            '<i class="fa-regular fa-eye"></i>';

        passwordToggle.setAttribute(
            "aria-label",
            "Show password"
        );
    }
   })

    // clear error when typing

    identifierInput.addEventListener("input", ()=>{
        identifierError.textContent = "";
        clearFieldError(identifierInput);
    })
    passwordnput.addEventListener("input", ()=>{
        passError.textContent = "";
        clearFieldError(passwordnput);
    })



    // login form

    form.addEventListener("submit", (e)=>{
        if (submitting) {
            e.preventDefault();
            return;
        }

        let valid = true;

        identifierError.textContent = "";
        passError.textContent = "";
        formError.textContent = "";

        if(identifierInput.value.trim() === ""){
            identifierError.textContent = "Enter your email address or student number";
            showFieldError(identifierInput);
            valid = false;
        }


        // password validation

        if(passwordnput.value.trim() ===""){
            passError.textContent = "password field cannot be empty";
            showFieldError(passwordnput);
            valid = false;
        }
        else if(passwordnput.value.trim().length < 8 ){
            passError.textContent = "password must be 8digits or above";
            showFieldError(passwordnput);
            valid = false;
        }

        if(!valid){
            e.preventDefault();
            return;
        }

        // loading state

        submitting = true;
        logbtn.disabled = true;
        logbtn.setAttribute("aria-disabled", "true");
        loginspan.innerHTML = `
            Logging <i id="icon" class="fa-solid fa-spinner" aria-hidden="true"></i>
        `;
    });


function showFieldError(input) {
    input.classList.remove("shake");
    input.classList.add("is-invalid");
    void input.offsetWidth;
    input.classList.add("shake");
}

function clearFieldError(input) {
    input.classList.remove("is-invalid", "shake");
}