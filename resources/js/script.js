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

// form pesanan (halaman buat pesanan): tambah / hapus baris menu + hitung ringkasan biaya
const daftarMenu = document.getElementById("daftar-menu");

if (daftarMenu) {
    const templateMenu = document.getElementById("template-menu");

    // tarif sama dengan SERVICE_RATE dan TAX_RATE di controller; di sini hanya untuk tampilan
    const tarifService = 0.05;
    const tarifPajak = 0.1;

    // uang tampil apa adanya: titik ribuan, koma desimal, nol di belakang dibuang
    function formatRupiah(angka) {
        return (
            "Rp " + angka.toLocaleString("id-ID", { maximumFractionDigits: 3 })
        );
    }

    // hitung ulang ringkasan dari semua baris menu yang ada
    function hitungRingkasan() {
        let subtotal = 0;

        daftarMenu.querySelectorAll(".baris-menu").forEach(function (baris) {
            // option yang sedang terpilih di dropdown baris ini
            const pilihan = baris.querySelector("select").selectedOptions[0];

            // baris yang belum memilih menu tidak punya data-price, dihitung 0
            const harga = Number(pilihan?.dataset.price ?? 0);

            // jumlah porsi yang diisi kasir
            const jumlah = Number(baris.querySelector("input").value);

            subtotal += harga * jumlah;
        });

        // rumus yang sama dengan controller
        const service = subtotal * tarifService;
        const pajak = (subtotal + service) * tarifPajak;
        const total = subtotal + service + pajak;

        document.getElementById("ringkasan-subtotal").textContent =
            formatRupiah(subtotal);
        document.getElementById("ringkasan-service").textContent =
            formatRupiah(service);
        document.getElementById("ringkasan-pajak").textContent =
            formatRupiah(pajak);
        document.getElementById("ringkasan-total").textContent =
            formatRupiah(total);
    }

    // tambah: salin template, ganti __KEY__ dengan angka unik, lalu hitung ulang
    document.getElementById("btn-tambah-menu").onclick = function () {
        daftarMenu.insertAdjacentHTML(
            "beforeend",
            templateMenu.innerHTML.replaceAll("__KEY__", Date.now()),
        );
        hitungRingkasan();
    };

    // hapus: buang baris tempat tombol hapus diklik, lalu hitung ulang
    daftarMenu.onclick = function (e) {
        e.target.closest(".btn-hapus")?.closest(".baris-menu").remove();
        hitungRingkasan();
    };

    // event input dipicu saat dropdown ganti pilihan maupun jumlah diketik
    daftarMenu.addEventListener("input", hitungRingkasan);

    // hitung sekali saat halaman dibuka, untuk baris yang terisi dari old()
    hitungRingkasan();
}
