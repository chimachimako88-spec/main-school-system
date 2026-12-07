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
            type: "line",

            data: {
                labels: [
                    "1st Term",
                    "2nd Term",
                    "3rd Term",
                    "Current"
                ],

                datasets: [

                    {
                        label: "Chimako Chima",

                        data: [
                            74,
                            79,
                            84,
                            88
                        ],

                        borderColor: "#2563eb",

                        backgroundColor:
                            "rgba(37, 99, 235, 0.08)",

                        borderWidth: 2,

                        fill: true,

                        tension: 0.4,

                        pointRadius: 4
                    },

                    {
                        label: "Chidera Chima",

                        data: [
                            80,
                            83,
                            86,
                            89
                        ],

                        borderColor: "#7c3aed",

                        backgroundColor:
                            "rgba(124, 58, 237, 0.04)",

                        borderWidth: 2,

                        fill: true,

                        tension: 0.4,

                        pointRadius: 4
                    }

                ]
            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                interaction: {
                    mode: "index",
                    intersect: false
                },

                plugins: {

                    legend: {
                        position: "bottom",

                        labels: {
                            usePointStyle: true,
                            boxWidth: 7,
                            font: {
                                size: 9
                            }
                        }
                    },

                    tooltip: {
                        callbacks: {

                            label: function (context) {

                                return context.dataset.label +
                                    ": " +
                                    context.raw +
                                    "%";

                            }

                        }
                    }

                },

                scales: {

                    y: {

                        min: 50,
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
       ATTENDANCE DONUT
    ========================= */

    const attendanceCanvas =
        document.getElementById("attendanceChart");

    new Chart(attendanceCanvas, {

        type: "doughnut",

        data: {

            labels: [
                "Present",
                "Absent"
            ],

            datasets: [

                {
                    data: [
                        95.5,
                        4.5
                    ],

                    backgroundColor: [
                        "#2563eb",
                        "#e4e7ec"
                    ],

                    borderWidth: 0,

                    hoverOffset: 4
                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            cutout: "76%",

            plugins: {

                legend: {
                    display: false
                }

            }

        }

    });


    /* =========================
       PERFORMANCE FILTER
    ========================= */

    const performanceFilter =
        document.getElementById("performanceFilter");

    performanceFilter.addEventListener(
        "change",
        function () {

            const selected = this.value;

            if (selected === "Chimako Chima") {

                performanceChart.data.datasets[0].hidden = false;
                performanceChart.data.datasets[1].hidden = true;

            }

            else if (selected === "Chidera Chima") {

                performanceChart.data.datasets[0].hidden = true;
                performanceChart.data.datasets[1].hidden = false;

            }

            else {

                performanceChart.data.datasets[0].hidden = false;
                performanceChart.data.datasets[1].hidden = false;

            }

            performanceChart.update();

        }
    );


    /* =========================
       GLOBAL SEARCH
    ========================= */

    const searchInput =
        document.getElementById("searchInput");

    const assignmentRows =
        document.querySelectorAll(
            "#assignmentTable tbody tr"
        );

    searchInput.addEventListener(
        "input",
        function () {

            const value =
                this.value.toLowerCase().trim();

            assignmentRows.forEach(function (row) {

                const text =
                    row.textContent.toLowerCase();

                row.style.display =
                    text.includes(value)
                        ? ""
                        : "none";

            });

        }
    );


    /* =========================
       MOBILE MENU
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
       ACTIVE SIDEBAR LINK
    ========================= */

    const links =
        document.querySelectorAll(".nav-link");

    links.forEach(function (link) {

        link.addEventListener(
            "click",
            function () {

                links.forEach(function (item) {
                    item.classList.remove("active");
                });

                this.classList.add("active");

            }
        );

    });


    /* =========================
       CHILD CARD SELECTION
    ========================= */

    const childCards =
        document.querySelectorAll(".child-card");

    childCards.forEach(function (card) {

        card.addEventListener(
            "click",
            function () {

                childCards.forEach(function (item) {
                    item.classList.remove("selected");
                });

                this.classList.add("selected");

            }
        );

    });


    /* =========================
       CURRENT DATE
    ========================= */

    const currentDate =
        document.getElementById("currentDate");

    const today = new Date();

    currentDate.textContent =
        today.toLocaleDateString(
            "en-US",
            {
                year: "numeric",
                month: "long",
                day: "numeric"
            }
        );

});
```
