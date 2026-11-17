document.addEventListener("click", (e) => {
    const button = e.target.closest("[data-toggle-password]");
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

// modal edit bahan
document
    .getElementById("modalEditBahan")
    ?.addEventListener("show.bs.modal", (e) => {
        const button = e.relatedTarget;
        if (!button) return;

        const form = e.target.querySelector("form");
        const d = button.dataset;

        form.action = d.action;
        form.elements["edit_id"].value = d.id;
        form.elements["ingredient_name"].value = d.ingredient_name;
        form.elements["unit"].value = d.unit;
        form.elements["min_stock"].value = d.min_stock;
        form.elements["current_price"].value = d.current_price;
    });

// modal edit menu
document
    .getElementById("modalEditMenu")
    ?.addEventListener("show.bs.modal", (e) => {
        const button = e.relatedTarget;
        if (!button) return;

        const form = e.target.querySelector("form");
        const d = button.dataset;

        form.action = d.action;
        form.elements["id"].value = d.id;
        form.elements["menu_name"].value = d.menu_name;
        form.elements["kategori"].value = d.kategori;
    });
