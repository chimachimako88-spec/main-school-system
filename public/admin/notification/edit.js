document.addEventListener("DOMContentLoaded", function () {

    const form =
        document.getElementById("editNotificationForm");

    const title =
        document.getElementById("notificationTitle");

    const message =
        document.getElementById("notificationMessage");

    const titleCounter =
        document.getElementById("titleCounter");

    const messageCounter =
        document.getElementById("messageCounter");


    function updateCounters() {

        titleCounter.textContent =
            `${title.value.length}/100`;

        messageCounter.textContent =
            `${message.value.length}/1000`;

    }


    updateCounters();


    title.addEventListener(
        "input",
        updateCounters
    );


    message.addEventListener(
        "input",
        updateCounters
    );


    form.addEventListener("submit", function (event) {

        event.preventDefault();

        alert(
            "Notification updated successfully!"
        );

    });

});