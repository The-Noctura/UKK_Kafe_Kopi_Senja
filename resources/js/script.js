const input = document.getElementById("password");
const button = document.getElementById("togglePassword");

if (button && input) {
    button.addEventListener("click", function () {
        const icon = button.querySelector("i");
        const show = input.type === "password";

        input.type = show ? "text" : "password";
        icon.classList.toggle("bi-eye", !show);
        icon.classList.toggle("bi-eye-slash", show);
    });
}
