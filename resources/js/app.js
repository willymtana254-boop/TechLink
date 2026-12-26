document,querySelectorAll("[data-role]").forEach(button => {
    button.onclick = () => {

document.getElementById("role").value = button.dataset.role;
document.getElementById("request").scrollIntoView();
document.getElementById("name").focus({ preventScroll: true });
    };
});

const form =
document.querySelector("form");
const submit = form.querySelector("button:not([type])");
form.addEventListener("submit", ()=> { submit.disabled = true; });
window.addEventListener("pageshow",() => { submit.disabled = false; });
