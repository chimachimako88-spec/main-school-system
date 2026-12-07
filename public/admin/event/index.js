document.addEventListener("DOMContentLoaded", function () {

    /* ================= SIDEBAR ================= */

    const menuBtn = document.getElementById("menuBtn");
    const sidebar = document.getElementById("sidebar");

    if (menuBtn && sidebar) {

        menuBtn.addEventListener("click", function () {

            sidebar.classList.toggle("open");

        });

    }


    /* ================= SEARCH ================= */

    const searchInput =
        document.getElementById("searchInput");

    const eventTable =
        document.querySelector("#eventsTable tbody");


    function filterEvents() {

        if (!eventTable) return;

        const search =
            searchInput
            ? searchInput.value.toLowerCase()
            : "";

        const categoryFilter =
            document.getElementById("categoryFilter");

        const statusFilter =
            document.getElementById("statusFilter");


        const category =
            categoryFilter
            ? categoryFilter.value
            : "all";

        const status =
            statusFilter
            ? statusFilter.value
            : "all";


        const rows =
            eventTable.querySelectorAll("tr");


        rows.forEach(function (row) {

            const text =
                row.textContent.toLowerCase();

            const rowCategory =
                row.dataset.category;

            const rowStatus =
                row.dataset.status;


            const matchesSearch =
                text.includes(search);

            const matchesCategory =
                category === "all" ||
                rowCategory === category;

            const matchesStatus =
                status === "all" ||
                rowStatus === status;


            if (
                matchesSearch &&
                matchesCategory &&
                matchesStatus
            ) {

                row.style.display = "";

            } else {

                row.style.display = "none";

            }

        });

    }


    if (searchInput) {

        searchInput.addEventListener(
            "input",
            filterEvents
        );

    }


    const categoryFilter =
        document.getElementById("categoryFilter");

    const statusFilter =
        document.getElementById("statusFilter");


    if (categoryFilter) {

        categoryFilter.addEventListener(
            "change",
            filterEvents
        );

    }


    if (statusFilter) {

        statusFilter.addEventListener(
            "change",
            filterEvents
        );

    }


    /* ================= DELETE EVENT ================= */

    const deleteButtons =
        document.querySelectorAll(".delete");


    deleteButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const row =
                button.closest("tr");

            const eventName =
                row
                .querySelector("strong")
                ?.textContent
                .trim();


            const confirmed =
                confirm(
                    `Are you sure you want to delete "${eventName}"?`
                );


            if (confirmed) {

                row.remove();

                alert(
                    "Event deleted successfully."
                );

            }

        });

    });


    /* ================= CREATE EVENT ================= */

    const createForm =
        document.getElementById("createEventForm");


    if (createForm) {

        createForm.addEventListener(
            "submit",
            function (event) {

                event.preventDefault();


                const title =
                    document.getElementById(
                        "eventTitle"
                    ).value.trim();


                const category =
                    document.getElementById(
                        "eventCategory"
                    ).value;


                const date =
                    document.getElementById(
                        "eventDate"
                    ).value;


                const location =
                    document.getElementById(
                        "eventLocation"
                    ).value.trim();


                if (
                    !title ||
                    !category ||
                    !date ||
                    !location
                ) {

                    alert(
                        "Please complete all required fields."
                    );

                    return;

                }


                alert(
                    "Event created successfully!"
                );


                window.location.href =
                    "events-index.html";

            }
        );

    }


    /* ================= EDIT EVENT ================= */

    const editForm =
        document.getElementById("editEventForm");


    if (editForm) {

        editForm.addEventListener(
            "submit",
            function (event) {

                event.preventDefault();


                alert(
                    "Event updated successfully!"
                );


                window.location.href =
                    "events-show.html";

            }
        );

    }


    /* ================= SHOW PAGE DELETE ================= */

    const deleteEvent =
        document.querySelector(".delete-event");


    if (deleteEvent) {

        deleteEvent.addEventListener(
            "click",
            function () {

                const confirmed =
                    confirm(
                        "Are you sure you want to delete this event?"
                    );


                if (confirmed) {

                    alert(
                        "Event deleted successfully."
                    );


                    window.location.href =
                        "events-index.html";

                }

            }
        );

    }


    /* ================= LOGOUT ================= */

    const logout =
        document.querySelector(".logout");


    if (logout) {

        logout.addEventListener(
            "click",
            function (event) {

                event.preventDefault();


                const confirmed =
                    confirm(
                        "Are you sure you want to logout?"
                    );


                if (confirmed) {

                    alert("Logging out...");

                }

            }
        );

    }


    /* ================= PRINT EVENT ================= */

    const printButton =
        document.querySelector(
            ".side-action:not(.delete-event)"
        );


    if (printButton) {

        printButton.addEventListener(
            "click",
            function () {

                window.print();

            }
        );

    }

});