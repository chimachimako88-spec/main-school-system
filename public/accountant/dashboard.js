
document.addEventListener("DOMContentLoaded", function () {

    /* =========================
       INCOME & EXPENSE CHART
    ========================= */

    const incomeExpenseCanvas =
        document.getElementById("incomeExpenseChart");

    const incomeExpenseChart = new Chart(incomeExpenseCanvas, {

        type: "line",

        data: {
            labels: [
                "Jan",
                "Feb",
                "Mar",
                "Apr",
                "May",
                "Jun",
                "Jul",
                "Aug",
                "Sep"
            ],

            datasets: [

                {
                    label: "Income",

                    data: [
                        850000,
                        1100000,
                        1250000,
                        1050000,
                        1450000,
                        1300000,
                        1550000,
                        1700000,
                        1850000
                    ],

                    borderWidth: 2,

                    borderColor: "#2563eb",

                    backgroundColor: "rgba(37, 99, 235, 0.08)",

                    fill: true,

                    tension: 0.4,

                    pointRadius: 3,

                    pointHoverRadius: 6
                },

                {
                    label: "Expenses",

                    data: [
                        420000,
                        510000,
                        460000,
                        580000,
                        520000,
                        610000,
                        470000,
                        550000,
                        600000
                    ],

                    borderWidth: 2,

                    borderColor: "#f04438",

                    backgroundColor: "rgba(240, 68, 56, 0.05)",

                    fill: true,

                    tension: 0.4,

                    pointRadius: 3,

                    pointHoverRadius: 6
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
                    display: false
                },

                tooltip: {
                    backgroundColor: "#172033",
                    padding: 12,

                    callbacks: {
                        label: function (context) {

                            return context.dataset.label +
                                ": ₦" +
                                context.raw.toLocaleString();

                        }
                    }
                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    grid: {
                        color: "#f0f2f5"
                    },

                    ticks: {

                        color: "#98a2b3",

                        font: {
                            size: 9
                        },

                        callback: function (value) {

                            if (value >= 1000000) {
                                return "₦" +
                                    (value / 1000000) +
                                    "M";
                            }

                            return "₦" +
                                (value / 1000) +
                                "K";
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
                            size: 9
                        }
                    }
                }

            }
        }

    });


    /* =========================
       EXPENSE DONUT
    ========================= */

    const expenseCanvas =
        document.getElementById("expenseChart");

    new Chart(expenseCanvas, {

        type: "doughnut",

        data: {

            labels: [
                "Staff Salaries",
                "Utilities",
                "School Supplies",
                "Maintenance"
            ],

            datasets: [

                {
                    data: [
                        42,
                        21,
                        19,
                        18
                    ],

                    backgroundColor: [
                        "#2563eb",
                        "#16a34a",
                        "#f59e0b",
                        "#7c3aed"
                    ],

                    borderWidth: 0,

                    hoverOffset: 5
                }

            ]
        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            cutout: "72%",

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {
                    callbacks: {

                        label: function (context) {

                            return context.label +
                                ": " +
                                context.raw +
                                "%";

                        }

                    }
                }

            }
        }

    });


    /* =========================
       FEE COLLECTION BAR CHART
    ========================= */

    const feeCanvas =
        document.getElementById("feeChart");

    new Chart(feeCanvas, {

        type: "bar",

        data: {

            labels: [
                "Tuition",
                "Registration",
                "Examination",
                "Transport",
                "ICT",
                "Sports",
                "Uniform"
            ],

            datasets: [

                {
                    label: "Collected",

                    data: [
                        5200000,
                        1450000,
                        920000,
                        680000,
                        540000,
                        380000,
                        290000
                    ],

                    backgroundColor: "#2563eb",

                    borderRadius: 5,

                    barThickness: 18
                }

            ]

        },

        options: {

            indexAxis: "y",

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    callbacks: {

                        label: function (context) {

                            return "Collected: ₦" +
                                context.raw.toLocaleString();

                        }

                    }

                }

            },

            scales: {

                x: {

                    beginAtZero: true,

                    grid: {
                        color: "#f0f2f5"
                    },

                    ticks: {

                        color: "#98a2b3",

                        font: {
                            size: 9
                        },

                        callback: function (value) {

                            if (value >= 1000000) {
                                return "₦" +
                                    value / 1000000 +
                                    "M";
                            }

                            return "₦" +
                                value / 1000 +
                                "K";
                        }

                    }

                },

                y: {

                    grid: {
                        display: false
                    },

                    ticks: {
                        color: "#667085",
                        font: {
                            size: 9
                        }
                    }

                }

            }

        }

    });


    /* =========================
       PERIOD FILTER
    ========================= */

    const periodSelect =
        document.getElementById("periodSelect");

    periodSelect.addEventListener("change", function () {

        const selectedPeriod = this.value;

        if (selectedPeriod === "month") {

            incomeExpenseChart.data.labels = [
                "Jan",
                "Feb",
                "Mar",
                "Apr",
                "May",
                "Jun",
                "Jul",
                "Aug",
                "Sep"
            ];

        }

        if (selectedPeriod === "quarter") {

            incomeExpenseChart.data.labels = [
                "Q1",
                "Q2",
                "Q3",
                "Q4"
            ];

            incomeExpenseChart.data.datasets[0].data = [
                3200000,
                3900000,
                5100000,
                0
            ];

            incomeExpenseChart.data.datasets[1].data = [
                1300000,
                1700000,
                1580000,
                0
            ];
        }

        if (selectedPeriod === "year") {

            incomeExpenseChart.data.labels = [
                "2022",
                "2023",
                "2024",
                "2025",
                "2026"
            ];

            incomeExpenseChart.data.datasets[0].data = [
                8200000,
                9500000,
                10800000,
                11600000,
                12450000
            ];

            incomeExpenseChart.data.datasets[1].data = [
                3600000,
                3900000,
                4100000,
                4050000,
                4280000
            ];
        }

        if (selectedPeriod === "month") {

            incomeExpenseChart.data.datasets[0].data = [
                850000,
                1100000,
                1250000,
                1050000,
                1450000,
                1300000,
                1550000,
                1700000,
                1850000
            ];

            incomeExpenseChart.data.datasets[1].data = [
                420000,
                510000,
                460000,
                580000,
                520000,
                610000,
                470000,
                550000,
                600000
            ];
        }

        incomeExpenseChart.update();

    });


    /* =========================
       TRANSACTION SEARCH
    ========================= */

    const globalSearch =
        document.getElementById("globalSearch");

    const rows =
        document.querySelectorAll(
            "#transactionsTable tbody tr"
        );

    globalSearch.addEventListener("input", function () {

        const searchValue =
            this.value.toLowerCase().trim();

        rows.forEach(function (row) {

            const text =
                row.textContent.toLowerCase();

            if (text.includes(searchValue)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }

        });

    });


    /* =========================
       MARK UPDATES AS READ
    ========================= */

    const markRead =
        document.getElementById("markRead");

    markRead.addEventListener("click", function () {

        const unread =
            document.querySelectorAll(
                ".update-item.unread"
            );

        unread.forEach(function (item) {

            item.classList.remove("unread");

        });

        this.textContent = "All updates read";

        this.style.color = "#667085";

    });


    /* =========================
       MOBILE SIDEBAR
    ========================= */

    const menuButton =
        document.getElementById("menuButton");

    const sidebar =
        document.getElementById("sidebar");

    menuButton.addEventListener("click", function () {

        sidebar.classList.toggle("show");

    });


    /* =========================
       EXPORT / PRINT
    ========================= */

    const exportButton =
        document.getElementById("exportBtn");

    exportButton.addEventListener("click", function () {

        window.print();

    });


    /* =========================
       SIDEBAR ACTIVE LINK
    ========================= */

    const navLinks =
        document.querySelectorAll(".nav-link");

    navLinks.forEach(function (link) {

        link.addEventListener("click", function () {

            navLinks.forEach(function (item) {
                item.classList.remove("active");
            });

            this.classList.add("active");

        });

    });

});
