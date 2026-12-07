```javascript
document.addEventListener("DOMContentLoaded", function () {

    /* =====================================================
       DATA
    ===================================================== */

    const STORAGE_KEY = "schoolAcademicYears";


    /* =====================================================
       GET URL ID
    ===================================================== */

    const params = new URLSearchParams(window.location.search);

    const yearId = params.get("id") || "AY-003";


    /* =====================================================
       GET DATA
    ===================================================== */

    function getYears() {

        return JSON.parse(
            localStorage.getItem(STORAGE_KEY)
        ) || [];

    }


    /* =====================================================
       FORMAT DATE
    ===================================================== */

    function formatDate(date) {

        if (!date) {
            return "—";
        }

        return new Date(date).toLocaleDateString(
            "en-GB",
            {
                day: "2-digit",
                month: "long",
                year: "numeric"
            }
        );

    }


    /* =====================================================
       LOAD ACADEMIC YEAR
    ===================================================== */

    function loadAcademicYear() {

        const years = getYears();

        const year = years.find(
            item => item.id === yearId
        );


        /*
         * If no LocalStorage data exists,
         * use the default 2026/2027 record.
         */

        if (!year) {

            loadDefaultYear();

            return;

        }


        document.getElementById(
            "academicYearName"
        ).textContent = year.name;


        document.getElementById(
            "academicYearId"
        ).textContent = year.id;


        document.getElementById(
            "detailName"
        ).textContent = year.name;


        document.getElementById(
            "startDate"
        ).textContent = formatDate(
            year.startDate
        );


        document.getElementById(
            "endDate"
        ).textContent = formatDate(
            year.endDate
        );


        document.getElementById(
            "detailId"
        ).textContent = year.id;


        document.getElementById(
            "description"
        ).textContent =
            year.description ||
            "No description has been provided for this academic year.";


        updateStatus(year);

    }


    /* =====================================================
       DEFAULT DATA
    ===================================================== */

    function loadDefaultYear() {

        const year = {

            id: "AY-003",

            name: "2026/2027",

            startDate: "2026-09-07",

            endDate: "2027-07-30",

            status: "Active",

            current: true,

            description:
                "This is the current academic session for the school. All students, teachers and administrative activities are managed under the 2026/2027 academic year."

        };


        document.getElementById(
            "academicYearName"
        ).textContent = year.name;


        document.getElementById(
            "academicYearId"
        ).textContent = year.id;


        document.getElementById(
            "detailName"
        ).textContent = year.name;


        document.getElementById(
            "startDate"
        ).textContent =
            formatDate(year.startDate);


        document.getElementById(
            "endDate"
        ).textContent =
            formatDate(year.endDate);


        document.getElementById(
            "detailId"
        ).textContent = year.id;


        document.getElementById(
            "description"
        ).textContent = year.description;


        updateStatus(year);

    }


    /* =====================================================
       UPDATE STATUS
    ===================================================== */

    function updateStatus(year) {

        const statusBadge =
            document.getElementById("statusBadge");

        const detailStatus =
            document.getElementById("detailStatus");

        const currentBadge =
            document.getElementById("currentBadge");

        const detailCurrent =
            document.getElementById("detailCurrent");

        const statusCardTitle =
            document.querySelector(".status-card h3");

        const statusCardText =
            document.querySelector(".status-card p");

        const activateButton =
            document.getElementById("activateButton");


        /* STATUS */

        statusBadge.textContent =
            year.status;

        detailStatus.textContent =
            year.status;


        statusBadge.className =
            "badge " +
            (
                year.status === "Active"
                    ? "active"
                    : "inactive"
            );


        detailStatus.className =
            "badge " +
            (
                year.status === "Active"
                    ? "active"
                    : "inactive"
            );


        /* CURRENT */

        if (year.current) {

            currentBadge.textContent =
                "Current";

            detailCurrent.textContent =
                "Current";

            currentBadge.className =
                "badge current";

            detailCurrent.className =
                "badge current";

            activateButton.innerHTML = `
                <span class="material-icons-outlined">
                    check_circle
                </span>

                Current Academic Year
            `;

            activateButton.disabled = true;

            statusCardTitle.textContent =
                "Academic Year Active";

            statusCardText.textContent =
                "This is currently the active academic session for the school.";

        } else {

            currentBadge.textContent =
                "Previous";

            detailCurrent.textContent =
                "No";

            currentBadge.className =
                "badge inactive";

            detailCurrent.className =
                "badge inactive";

            activateButton.innerHTML = `
                <span class="material-icons-outlined">
                    toggle_on
                </span>

                Set as Current
            `;

            activateButton.disabled = false;

            statusCardTitle.textContent =
                "Previous Academic Year";

            statusCardText.textContent =
                "This academic year is not currently selected as the active session.";

        }

    }


    /* =====================================================
       SET AS CURRENT
    ===================================================== */

    const activateButton =
        document.getElementById("activateButton");


    activateButton.addEventListener(
        "click",
        function () {

            const years = getYears();

            const selectedYear =
                years.find(
                    year => year.id === yearId
                );


            if (!selectedYear) {

                alert(
                    "Academic year data was not found."
                );

                return;

            }


            if (selectedYear.current) {

                alert(
                    "This academic year is already current."
                );

                return;

            }


            const confirmCurrent =
                confirm(
                    `Set ${selectedYear.name} as the current academic year?`
                );


            if (!confirmCurrent) {

                return;

            }


            /*
             * Only one academic year
             * can be current.
             */

            years.forEach(
                year => {

                    year.current = false;

                }
            );


            selectedYear.current = true;

            selectedYear.status = "Active";


            localStorage.setItem(
                STORAGE_KEY,
                JSON.stringify(years)
            );


            alert(
                `${selectedYear.name} is now the current academic year.`
            );


            loadAcademicYear();

        }
    );


    /* =====================================================
       DELETE
    ===================================================== */

    const deleteButton =
        document.getElementById("deleteButton");

    const deleteModal =
        document.getElementById("deleteModal");

    const cancelDelete =
        document.getElementById("cancelDelete");

    const confirmDelete =
        document.getElementById("confirmDelete");


    /* OPEN MODAL */

    deleteButton.addEventListener(
        "click",
        function () {

            deleteModal.classList.add(
                "active"
            );

        }
    );


    /* CANCEL */

    cancelDelete.addEventListener(
        "click",
        function () {

            deleteModal.classList.remove(
                "active"
            );

        }
    );


    /* CONFIRM DELETE */

    confirmDelete.addEventListener(
        "click",
        function () {

            const years = getYears();

            const selectedYear =
                years.find(
                    year => year.id === yearId
                );


            if (selectedYear &&
                selectedYear.current) {

                alert(
                    "The current academic year cannot be deleted. Set another academic year as current first."
                );

                deleteModal.classList.remove(
                    "active"
                );

                return;

            }


            const updatedYears =
                years.filter(
                    year => year.id !== yearId
                );


            localStorage.setItem(
                STORAGE_KEY,
                JSON.stringify(updatedYears)
            );


            alert(
                "Academic year deleted successfully."
            );


            window.location.href =
                "academic-years.html";

        }
    );


    /* =====================================================
       CLOSE MODAL OUTSIDE
    ===================================================== */

    deleteModal.addEventListener(
        "click",
        function (event) {

            if (
                event.target === deleteModal
            ) {

                deleteModal.classList.remove(
                    "active"
                );

            }

        }
    );


    /* =====================================================
       ESC KEY
    ===================================================== */

    document.addEventListener(
        "keydown",
        function (event) {

            if (
                event.key === "Escape" &&
                deleteModal.classList.contains(
                    "active"
                )
            ) {

                deleteModal.classList.remove(
                    "active"
                );

            }

        }
    );


    /* =====================================================
       INITIALIZE
    ===================================================== */

    loadAcademicYear();

});
