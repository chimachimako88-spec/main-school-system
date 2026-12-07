document.addEventListener("DOMContentLoaded", function () {

    // ==============================
    // ADD YEAR BUTTON
    // ==============================
    const addYearBtn = document.querySelector(".top a");

    if (addYearBtn) {
        addYearBtn.addEventListener("click", function (e) {
            // Remove this preventDefault when you connect
            // the button to your Laravel create route.
            e.preventDefault();

            window.location.href = "/admin/academic-years/create";
        });
    }


    // ==============================
    // DELETE YEAR
    // ==============================
    const deleteButtons = document.querySelectorAll(
        'td a:last-child'
    );

    deleteButtons.forEach(function (button) {

        button.addEventListener("click", function (e) {

            e.preventDefault();

            const row = button.closest("tr");
            const yearName = row.querySelector("td:first-child").textContent.trim();

            const confirmed = confirm(
                `Are you sure you want to delete the academic year "${yearName}"?`
            );

            if (confirmed) {

                // When connected to Laravel, replace this
                // with your delete route/form submission.

                row.remove();

                alert("Academic year deleted successfully.");
            }
        });

    });


    // ==============================
    // EDIT YEAR
    // ==============================
    const editButtons = document.querySelectorAll(
        'td a:first-child'
    );

    editButtons.forEach(function (button) {

        button.addEventListener("click", function (e) {

            e.preventDefault();

            const row = button.closest("tr");

            const yearName = row.children[0].textContent.trim();

            // Get the year ID from the row if you add data-id
            const yearId = row.dataset.id;

            if (yearId) {
                window.location.href =
                    `/admin/academic-years/${yearId}/edit`;
            } else {
                console.log("Edit:", yearName);

                alert(
                    `Edit page for ${yearName} will be opened here.`
                );
            }
        });

    });


    // ==============================
    // STATUS CLICK
    // ==============================
    const statusElements = document.querySelectorAll(
        "tbody td:nth-child(4) p"
    );

    statusElements.forEach(function (status) {

        status.addEventListener("click", function () {

            const currentStatus = status.textContent.trim();

            if (currentStatus === "Active") {

                const changeStatus = confirm(
                    "Do you want to deactivate this academic year?"
                );

                if (changeStatus) {
                    status.textContent = "Inactive";
                    status.classList.add("inactive");
                }

            } else {

                const changeStatus = confirm(
                    "Do you want to activate this academic year?"
                );

                if (changeStatus) {
                    status.textContent = "Active";
                    status.classList.remove("inactive");
                }
            }

        });

    });


    // ==============================
    // TABLE ROW HOVER
    // ==============================
    const rows = document.querySelectorAll("tbody tr");

    rows.forEach(function (row) {

        row.addEventListener("mouseenter", function () {
            row.classList.add("hovered");
        });

        row.addEventListener("mouseleave", function () {
            row.classList.remove("hovered");
        });

    });

});