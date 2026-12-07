document.addEventListener("DOMContentLoaded", function () {

    // ===============================
    // ELEMENTS
    // ===============================

    const searchInput = document.getElementById("searchAttendance");
    const statusFilter = document.getElementById("statusFilter");
    const table = document.getElementById("attendanceTable");
    const noResults = document.getElementById("noResults");

    if (!table) {
        return;
    }

    const rows = table.querySelectorAll("tbody tr");


    // ===============================
    // SEARCH + FILTER
    // ===============================

    function filterAttendance() {

        const searchValue = searchInput
            ? searchInput.value.toLowerCase().trim()
            : "";

        const selectedStatus = statusFilter
            ? statusFilter.value.toLowerCase()
            : "all";

        let visibleRows = 0;

        rows.forEach(function (row) {

            const rowText = row.textContent.toLowerCase();

            const statusElement = row.querySelector(".status");

            let rowStatus = "";

            if (statusElement) {
                rowStatus = statusElement.textContent
                    .toLowerCase()
                    .trim();
            } else {
                // If .status was not added
                // use the status column
                const cells = row.querySelectorAll("td");

                if (cells.length >= 6) {
                    rowStatus = cells[5].textContent
                        .toLowerCase()
                        .trim();
                }
            }

            const matchesSearch =
                rowText.includes(searchValue);

            const matchesStatus =
                selectedStatus === "all" ||
                rowStatus === selectedStatus;

            if (matchesSearch && matchesStatus) {

                row.style.display = "";

                visibleRows++;

            } else {

                row.style.display = "none";

            }

        });


        // Show/hide "No results"
        if (visibleRows === 0) {

            noResults.style.display = "block";

        } else {

            noResults.style.display = "none";

        }
    }


    // ===============================
    // SEARCH EVENT
    // ===============================

    if (searchInput) {

        searchInput.addEventListener("input", function () {

            filterAttendance();

        });

    }


    // ===============================
    // STATUS FILTER
    // ===============================

    if (statusFilter) {

        statusFilter.addEventListener("change", function () {

            filterAttendance();

        });

    }


    // ===============================
    // STATUS COLORS / CLASSES
    // ===============================

    function updateStatusClasses() {

        const statusCells = table.querySelectorAll("tbody td:nth-child(6)");

        statusCells.forEach(function (cell) {

            const status = cell.textContent
                .trim()
                .toLowerCase();

            cell.classList.remove(
                "status-present",
                "status-absent",
                "status-late",
                "status-excused"
            );

            if (status === "present") {

                cell.classList.add("status-present");

            } else if (status === "absent") {

                cell.classList.add("status-absent");

            } else if (status === "late") {

                cell.classList.add("status-late");

            } else if (status === "excused") {

                cell.classList.add("status-excused");

            }

        });

    }


    // ===============================
    // VIEW BUTTON
    // ===============================

    const viewButtons = table.querySelectorAll(".view-btn");

    viewButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const row = button.closest("tr");

            if (!row) {
                return;
            }

            const cells = row.querySelectorAll("td");

            const admissionNo = cells[1].textContent.trim();
            const studentName = cells[2].textContent.trim();
            const studentClass = cells[3].textContent.trim();
            const date = cells[4].textContent.trim();
            const status = cells[5].textContent.trim();

            alert(
                "Attendance Details\n\n" +
                "Admission No: " + admissionNo + "\n" +
                "Student: " + studentName + "\n" +
                "Class: " + studentClass + "\n" +
                "Date: " + date + "\n" +
                "Status: " + status
            );

        });

    });


    // ===============================
    // DELETE ATTENDANCE
    // ===============================

    const deleteForms = table.querySelectorAll(".delete-form");

    deleteForms.forEach(function (form) {

        form.addEventListener("submit", function (event) {

            const row = form.closest("tr");

            let studentName = "this student";

            if (row) {

                const cells = row.querySelectorAll("td");

                if (cells.length >= 3) {
                    studentName = cells[2].textContent.trim();
                }

            }

            const confirmed = confirm(
                "Are you sure you want to delete the attendance record for " +
                studentName +
                "?"
            );

            if (!confirmed) {

                event.preventDefault();

            }

        });

    });


    // ===============================
    // ROW HOVER
    // ===============================

    rows.forEach(function (row) {

        row.addEventListener("mouseenter", function () {

            if (row.style.display !== "none") {
                row.classList.add("active-row");
            }

        });

        row.addEventListener("mouseleave", function () {

            row.classList.remove("active-row");

        });

    });


    // ===============================
    // INITIALIZE
    // ===============================

    updateStatusClasses();

    filterAttendance();

});