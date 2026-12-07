document.addEventListener("DOMContentLoaded", function () {

    const primaryButton =
        document.querySelector(".primary-button");


    primaryButton.addEventListener("click", function () {

        console.log(
            "Opening notification edit page..."
        );

    });


    /* Animate progress bar */

    const progress =
        document.querySelector(".progress-fill");

    setTimeout(function () {

        progress.style.transition =
            "width 1s ease";

    }, 100);

});