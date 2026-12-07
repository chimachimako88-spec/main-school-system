document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");

    const firstName = document.getElementById("first_name");
    const lastName = document.getElementById("last_name");
    const staffNo = document.getElementById("staff_no");
    const phone = document.getElementById("phone");
    const email = document.getElementById("email");
    const qualification = document.getElementById("qualification");
    const dateOfBirth = document.getElementById("date_of_birth");
    const image = document.getElementById("image");
    const address = document.getElementById("address");
    const passwordToggleChange = document.getElementById("passwordToggle");
    const passwordToggleShow = document.getElementById("passwordToggles");

    const password = document.getElementById("password");
    const passwordRetype =
        document.getElementById("password_retype");

    const specialization =
        document.getElementById("specialization");

    const backButton =
        document.querySelector(".top a");


    // ==========================================
    // BACK BUTTON
    // ==========================================

    if (backButton) {

        backButton.addEventListener("click", function (e) {

            e.preventDefault();

            window.history.back();

        });

    }


    // ==========================================
    // FORMAT NAMES
    // ==========================================

    function capitalizeName(input) {

        input.value = input.value
            .toLowerCase()
            .replace(/\b\w/g, function (letter) {
                return letter.toUpperCase();
            });

    }


    firstName.addEventListener("blur", function () {

        capitalizeName(firstName);

    });


    lastName.addEventListener("blur", function () {

        capitalizeName(lastName);

    });


    // ==========================================
    // STAFF NUMBER
    // ==========================================

    staffNo.addEventListener("input", function () {

        staffNo.value = staffNo.value
            .toUpperCase()
            .replace(/\s/g, "");

    });


    // ==========================================
    // PHONE
    // ==========================================

    phone.addEventListener("input", function () {

        phone.value =
            phone.value.replace(/\D/g, "");

    });


    // ==========================================
    // PASSWORD SHOW / HIDE
    // ==========================================
      passwordToggleChange.addEventListener("click", ()=>{
        if(password.type === "password"){
            password.type = "text";
            passwordToggleChange.textContent = "Hide";
        }
        else{
            password.type = "password";
            passwordToggleChange.textContent = "Show";
        }
      })

      
      passwordToggleShow.addEventListener("click", ()=>{
        if( passwordRetype.type === "password"){
            passwordRetype.type = "text";
            passwordToggleShow.textContent = "Hide";
        }
        else{
            passwordRetype.type = "password";
            passwordToggleShow.textContent = "Show";
        }
      })



    // ==========================================
    // PASSWORD MATCH
    // ==========================================

    if (password && passwordRetype) {

        passwordRetype.addEventListener(
            "input",
            function () {

                if (
                    passwordRetype.value !== "" &&
                    password.value !== passwordRetype.value
                ) {

                    passwordRetype.style.borderColor =
                        "red";

                } else {

                    passwordRetype.style.borderColor =
                        "";

                }

            }
        );

    }


    // ==========================================
    // IMAGE VALIDATION
    // ==========================================

    image.addEventListener("change", function () {

        const file = image.files[0];

        if (!file) {
            return;
        }


        const allowedTypes = [
            "image/jpeg",
            "image/jpg",
            "image/png",
            "image/webp"
        ];


        if (!allowedTypes.includes(file.type)) {

            alert(
                "Please select a JPG, JPEG, PNG or WEBP image."
            );

            image.value = "";

            return;

        }


        // Maximum 2MB
        const maxSize =
            2 * 1024 * 1024;


        if (file.size > maxSize) {

            alert(
                "Image size must not exceed 2MB."
            );

            image.value = "";

            return;

        }

    });


    // ==========================================
    // FORM SUBMISSION
    // ==========================================

    form.addEventListener("submit", function (e) {

        e.preventDefault();


        const first =
            firstName.value.trim();

        const last =
            lastName.value.trim();

        const staff =
            staffNo.value.trim();

        const phoneNumber =
            phone.value.trim();

        const emailAddress =
            email.value.trim();

        const selectedQualification =
            qualification.value;

        const dob =
            dateOfBirth.value;

        const accountAddress =
            address.value.trim();

        const selectedSpecialization =
            specialization.value.trim();

        const newPassword =
            password.value;

        const retypePassword =
            passwordRetype.value;


        // ======================================
        // REQUIRED FIELDS
        // ======================================

        if (first === "") {

            alert("Please enter the first name.");

            firstName.focus();

            return;

        }


        if (last === "") {

            alert("Please enter the last name.");

            lastName.focus();

            return;

        }


        if (staff === "") {

            alert("Please enter the staff number.");

            staffNo.focus();

            return;

        }


        if (phoneNumber === "") {

            alert("Please enter the phone number.");

            phone.focus();

            return;

        }


        if (emailAddress === "") {

            alert("Please enter the email address.");

            email.focus();

            return;

        }


        if (selectedQualification === "") {

            alert("Please select a qualification.");

            qualification.focus();

            return;

        }


        if (dob === "") {

            alert("Please select the date of birth.");

            dateOfBirth.focus();

            return;

        }


        if (accountAddress === "") {

            alert("Please enter the address.");

            address.focus();

            return;

        }


        if (selectedSpecialization === "") {

            alert("Please enter the specialization.");

            specialization.focus();

            return;

        }


        // ======================================
        // NAME VALIDATION
        // ======================================

        const namePattern =
            /^[A-Za-zÀ-ÿ\s'-]+$/;


        if (!namePattern.test(first)) {

            alert(
                "First name can only contain letters."
            );

            firstName.focus();

            return;

        }


        if (!namePattern.test(last)) {

            alert(
                "Last name can only contain letters."
            );

            lastName.focus();

            return;

        }


        // ======================================
        // STAFF NUMBER
        // ======================================

        const staffPattern =
            /^STAFF-[A-Z0-9-]+$/;


        if (!staffPattern.test(staff)) {

            alert(
                "Staff number should look like STAFF-A001."
            );

            staffNo.focus();

            return;

        }


        // ======================================
        // PHONE
        // ======================================

        if (
            phoneNumber.length < 8 ||
            phoneNumber.length > 15
        ) {

            alert(
                "Please enter a valid phone number."
            );

            phone.focus();

            return;

        }


        // ======================================
        // EMAIL
        // ======================================

        const emailPattern =
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/;


        if (!emailPattern.test(emailAddress)) {

            alert(
                "Please enter a valid email address."
            );

            email.focus();

            return;

        }


        // ======================================
        // DATE OF BIRTH
        // ======================================

        const birthDate =
            new Date(dob);

        const today =
            new Date();


        if (birthDate >= today) {

            alert(
                "Date of birth cannot be today or a future date."
            );

            dateOfBirth.focus();

            return;

        }


        // ======================================
        // PASSWORD
        // ======================================

        /*
         * Password is optional during editing.
         *
         * If both fields are empty:
         *     keep the existing password.
         *
         * If one is filled:
         *     require both.
         */

        if (
            newPassword !== "" ||
            retypePassword !== ""
        ) {

            if (newPassword.length < 8) {

                alert(
                    "New password must contain at least 8 characters."
                );

                password.focus();

                return;

            }


            if (
                newPassword !==
                retypePassword
            ) {

                alert(
                    "New passwords do not match."
                );

                passwordRetype.focus();

                return;

            }

        }


        // ======================================
        // CONFIRM UPDATE
        // ======================================

        let message =
            "Save changes to this accountant?\n\n" +

            "Name: " +
            first +
            " " +
            last +
            "\n" +

            "Staff No: " +
            staff +
            "\n" +

            "Email: " +
            emailAddress;


        if (newPassword !== "") {

            message +=
                "\n\nPassword will also be changed.";

        }


        const confirmed =
            confirm(message);


        if (!confirmed) {

            return;

        }


        // ======================================
        // SUBMIT FORM
        // ======================================

        form.submit();

    });

});