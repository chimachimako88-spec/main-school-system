document.addEventListener("DOMContentLoaded", function () {

    // ==============================
    // ELEMENTS
    // ==============================

    const searchInput = document.querySelector(".search");
    const statusFilter = document.querySelector(".filter");
    const tableBody = document.querySelector("table tbody");

    const rows = Array.from(tableBody.querySelectorAll("tr"));

    const statCards = document.querySelectorAll(".stat-card h2");

    // Pagination
    const paginationText = document.querySelector(".pagination span");
    const paginationLinks = document.querySelectorAll(".pages a");

    // Number of rows per page
    const rowsPerPage = 5;

    let currentPage = 1;

    // ==============================
    // SEARCH + FILTER
    // ==============================

    function filterAnnouncements() {

        const searchValue = searchInput.value.toLowerCase().trim();
        const statusValue = statusFilter.value.toLowerCase();

        let visibleRows = [];

        rows.forEach(function (row) {

            const announcementText = row
                .querySelector("td:nth-child(1)")
                .innerText
                .toLowerCase();

            const audienceText = row
                .querySelector("td:nth-child(2)")
                .innerText
                .toLowerCase();

            const statusText = row
                .querySelector(".badge")
                .innerText
                .toLowerCase();

            const matchesSearch =
                announcementText.includes(searchValue) ||
                audienceText.includes(searchValue);

            const matchesStatus =
                statusValue === "all status" ||
                statusText === statusValue;

            if (matchesSearch && matchesStatus) {
                visibleRows.push(row);
            }
        });

        // Reset page after filtering
        currentPage = 1;

        displayRows(visibleRows);
        updatePagination(visibleRows);
    }


    // ==============================
    // DISPLAY ROWS
    // ==============================

    function displayRows(filteredRows) {

        // Hide all rows first
        rows.forEach(function (row) {
            row.style.display = "none";
        });

        const start =
            (currentPage - 1) * rowsPerPage;

        const end =
            start + rowsPerPage;

        const pageRows =
            filteredRows.slice(start, end);

        pageRows.forEach(function (row) {
            row.style.display = "";
        });
    }


    // ==============================
    // PAGINATION
    // ==============================

    function updatePagination(filteredRows) {

        const total = filteredRows.length;

        const start =
            total === 0
                ? 0
                : (currentPage - 1) * rowsPerPage + 1;

        const end =
            Math.min(
                currentPage * rowsPerPage,
                total
            );

        if (paginationText) {

            paginationText.textContent =
                `Showing ${start}–${end} of ${total} announcements`;
        }

        updatePaginationButtons(filteredRows);
    }


    function updatePaginationButtons(filteredRows) {

        const totalPages =
            Math.ceil(filteredRows.length / rowsPerPage);

        paginationLinks.forEach(function (link) {

            const text =
                link.textContent.trim().toLowerCase();

            // Previous
            if (text === "previous") {

                link.style.pointerEvents =
                    currentPage === 1
                        ? "none"
                        : "auto";

                link.style.opacity =
                    currentPage === 1
                        ? "0.5"
                        : "1";
            }

            // Next
            else if (text === "next") {

                link.style.pointerEvents =
                    currentPage >= totalPages
                        ? "none"
                        : "auto";

                link.style.opacity =
                    currentPage >= totalPages
                        ? "0.5"
                        : "1";
            }
        });

        // Remove old page numbers
        paginationLinks.forEach(function (link) {

            const text =
                link.textContent.trim();

            if (
                text !== "Previous" &&
                text !== "Next"
            ) {
                link.remove();
            }
        });

        const pagesContainer =
            document.querySelector(".pages");

        const nextButton =
            Array.from(
                pagesContainer.querySelectorAll("a")
            ).find(function (link) {
                return link.textContent.trim() === "Next";
            });

        // Create page numbers
        for (let i = 1; i <= totalPages; i++) {

            const pageLink =
                document.createElement("a");

            pageLink.href = "#";
            pageLink.textContent = i;

            if (i === currentPage) {
                pageLink.classList.add("active");
            }

            pageLink.addEventListener("click", function (event) {

                event.preventDefault();

                currentPage = i;

                displayRows(filteredRows);
                updatePagination(filteredRows);
            });

            pagesContainer.insertBefore(
                pageLink,
                nextButton
            );
        }

        // Previous button
        const previousButton =
            Array.from(
                pagesContainer.querySelectorAll("a")
            ).find(function (link) {
                return link.textContent.trim() === "Previous";
            });

        if (previousButton) {

            previousButton.onclick = function (event) {

                event.preventDefault();

                if (currentPage > 1) {

                    currentPage--;

                    displayRows(filteredRows);
                    updatePagination(filteredRows);
                }
            };
        }

        // Next button
        if (nextButton) {

            nextButton.onclick = function (event) {

                event.preventDefault();

                if (currentPage < totalPages) {

                    currentPage++;

                    displayRows(filteredRows);
                    updatePagination(filteredRows);
                }
            };
        }
    }


    // ==============================
    // DELETE ANNOUNCEMENT
    // ==============================

    function setupDeleteButtons() {

        const deleteButtons =
            document.querySelectorAll(".delete");

        deleteButtons.forEach(function (button) {

            button.addEventListener("click", function (event) {

                event.preventDefault();

                const row =
                    button.closest("tr");

                const title =
                    row.querySelector("strong").innerText;

                const confirmed =
                    confirm(
                        `Are you sure you want to delete "${title}"?`
                    );

                if (!confirmed) {
                    return;
                }

                // Remove row
                row.remove();

                // Recalculate rows
                const index =
                    rows.indexOf(row);

                if (index !== -1) {
                    rows.splice(index, 1);
                }

                // Refresh
                filterAnnouncements();

                updateStatistics();

                alert("Announcement deleted successfully.");
            });
        });
    }


    // ==============================
    // STATISTICS
    // ==============================

    function updateStatistics() {

        const allRows =
            Array.from(
                tableBody.querySelectorAll("tr")
            );

        let published = 0;
        let drafts = 0;
        let expired = 0;

        allRows.forEach(function (row) {

            const badge =
                row.querySelector(".badge");

            if (!badge) return;

            const status =
                badge.innerText
                    .trim()
                    .toLowerCase();

            if (status === "published") {
                published++;
            }

            if (status === "draft") {
                drafts++;
            }

            if (status === "expired") {
                expired++;
            }
        });

        const total =
            allRows.length;

        if (statCards[0]) {
            statCards[0].textContent = total;
        }

        if (statCards[1]) {
            statCards[1].textContent = published;
        }

        if (statCards[2]) {
            statCards[2].textContent = drafts;
        }

        if (statCards[3]) {
            statCards[3].textContent = expired;
        }
    }


    // ==============================
    // VIEW BUTTONS
    // ==============================

    function setupViewButtons() {

        const viewButtons =
            document.querySelectorAll(".view");

        viewButtons.forEach(function (button) {

            button.addEventListener("click", function (event) {

                event.preventDefault();

                const row =
                    button.closest("tr");

                const title =
                    row.querySelector("strong").innerText;

                const description =
                    row.querySelector("small").innerText;

                const audience =
                    row.querySelector("td:nth-child(2)").innerText;

                const publishedDate =
                    row.querySelector("td:nth-child(3)").innerText;

                const expiryDate =
                    row.querySelector("td:nth-child(4)").innerText;

                const status =
                    row.querySelector(".badge").innerText;

                // Store selected announcement
                const announcement = {
                    title: title,
                    description: description,
                    audience: audience,
                    publishedDate: publishedDate,
                    expiryDate: expiryDate,
                    status: status
                };

                sessionStorage.setItem(
                    "selectedAnnouncement",
                    JSON.stringify(announcement)
                );

                // Go to show page
                window.location.href = "show.html";
            });
        });
    }


    // ==============================
    // EDIT BUTTONS
    // ==============================

    function setupEditButtons() {

        const editButtons =
            document.querySelectorAll(".edit");

        editButtons.forEach(function (button) {

            button.addEventListener("click", function (event) {

                event.preventDefault();

                const row =
                    button.closest("tr");

                const announcement = {

                    title:
                        row.querySelector("strong").innerText,

                    description:
                        row.querySelector("small").innerText,

                    audience:
                        row.querySelector("td:nth-child(2)").innerText,

                    publishedDate:
                        row.querySelector("td:nth-child(3)").innerText,

                    expiryDate:
                        row.querySelector("td:nth-child(4)").innerText,

                    status:
                        row.querySelector(".badge").innerText
                };

                sessionStorage.setItem(
                    "editAnnouncement",
                    JSON.stringify(announcement)
                );

                window.location.href = "edit.html";
            });
        });
    }


    // ==============================
    // CREATE BUTTON
    // ==============================

    const createButton =
        document.querySelector(".btn-primary");

    if (createButton) {

        createButton.addEventListener("click", function () {

            // Clear previous temporary data
            sessionStorage.removeItem(
                "editAnnouncement"
            );

            sessionStorage.removeItem(
                "selectedAnnouncement"
            );
        });
    }


    // ==============================
    // SEARCH EVENT
    // ==============================

    if (searchInput) {

        searchInput.addEventListener(
            "input",
            filterAnnouncements
        );
    }


    // ==============================
    // FILTER EVENT
    // ==============================

    if (statusFilter) {

        statusFilter.addEventListener(
            "change",
            filterAnnouncements
        );
    }


    // ==============================
    // INITIALIZE
    // ==============================

    setupDeleteButtons();

    setupViewButtons();

    setupEditButtons();

    updateStatistics();

    filterAnnouncements();

});