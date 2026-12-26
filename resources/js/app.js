document.querySelectorAll("[data-role]").forEach(button => {
    button.onclick = () => {
        document.getElementById("role").value = button.dataset.role;
        document.getElementById("request").scrollIntoView({ behavior: "smooth" });
        document.getElementById("name").focus({ preventScroll: true });
    };
});
