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

// modal tambah resep
function initModalTambahResep() {
    const btnTambahBahan = document.getElementById("btnTambahBahan");
    const panelPilihBahan = document.getElementById("panelPilihBahan");
    const selectBahan = document.getElementById("selectBahan");
    const inputTakaran = document.getElementById("inputTakaran");
    const labelSatuan = document.getElementById("labelSatuan");
    const btnKonfirmasiBahan = document.getElementById("btnKonfirmasiBahan");
    const listBahan = document.getElementById("listBahan");
    const hiddenInputs = document.getElementById("hiddenInputs");
    const placeholderBahanKosong = document.getElementById(
        "placeholderBahanKosong",
    );
    const modalTambahResep = document.getElementById("modalTambahResep");

    if (
        !btnTambahBahan ||
        !panelPilihBahan ||
        !selectBahan ||
        !inputTakaran ||
        !labelSatuan ||
        !btnKonfirmasiBahan ||
        !listBahan ||
        !hiddenInputs ||
        !placeholderBahanKosong ||
        !modalTambahResep
    ) {
        return;
    }

    let bahanIndex = 0;
    const selectedIds = new Set();

    btnTambahBahan.onclick = () => {
        panelPilihBahan.classList.toggle("d-none");
        selectBahan.value = "";
        inputTakaran.value = "";
        labelSatuan.textContent = "-";
    };

    selectBahan.onchange = () => {
        const selected = selectBahan.options[selectBahan.selectedIndex];
        labelSatuan.textContent =
            selected && selected.dataset.unit ? selected.dataset.unit : "-";

        Array.from(selectBahan.options).forEach((opt) => {
            opt.disabled = selectedIds.has(opt.value);
        });
    };

    btnKonfirmasiBahan.onclick = () => {
        const id = selectBahan.value;
        const takaran = inputTakaran.value;
        const selected = selectBahan.options[selectBahan.selectedIndex];

        if (!id || !selected || !takaran || Number.parseFloat(takaran) <= 0) {
            return;
        }

        const nama = selected.dataset.name ?? "";
        const satuan = selected.dataset.unit ?? "";

        selectedIds.add(id);
        placeholderBahanKosong.classList.add("d-none");

        const baris = document.createElement("div");
        baris.className =
            "d-flex align-items-center justify-content-between border border-2 border-dark rounded-3 px-3 py-2 mb-2";
        baris.dataset.id = id;
        baris.innerHTML = `
            <span class="font-monospace small fw-semibold">${nama}</span>
            <div class="d-flex align-items-center gap-3">
                <span class="font-monospace small text-secondary">${takaran} ${satuan}</span>
                <button type="button" class="btn btn-sm btn-outline-danger border-2 rounded-3 btnHapusBahan">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        listBahan.appendChild(baris);

        const hiddenId = document.createElement("input");
        hiddenId.type = "hidden";
        hiddenId.name = `ingredients[${bahanIndex}][ingredient_id]`;
        hiddenId.value = id;
        hiddenId.dataset.hiddenFor = id;

        const hiddenQty = document.createElement("input");
        hiddenQty.type = "hidden";
        hiddenQty.name = `ingredients[${bahanIndex}][quantity]`;
        hiddenQty.value = takaran;
        hiddenQty.dataset.hiddenFor = id;

        hiddenInputs.appendChild(hiddenId);
        hiddenInputs.appendChild(hiddenQty);

        bahanIndex += 1;

        selectBahan.value = "";
        inputTakaran.value = "";
        labelSatuan.textContent = "-";
        panelPilihBahan.classList.add("d-none");

        Array.from(selectBahan.options).forEach((opt) => {
            opt.disabled = selectedIds.has(opt.value);
        });
    };

    listBahan.onclick = (e) => {
        const btn = e.target.closest(".btnHapusBahan");
        if (!btn) return;

        const baris = btn.closest("[data-id]");
        if (!baris) return;

        const id = baris.dataset.id;
        baris.remove();

        hiddenInputs
            .querySelectorAll(`[data-hidden-for="${id}"]`)
            .forEach((el) => el.remove());

        selectedIds.delete(id);
        Array.from(selectBahan.options).forEach((opt) => {
            opt.disabled = selectedIds.has(opt.value);
        });

        if (listBahan.querySelectorAll("[data-id]").length === 0) {
            placeholderBahanKosong.classList.remove("d-none");
        }
    };

    modalTambahResep.onhidden = () => {
        panelPilihBahan.classList.add("d-none");
        listBahan.querySelectorAll("[data-id]").forEach((el) => el.remove());
        hiddenInputs.innerHTML = "";
        placeholderBahanKosong.classList.remove("d-none");
        selectedIds.clear();
        bahanIndex = 0;
        selectBahan.value = "";
        inputTakaran.value = "";
        labelSatuan.textContent = "-";
        Array.from(selectBahan.options).forEach((opt) => {
            opt.disabled = false;
        });
    };
}

document.addEventListener("DOMContentLoaded", () => {
    const modalTambahResep = document.getElementById("modalTambahResep");
    if (!modalTambahResep) return;

    modalTambahResep.addEventListener("show.bs.modal", initModalTambahResep);
});
