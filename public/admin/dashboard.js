/* =========================================
   SCHOOL MANAGEMENT DASHBOARD JAVASCRIPT
========================================= */


/* =========================================
   MOBILE SIDEBAR
========================================= */

const mobileMenu =
    document.getElementById("mobileMenu");

const navBar =
    document.getElementById("navBar");


mobileMenu.addEventListener("click", () => {

    navBar.classList.toggle("show");

});


/* =========================================
   ACTIVE SIDEBAR LINK
========================================= */

const navLinks =
    document.querySelectorAll(".nav-link");


navLinks.forEach(link => {

    link.addEventListener("click", function () {

        navLinks.forEach(item => {

            item.classList.remove("active");

        });

        this.classList.add("active");

    });

});


/* =========================================
   CURRENT DATE
========================================= */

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


/* =========================================
   ANIMATED COUNTERS
========================================= */

const counters =
    document.querySelectorAll(".counter");


function animateCounter(counter) {

    const target =
        Number(counter.dataset.target);

    let current = 0;

    const duration = 1200;

    const increment =
        target / (duration / 16);


    function update() {

        current += increment;


        if (current >= target) {

            current = target;

        }


        counter.textContent =
            Math.floor(current)
                .toLocaleString();


        if (current < target) {

            requestAnimationFrame(update);

        }

    }


    update();

}


counters.forEach(counter => {

    animateCounter(counter);

});


/* =========================================
   SEARCH
========================================= */

const search =
    document.getElementById("topSearch");


