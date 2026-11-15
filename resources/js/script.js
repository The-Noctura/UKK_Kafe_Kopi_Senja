document.addEventListener("click", (e) => {
    const button = e.target.closest("[data-toggle-password");
    if (!button) return;

    const input = document.getElementById(button.dataset.togglePassword);
    const icon = button.querySelector("i");
    const show = input.type === "password";

    input.type = show ? "text" : "password";
    icon.classList.toggle("bi-eye", !show);
    icon.classList.toggle("bi-eye-slash", show);
});

// tampilkan toast yang ada di halaman
document.querySelectorAll(".toast").forEach((el) => {
    new bootstrap.Toast(el).show();
});

// buka otomatis modal yang diberi attribut data-auto-show
document.querySelectorAll(".modal[data-auto-show]").forEach((el) => {
    new bootstrap.Modal(el).show();
});
