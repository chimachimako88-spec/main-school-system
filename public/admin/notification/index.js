document.addEventListener("DOMContentLoaded", function () {

    const notificationSearch =
        document.getElementById("notificationSearch");

    const typeFilter =
        document.getElementById("typeFilter");

    const recipientFilter =
        document.getElementById("recipientFilter");

    const notifications =
        document.querySelectorAll(".notification-item");

    const tabs =
        document.querySelectorAll(".tab");


    /* =========================
       FILTER NOTIFICATIONS
    ========================= */

    function filterNotifications() {

        const search =
            notificationSearch.value.toLowerCase().trim();

        const type =
            typeFilter.value;

        const recipient =
            recipientFilter.value;

        const activeTab =
            document.querySelector(".tab.active").dataset.filter;


        notifications.forEach(notification => {

            const text =
                notification.innerText.toLowerCase();

            const notificationType =
                notification.dataset.type;

            const notificationRecipient =
                notification.dataset.recipient;

            const notificationStatus =
                notification.dataset.status;


            const matchesSearch =
                text.includes(search);

            const matchesType =
                type === "all" ||
                notificationType === type;

            const matchesRecipient =
                recipient === "all" ||
                notificationRecipient === recipient;

            const matchesStatus =
                activeTab === "all" ||
                notificationStatus === activeTab;


            if (
                matchesSearch &&
                matchesType &&
                matchesRecipient &&
                matchesStatus
            ) {

                notification.style.display = "flex";

            } else {

                notification.style.display = "none";

            }

        });

    }


    notificationSearch.addEventListener(
        "input",
        filterNotifications
    );

    typeFilter.addEventListener(
        "change",
        filterNotifications
    );

    recipientFilter.addEventListener(
        "change",
        filterNotifications
    );


    /* =========================
       TABS
    ========================= */

    tabs.forEach(tab => {

        tab.addEventListener("click", function () {

            tabs.forEach(item => {
                item.classList.remove("active");
            });

            this.classList.add("active");

            filterNotifications();

        });

    });


    /* =========================
       MARK READ / UNREAD
    ========================= */

    document.addEventListener("click", function (event) {

        const readButton =
            event.target.closest(".mark-read");

        const unreadButton =
            event.target.closest(".mark-unread");


        if (readButton) {

            const notification =
                readButton.closest(".notification-item");

            notification.classList.remove("unread");
            notification.classList.add("read");

            notification.dataset.status = "read";


            const badge =
                notification.querySelector(".status-badge");

            badge.textContent = "Read";

            badge.classList.remove("unread-badge");
            badge.classList.add("read-badge");


            readButton.classList.remove("mark-read");
            readButton.classList.add("mark-unread");

            readButton.innerHTML =
                `<span class="material-icons">
                    mark_email_unread
                 </span>`;

            filterNotifications();

        }


        if (unreadButton) {

            const notification =
                unreadButton.closest(".notification-item");

            notification.classList.remove("read");
            notification.classList.add("unread");

            notification.dataset.status = "unread";


            const badge =
                notification.querySelector(".status-badge");

            badge.textContent = "Unread";

            badge.classList.remove("read-badge");
            badge.classList.add("unread-badge");


            unreadButton.classList.remove("mark-unread");
            unreadButton.classList.add("mark-read");

            unreadButton.innerHTML =
                `<span class="material-icons">
                    mark_email_read
                 </span>`;

            filterNotifications();

        }

    });


    /* =========================
       DELETE MODAL
    ========================= */

    const deleteModal =
        document.getElementById("deleteModal");

    const cancelDelete =
        document.getElementById("cancelDelete");

    const confirmDelete =
        document.getElementById("confirmDelete");

    let notificationToDelete = null;


    document.addEventListener("click", function (event) {

        const deleteButton =
            event.target.closest(".delete-button");

        if (!deleteButton) {
            return;
        }

        notificationToDelete =
            deleteButton.closest(".notification-item");

        deleteModal.classList.add("show");

    });


    cancelDelete.addEventListener("click", function () {

        deleteModal.classList.remove("show");

        notificationToDelete = null;

    });


    confirmDelete.addEventListener("click", function () {

        if (notificationToDelete) {

            notificationToDelete.remove();

        }

        deleteModal.classList.remove("show");

        notificationToDelete = null;

    });


    deleteModal.addEventListener("click", function (event) {

        if (event.target === deleteModal) {

            deleteModal.classList.remove("show");

        }

    });


    /* =========================
       MOBILE MENU
    ========================= */

    const mobileMenu =
        document.getElementById("mobileMenu");

    const sidebar =
        document.getElementById("sidebar");


    mobileMenu.addEventListener("click", function () {

        sidebar.classList.toggle("show");

    });

});