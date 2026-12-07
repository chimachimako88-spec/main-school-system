document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // ELEMENTS
    // ==========================================

    const form = document.getElementById("form");

    const searchInput =
        document.getElementById("search");

    const searchButton =
        form.querySelector("button");

    const resetButton =
        document.querySelector(".fourth a");

    const markAttendanceButton =
        document.querySelector(".top .card a");

    const table =
        document.querySelector("table");

    const rows =
        table.querySelectorAll("tbody tr");


    // ==========================================
    // SEARCH ATTENDANCE
    // ==========================================

    form.addEventListener("submit", function (e) {

        e.preventDefault();

        const searchValue =
            searchInput.value
                .trim()
                .toLowerCase();


        let found = false;


        rows.forEach(function (row) {

            const rowText =
                row.textContent.toLowerCase();


            if (
                searchValue === "" ||
                rowText.includes(searchValue)
            ) {

                row.style.display = "";

                found = true;

            } else {

                row.style.display = "none";

            }

        });


        // No results message
        showNoResults(!found);

    });


    // ==========================================
    // SEARCH WHILE TYPING
    // ==========================================

    searchInput.addEventListener(
        "input",
        function () {

            const value =
                searchInput.value
                    .trim()
                    .toLowerCase();


            let found = false;


            rows.forEach(function (row) {

                const rowText =
                    row.textContent.toLowerCase();


                if (
                    value === "" ||
                    rowText.includes(value)
                ) {

                    row.style.display = "";

                    found = true;

                } else {

                    row.style.display = "none";

                }

            });


            showNoResults(!found);

        }
    );


    // ==========================================
    // NO RESULTS MESSAGE
    // ==========================================

    function showNoResults(show) {

        let message =
            document.getElementById(
                "no-attendance-results"
            );


        if (show) {

            if (!message) {

                message =
                    document.createElement("div");

                message.id =
                    "no-attendance-results";

                message.textContent =
                    "No attendance records found.";

                message.style.padding =
                    "20px";

                message.style.textAlign =
                    "center";

                message.style.color =
                    "#6b7280";

                table.parentElement.appendChild(
                    message
                );

            }

        } else {

            if (message) {

                message.remove();

            }

        }

    }


    // ==========================================
    // RESET SEARCH
    // ==========================================

    resetButton.addEventListener(
        "click",
        function (e) {

            e.preventDefault();

            searchInput.value = "";


            rows.forEach(function (row) {

                row.style.display = "";

            });


            const message =
                document.getElementById(
                    "no-attendance-results"
                );


            if (message) {

                message.remove();

            }

        }
    );


    // ==========================================
    // STATUS STYLING
    // ==========================================

    rows.forEach(function (row) {

        const cells =
            row.querySelectorAll("td");


        // Status is column 6
        const statusCell =
            cells[5];


        if (!statusCell) {
            return;
        }


        const status =
            statusCell.textContent
                .trim()
                .toLowerCase();


        statusCell.style.fontWeight =
            "600";


        if (status === "present") {

            statusCell.style.color =
                "#15803d";

            statusCell.style.background =
                "#dcfce7";

        }


        else if (status === "absent") {

            statusCell.style.color =
                "#dc2626";

            statusCell.style.background =
                "#fee2e2";

        }


        else if (status === "late") {

            statusCell.style.color =
                "#b45309";

            statusCell.style.background =
                "#fef3c7";

        }


        else if (status === "excused") {

            statusCell.style.color =
                "#2563eb";

            statusCell.style.background =
                "#dbeafe";

        }


        statusCell.style.borderRadius =
            "5px";

        statusCell.style.padding =
            "6px 10px";

    });


    // ==========================================
    // ACTION BUTTONS
    // ==========================================

    rows.forEach(function (row) {

        const buttons =
            row.querySelectorAll(
                "td:last-child button"
            );


        // VIEW
        if (buttons[0]) {

            buttons[0].addEventListener(
                "click",
                function () {

                    const admissionNo =
                        row.cells[1].textContent.trim();

                    const studentName =
                        row.cells[2].textContent.trim();

                    const studentClass =
                        row.cells[3].textContent.trim();

                    const date =
                        row.cells[4].textContent.trim();

                    const status =
                        row.cells[5].textContent.trim();


                    alert(

                        "ATTENDANCE DETAILS\n\n" +

                        "Admission No: " +
                        admissionNo +
                        "\n" +

                        "Student: " +
                        studentName +
                        "\n" +

                        "Class: " +
                        studentClass +
                        "\n" +

                        "Date: " +
                        date +
                        "\n" +

                        "Status: " +
                        status

                    );

                }
            );

        }


        // EDIT
        if (buttons[1]) {

            buttons[1].addEventListener(
                "click",
                function () {

                    const studentName =
                        row.cells[2].textContent.trim();


                    const confirmed =
                        confirm(
                            "Edit attendance for " +
                            studentName +
                            "?"
                        );


                    if (confirmed) {

                        /*
                         * Later, replace this with:
                         *
                         * window.location.href =
                         * "/admin/attendances/" +
                         * attendanceId +
                         * "/edit";
                         */

                        alert(
                            "Edit page will open here."
                        );

                    }

                }
            );

        }

    });


    // ==========================================
    // DELETE ATTENDANCE
    // ==========================================

    rows.forEach(function (row) {

        const deleteForm =
            row.querySelector(
                'td:last-child form'
            );


        if (!deleteForm) {
            return;
        }


        deleteForm.addEventListener(
            "submit",
            function (e) {

                e.preventDefault();


                const studentName =
                    row.cells[2].textContent.trim();

                const date =
                    row.cells[4].textContent.trim();


                const confirmed =
                    confirm(

                        "Delete this attendance record?\n\n" +

                        "Student: " +
                        studentName +
                        "\n" +

                        "Date: " +
                        date +

                        "\n\nThis action cannot be undone."

                    );


                if (!confirmed) {

                    return;

                }


                /*
                 * When connected to Laravel,
                 * submit the delete form normally.
                 */

                deleteForm.submit();

            }
        );

    });


    // ==========================================
    // MARK ATTENDANCE
    // ==========================================

    if (markAttendanceButton) {

        markAttendanceButton.addEventListener(
            "click",
            function (e) {

                e.preventDefault();


                /*
                 * Later replace this with:
                 *
                 * window.location.href =
                 * "/admin/attendances/create";
                 */

                window.location.href =
                    "/admin/attendances/create";

            }
        );

    }


    // ==========================================
    // HOVER EFFECT
    // ==========================================

    rows.forEach(function (row) {

        row.addEventListener(
            "mouseenter",
            function () {

                row.style.transition =
                    "background 0.2s ease";

                row.style.background =
                    "#f9fafb";

            }
        );


        row.addEventListener(
            "mouseleave",
            function () {

                row.style.background =
                    "";

            }
        );

    });

});