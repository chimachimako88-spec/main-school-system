document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");

    const nameInput = document.getElementById("name");
    const startInput = document.getElementById("start");
    const endInput = document.getElementById("end");
    const statusInput = document.getElementById("search-select");

    // ==============================
    // BACK BUTTON
    // ==============================

    const backButton = document.querySelector(".top a");

    if (backButton) {
        backButton.addEventListener("click", function (e) {
            e.preventDefault();

            window.history.back();
        });
    }


    // ==============================
    // AUTO GENERATE ACADEMIC YEAR
    // ==============================

    function generateAcademicYear() {

        if (!startInput || !endInput || !nameInput) {
            return;
        }

        if (startInput.value) {

            const startDate = new Date(startInput.value);

            if (!isNaN(startDate)) {

                const startYear = startDate.getFullYear();

                if (endInput.value) {

                    const endDate = new Date(endInput.value);

                    if (!isNaN(endDate)) {

                        const endYear = endDate.getFullYear();

                        nameInput.value =
                            `${startYear}/${endYear}`;
                    }
                }
            }
        }
    }


    // Generate year when dates change
    startInput.addEventListener("change", generateAcademicYear);
    endInput.addEventListener("change", generateAcademicYear);


    // ==============================
    // DATE VALIDATION
    // ==============================

    startInput.addEventListener("change", function () {

        if (!startInput.value) {
            return;
        }

        // End date must be after start date
        endInput.min = startInput.value;

        if (
            endInput.value &&
            endInput.value <= startInput.value
        ) {

            endInput.value = "";

            alert(
                "End date must be after the start date."
            );
        }

    });


    endInput.addEventListener("change", function () {

        if (
            startInput.value &&
            endInput.value &&
            endInput.value <= startInput.value
        ) {

            alert(
                "End date must be after the start date."
            );

            endInput.value = "";

            return;
        }

        generateAcademicYear();
    });


    // ==============================
    // FORM SUBMISSION
    // ==============================

    form.addEventListener("submit", function (e) {

        e.preventDefault();

        const name = nameInput.value.trim();
        const start = startInput.value;
        const end = endInput.value;
        const status = statusInput.value;


        // ------------------------------
        // NAME VALIDATION
        // ------------------------------

        if (name === "") {

            alert("Please enter an academic year.");

            nameInput.focus();

            return;
        }


        // ------------------------------
        // START DATE VALIDATION
        // ------------------------------

        if (start === "") {

            alert("Please select a start date.");

            startInput.focus();

            return;
        }


        // ------------------------------
        // END DATE VALIDATION
        // ------------------------------

        if (end === "") {

            alert("Please select an end date.");

            endInput.focus();

            return;
        }


        // ------------------------------
        // DATE COMPARISON
        // ------------------------------

        if (end <= start) {

            alert(
                "The end date must be after the start date."
            );

            endInput.focus();

            return;
        }


        // ------------------------------
        // STATUS VALIDATION
        // ------------------------------

        if (status === "") {

            alert("Please select a status.");

            statusInput.focus();

            return;
        }


        // ------------------------------
        // CONFIRMATION
        // ------------------------------

        const confirmed = confirm(
            `Create academic year ${name}?\n\n` +
            `Start: ${start}\n` +
            `End: ${end}\n` +
            `Status: ${status === "US" ? "Active" : "Inactive"}`
        );


        if (!confirmed) {
            return;
        }


        // ==============================
        // SEND FORM TO LARAVEL
        // ==============================

        form.submit();

    });

});