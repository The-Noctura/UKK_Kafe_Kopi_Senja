# Kedai Kopi Senja

Sistem pemesanan dan pengelolaan stok untuk Kedai Kopi Senja: bahan, resep, menu, stok masuk, pesanan, struk, dan laporan.

## Daftar Isi

1. [Ringkasan](#1-ringkasan)
2. [Teknologi](#2-teknologi)
3. [Cara menjalankan server](#3-cara-menjalankan-server)
4. [Cara memasang APK](#4-cara-memasang-apk)
5. [Akun uji](#5-akun-uji)
6. [Letak berkas](#6-letak-berkas)
7. [Keputusan Anda](#7-keputusan-anda)
8. [Lembar self-check](#8-lembar-self-check)
9. [Belum selesai / keterbatasan](#9-belum-selesai--keterbatasan)
10. [Referensi dan Bantuan](#10-referensi-dan-bantuan)

## 1. Ringkasan

**Nama sistem: Kedai Kopi Senja.**

Sistem ini saya buat untuk kedai milik Rani, yang dipakai oleh manajer, kasir, dan pelanggan (bagian pelanggan lewat HP belum selesai). Masalah utamanya: pesanan ditulis di kertas dan sering tertukar, stok baru diketahui setelah kedai tutup sehingga pesanan bisa diterima padahal bahan habis, dan harga bahan yang berubah-ubah membuat Rani tidak tahu menu mana yang untung. Alurnya: manajer menyiapkan bahan, resep, dan menu; kasir memasukkan pesanan, lalu stok terpotong sesuai resep dan pesanan ditolak bila bahan kurang; pesanan yang masih Baru bisa dibatalkan dan stoknya kembali; manajer melihat laporan penjualan, margin, dan bahan yang hampir habis.

## 2. Teknologi

Server dan tampilan web:

- **PHP 8.3 atau lebih baru dan Laravel** (`composer.json`: `php ^8.3`, `laravel/framework ^13.17`). Dipilih karena validasi, otorisasi lewat middleware, route model binding, dan transaksi database sudah tersedia, jadi aturan bisnis cukup ditulis di controller.
- **Blade + Bootstrap 5 + Bootstrap Icons**, dibundel dengan Vite dan Sass. Dipilih karena render di sisi server membuat alur halaman mudah dijelaskan tanpa framework JavaScript. JavaScript hanya dipakai untuk menambah baris dinamis pada form resep, stok, dan pesanan.
- **SQLite** (`DB_CONNECTION=sqlite` di `.env.example`). Dipilih karena tidak butuh server database terpisah, sehingga penguji bisa menjalankan proyek dengan satu berkas.
- **Pest** terpasang untuk pengujian, tetapi belum ada tes yang saya tulis selain contoh bawaan.

APK: **belum ada**. Repositori ini tidak memuat teknologi atau folder `/apk` (lihat bagian 4 dan 9).

## 3. Cara menjalankan server

Langkah di bawah memakai perintah `php`, `composer`, dan `npm`, yang sama di Windows, Linux, dan macOS. Perintah yang berbeda per sistem operasi hanya ada di Langkah 2 dan Langkah 4, dan keduanya diberi tanda. Kebutuhan: PHP 8.3+, Composer, Node.js, dan ekstensi PHP `pdo_sqlite`. Jalankan semua perintah dari folder utama proyek.

### Langkah 1. Pasang dependensi

```bash
composer install
npm install
npm run build
```

`public/build` masuk `.gitignore`, jadi `npm run build` wajib dijalankan agar CSS dan ikon muncul.

### Langkah 2. Siapkan konfigurasi

```bash
# Linux / macOS
cp .env.example .env
# Windows (PowerShell)
copy .env.example .env

php artisan key:generate
```

### Langkah 3. Isi alamat layanan dan API key supplier

Tambahkan dua baris ini di `.env` (keduanya belum ada di `.env.example`):

```dotenv
LAYANAN_API_URL=https://alamat-layanan-supplier
LAYANAN_API_KEY=api-key-supplier
```

Aplikasi memanggil `LAYANAN_API_URL` + `/harga-bahan` dengan header `X-API-Key`. Nilainya dibaca lewat `config/services.php` (`supplier_api`), bukan ditulis di kode.

### Langkah 4. Siapkan database

> [!IMPORTANT]
> Berkas `database/database.sqlite` yang ikut di repositori adalah sisa lama (hanya berisi tabel bawaan Laravel dan tidak cocok dengan migrasi sekarang). Jadi mulai dari database baru: hapus berkas lama itu, buat berkas kosong, lalu jalankan migrasi.

```bash
# Linux / macOS
touch database/database.sqlite
# Windows (PowerShell)
New-Item database/database.sqlite -ItemType File -Force

php artisan migrate
```

### Langkah 5. Impor data awal CSV dan isi data demo

> [!IMPORTANT]
> **Urutannya penting**: `import:menu` butuh bahan yang sudah ada, dan `import:stok` dijalankan sebelum `import:menu` supaya status Tersedia/Habis menu dihitung dari stok akhir.

```bash
php artisan import:bahan     # database/data/bahan.csv
php artisan import:stok      # database/data/seed_stok_demo.csv (data demo)
php artisan import:menu      # database/data/menu.csv + resep.csv
php artisan db:seed          # akun uji (UserSeeder)
```

### Langkah 6. Jalankan server

```bash
php artisan serve
```

Buka `http://localhost:8000` (otomatis diarahkan ke `/login`).

## 4. Cara memasang APK

> [!WARNING]
> **APK belum dibuat.** Repositori ini tidak memiliki folder `/apk`, tidak memiliki `routes/api.php`, dan tidak ada endpoint untuk pelanggan. Karena itu tidak ada langkah memasang APK dan tidak ada pengaturan alamat server untuk APK. Dampaknya ada di butir 12, 13, dan 14 (bagian 8 dan 9).

## 5. Akun uji

Password di bawah bersifat sementara dan hanya untuk uji.

- **Manajer**: username `asep`, password `password123`
- **Kasir**: username `ujang`, password `password123`
- **Pelanggan**: nomor HP `081234567893`, password `password123`. Akun ini ada di database, tetapi **belum bisa dipakai login**: form login web hanya menerima username (akun pelanggan tidak punya username) dan APK belum ada.
- **Akun di APK**: tidak ada.

## 6. Letak berkas

- **Migrasi**: `database/migrations/`
- **Impor data awal CSV**: berkasnya di `database/data/` (`bahan.csv`, `menu.csv`, `resep.csv`). Kodenya di `app/Console/Commands/ImportBahan.php` dan `ImportMenu.php`.
- **Seeder data demo**:
    - Akun uji: `database/seeders/UserSeeder.php`, dipanggil oleh `DatabaseSeeder`.
    - Stok demo: `database/data/seed_stok_demo.csv`, dimuat oleh `app/Console/Commands/ImportStok.php`.

Perintah menjalankan seeder data demo:

```bash
php artisan db:seed
php artisan import:stok
```

Isi `seed_stok_demo.csv` menimpa stok Susu UHT menjadi 300 ml (0,3 liter), sehingga mudah mengujikan penolakan pesanan karena kebutuhan gabungan (butir 4).

> [!NOTE]
> `IngredientSeeder`, `RecipeSeeder`, dan `MenuSeeder` masih ada di `database/seeders/` tetapi **tidak dipanggil** (dikomentari di `DatabaseSeeder`) dan datanya berbeda dari CSV. Tidak perlu dijalankan.

## 7. Keputusan Anda

### 7.1 Format nomor HP pelanggan

Aturan dari soal: tidak ada huruf, minimal 10 digit, dan tidak boleh dipakai dua akun.

Keputusan saya untuk aturan tambahan:

- Hanya angka, diawali `08`, panjang 10 sampai 14 digit. Contoh: `081234567893`.
- Disimpan apa adanya, tidak diubah ke `+62`.

Alasannya, kasir mencari pelanggan dengan pencocokan persis, jadi satu bentuk simpanan yang seragam mencegah nomor yang sama tersimpan dua kali dalam bentuk berbeda.

Status: keunikan sudah berjalan lewat `unique()` di kolom `users.nomor_telepon`. Aturan format belum divalidasi karena form pendaftaran pelanggan belum ada.

### 7.2 Cara menyimpan harga jual pada transaksi

Harga disalin ke transaksi saat pesanan dibuat:

- `transaction_details` menyimpan nama menu, harga jual, HPP, jumlah, dan subtotal.
- `transactions` menyimpan subtotal, service, pajak, dan total.

Struk dibaca dari kedua tabel itu, bukan dari tabel `menus`, jadi mengubah harga menu tidak mengubah struk lama. Harga juga diambil dari database di server, bukan dari kiriman form.

Biaya dihitung berurutan: service 5% dari subtotal, pajak 10% dari (subtotal + service), lalu total. Tidak dibulatkan dan disimpan dengan 3 desimal.

### 7.3 Metode pencocokan nama bahan pada `resep.csv`

Pencocokan dua tahap:

1. Nama persis sama, tanpa membedakan huruf besar dan kecil.
2. Jika tidak ada, cari nama yang beda paling banyak 1 huruf (jarak Levenshtein). Dipakai hanya jika tepat satu kandidat. Jika ada dua atau lebih, baris dilewati.

Batas 1 huruf dipilih karena batas 2 huruf akan mencocokkan "Susu oat" ke "Susu UHT". Bahan yang tidak ditemukan tidak diimpor dan tidak dibuatkan bahan baru. Baris yang dilewati dan koreksi typo dicetak di terminal.

### 7.4 Data awal yang belum rapi

#### `bahan.csv`: satuan

Satuan diubah ke satuan dasar, dan stok dikalikan faktornya.

- `kg` menjadi `g` (×1000)
- `liter` menjadi `ml` (×1000)
- `g`, `ml`, `pcs` tidak berubah

Contoh: 5 kg menjadi 5000 g. Satuan di luar daftar tidak ditebak, barisnya dilewati.

#### Harga bahan CSV

Harga di CSV per satuan awal, jadi dibagi faktor yang sama.

- Rp 180.000 per kg menjadi Rp 180 per g
- Rp 18.000 per liter menjadi Rp 18 per ml
- Harga yang sudah per g, ml, atau pcs tidak berubah

#### `resep.csv`: salah ketik dan bahan tidak ditemukan

- "Biji kopi arabica" dikoreksi menjadi "Biji kopi arabika".
- "Susu oat" (Latte) dan "Sirup vanila" (Mocha) tidak ada di `bahan.csv`, jadi barisnya dibuang. Latte dan Mocha tetap diimpor dengan bahan yang valid.
- Baris resep satu menu tidak selalu berdekatan, jadi dikelompokkan dulu per kode menu.

#### Batas minimum stok

Semua bahan hasil impor memiliki batas minimum 0. Importer tidak mengisi kolom itu, nilainya dari `default(0)` di migrasi.

## 8. Lembar self-check

| No. | Butir penerimaan                                                                                                                                                                                                                                                                                                              | Klaim (Ya/Tidak) | Langkah uji singkat                                                                                                                                                                                                                                                                 |
| --: | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
|   1 | Kelola bahan (satuan dasar, nama tidak ganda), menu (bisa dinonaktifkan), dan resep (multi bahan, takaran).                                                                                                                                                                                                                   | Ya               | Login manajer. Tambah bahan dengan nama yang sama dua kali (ditolak). Buat resep dengan beberapa bahan. Pada halaman Menu tekan tombol status untuk menonaktifkan menu.                                                                                                             |
|   2 | Pencatatan stok masuk; batas minimum per bahan diatur Manajer dan daftar bahan menipis langsung mengikutinya.                                                                                                                                                                                                                 | Ya               | Menu Stock, catat stok masuk. Ubah batas minimum bahan di halaman edit, lalu cek tabel bahan menipis di Laporan (aturannya stok ≤ minimum).                                                                                                                                         |
|   3 | Pesanan dengan beberapa item; stok bahan berkurang sesuai resep × jumlah porsi; menu tanpa resep atau nonaktif tidak dapat dipesan.                                                                                                                                                                                           | Ya               | Login kasir, buat pesanan dua menu atau lebih, lalu bandingkan stok bahan sebelum dan sesudah. Nonaktifkan satu menu, dan menu itu tidak muncul di form pesanan.                                                                                                                    |
|   4 | Pesanan ditolak bila bahan tidak cukup, kebutuhan gabungan antar item dihitung benar (**butir inti**).                                                                                                                                                                                                                        | Ya               | Setelah `import:stok`, Susu UHT = 300 ml. Pesan Latte + Cappuccino + Matcha Latte sekaligus (150 + 120 + 150 = 420 ml), padahal tiap menu cukup bila dipesan sendiri: ditolak dengan pesan "butuh … stok … kurang …" dan stok tidak berubah. Lalu pesan 2 Latte (300 ml): berhasil. |
|   5 | Menu otomatis berstatus **Habis** bila bahan tidak cukup untuk 1 porsi.                                                                                                                                                                                                                                                       | Ya, dengan celah | Habiskan stok satu bahan lewat pesanan lalu lihat kolom ketersediaan di daftar menu (Habis). Celahnya: setelah stok masuk, status belum dihitung ulang sampai ada pesanan, pembatalan, atau menu disimpan (bagian 9).                                                               |
|   6 | Status pesanan berjenjang, loncat ditolak; batal hanya saat **Baru**, hanya oleh Kasir, dan stok kembali.                                                                                                                                                                                                                     | Ya               | Ubah status Baru, Diproses, Selesai satu per satu. Kirim paksa loncat (Baru ke Selesai) ditolak server. Batalkan pesanan Baru dan stok kembali. Pesanan Diproses tidak bisa dibatalkan.                                                                                             |
|   7 | Struk: subtotal, service 5%, pajak 10% (urutan benar), total; struk lama tidak berubah bila harga jual menu diubah (**butir inti**).                                                                                                                                                                                          | Ya               | Buat pesanan Rp 100.000, struk: service 5.000, pajak 10.500, total 115.500. Ubah harga menu di manajer, lalu buka struk lama: angkanya tetap sama.                                                                                                                                  |
|   8 | HPP dan margin per menu dari resep.                                                                                                                                                                                                                                                                                           | Ya               | Login manajer, buka detail menu: tampil subtotal per bahan, HPP, dan margin (harga jual − HPP). Menu tanpa resep menampilkan "-".                                                                                                                                                   |
|   9 | Laporan penjualan per menu, bahan menipis, margin per menu; hak akses: kelola menu, resep, bahan, stok masuk, dan laporan hanya Manajer (peran lain ditolak, juga bila halaman dibuka lewat alamat langsung); Kasir melihat daftar menu tanpa resep, HPP, margin; Manajer tidak membuat pesanan dan tidak mengubah statusnya. | Ya               | Buka `/manajer/laporan` sebagai manajer (tampil). Login kasir lalu buka `/manajer/menu` lewat alamat langsung (403). Login manajer lalu buka `/kasir/pesanan/tambah` (403). Halaman menu kasir hanya menampilkan nama, kategori, harga, ketersediaan.                               |
|  10 | Data awal CSV: satuan dinormalkan, nama bahan salah ketik di resep dicocokkan, bahan tidak dikenal tidak diimpor, batas minimum awal 0.                                                                                                                                                                                       | Ya               | Jalankan tiga perintah impor. Perhatikan keluaran terminal: "arabica dikoreksi menjadi arabika", "Susu oat" dan "Sirup vanila" dilewati. Susu UHT 20 liter menjadi 20000 ml, dan semua `min_stock` bernilai 0.                                                                      |
|  11 | Integrasi Supplier (dengan API key), fallback harga terakhir + tanggal.                                                                                                                                                                                                                                                       | Ya               | Isi `LAYANAN_API_URL` dan `LAYANAN_API_KEY`, lalu tekan tombol sinkronisasi di halaman Bahan. Hasilnya ringkasan "diperbarui, tidak berubah, tidak cocok". Kosongkan atau salahkan API key: harga lama dan kolom tanggal pembaruan tidak berubah, dan muncul pesan galat sederhana. |
|  12 | Akun pelanggan lengkap (APK): daftar sendiri dengan nomor HP unik + password minimal 8 karakter, login dengan nomor HP, ganti password, lupa password direset Kasir (wajib ganti saat login berikutnya), logout.                                                                                                              | Tidak            | Hanya sebagian kecil yang ada: kasir bisa mereset password pelanggan (`/kasir/reset-password`) dan menandai wajib ganti. Daftar sendiri, login dengan nomor HP, dan ganti password pelanggan belum ada.                                                                             |
|  13 | Pelanggan (APK) memesan dengan memilih nomor meja; aturan pesanan dan stok sama dengan pesanan dari Kasir; hanya boleh satu pesanan berstatus **Baru** pada satu waktu.                                                                                                                                                       | Tidak            | Belum dikerjakan. Pilihan nomor meja dan aturan stok sudah ada di pesanan kasir, tetapi tidak ada jalur untuk pelanggan dan tidak ada pembatasan satu pesanan Baru.                                                                                                                 |
|  14 | Pelanggan (APK) memantau status dan struk pesanannya sendiri; pesanan orang lain tidak bisa dibuka.                                                                                                                                                                                                                           | Tidak            | Belum dikerjakan.                                                                                                                                                                                                                                                                   |

**Fitur tambahan di luar butir wajib**: pembatasan percobaan login dan reset password (throttle), penguncian baris bahan saat pesanan agar dua pesanan bersamaan tidak saling menimpa, HPP yang disalin ke transaksi supaya margin laporan tidak berubah saat harga bahan berubah, filter tanggal pada daftar pesanan dan laporan, ganti password sendiri untuk Manajer dan Kasir, dan pemisahan status Dibatalkan.

## 9. Belum selesai / keterbatasan

1. **APK dan butir 12 sampai 14 belum ada.** Tidak ada folder `/apk`, tidak ada endpoint API untuk pelanggan, dan tidak ada pendaftaran, login nomor HP, ganti password, atau lihat pesanan oleh pelanggan. Pelanggan juga tidak bisa login lewat web: form login hanya menerima username dan `AuthController::redirectByRole` tidak punya cabang untuk peran pelanggan.
2. **"Wajib ganti password saat login berikutnya" belum ditegakkan.** Kasir bisa mereset password dan kolom `must_change_password` diisi `true`, tetapi tidak ada kode yang memeriksa kolom itu saat login.
3. **Aturan format nomor HP (tanpa huruf, minimal 10 digit) belum divalidasi**, karena belum ada form pendaftaran. Hanya keunikan di database yang berjalan.
4. **Status Habis/Tersedia bisa basi.** Nilainya disimpan di kolom `availability_status` dan dihitung ulang hanya saat menu disimpan, pesanan dibuat, atau pesanan dibatalkan. Setelah stok masuk, edit resep, atau `import:stok`, status belum ikut berubah. Ini tidak membuat pesanan salah, karena pemeriksaan pesanan memakai stok yang sebenarnya, bukan kolom itu.
5. **Pesanan dari kasir tidak terhubung ke akun pelanggan.** `customer_id` selalu kosong dan form kasir tidak memiliki isian nama pemesan.
6. **Satuan di `resep.csv` tidak dibaca.** Takaran dipakai apa adanya. Data yang ada aman karena semua satuannya sudah sama dengan satuan dasar bahan, tetapi data yang berbeda akan salah hitung. Kolom `kode` di semua CSV hanya dipakai untuk menghubungkan menu dengan resep dan tidak disimpan di database.
7. **Resep Latte dan Mocha hasil impor lebih pendek dari CSV**, karena "Susu oat" dan "Sirup vanila" dibuang. HPP keduanya ikut lebih rendah dari resep aslinya.
8. **Harga bahan kosong (NULL) dihitung 0** pada HPP dan margin, sehingga margin bisa tampak lebih tinggi dari kenyataan.
9. **Biaya tidak dibulatkan**: service dan pajak disimpan sampai 3 desimal.
10. **Nomor meja dibatasi 1 sampai 10 di kode** dan tidak bisa diatur dari antarmuka.
11. **Tidak ada tes otomatis** untuk aturan bisnis; hanya contoh bawaan Pest.
12. **`.env.example` belum memuat** `LAYANAN_API_URL` dan `LAYANAN_API_KEY` (Langkah 3 di bagian 3).
13. Stok masuk sengaja tidak bisa diedit atau dihapus; koreksi dilakukan dengan mencatat stok masuk baru.

## 10. Referensi dan Bantuan

- **ChatGPT**: menyusun konsep awal (alur sistem dan pembagian fitur).
- **Claude (Anthropic)**: menulis seluruh kode (controller, migrasi, view, perintah impor, seeder) dan memoles konsep. Semuanya dikerjakan lewat percakapan di chat. Dalam kenyataannya seluruh kode ditulis oleh Claude; saya tidak menulis kode dari nol sendiri.
- **Yang saya ubah dari hasilnya**: saya menentukan pola kerja dan meminta penyederhanaan supaya bisa saya jelaskan sendiri. Form tambah dan edit berupa halaman terpisah (bukan modal), view `create` dan `edit` dipisah tanpa partial atau form dinamis, aksi pengubah data memakai `PATCH`, validasi memakai `validate()` biasa, dan batas pencocokan typo 1 huruf.
- **Dokumentasi resmi**: Laravel, Bootstrap 5, dan Bootstrap Icons.
