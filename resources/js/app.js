document.querySelectorAll("[data-role]").forEach(button => {
    button.onclick = () => {
        document.getElementById("role").value = button .dataset.role;
        document.getElementById("request").scrollIntroView();
        document.getElementById("name").focus({ preventScroll: true });
    };
});
