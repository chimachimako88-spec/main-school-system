```javascript
document.addEventListener("DOMContentLoaded", function () {

    /* =========================
       PERFORMANCE CHART
    ========================= */

    const performanceCanvas =
        document.getElementById("performanceChart");

    const performanceChart = new Chart(
        performanceCanvas,
        {
            type: "bar",

            data: {

                labels: [
                    "JSS 3A",
                    "JSS 2B",
                    "JSS 1A",
                    "JSS 3B"
                ],

                datasets: [

                    {
                        label: "Average Score",

                        data: [
                            82,
                            76,
                            79,
                            85
                        ],

                        backgroundColor: "#2563eb",

                        borderRadius: 5,

                        barThickness: 25
                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {

                        callbacks: {

                            label: function (context) {

                                return "Average: " +
                                    context.raw +
                                    "%";

                            }

                        }

                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        max: 100,

                        grid: {
                            color: "#f0f2f5"
                        },

                        ticks: {

                            color: "#98a2b3",

                            font: {
                                size: 8
                            },

                            callback: function (value) {

                                return value + "%";

                            }

                        }

                    },

                    x: {

                        grid: {
                            display: false
                        },

                        ticks: {

                            color: "#667085",

                            font: {
                                size: 8
                            }

                        }

                    }

                }

            }

        }
    );


    /* =========================
       ATTENDANCE CHART
    ========================= */

    const attendanceCanvas =
        document.getElementById("attendanceChart");

    new Chart(
        attendanceCanvas,
        {
            type: "line",

            data: {

                labels: [
                    "Mon",
                    "Tue",
                    "Wed",
                    "Thu",
                    "Fri",
                    "Sat"
                ],

                datasets: [

                    {
                        label: "Attendance",

                        data: [
                            92,
                            95,
                            93,
                            97,
                            94,
                            96
                        ],

                        borderColor: "#16a34a",

                        backgroundColor:
                            "rgba(22, 163, 74, 0.08)",

                        borderWidth: 2,

                        fill: true,

                        tension: .4,

                        pointRadius: 3,

                        pointHoverRadius: 6
                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    }

                },

                scales: {

                    y: {

                        min: 80,

                        max: 100,

                        grid: {
                            color: "#f0f2f5"
                        },

                        ticks: {

                            color: "#98a2b3",

                            font: {
                                size: 8
                            },

                            callback: function (value) {

                                return value + "%";

                            }

                        }

                    },

                    x: {

                        grid: {
                            display: false
                        },

                        ticks: {

                            color: "#98a2b3",

                            font: {
                                size: 8
                            }

                        }

                    }

                }

            }

        }
    );


    /* =========================
       CLASS FILTER
    ========================= */

    const classFilter =
        document.getElementById("classFilter");

    classFilter.addEventListener(
        "change",
        function () {

            const selected = this.value;

            if (selected === "jss3") {

                performanceChart.data.labels = [
                    "Mathematics",
                    "English",
                    "Science",
                    "ICT"
                ];

                performanceChart.data.datasets[0].data = [
                    84,
                    79,
                    87,
                    91
                ];

            }

            else if (selected === "jss2") {

                performanceChart.data.labels = [
                    "Mathematics",
                    "English",
                    "Science",
                    "ICT"
                ];

                performanceChart.data.datasets[0].data = [
                    76,
                    82,
                    74,
                    80
                ];

            }

            else if (selected === "jss1") {

                performanceChart.data.labels = [
                    "Mathematics",
                    "English",
                    "Science",
                    "ICT"
                ];

                performanceChart.data.datasets[0].data = [
                    79,
                    84,
                    81,
                    77
                ];

            }

            else {

                performanceChart.data.labels = [
                    "JSS 3A",
                    "JSS 2B",
                    "JSS 1A",
                    "JSS 3B"
                ];

                performanceChart.data.datasets[0].data = [
                    82,
                    76,
                    79,
                    85
                ];

            }

            performanceChart.update();

        }
    );


    /* =========================
       STUDENT SEARCH
    ========================= */

    const searchInput =
        document.getElementById("searchInput");

    const studentRows =
        document.querySelectorAll(
            "#studentTable tbody tr"
        );

    searchInput.addEventListener(
        "input",
        function () {

            const search =
                this.value.toLowerCase().trim();

            studentRows.forEach(function (row) {

                const text =
                    row.textContent.toLowerCase();

                if (text.includes(search)) {

                    row.style.display = "";

                } else {

                    row.style.display = "none";

                }

            });

        }
    );


    /* =========================
       MOBILE SIDEBAR
    ========================= */

    const menuBtn =
        document.getElementById("menuBtn");

    const sidebar =
        document.getElementById("sidebar");

    menuBtn.addEventListener(
        "click",
        function () {

            sidebar.classList.toggle("show");

        }
    );


    /* =========================
       ACTIVE SIDEBAR
    ========================= */

    const navLinks =
        document.querySelectorAll(".nav-link");

    navLinks.forEach(function (link) {

        link.addEventListener(
            "click",
            function () {

                navLinks.forEach(function (item) {

                    item.classList.remove("active");

                });

                this.classList.add("active");

            }
        );

    });


    /* =========================
       CREATE ASSIGNMENT BUTTON
    ========================= */

    const createAssignment =
        document.querySelector(".primary-btn");

    if (createAssignment) {

        createAssignment.addEventListener(
            "click",
            function () {

                alert(
                    "Open the Create Assignment page."
                );

            }
        );

    }

});
```
