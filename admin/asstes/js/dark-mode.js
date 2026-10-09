(function () {

    const STORAGE_KEY = "homeServiceDarkMode";

    function ensureDarkModeStylesheet() {
        const currentScript = document.currentScript;

        if (!currentScript || !currentScript.src) {
            return;
        }

        const stylesheetUrl = new URL("../css/dark-mode.css", currentScript.src).href;
        const alreadyLoaded = Array.from(document.querySelectorAll('link[rel="stylesheet"]'))
            .some(function (link) {
                return link.href === stylesheetUrl;
            });

        if (!alreadyLoaded) {
            const stylesheet = document.createElement("link");
            stylesheet.rel = "stylesheet";
            stylesheet.href = stylesheetUrl;
            stylesheet.dataset.homeServiceTheme = "true";
            document.head.appendChild(stylesheet);
        }
    }


    // =========================================
    // GET SAVED DARK MODE
    // =========================================

    function getDarkMode() {

        return localStorage.getItem(STORAGE_KEY) === "enabled";

    }


    // =========================================
    // APPLY DARK MODE
    // =========================================

    function applyDarkMode(enabled) {

        if (!document.body) {
            return;
        }

        if (enabled) {

            document.body.classList.add("dark-mode");

        } else {

            document.body.classList.remove("dark-mode");

        }


        // Settings page par toggle update karo

        const toggle =
            document.getElementById("darkMode");

        if (toggle) {

            toggle.checked = enabled;

        }

    }


    // =========================================
    // SAVE MODE
    // =========================================

    function setDarkMode(enabled) {

        localStorage.setItem(
            STORAGE_KEY,
            enabled ? "enabled" : "disabled"
        );

        applyDarkMode(enabled);

    }


    // =========================================
    // PAGE LOAD
    // =========================================

    function initializeDarkMode() {

        const enabled = getDarkMode();

        applyDarkMode(enabled);


        // Settings page ka Dark Mode toggle

        const toggle =
            document.getElementById("darkMode");

        if (toggle) {

            // Saved value set karo

            toggle.checked = enabled;


            // Toggle change

            toggle.addEventListener(
                "change",
                function () {

                    setDarkMode(this.checked);

                }
            );

        }

    }

    window.addEventListener("storage", function (event) {
        if (event.key === STORAGE_KEY) {
            applyDarkMode(event.newValue === "enabled");
        }
    });

    ensureDarkModeStylesheet();


    // =========================================
    // DOM READY
    // =========================================

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initializeDarkMode
        );

    } else {

        initializeDarkMode();

    }


    // =========================================
    // GLOBAL FUNCTIONS
    // =========================================

    window.enableDarkMode = function () {

        setDarkMode(true);

    };


    window.disableDarkMode = function () {

        setDarkMode(false);

    };


    window.toggleDarkMode = function () {

        setDarkMode(!getDarkMode());

    };


})();