search.addEventListener("input", function () {

    const value =
        this.value.toLowerCase().trim();


    const rows =
        document.querySelectorAll(
            "tbody tr"
        );


    rows.forEach(row => {

        const text =
            row.textContent.toLowerCase();


        if (text.includes(value)) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

});


/* =========================================
   DAILY FINANCE CHART
========================================= */

const financeCanvas =
    document.getElementById("financeChart");


const financeCtx =
    financeCanvas.getContext("2d");


function resizeCanvas(canvas, ctx) {

    const rect =
        canvas.getBoundingClientRect();

    const ratio =
        window.devicePixelRatio || 1;

    canvas.width =
        rect.width * ratio;

    canvas.height =
        rect.height * ratio;

    ctx.scale(ratio, ratio);

    return {
        width: rect.width,
        height: rect.height
    };

}


/* Daily financial data */

let dailyIncome = [
    280000,
    420000,
    350000,
    510000,
    485000,
    390000,
    450000
];


let dailyExpenses = [
    140000,
    160000,
    180000,
    210000,
    175000,
    150000,
    165000
];


let days = [
    "Mon",
    "Tue",
    "Wed",
    "Thu",
    "Fri",
    "Sat",
    "Sun"
];


function drawFinanceChart() {

    const size =
        resizeCanvas(
            financeCanvas,
            financeCtx
        );


    const width =
        size.width;

    const height =
        size.height;


    const paddingLeft = 55;
    const paddingRight = 20;
    const paddingTop = 20;
    const paddingBottom = 35;


    const chartWidth =
        width -
        paddingLeft -
        paddingRight;


    const chartHeight =
        height -
        paddingTop -
        paddingBottom;


    financeCtx.clearRect(
        0,
        0,
        width,
        height
    );


    const maxValue =
        600000;


    /* Grid */

    financeCtx.font =
        "10px Arial";

    financeCtx.fillStyle =
        "#8b95a7";

    financeCtx.strokeStyle =
        "#edf0f4";

    financeCtx.lineWidth = 1;


    for (
        let i = 0;
        i <= 5;
        i++
    ) {

        const y =
            paddingTop +
            (chartHeight / 5) * i;


        financeCtx.beginPath();

        financeCtx.moveTo(
            paddingLeft,
            y
        );

        financeCtx.lineTo(
            width - paddingRight,
            y
        );

        financeCtx.stroke();


        const value =
            maxValue -
            (maxValue / 5) * i;


        financeCtx.fillText(
            "₦" +
            (value / 1000) +
            "k",
            8,
            y + 4
        );

    }


    /* X labels */

    days.forEach(
        (day, index) => {

            const x =
                paddingLeft +
                index *
                (chartWidth /
                    (days.length - 1));


            financeCtx.fillText(
                day,
                x - 9,
                height - 10
            );

        }
    );


    /* Convert value to coordinate */

    function getX(index) {

        return (
            paddingLeft +
            index *
            (chartWidth /
                (days.length - 1))
        );

    }


    function getY(value) {

        return (
            paddingTop +
            chartHeight -
            (value / maxValue) *
            chartHeight
        );

    }


    /* Income area */

    financeCtx.beginPath();

    financeCtx.moveTo(
        getX(0),
        getY(dailyIncome[0])
    );


    dailyIncome.forEach(
        (value, index) => {

            financeCtx.lineTo(
                getX(index),
                getY(value)
            );

        }
    );


    financeCtx.lineTo(
        getX(dailyIncome.length - 1),
        paddingTop + chartHeight
    );


    financeCtx.lineTo(
        getX(0),
        paddingTop + chartHeight
    );


    financeCtx.closePath();


    financeCtx.fillStyle =
        "rgba(22, 163, 74, 0.08)";

    financeCtx.fill();


    /* Income line */

    financeCtx.beginPath();

    dailyIncome.forEach(
        (value, index) => {

            const x =
                getX(index);

            const y =
                getY(value);


            if (index === 0) {

                financeCtx.moveTo(
                    x,
                    y
                );

            } else {

                financeCtx.lineTo(
                    x,
                    y
                );

            }

        }
    );


    financeCtx.strokeStyle =
        "#16a34a";

    financeCtx.lineWidth = 3;

    financeCtx.stroke();


    /* Income points */

    dailyIncome.forEach(
        (value, index) => {

            financeCtx.beginPath();

            financeCtx.arc(
                getX(index),
                getY(value),
                4,
                0,
                Math.PI * 2
            );

            financeCtx.fillStyle =
                "#16a34a";

            financeCtx.fill();

        }
    );


    /* Expense line */

    financeCtx.beginPath();


    dailyExpenses.forEach(
        (value, index) => {

            const x =
                getX(index);

            const y =
                getY(value);


            if (index === 0) {

                financeCtx.moveTo(
                    x,
                    y
                );

            } else {

                financeCtx.lineTo(
                    x,
                    y
                );

            }

        }
    );


    financeCtx.strokeStyle =
        "#ef4444";

    financeCtx.lineWidth = 3;

    financeCtx.stroke();


    /* Expense points */

    dailyExpenses.forEach(
        (value, index) => {

            financeCtx.beginPath();

            financeCtx.arc(
                getX(index),
                getY(value),
                4,
                0,
                Math.PI * 2
            );

            financeCtx.fillStyle =
                "#ef4444";

            financeCtx.fill();

        }
    );

}


/* Draw chart */

drawFinanceChart();


/* Redraw when screen changes */

window.addEventListener(
    "resize",
    drawFinanceChart
);


/* =========================================
   MONTHLY CHART
========================================= */

const monthlyCanvas =
    document.getElementById(
        "monthlyChart"
    );


const monthlyCtx =
    monthlyCanvas.getContext("2d");


const months = [
    "Jan",
    "Feb",
    "Mar",
    "Apr",
    "May",
    "Jun",
    "Jul",
    "Aug",
    "Sep",
    "Oct",
    "Nov",
    "Dec"
];


const monthlyIncome = [
    850000,
    1100000,
    1250000,
    980000,
    1450000,
    1700000,
    1250000,
    1600000,
    2100000,
    1750000,
    1900000,
    2200000
];


const monthlyExpenses = [
    320000,
    410000,
    450000,
    390000,
    520000,
    580000,
    460000,
    510000,
    610000,
    540000,
    590000,
    620000
];


function drawMonthlyChart() {

    const size =
        resizeCanvas(
            monthlyCanvas,
            monthlyCtx
        );


    const width =
        size.width;

    const height =
        size.height;


    const paddingLeft = 55;
    const paddingRight = 20;
    const paddingTop = 20;
    const paddingBottom = 40;


    const chartWidth =
        width -
        paddingLeft -
        paddingRight;


    const chartHeight =
        height -
        paddingTop -
        paddingBottom;


    monthlyCtx.clearRect(
        0,
        0,
        width,
        height
    );


    const maxValue =
        2500000;


    /* Horizontal grid */

    monthlyCtx.font =
        "10px Arial";

    monthlyCtx.fillStyle =
        "#8b95a7";

    monthlyCtx.strokeStyle =
        "#edf0f4";


    for (
        let i = 0;
        i <= 5;
        i++
    ) {

        const y =
            paddingTop +
            (chartHeight / 5) * i;


        monthlyCtx.beginPath();

        monthlyCtx.moveTo(
            paddingLeft,
            y
        );

        monthlyCtx.lineTo(
            width - paddingRight,
            y
        );

        monthlyCtx.stroke();


        const value =
            maxValue -
            (maxValue / 5) * i;


        monthlyCtx.fillText(
            "₦" +
            (value / 1000000).toFixed(1) +
            "M",
            10,
            y + 4
        );

    }


    function getX(index) {

        return (
            paddingLeft +
            index *
            (chartWidth /
                (months.length - 1))
        );

    }


    function getY(value) {

        return (
            paddingTop +
            chartHeight -
            (value / maxValue) *
            chartHeight
        );

    }


    /* Month labels */

    months.forEach(
        (month, index) => {

            monthlyCtx.fillText(
                month,
                getX(index) - 9,
                height - 12
            );

        }
    );


    /* Income area */

    monthlyCtx.beginPath();

    monthlyIncome.forEach(
        (value, index) => {

            if (index === 0) {

                monthlyCtx.moveTo(
                    getX(index),
                    getY(value)
                );

            } else {

                monthlyCtx.lineTo(
                    getX(index),
                    getY(value)
                );

            }

        }
    );


    monthlyCtx.lineTo(
        getX(monthlyIncome.length - 1),
        paddingTop + chartHeight
    );


    monthlyCtx.lineTo(
        getX(0),
        paddingTop + chartHeight
    );


    monthlyCtx.closePath();


    monthlyCtx.fillStyle =
        "rgba(22, 163, 74, 0.07)";

    monthlyCtx.fill();


    /* Income line */

    monthlyCtx.beginPath();


    monthlyIncome.forEach(
        (value, index) => {

            if (index === 0) {

                monthlyCtx.moveTo(
                    getX(index),
                    getY(value)
                );

            } else {

                monthlyCtx.lineTo(
                    getX(index),
                    getY(value)
                );

            }

        }
    );


    monthlyCtx.strokeStyle =
        "#16a34a";

    monthlyCtx.lineWidth = 3;

    monthlyCtx.stroke();


    /* Expense line */

    monthlyCtx.beginPath();


    monthlyExpenses.forEach(
        (value, index) => {

            if (index === 0) {

                monthlyCtx.moveTo(
                    getX(index),
                    getY(value)
                );

            } else {

                monthlyCtx.lineTo(
                    getX(index),
                    getY(value)
                );

            }

        }
    );


    monthlyCtx.strokeStyle =
        "#ef4444";

    monthlyCtx.lineWidth = 3;

    monthlyCtx.stroke();


    /* Points */

    monthlyIncome.forEach(
        (value, index) => {

            monthlyCtx.beginPath();

            monthlyCtx.arc(
                getX(index),
                getY(value),
                3,
                0,
                Math.PI * 2
            );

            monthlyCtx.fillStyle =
                "#16a34a";

            monthlyCtx.fill();

        }
    );


    monthlyExpenses.forEach(
        (value, index) => {

            monthlyCtx.beginPath();

            monthlyCtx.arc(
                getX(index),
                getY(value),
                3,
                0,
                Math.PI * 2
            );

            monthlyCtx.fillStyle =
                "#ef4444";

            monthlyCtx.fill();

        }
    );

}


drawMonthlyChart();


window.addEventListener(
    "resize",
    drawMonthlyChart
);


/* =========================================
   CHART PERIOD SELECT
========================================= */

const chartPeriod =
    document.getElementById(
        "chartPeriod"
    );


chartPeriod.addEventListener(
    "change",
    function () {

        console.log(
            "Selected period:",
            this.value
        );

        /*
         * In Laravel, this can later
         * request real financial data
         * from your controller/API.
         */

    }
);


/* =========================================
   QUICK ACTION BUTTONS
========================================= */

const quickButtons =
    document.querySelectorAll(
        ".quick-actions button"
    );


quickButtons.forEach(button => {

    button.addEventListener(
        "click",
        function () {

            alert(
                "This button can be connected to your Laravel create page."
            );

        }
    );

});


/* =========================================
   NOTIFICATION BUTTON
========================================= */

const notificationButton =
    document.querySelector(
        ".notification-button"
    );


notificationButton.addEventListener(
    "click",
    function () {

        alert(
            "You have 5 new notifications."
        );

    }
);


/* =========================================
   LOGOUT
========================================= */

const logout =
    document.querySelector(
        ".logout"
    );


logout.addEventListener(
    "click",
    function (event) {

        event.preventDefault();

        const confirmLogout =
            confirm(
                "Are you sure you want to log out?"
            );


        if (confirmLogout) {

            alert(
                "Logout can now be connected to your Laravel logout route."
            );

        }

    }
);


/* =========================================
   DARK MODE HELPER
========================================= */

function enableDarkMode() {

    document.body.classList.add(
        "dark"
    );

    localStorage.setItem(
        "darkMode",
        "true"
    );

}


function disableDarkMode() {

    document.body.classList.remove(
        "dark"
    );

    localStorage.setItem(
        "darkMode",
        "false"
    );

}


function loadDarkMode() {

    const dark =
        localStorage.getItem(
            "darkMode"
        );


    if (dark === "true") {

        enableDarkMode();

    }

}


loadDarkMode();