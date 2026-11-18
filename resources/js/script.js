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

// form resep (halaman tambah & edit): tambah / hapus baris bahan
const daftarBahan = document.getElementById("daftar-bahan");

if (daftarBahan) {
    const template = document.getElementById("template-bahan");

    // tambah: salin template, ganti __KEY__ dengan angka unik agar name input antar baris tidak bentrok
    document.getElementById("btn-tambah-bahan").onclick = () => {
        daftarBahan.insertAdjacentHTML(
            "beforeend",
            template.innerHTML.replaceAll("__KEY__", Date.now()),
        );
    };

    // hapus: buang baris tempat tombol hapus diklik
    daftarBahan.onclick = (e) => {
        e.target.closest(".btn-hapus")?.closest(".baris-bahan").remove();
    };
}
