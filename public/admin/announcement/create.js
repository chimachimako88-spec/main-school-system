document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector(".card form");

    const titleInput = document.querySelector(
        'input[placeholder="Enter announcement title"]'
    );

    const audienceSelect = document.querySelectorAll(
        ".form-group select"
    )[0];

    const prioritySelect = document.querySelectorAll(
        ".form-group select"
    )[1];

    const publishDate = document.querySelectorAll(
        'input[type="date"]'
    )[0];

    const expiryDate = document.querySelectorAll(
        'input[type="date"]'
    )[1];

    const messageInput = document.querySelector(
        "textarea"
    );

    const channelCheckboxes = document.querySelectorAll(
        '.checkbox-group input[type="checkbox"]'
    );

    const cancelButton = document.querySelector(
        ".cancel"
    );

    const draftButton = document.querySelector(
        ".save-draft"
    );

    const publishButton = document.querySelector(
        ".publish"
    );


    // ==========================================
    // CANCEL / BACK
    // ==========================================

    if (cancelButton) {

        cancelButton.addEventListener("click", function (e) {

            e.preventDefault();

            const hasContent =
                titleInput.value.trim() !== "" ||
                messageInput.value.trim() !== "";

            if (hasContent) {

                const leavePage = confirm(
                    "You have entered announcement information. Are you sure you want to leave this page?"
                );

                if (!leavePage) {
                    return;
                }

            }

            window.history.back();

        });

    }


    // ==========================================
    // CHARACTER COUNTER
    // ==========================================

    const counter = document.createElement("span");

    counter.classList.add("character-counter");

    counter.textContent = "0 characters";

    messageInput.parentElement.appendChild(counter);


    messageInput.addEventListener("input", function () {

        const length =
            messageInput.value.length;

        counter.textContent =
            `${length} characters`;

    });


    // ==========================================
    // TITLE VALIDATION WHILE TYPING
    // ==========================================

    titleInput.addEventListener("input", function () {

        if (titleInput.value.length > 150) {

            titleInput.value =
                titleInput.value.substring(0, 150);

        }

    });


    // ==========================================
    // SET MINIMUM PUBLISH DATE
    // ==========================================

    const today =
        new Date().toISOString().split("T")[0];

    publishDate.min = today;


    // ==========================================
    // PUBLISH DATE CHANGE
    // ==========================================

    publishDate.addEventListener("change", function () {

        if (!publishDate.value) {
            return;
        }

        expiryDate.min =
            publishDate.value;

        if (
            expiryDate.value &&
            expiryDate.value < publishDate.value
        ) {

            expiryDate.value = "";

        }

    });


    // ==========================================
    // EXPIRY DATE VALIDATION
    // ==========================================

    expiryDate.addEventListener("change", function () {

        if (
            publishDate.value &&
            expiryDate.value &&
            expiryDate.value < publishDate.value
        ) {

            alert(
                "Expiry date cannot be before the publish date."
            );

            expiryDate.value = "";

        }

    });


    // ==========================================
    // GET FORM DATA
    // ==========================================

    function getFormData() {

        const channels = [];

        channelCheckboxes.forEach(function (checkbox) {

            if (checkbox.checked) {

                channels.push(
                    checkbox.parentElement.textContent.trim()
                );

            }

        });


        return {

            title: titleInput.value.trim(),

            audience:
                audienceSelect.value,

            priority:
                prioritySelect.value,

            publishDate:
                publishDate.value,

            expiryDate:
                expiryDate.value,

            message:
                messageInput.value.trim(),

            channels:
                channels

        };

    }


    // ==========================================
    // VALIDATE FORM
    // ==========================================

    function validateForm() {

        const data =
            getFormData();


        // Title
        if (data.title === "") {

            alert(
                "Please enter an announcement title."
            );

            titleInput.focus();

            return false;

        }


        if (data.title.length < 3) {

            alert(
                "Announcement title must contain at least 3 characters."
            );

            titleInput.focus();

            return false;

        }


        // Audience
        if (
            data.audience === "" ||
            data.audience === "Select Audience"
        ) {

            alert(
                "Please select an audience."
            );

            audienceSelect.focus();

            return false;

        }


        // Publish date
        if (data.publishDate === "") {

            alert(
                "Please select a publish date."
            );

            publishDate.focus();

            return false;

        }


        // Expiry date
        if (
            data.expiryDate !== "" &&
            data.expiryDate < data.publishDate
        ) {

            alert(
                "Expiry date cannot be before the publish date."
            );

            expiryDate.focus();

            return false;

        }


        // Message
        if (data.message === "") {

            alert(
                "Please enter the announcement message."
            );

            messageInput.focus();

            return false;

        }


        if (data.message.length < 10) {

            alert(
                "Announcement message must contain at least 10 characters."
            );

            messageInput.focus();

            return false;

        }


        // Notification channels
        if (data.channels.length === 0) {

            alert(
                "Please select at least one notification channel."
            );

            return false;

        }


        return true;

    }


    // ==========================================
    // SAVE AS DRAFT
    // ==========================================

    draftButton.addEventListener("click", function () {

        const data =
            getFormData();


        if (data.title === "") {

            alert(
                "Please enter an announcement title before saving the draft."
            );

            titleInput.focus();

            return;

        }


        const confirmed = confirm(
            "Save this announcement as a draft?"
        );


        if (!confirmed) {
            return;
        }


        /*
         * Laravel will handle the actual saving.
         *
         * When your form is connected to Laravel,
         * you can submit a hidden status field:
         *
         * status = draft
         */

        addStatusField("draft");

        form.submit();

    });


    // ==========================================
    // PUBLISH ANNOUNCEMENT
    // ==========================================

    form.addEventListener("submit", function (e) {

        e.preventDefault();


        if (!validateForm()) {
            return;
        }


        const data =
            getFormData();


        const confirmed = confirm(

            "Publish this announcement?\n\n" +

            "Title: " +
            data.title +
            "\n" +

            "Audience: " +
            data.audience +
            "\n" +

            "Priority: " +
            data.priority

        );


        if (!confirmed) {
            return;
        }


        addStatusField("published");

        form.submit();

    });


    // ==========================================
    // ADD STATUS TO FORM
    // ==========================================

    function addStatusField(status) {

        let statusInput =
            document.getElementById("announcement-status");


        if (!statusInput) {

            statusInput =
                document.createElement("input");

            statusInput.type = "hidden";

            statusInput.id =
                "announcement-status";

            statusInput.name =
                "status";

            form.appendChild(statusInput);

        }


        statusInput.value =
            status;

    }


    // ==========================================
    // PREVENT DOUBLE SUBMISSION
    // ==========================================

    form.addEventListener("submit", function () {

        if (publishButton) {

            publishButton.disabled = true;

            publishButton.textContent =
                "Publishing...";

        }

    });

});