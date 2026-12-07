document.addEventListener("DOMContentLoaded", function () {

    const form =
        document.getElementById("notificationForm");

    const title =
        document.getElementById("notificationTitle");

    const message =
        document.getElementById("notificationMessage");

    const titleCounter =
        document.getElementById("titleCounter");

    const messageCounter =
        document.getElementById("messageCounter");


    /* TITLE COUNTER */

    title.addEventListener("input", function () {

        titleCounter.textContent =
            `${title.value.length}/100`;

    });


    /* MESSAGE COUNTER */

    message.addEventListener("input", function () {

        messageCounter.textContent =
            `${message.value.length}/1000`;

    });


    /* FORM SUBMIT */

    form.addEventListener("submit", function (event) {

        event.preventDefault();


        const recipient =
            document.querySelector(
                'input[name="recipient"]:checked'
            );


        if (!recipient) {

            alert("Please select a recipient.");

            return;

        }


        const deliverySelected =
            document.getElementById("inApp").checked ||
            document.getElementById("emailDelivery").checked ||
            document.getElementById("smsDelivery").checked;


        if (!deliverySelected) {

            alert(
                "Please select at least one delivery method."
            );

            return;

        }


        alert(
            "Notification created successfully!"
        );


        form.reset();

        document.getElementById("inApp").checked = true;

        titleCounter.textContent = "0/100";
        messageCounter.textContent = "0/1000";

    });

});