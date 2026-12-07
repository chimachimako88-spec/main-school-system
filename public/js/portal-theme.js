(function () {
    const theme = document.body.dataset.portalTheme === "dark" ? "dark" : "light";

    document.body.classList.toggle("dark", theme === "dark");
    document.documentElement.dataset.theme = theme;
})();
