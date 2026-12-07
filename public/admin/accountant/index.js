document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("form");
    const searchInput = document.getElementById("search");
    const genderSelect = document.getElementById("gender");
    const table = document.querySelector("table");
    const tbody = table.querySelector("tbody");

    const addAccountant = document.querySelector(".top .card:nth-child(2) a");
    const resetButton = document.querySelector(".fourth a");

    // ==========================================
    // ADD ACCOUNTANT
    // ==========================================

    if (addAccountant) {

        addAccountant.addEventListener("click", function (e) {

            e.preventDefault();

            window.location.href = "/admin/accountants/create";

        });

    }


    // ==========================================
    // SEARCH AND FILTER
    // ==========================================

    form.addEventListener("submit", function (e) {

        e.preventDefault();

        filterAccountants();

    });


    function filterAccountants() {

        const searchValue = searchInput.value
            .trim()
            .toLowerCase();

        const genderValue = genderSelect.value
            .trim()
            .toLowerCase();

        const rows = tbody.querySelectorAll("tr");

        let visibleRows = 0;

        rows.forEach(function (row) {

            const staffNumber = row.children[1]
                .textContent
                .trim()
                .toLowerCase();

            const fullName = row.children[2]
                .textContent
                .trim()
                .toLowerCase();

            const phone = row.children[3]
                .textContent
                .trim()
                .toLowerCase();

            const email = row.children[4]
                .textContent
                .trim()
                .toLowerCase();

            const gender = row.children[5]
                .textContent
                .trim()
                .toLowerCase();


            // Search condition
            const matchesSearch =
                searchValue === "" ||
                staffNumber.includes(searchValue) ||
                fullName.includes(searchValue) ||
                phone.includes(searchValue) ||
                email.includes(searchValue);


            // Gender condition
            const matchesGender =
                genderValue === "" ||
                gender === genderValue;


            // Show or hide row
            if (matchesSearch && matchesGender) {

                row.style.display = "";

                visibleRows++;

            } else {

                row.style.display = "none";

            }

        });


        updateNoResultsMessage(visibleRows);

        updateRowNumbers();

    }


    // ==========================================
    // NO RESULTS MESSAGE
    // ==========================================

    function updateNoResultsMessage(count) {

        let noResults = document.getElementById("no-results");

        if (count === 0) {

            if (!noResults) {

                noResults = document.createElement("tr");

                noResults.id = "no-results";

                noResults.innerHTML = `
                    <td colspan="7" style="text-align: center; padding: 30px;">
                        No accountants found.
                    </td>
                `;

                tbody.appendChild(noResults);

            }

        } else {

            if (noResults) {
                noResults.remove();
            }

        }

    }


    // ==========================================
    // UPDATE ROW NUMBERS
    // ==========================================

    function updateRowNumbers() {

        const rows = tbody.querySelectorAll(
            "tr:not(#no-results)"
        );

        let number = 1;

        rows.forEach(function (row) {

            if (row.style.display !== "none") {

                row.children[0].textContent = number;

                number++;

            }

        });

    }


    // ==========================================
    // RESET FILTER
    // ==========================================

    if (resetButton) {

        resetButton.addEventListener("click", function (e) {

            e.preventDefault();

            searchInput.value = "";

            genderSelect.value = "";

            const rows = tbody.querySelectorAll("tr");

            rows.forEach(function (row) {

                row.style.display = "";

            });

            const noResults =
                document.getElementById("no-results");

            if (noResults) {
                noResults.remove();
            }

            updateRowNumbers();

        });

    }


    // ==========================================
    // LIVE SEARCH
    // ==========================================

    searchInput.addEventListener("input", function () {

        filterAccountants();

    });


    // ==========================================
    // LIVE GENDER FILTER
    // ==========================================

    genderSelect.addEventListener("change", function () {

        filterAccountants();

    });


    // ==========================================
    // DELETE ACCOUNTANT
    // ==========================================

    const deleteForms = document.querySelectorAll(
        'td form'
    );

    deleteForms.forEach(function (deleteForm) {

        deleteForm.addEventListener("submit", function (e) {

            e.preventDefault();

            const row = deleteForm.closest("tr");

            const name = row.children[2]
                .textContent
                .trim();

            const staffNumber = row.children[1]
                .textContent
                .trim();


            const confirmed = confirm(
                `Are you sure you want to delete this accountant?\n\n` +
                `Name: ${name}\n` +
                `Staff No: ${staffNumber}`
            );


            if (confirmed) {

                /*
                 * For now this removes the row visually.
                 *
                 * When connected to Laravel,
                 * remove this line and allow the form
                 * to submit to your DELETE route.
                 */

                row.remove();

                updateRowNumbers();

                const remainingRows =
                    tbody.querySelectorAll(
                        "tr:not(#no-results)"
                    );

                if (remainingRows.length === 0) {

                    updateNoResultsMessage(0);

                }

                alert(
                    "Accountant deleted successfully."
                );

            }

        });

    });


    // ==========================================
    // VIEW ACCOUNTANT
    // ==========================================

    const viewLinks = document.querySelectorAll(
        'td a:first-child'
    );

    viewLinks.forEach(function (link) {

        link.addEventListener("click", function (e) {

            e.preventDefault();

            const row = link.closest("tr");

            const staffNumber =
                row.children[1].textContent.trim();

            const accountantId =
                row.dataset.id;


            if (accountantId) {

                window.location.href =
                    `/admin/accountants/${accountantId}`;

            } else {

                alert(
                    `View accountant: ${staffNumber}`
                );

            }

        });

    });


    // ==========================================
    // EDIT ACCOUNTANT
    // ==========================================

    const editLinks = document.querySelectorAll(
        'td a:nth-child(2)'
    );

    editLinks.forEach(function (link) {

        link.addEventListener("click", function (e) {

            e.preventDefault();

            const row = link.closest("tr");

            const staffNumber =
                row.children[1].textContent.trim();

            const accountantId =
                row.dataset.id;


            if (accountantId) {

                window.location.href =
                    `/admin/accountants/${accountantId}/edit`;

            } else {

                alert(
                    `Edit accountant: ${staffNumber}`
                );

            }

        });

    });

});