@extends('layouts/student')

@section('title', 'Announcement')

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body {
        background: #f5f7fb;
        color: #1f2937;
    }

    .page {
        padding: 30px;
    }

    .headerr {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .headerr h1 {
        font-size: 27px;
        color: #111827;
        margin-bottom: 6px;
    }

    .headerr p {
        color: #6b7280;
        font-size: 14px;
    }

    .btn {
        text-decoration: none;
        border: none;
        cursor: pointer;
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        background: #1d4ed8;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }

    .stat-card span {
        color: #6b7280;
        font-size: 13px;
    }

    .stat-card h2 {
        margin-top: 8px;
        font-size: 25px;
    }

    .content-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
    }

    .toolbar {
        padding: 18px;
        display: flex;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid #e5e7eb;
    }

    .search {
        width: 300px;
        padding: 11px 14px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        outline: none;
    }

    .search:focus,
    .filter:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .filter {
        padding: 11px 14px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        background: white;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 16px 18px;
        text-align: left;
        border-bottom: 1px solid #eef0f3;
        font-size: 14px;
    }

    th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 12px;
        text-transform: uppercase;
    }

    td strong {
        color: #111827;
    }

    td small {
        color: #6b7280;
    }

    .badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .published {
        background: #dcfce7;
        color: #166534;
    }

    .draft {
        background: #fef3c7;
        color: #92400e;
    }

    .expired {
        background: #fee2e2;
        color: #991b1b;
    }

    .actions {
        display: flex;
        gap: 7px;
    }

    .action {
        text-decoration: none;
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        border: none;
    }

    .view {
        background: #eff6ff;
        color: #2563eb;
    }

    .edit {
        background: #fef3c7;
        color: #92400e;
    }

    .delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .action:hover {
        opacity: 0.8;
    }

    .pagination {
        padding: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #6b7280;
        font-size: 13px;
    }

    .pages {
        display: flex;
        gap: 5px;
    }

    .pages a {
        text-decoration: none;
        padding: 8px 11px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        color: #374151;
        cursor: pointer;
    }

    .pages a:hover {
        background: #f3f4f6;
    }

    .pages .active {
        background: #2563eb;
        color: white;
        border-color: #2563eb;
    }

    .pages .disabled {
        opacity: 0.5;
        pointer-events: none;
    }

    .no-results {
        text-align: center;
        padding: 35px;
        color: #6b7280;
        display: none;
    }

    /* DELETE MODAL */

    .modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .modal.show {
        display: flex;
    }

    .modal-box {
        width: 420px;
        max-width: 90%;
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
    }

    .modal-box h3 {
        color: #111827;
        margin-bottom: 10px;
        font-size: 20px;
    }

    .modal-box p {
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .cancel-btn,
    .confirm-delete {
        padding: 10px 16px;
        border-radius: 7px;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .cancel-btn {
        background: #f3f4f6;
        color: #374151;
    }

    .confirm-delete {
        background: #dc2626;
        color: white;
    }

    @media (max-width: 900px) {
        .stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .content-card {
            overflow-x: auto;
        }

        table {
            min-width: 900px;
        }
    }

    @media (max-width: 600px) {
        .page {
            padding: 18px;
        }

        .headerr {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }

        .stats {
            grid-template-columns: 1fr;
        }

        .toolbar {
            flex-direction: column;
        }

        .search {
            width: 100%;
        }

        .pagination {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
    }
</style>

@section('content')

<div class="page">

    <!-- HEADER -->
    <div class="headerr">

        <div>
            <h1>Announcements</h1>
            <p>Manage school announcements and important notices.</p>
        </div>

        <a href="create.html" class="btn btn-primary">
            + Create Announcement
        </a>

    </div>


    <!-- STATISTICS -->
    <div class="stats">

        <div class="stat-card">
            <span>Total Announcements</span>
            <h2 id="totalAnnouncements">42</h2>
        </div>

        <div class="stat-card">
            <span>Published</span>
            <h2 id="publishedAnnouncements">28</h2>
        </div>

        <div class="stat-card">
            <span>Drafts</span>
            <h2 id="draftAnnouncements">9</h2>
        </div>

        <div class="stat-card">
            <span>Expired</span>
            <h2 id="expiredAnnouncements">5</h2>
        </div>

    </div>


    <!-- TABLE CARD -->
    <div class="content-card">

        <!-- SEARCH + FILTER -->
        <div class="toolbar">

            <input
                type="text"
                id="searchAnnouncement"
                class="search"
                placeholder="Search announcements..."
            >

            <select id="statusFilter" class="filter">
                <option value="all">All Status</option>
                <option value="published">Published</option>
                <option value="draft">Draft</option>
                <option value="expired">Expired</option>
            </select>

        </div>


        <!-- TABLE -->
        <table id="announcementTable">

            <thead>

                <tr>
                    <th>Announcement</th>
                    <th>Audience</th>
                    <th>Published Date</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

            </thead>


            <tbody id="announcementBody">

                <tr>

                    <td>
                        <strong>Mid-Term Examination Schedule</strong><br>
                        <small>Important examination information</small>
                    </td>

                    <td>All Students</td>

                    <td>20 Aug 2026</td>

                    <td>30 Aug 2026</td>

                    <td>
                        <span class="badge published">
                            Published
                        </span>
                    </td>

                    <td>
                        <div class="actions">

                            <a href="show.html" class="action view">
                                View
                            </a>

                            <a href="edit.html" class="action edit">
                                Edit
                            </a>

                            <button type="button" class="action delete">
                                Delete
                            </button>

                        </div>
                    </td>

                </tr>


                <tr>

                    <td>
                        <strong>Parents Teachers Meeting</strong><br>
                        <small>Annual parents meeting notice</small>
                    </td>

                    <td>Parents</td>

                    <td>18 Aug 2026</td>

                    <td>05 Sep 2026</td>

                    <td>
                        <span class="badge published">
                            Published
                        </span>
                    </td>

                    <td>
                        <div class="actions">

                            <a href="show.html" class="action view">
                                View
                            </a>

                            <a href="edit.html" class="action edit">
                                Edit
                            </a>

                            <button type="button" class="action delete">
                                Delete
                            </button>

                        </div>
                    </td>

                </tr>


                <tr>

                    <td>
                        <strong>School Fees Payment Reminder</strong><br>
                        <small>Reminder about outstanding school fees</small>
                    </td>

                    <td>Students & Parents</td>

                    <td>25 Aug 2026</td>

                    <td>10 Sep 2026</td>

                    <td>
                        <span class="badge draft">
                            Draft
                        </span>
                    </td>

                    <td>
                        <div class="actions">

                            <a href="show.html" class="action view">
                                View
                            </a>

                            <a href="edit.html" class="action edit">
                                Edit
                            </a>

                            <button type="button" class="action delete">
                                Delete
                            </button>

                        </div>
                    </td>

                </tr>


                <tr>

                    <td>
                        <strong>New Academic Session</strong><br>
                        <small>Information about the new session</small>
                    </td>

                    <td>All Users</td>

                    <td>01 Jul 2026</td>

                    <td>15 Aug 2026</td>

                    <td>
                        <span class="badge expired">
                            Expired
                        </span>
                    </td>

                    <td>
                        <div class="actions">

                            <a href="show.html" class="action view">
                                View
                            </a>

                            <a href="edit.html" class="action edit">
                                Edit
                            </a>

                            <button type="button" class="action delete">
                                Delete
                            </button>

                        </div>
                    </td>

                </tr>

            </tbody>

        </table>


        <!-- NO RESULTS -->
        <div id="noResults" class="no-results">
            No announcements found.
        </div>


        <!-- PAGINATION -->
        <div class="pagination">

            <span id="paginationInfo">
                Showing 1–4 of 4 announcements
            </span>

            <div class="pages">

                <a href="#" id="previousPage">
                    Previous
                </a>

                <a href="#" class="active page-number">
                    1
                </a>

                <a href="#" id="nextPage">
                    Next
                </a>

            </div>

        </div>

    </div>

</div>


<!-- DELETE MODAL -->

<div class="modal" id="deleteModal">

    <div class="modal-box">

        <h3>Delete Announcement</h3>

        <p id="deleteMessage">
            Are you sure you want to delete this announcement?
        </p>

        <div class="modal-actions">

            <button
                type="button"
                class="cancel-btn"
                id="cancelDelete"
            >
                Cancel
            </button>

            <button
                type="button"
                class="confirm-delete"
                id="confirmDelete"
            >
                Delete
            </button>

        </div>

    </div>

</div>


<script>

document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // GET ELEMENTS
    // ==========================================

    const searchInput =
        document.getElementById("searchAnnouncement");

    const statusFilter =
        document.getElementById("statusFilter");

    const tableBody =
        document.getElementById("announcementBody");

    const noResults =
        document.getElementById("noResults");

    const paginationInfo =
        document.getElementById("paginationInfo");

    const previousPage =
        document.getElementById("previousPage");

    const nextPage =
        document.getElementById("nextPage");

    const deleteModal =
        document.getElementById("deleteModal");

    const deleteMessage =
        document.getElementById("deleteMessage");

    const cancelDelete =
        document.getElementById("cancelDelete");

    const confirmDelete =
        document.getElementById("confirmDelete");


    // ==========================================
    // VARIABLES
    // ==========================================

    let currentPage = 1;

    let rowToDelete = null;

    const rowsPerPage = 4;


    // ==========================================
    // GET ALL ROWS
    // ==========================================

    function getRows() {

        return Array.from(
            tableBody.querySelectorAll("tr")
        );

    }


    // ==========================================
    // FILTER ANNOUNCEMENTS
    // ==========================================

    function getFilteredRows() {

        const search =
            searchInput.value
                .toLowerCase()
                .trim();

        const status =
            statusFilter.value;

        const rows = getRows();

        return rows.filter(function (row) {

            const announcement =
                row.querySelector("strong")
                    .textContent
                    .toLowerCase();

            const description =
                row.querySelector("small")
                    .textContent
                    .toLowerCase();

            const audience =
                row.children[1]
                    .textContent
                    .toLowerCase();

            const rowStatus =
                row.querySelector(".badge")
                    .textContent
                    .toLowerCase()
                    .trim();

            const matchesSearch =
                announcement.includes(search) ||
                description.includes(search) ||
                audience.includes(search);

            const matchesStatus =
                status === "all" ||
                rowStatus === status;

            return matchesSearch && matchesStatus;

        });

    }


    // ==========================================
    // DISPLAY ANNOUNCEMENTS
    // ==========================================

    function displayAnnouncements() {

        const filteredRows =
            getFilteredRows();

        const totalRows =
            filteredRows.length;

        const totalPages =
            Math.max(
                1,
                Math.ceil(totalRows / rowsPerPage)
            );


        // Make sure current page is valid
        if (currentPage > totalPages) {
            currentPage = totalPages;
        }


        // Hide every row
        getRows().forEach(function (row) {

            row.style.display = "none";

        });


        // Calculate rows
        const start =
            (currentPage - 1) * rowsPerPage;

        const end =
            start + rowsPerPage;


        // Display current page
        filteredRows
            .slice(start, end)
            .forEach(function (row) {

                row.style.display = "";

            });


        // No results
        if (totalRows === 0) {

            noResults.style.display = "block";

            paginationInfo.textContent =
                "Showing 0 announcements";

        } else {

            noResults.style.display = "none";

            const first =
                start + 1;

            const last =
                Math.min(end, totalRows);

            paginationInfo.textContent =
                `Showing ${first}–${last} of ${totalRows} announcements`;

        }


        // Update pagination
        updatePagination(totalPages);

    }


    // ==========================================
    // UPDATE PAGINATION
    // ==========================================

    function updatePagination(totalPages) {

        // Previous
        if (currentPage === 1) {

            previousPage.classList.add("disabled");

        } else {

            previousPage.classList.remove("disabled");

        }


        // Next
        if (
            currentPage >= totalPages ||
            getFilteredRows().length === 0
        ) {

            nextPage.classList.add("disabled");

        } else {

            nextPage.classList.remove("disabled");

        }


        // Page number
        const pageNumber =
            document.querySelector(".page-number");

        if (pageNumber) {

            pageNumber.textContent =
                currentPage;

            pageNumber.classList.add("active");

        }

    }


    // ==========================================
    // SEARCH
    // ==========================================

    searchInput.addEventListener(
        "input",
        function () {

            currentPage = 1;

            displayAnnouncements();

        }
    );


    // ==========================================
    // STATUS FILTER
    // ==========================================

    statusFilter.addEventListener(
        "change",
        function () {

            currentPage = 1;

            displayAnnouncements();

        }
    );


    // ==========================================
    // PREVIOUS PAGE
    // ==========================================

    previousPage.addEventListener(
        "click",
        function (event) {

            event.preventDefault();

            if (currentPage > 1) {

                currentPage--;

                displayAnnouncements();

            }

        }
    );


    // ==========================================
    // NEXT PAGE
    // ==========================================

    nextPage.addEventListener(
        "click",
        function (event) {

            event.preventDefault();

            const totalPages =
                Math.ceil(
                    getFilteredRows().length /
                    rowsPerPage
                );

            if (currentPage < totalPages) {

                currentPage++;

                displayAnnouncements();

            }

        }
    );


    // ==========================================
    // DELETE BUTTON
    // ==========================================

    function setupDeleteButtons() {

        const deleteButtons =
            document.querySelectorAll(".delete");

        deleteButtons.forEach(function (button) {

            button.onclick = function () {

                rowToDelete =
                    button.closest("tr");

                const title =
                    rowToDelete
                        .querySelector("strong")
                        .textContent;

                deleteMessage.textContent =
                    `Are you sure you want to delete "${title}"?`;

                deleteModal.classList.add("show");

            };

        });

    }


    // ==========================================
    // CANCEL DELETE
    // ==========================================

    cancelDelete.addEventListener(
        "click",
        function () {

            rowToDelete = null;

            deleteModal.classList.remove("show");

        }
    );


    // ==========================================
    // CONFIRM DELETE
    // ==========================================

    confirmDelete.addEventListener(
        "click",
        function () {

            if (rowToDelete) {

                rowToDelete.remove();

                rowToDelete = null;

                deleteModal.classList.remove("show");

                currentPage = 1;

                displayAnnouncements();

                updateStatistics();

            }

        }
    );


    // ==========================================
    // CLOSE MODAL WHEN CLICKING OUTSIDE
    // ==========================================

    deleteModal.addEventListener(
        "click",
        function (event) {

            if (event.target === deleteModal) {

                deleteModal.classList.remove("show");

                rowToDelete = null;

            }

        }
    );


    // ==========================================
    // UPDATE STATISTICS
    // ==========================================

    function updateStatistics() {

        const rows = getRows();

        let published = 0;

        let drafts = 0;

        let expired = 0;


        rows.forEach(function (row) {

            const badge =
                row.querySelector(".badge");

            if (!badge) return;

            const status =
                badge.textContent
                    .toLowerCase()
                    .trim();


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


        document.getElementById(
            "totalAnnouncements"
        ).textContent = rows.length;

        document.getElementById(
            "publishedAnnouncements"
        ).textContent = published;

        document.getElementById(
            "draftAnnouncements"
        ).textContent = drafts;

        document.getElementById(
            "expiredAnnouncements"
        ).textContent = expired;

    }


    // ==========================================
    // VIEW BUTTONS
    // ==========================================

    document.querySelectorAll(".view")
        .forEach(function (button) {

            button.addEventListener(
                "click",
                function () {

                    const row =
                        button.closest("tr");

                    const title =
                        row.querySelector("strong")
                            .textContent;

                    // Save selected announcement
                    sessionStorage.setItem(
                        "announcementTitle",
                        title
                    );

                }
            );

        });


    // ==========================================
    // EDIT BUTTONS
    // ==========================================

    document.querySelectorAll(".edit")
        .forEach(function (button) {

            button.addEventListener(
                "click",
                function () {

                    const row =
                        button.closest("tr");

                    const title =
                        row.querySelector("strong")
                            .textContent;

                    sessionStorage.setItem(
                        "editAnnouncementTitle",
                        title
                    );

                }
            );

        });


    // ==========================================
    // INITIAL LOAD
    // ==========================================

    setupDeleteButtons();

    updateStatistics();

    displayAnnouncements();

});

</script>

@endsection

<!-- 
### What this version does

* **Search** announcements by title, description, or audience.
* **Filter** by Published, Draft, or Expired.
* **Delete** with a professional confirmation modal.
* Automatically updates the **Total, Published, Drafts, and Expired** counters.
* **Previous / Next** pagination works.
* **View** and **Edit** buttons still work with your existing pages.
* Everything is contained in **one Blade file**—no separate `index.js` is needed.
* I changed the delete links from `<a href="#">` to `<button>` so clicking Delete doesn't unexpectedly jump to the top of the page.

For your current four sample announcements, the initial statistics will automatically calculate as **4 total, 2 published, 1 draft, and 1 expired**, rather than displaying the hard-coded 42/28/9/5 values. -->
