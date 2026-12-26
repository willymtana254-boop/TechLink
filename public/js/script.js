const roleButtons = document.querySelectorAll("[data-role]");

roleButtons.forEach((button) => {
    button.addEventListener("click", () => {
        const select = document.getElementById("role");
        const form = document.getElementById("request");
        select.value = button.dataset.role;

        roleButtons.forEach((item) => item.classList.remove("is-selected"));
        button.classList.add("is-selected");
        form.scrollIntoView({ behavior: "smooth", block: "start" });
        window.setTimeout(() => document.getElementById("name").focus({ preventScroll: true }), 500);
    });
});

const themeToggle = document.querySelector("[data-theme-toggle]");
const storedTheme = localStorage.getItem("techlink-theme");

if (storedTheme) {
    document.documentElement.dataset.theme = storedTheme;
}

themeToggle?.addEventListener("click", () => {
    const nextTheme = document.documentElement.dataset.theme === "dark" ? "light" : "dark";
    document.documentElement.dataset.theme = nextTheme;
    localStorage.setItem("techlink-theme", nextTheme);
    themeToggle.setAttribute("aria-label", `Switch to ${nextTheme === "dark" ? "light" : "dark"} mode`);
});