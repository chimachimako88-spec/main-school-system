document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // ELEMENTS
    // ==========================================

    const filterButton =
        document.querySelector(".filter-btn");

    const filters =
        document.querySelectorAll(".filters select");

    const classFilter = filters[0];
    const termFilter = filters[1];

    const fromDate =
        document.querySelector(
            '.filters input[type="date"]:nth-of-type(1)'
        );

    const toDate =
        document.querySelector(
            '.filters input[type="date"]:nth-of-type(2)'
        );

    const table =
        document.querySelector(".table-card table");

    const rows =
        table.querySelectorAll("tbody tr");

    const totalStudents =
        document.querySelector(
            ".stat-card:nth-child(1) h2"
        );

    const averageAttendance =
        document.querySelector(
            ".stat-card:nth-child(2) h2"
        );

    const totalPresent =
        document.querySelector(
            ".stat-card:nth-child(3) h2"
        );

    const totalAbsent =
        document.querySelector(
            ".stat-card:nth-child(4) h2"
        );


    // ==========================================
    // FILTER REPORTS
    // ==========================================

    filterButton.addEventListener(
        "click",
        function () {

            const selectedClass =
                classFilter.value
                    .trim()
                    .toLowerCase();

            const selectedTerm =
                termFilter.value
                    .trim()
                    .toLowerCase();

            const startDate =
                fromDate.value;

            const endDate =
                toDate.value;

            let visibleRows = [];

            rows.forEach(function (row) {

                const reportClass =
                    row.cells[1]
                        .textContent
                        .trim()
                        .toLowerCase();

                const reportTerm =
                    row.cells[2]
                        .textContent
                        .trim()
                        .toLowerCase();

                const generatedDate =
                    convertDate(
                        row.cells[7]
                            .textContent
                            .trim()
                    );


                let classMatch =
                    selectedClass === "all classes" ||
                    reportClass === selectedClass;


                let termMatch =
                    reportTerm === selectedTerm;


                let dateMatch = true;


                if (startDate && generatedDate) {

                    if (generatedDate < startDate) {
                        dateMatch = false;
                    }

                }


                if (endDate && generatedDate) {

                    if (generatedDate > endDate) {
                        dateMatch = false;
                    }

                }


                if (
                    classMatch &&
                    termMatch &&
                    dateMatch
                ) {

                    row.style.display = "";

                    visibleRows.push(row);

                } else {

                    row.style.display = "none";

                }

            });


            updateStatistics(visibleRows);

            showNoResults(visibleRows.length === 0);

        }
    );


    // ==========================================
    // CONVERT TABLE DATE
    // ==========================================

    function convertDate(dateText) {

        const parts =
            dateText.split(" ");

        if (parts.length !== 3) {
            return "";
        }


        const day =
            parts[0];

        const month =
            parts[1];

        const year =
            parts[2];


        const months = {

            Jan: "01",
            Feb: "02",
            Mar: "03",
            Apr: "04",
            May: "05",
            Jun: "06",
            Jul: "07",
            Aug: "08",
            Sep: "09",
            Oct: "10",
            Nov: "11",
            Dec: "12"

        };


        if (!months[month]) {
            return "";
        }


        return (
            year +
            "-" +
            months[month] +
            "-" +
            day.padStart(2, "0")
        );

    }


    // ==========================================
    // UPDATE STATISTICS
    // ==========================================

    function updateStatistics(reportRows) {

        if (reportRows.length === 0) {

            totalStudents.textContent = "0";

            averageAttendance.textContent = "0%";

            totalPresent.textContent = "0";

            totalAbsent.textContent = "0";

            return;

        }


        let students = 0;
        let present = 0;
        let absent = 0;
        let attendanceTotal = 0;


        reportRows.forEach(function (row) {

            // Total students
            students += parseInt(
                row.cells[3]
                    .textContent
                    .replace(/,/g, "")
            ) || 0;


            // Present
            present += parseInt(
                row.cells[4]
                    .textContent
                    .replace(/,/g, "")
            ) || 0;


            // Absent
            absent += parseInt(
                row.cells[5]
                    .textContent
                    .replace(/,/g, "")
            ) || 0;


            // Attendance rate
            const rateText =
                row.cells[6]
                    .textContent
                    .replace("%", "")
                    .trim();


            attendanceTotal +=
                parseFloat(rateText) || 0;

        });


        const average =
            attendanceTotal /
            reportRows.length;


        totalStudents.textContent =
            students.toLocaleString();


        totalPresent.textContent =
            present.toLocaleString();


        totalAbsent.textContent =
            absent.toLocaleString();


        averageAttendance.textContent =
            average.toFixed(1) + "%";

    }


    // ==========================================
    // NO RESULTS MESSAGE
    // ==========================================

    function showNoResults(show) {

        let message =
            document.getElementById(
                "no-report-results"
            );


        if (show) {

            if (!message) {

                message =
                    document.createElement("div");

                message.id =
                    "no-report-results";

                message.textContent =
                    "No attendance reports match your filters.";

                message.style.padding =
                    "25px";

                message.style.textAlign =
                    "center";

                message.style.color =
                    "#6b7280";

                message.style.fontSize =
                    "14px";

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
    // ATTENDANCE RATE STYLING
    // ==========================================

    function styleAttendanceRates() {

        rows.forEach(function (row) {

            const badge =
                row.querySelector(".badge");


            if (!badge) {
                return;
            }


            const rate =
                parseFloat(
                    badge.textContent
                        .replace("%", "")
                );


            badge.classList.remove(
                "success",
                "warning",
                "danger"
            );


            if (rate >= 90) {

                badge.classList.add(
                    "success"
                );

            }

            else if (rate >= 80) {

                badge.classList.add(
                    "warning"
                );

            }

            else {

                badge.classList.add(
                    "danger"
                );

            }

        });

    }


    styleAttendanceRates();


    // ==========================================
    // DELETE CONFIRMATION
    // ==========================================

    const deleteButtons =
        document.querySelectorAll(".delete");


    deleteButtons.forEach(function (button) {

        button.addEventListener(
            "click",
            function (e) {

                e.preventDefault();


                const row =
                    button.closest("tr");


                const reportId =
                    row.cells[0]
                        .textContent
                        .trim();


                const reportClass =
                    row.cells[1]
                        .textContent
                        .trim();


                const confirmed =
                    confirm(

                        "Delete this attendance report?\n\n" +

                        "Report: " +
                        reportId +
                        "\n" +

                        "Class: " +
                        reportClass +

                        "\n\nThis action cannot be undone."

                    );


                if (!confirmed) {
                    return;
                }


                /*
                 * For now remove it from the table.
                 *
                 * When connected to Laravel,
                 * submit the DELETE form instead.
                 */

                row.remove();

                alert(
                    "Attendance report deleted."
                );


                // Recalculate statistics
                const remainingRows =
                    Array.from(
                        table.querySelectorAll(
                            "tbody tr"
                        )
                    ).filter(function (row) {

                        return row.style.display !== "none";

                    });


                updateStatistics(
                    remainingRows
                );

            }
        );

    });


    // ==========================================
    // RESET FILTERS
    // ==========================================

    function createResetButton() {

        const reset =
            document.createElement("button");

        reset.type =
            "button";

        reset.textContent =
            "Reset";

        reset.className =
            "filter-btn";


        reset.style.marginLeft =
            "8px";

        reset.style.background =
            "#6b7280";


        filterButton.parentElement.appendChild(
            reset
        );


        reset.addEventListener(
            "click",
            function () {

                classFilter.selectedIndex = 0;

                termFilter.selectedIndex = 0;

                fromDate.value = "";

                toDate.value = "";


                rows.forEach(function (row) {

                    row.style.display = "";

                });


                updateStatistics(
                    Array.from(rows)
                );


                showNoResults(false);

            }
        );

    }


    createResetButton();


    // ==========================================
    // INITIAL STATISTICS
    // ==========================================

    updateStatistics(
        Array.from(rows)
    );


    // ==========================================
    // PREVENT INVALID DATE RANGE
    // ==========================================

    fromDate.addEventListener(
        "change",
        function () {

            if (
                toDate.value &&
                fromDate.value > toDate.value
            ) {

                alert(
                    "From Date cannot be later than To Date."
                );

                fromDate.value = "";

            }

        }
    );


    toDate.addEventListener(
        "change",
        function () {

            if (
                fromDate.value &&
                toDate.value < fromDate.value
            ) {

                alert(
                    "To Date cannot be earlier than From Date."
                );

                toDate.value = "";

            }

        }
    );


    // ==========================================
    // GENERATE REPORT BUTTON
    // ==========================================

    const generateButton =
        document.querySelector(
            ".btn-primary"
        );


    generateButton.addEventListener(
        "click",
        function () {

            /*
             * Your HTML currently points to:
             * create.html
             *
             * In Laravel, change this to:
             *
             * route('admin.attendance-reports.create')
             */

        }
    );

});