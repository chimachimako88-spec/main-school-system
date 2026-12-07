document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // BACK BUTTON
    // ==========================================

    const backButton = document.querySelector(".top a");

    if (backButton) {

        backButton.addEventListener("click", function (e) {

            e.preventDefault();

            // Go back to the previous page
            window.history.back();

        });

    }


    // ==========================================
    // GET ACCOUNTANT NAME
    // ==========================================

    const accountantName =
        document.querySelector(".one span:last-child");


    // ==========================================
    // ADD PRINT BUTTON
    // ==========================================

    const topSection =
        document.querySelector(".top");

    if (topSection) {

        const printButton =
            document.createElement("button");

        printButton.type = "button";

        printButton.textContent = "Print";

        printButton.classList.add("print-btn");

        topSection.appendChild(printButton);


        printButton.addEventListener("click", function () {

            window.print();

        });

    }


    // ==========================================
    // COPY ACCOUNTANT INFORMATION
    // ==========================================

    // const tables =
    //     document.querySelectorAll(".conn table");

    // tables.forEach(function (table) {

    //     const rows =
    //         table.querySelectorAll("tbody tr");

    //     rows.forEach(function (row) {

    //         const valueCell =
    //             row.querySelector("td");

    //         if (!valueCell) {
    //             return;
    //         }


            // Create copy button
            // const copyButton =
            //     document.createElement("button");

            // copyButton.type = "button";

            // copyButton.textContent = "Copy";

            // copyButton.classList.add("copy-btn");


            // Add button
            valueCell.appendChild(copyButton);


            // Copy value
            copyButton.addEventListener(
                "click",
                async function () {

                    const value =
                        valueCell.childNodes[0]
                            .textContent
                            .trim();

                    try {

                        await navigator.clipboard.writeText(
                            value
                        );

                        copyButton.textContent =
                            "Copied!";

                        setTimeout(function () {

                            copyButton.textContent =
                                "Copy";

                        }, 1500);

                    } catch (error) {

                        alert(
                            "Unable to copy this information."
                        );

                    }

                }
            );

        });

    


    // ==========================================
    // STATUS
    // ==========================================

    const statusCells =
        document.querySelectorAll(".conn table td");

    statusCells.forEach(function (cell) {

        const value =
            cell.textContent.trim().toLowerCase();

        if (value === "active") {

            cell.classList.add("active-status");

        }

        if (value === "inactive") {

            cell.classList.add("inactive-status");

        }

    });


    // ==========================================
    // CONFIRM PAGE LEAVE
    // ==========================================

    window.addEventListener("beforeprint", function () {

        document.body.classList.add("printing");

    });

    window.addEventListener("afterprint", function () {

        document.body.classList.remove("printing");

    });

