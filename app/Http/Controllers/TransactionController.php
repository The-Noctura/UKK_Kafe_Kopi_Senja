<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
  // tarif biaya tambahan; ubah di sini kalau aturannya berubah
  private const SERVICE_RATE = 0.05;
  private const TAX_RATE = 0.10;
  // urutan status yang boleh: kunci = status sekarang, nilai = satu-satunya status tujuan yang diizinkan
  // Selesai dan Dibatalkan tidak ada di sini karena tidak bisa berubah lagi
  private const ALUR_STATUS = [
    'Baru' => 'Diproses',
    'Diproses' => 'Selesai',
  ];

  // halaman daftar pesanan: menampilkan pesanan pada satu tanggal (nilai awal hari ini)
  public function index(Request $request)
  {
    // tanggal dari URL (?tanggal=2026-11-19); null kalau tidak ada.
    // URL seperti ?tanggal[]=x membuat nilainya array, bukan string, karena itu dicek is_string() dulu
    $tanggalDariUrl = $request->query('tanggal');

    // hanya string berformat Y-m-d yang diterima, yaitu format kiriman input type="date"
    $formatValid = is_string($tanggalDariUrl) && Carbon::hasFormat($tanggalDariUrl, 'Y-m-d');

    // tanggal valid dipakai apa adanya, selain itu jatuh ke hari ini
    $tanggalDipilih = $formatValid ? $tanggalDariUrl : today()->toDateString();

    // whereDate membandingkan bagian tanggalnya saja, jamnya diabaikan
    $pesanan = Transaction::whereDate('transaction_date', $tanggalDipilih)
      // pesanan terbaru di atas, jadi pesanan yang baru dibuat langsung terlihat
      ->latest('transaction_date')
      // 10 per halaman; withQueryString membawa ?tanggal= ke halaman berikutnya
      ->paginate(10)
      ->withQueryString();

    return view('kasir.transaction.index', [
      'pesanan' => $pesanan,
      'tanggalDipilih' => $tanggalDipilih,
    ]);
  }

  // halaman struk satu pesanan
  // $transaction diambil otomatis dari {transaction} di URL (route model binding)
  public function show(Transaction $transaction)
  {
    // muat semua baris detailnya sekaligus, supaya tidak query berulang per baris
    $transaction->load('transactionDetails');

    return view('kasir.transaction.show', compact('transaction'));
  }

  // halaman form buat pesanan
  public function create()
  {
    // hanya menu Aktif yang punya resep yang boleh dipesan; resepnya sendiri tidak dimuat
    $menus = Menu::where('status', 'Aktif')
      ->whereNotNull('recipe_id')
      ->orderBy('menu_name')
      ->get(['id', 'menu_name', 'selling_price', 'availability_status']);

    return view('kasir.transaction.create', compact('menus'));
  }

  public function store(Request $request)
  {
    $dataValid = $request->validate([
      'table_number' => 'required|integer|between:1,10',
      'payment_method' => 'required|in:Tunai,Qris',
      'menus' => 'required|array|min:1',
      // distinct: menu yang sama tidak boleh muncul di dua baris
      'menus.*.menu_id' => 'required|distinct|exists:menus,id',
      'menus.*.quantity' => 'required|integer|min:1',
    ], $this->messages());

    // tahap 1: isian form diubah jadi baris detail, subtotal, dan kebutuhan bahan
    $rincian = $this->siapkanBarisDetail($dataValid['menus']);

    // null = ada menu yang tidak boleh dipesan (nonaktif, tanpa resep, atau id palsu)
    if ($rincian === null) {
      return back()->withInput()->withErrors([
        'menus' => 'Ada menu yang tidak bisa dipesan (nonaktif atau tanpa resep). Pilih ulang menunya.',
      ]);
    }

    // rumus biaya, tanpa pembulatan
    $subtotal = $rincian['subtotal'];
    $biayaService = $subtotal * self::SERVICE_RATE;
    $pajak = ($subtotal + $biayaService) * self::TAX_RATE;
    $total = $subtotal + $biayaService + $pajak;

    // kunci array = nama kolom di tabel transactions, jadi bisa langsung dipakai saat create
    $biaya = [
      'subtotal' => $subtotal,
      'service_charge' => $biayaService,
      'tax' => $pajak,
      'total' => $total,
    ];

    // id kasir yang sedang login (route ini sudah dijaga middleware auth)
    $idKasir = $request->user()->id;

    // transaksi: semua tersimpan, atau tidak ada yang tersimpan.
    // hasilnya daftar bahan yang kurang (kosong kalau pesanan berhasil disimpan)
    $bahanKurang = DB::transaction(function () use ($dataValid, $idKasir, $biaya, $rincian) {
      $daftarIdBahan = array_keys($rincian['kebutuhanPerBahan']);

      // lockForUpdate: kasir lain yang memesan bahan sama menunggu sampai transaksi ini selesai,
      // jadi stok yang dicek tidak berubah di tengah jalan.
      // orderBy id: dua pesanan bersamaan mengunci dengan urutan sama (mencegah saling menunggu)
      $daftarBahan = Ingredient::whereIn('id', $daftarIdBahan)
        ->orderBy('id')
        ->lockForUpdate()
        ->get();

      // tahap 2: cek stok
      $bahanKurang = $this->cekBahanKurang($daftarBahan, $rincian['kebutuhanPerBahan']);

      // ada yang kurang: keluar sebelum menyimpan apa pun
      if (! empty($bahanKurang)) {
        return $bahanKurang;
      }

      // tahap 3: simpan pesanan, potong stok, hitung ulang ketersediaan
      $this->simpanPesanan($dataValid, $idKasir, $biaya, $rincian, $daftarBahan);

      return [];
    });

    // ditolak: kembali ke form dengan isian lama dan daftar bahan yang kurang
    if (! empty($bahanKurang)) {
      return back()->withInput()->withErrors(['stock' => $bahanKurang]);
    }

    return redirect()->route('kasir.transaction')->with('success', 'Pesanan berhasil dibuat');
  }

  // ubah status satu langkah ke depan: Baru -> Diproses -> Selesai
  public function ubahStatus(Request $request, Transaction $transaction)
  {
    // tombol hanya mengirim status tujuan; Baru dan Dibatalkan tidak pernah jadi tujuan di sini
    $dataValid = $request->validate([
      'status' => 'required|in:Diproses,Selesai',
    ]);

    $statusTujuan = $dataValid['status'];

    // transaksi + kunci: pesanan dibaca ulang dari database, jadi dua kasir yang menekan tombol
    // bersamaan tidak saling menimpa, dan halaman yang sudah basi tidak bisa meloncatkan status
    $pesanGagal = DB::transaction(function () use ($transaction, $statusTujuan) {
      $pesananTerkini = Transaction::lockForUpdate()->find($transaction->id);

      // status yang boleh dituju dari status sekarang (null kalau sudah Selesai atau Dibatalkan)
      $statusBerikutnya = self::ALUR_STATUS[$pesananTerkini->status] ?? null;

      if ($statusBerikutnya !== $statusTujuan) {
        return 'Status tidak bisa diubah dari ' . $pesananTerkini->status . ' ke ' . $statusTujuan
          . '. Urutannya Baru, Diproses, lalu Selesai.';
      }

      $pesananTerkini->update(['status' => $statusTujuan]);

      return null;
    });

    if ($pesanGagal !== null) {
      return back()->with('error', $pesanGagal);
    }

    return back()->with('success', 'Status pesanan berhasil diubah');
  }

  // batalkan pesanan yang masih Baru dan kembalikan bahan yang dulu dipotong
  public function batalkan(Transaction $transaction)
  {
    $pesanGagal = DB::transaction(function () use ($transaction) {
      // baca ulang pesanan dengan kunci, supaya status yang dicek adalah yang terbaru
      $pesananTerkini = Transaction::lockForUpdate()->find($transaction->id);

      // sudah Diproses, Selesai, atau Dibatalkan: tidak boleh dibatalkan
      if ($pesananTerkini->status !== 'Baru') {
        return 'Pesanan hanya bisa dibatalkan selama berstatus Baru.';
      }

      // catatan bahan yang dipotong saat pesanan dibuat: angka inilah yang dikembalikan,
      // bukan hitungan ulang dari resep (resep mungkin sudah diedit sejak itu)
      $catatanBahan = $pesananTerkini->transactionIngredients;
      $daftarIdBahan = $catatanBahan->pluck('ingredient_id');

      // kunci bahan dengan urutan id yang sama seperti store(), mencegah dua proses saling menunggu
      $daftarBahan = Ingredient::whereIn('id', $daftarIdBahan)
        ->orderBy('id')
        ->lockForUpdate()
        ->get()
        ->keyBy('id');

      foreach ($catatanBahan as $catatan) {
        $bahan = $daftarBahan->get($catatan->ingredient_id);

        // tambah stok sebesar yang dulu dipotong
        $bahan->increment('stock', (float) $catatan->quantity);
      }

      // stok naik, jadi menu yang tadinya Habis bisa kembali Tersedia
      $this->hitungUlangKetersediaan($daftarIdBahan);

      $pesananTerkini->update(['status' => 'Dibatalkan']);

      return null;
    });

    if ($pesanGagal !== null) {
      return back()->with('error', $pesanGagal);
    }

    return back()->with('success', 'Pesanan dibatalkan dan stok bahan dikembalikan');
  }

  // tahap 1: dari isian form ke baris detail, subtotal, dan kebutuhan bahan.
  // mengembalikan null kalau ada menu yang tidak boleh dipesan
  private function siapkanBarisDetail(array $barisForm): ?array
  {
    // id menu yang dikirim form, dalam bentuk daftar biasa
    $idMenuDipesan = collect($barisForm)->pluck('menu_id');

    // ambil dari database hanya menu yang boleh dipesan; keyBy('id') supaya mudah dicari per id
    $menuBolehDipesan = Menu::whereIn('id', $idMenuDipesan)
      ->where('status', 'Aktif')
      ->whereNotNull('recipe_id')
      ->with('recipe.recipeDetails.ingredient')
      ->get()
      ->keyBy('id');

    // jumlah yang ditemukan lebih sedikit = ada menu nonaktif / tanpa resep yang ikut terkirim
    if ($menuBolehDipesan->count() !== $idMenuDipesan->count()) {
      return null;
    }

    $subtotal = 0;
    $barisDetail = [];
    // kebutuhan bahan dijumlahkan dari SEMUA menu: [id bahan => total takaran]
    $kebutuhanPerBahan = [];

    foreach ($barisForm as $baris) {
      $menu = $menuBolehDipesan->get($baris['menu_id']);
      $jumlah = (int) $baris['quantity'];

      // harga dibaca dari database, bukan dari form, supaya tidak bisa dipalsukan
      $harga = (float) $menu->selling_price;
      $subtotalBaris = $harga * $jumlah;
      $subtotal += $subtotalBaris;

      // HPP satu porsi menu ini = jumlah (takaran x harga per satuan dasar) semua bahan resepnya.
      // dihitung sekarang, saat pesanan dibuat, supaya laporan tidak ikut berubah
      // kalau harga bahan naik atau turun di kemudian hari
      $hppPerPorsi = 0;


      foreach ($menu->recipe->recipeDetails as $detailResep) {
        // bahan di baris resep ini (sudah dimuat lewat with(), jadi tidak ada query baru)
        $bahanDiResep = $detailResep->ingredient;

        // takaran 1 porsi x harga per satuan dasar; (float) pada NULL menghasilkan 0
        $hppPerPorsi += (float) $detailResep->amount * (float) $bahanDiResep->current_price;
      }

      // nama dan harga disalin ke detail, supaya pesanan lama tidak berubah kalau menu diubah
      $barisDetail[] = [
        'menu_id' => $menu->id,
        'menu_name' => $menu->menu_name,
        'quantity' => $jumlah,
        'price' => $harga,
        'hpp' => round($hppPerPorsi, 3),
        'subtotal' => $subtotalBaris,
      ];

      foreach ($menu->recipe->recipeDetails as $detailResep) {
        $idBahan = $detailResep->ingredient_id;

        // takaran 1 porsi x jumlah porsi yang dipesan
        $dibutuhkan = (float) $detailResep->amount * $jumlah;

        // bahan yang sama dari menu berbeda dijumlahkan
        $kebutuhanPerBahan[$idBahan] = ($kebutuhanPerBahan[$idBahan] ?? 0) + $dibutuhkan;
      }
    }

    return [
      'subtotal' => $subtotal,
      'barisDetail' => $barisDetail,
      'kebutuhanPerBahan' => $kebutuhanPerBahan,
    ];
  }

  // tahap 2: bandingkan kebutuhan dengan stok. $daftarBahan sudah dikunci oleh store().
  // mengembalikan satu kalimat per bahan yang kurang (daftar kosong = semua cukup)
  private function cekBahanKurang($daftarBahan, array $kebutuhanPerBahan): array
  {
    $bahanKurang = [];

    foreach ($daftarBahan as $bahan) {
      // total kebutuhan bahan ini, 3 desimal sesuai kolom stok supaya selisih
      // sangat kecil akibat perkalian desimal tidak dianggap kurang
      $dibutuhkan = round($kebutuhanPerBahan[$bahan->id], 3);
      $stok = (float) $bahan->stock;

      if ($stok < $dibutuhkan) {
        $bahanKurang[] = $bahan->ingredient_name
          . ': butuh ' . $this->formatAmount($dibutuhkan) . ' ' . $bahan->unit
          . ', stok ' . $this->formatAmount($stok) . ' ' . $bahan->unit
          . ', kurang ' . $this->formatAmount($dibutuhkan - $stok) . ' ' . $bahan->unit;
      }
    }

    return $bahanKurang;
  }

  // tahap 3: stok sudah dipastikan cukup, jadi simpan pesanan, potong stok, hitung ulang ketersediaan
  private function simpanPesanan(array $dataValid, int $idKasir, array $biaya, array $rincian, $daftarBahan): void
  {
    // data dari form + data yang diisi server, digabung dengan empat angka biaya
    $pesanan = Transaction::create(array_merge([
      'table_number' => $dataValid['table_number'],
      'cashier_id' => $idKasir,
      'transaction_date' => now(),
      'payment_method' => $dataValid['payment_method'],
      'status' => 'Baru',
    ], $biaya));

    // transaction_id terisi otomatis lewat relasi
    $pesanan->transactionDetails()->createMany($rincian['barisDetail']);

    foreach ($daftarBahan as $bahan) {
      // jumlah yang dipotong dari bahan ini; dipakai dua kali, jadi dihitung sekali
      $jumlahDipotong = round($rincian['kebutuhanPerBahan'][$bahan->id], 3);

      // potong stok
      $bahan->decrement('stock', $jumlahDipotong);

      // catat yang dipotong, supaya pembatalan nanti mengembalikan angka yang persis sama
      $pesanan->transactionIngredients()->create([
        'ingredient_id' => $bahan->id,
        'quantity' => $jumlahDipotong,
      ]);
    }

    // stok sudah terpotong, jadi ketersediaan menu yang memakai bahan ini dihitung ulang
    $this->hitungUlangKetersediaan($daftarBahan->pluck('id'));
  }

  // hitung ulang ketersediaan semua menu yang resepnya memakai salah satu bahan di $daftarIdBahan.
  // dipanggil setiap kali stok berubah: saat pesanan dibuat (stok turun) dan saat dibatalkan (stok naik)
  private function hitungUlangKetersediaan($daftarIdBahan): void
  {
    $daftarMenuTerdampak = Menu::whereNotNull('recipe_id')
      ->whereHas('recipe.recipeDetails', function ($kueri) use ($daftarIdBahan) {
        $kueri->whereIn('ingredient_id', $daftarIdBahan);
      })
      ->with('recipe.recipeDetails.ingredient')
      ->get();

    // aturan yang sama seperti saat menu disimpan, satu salinan di Recipe::availabilityStatus()
    foreach ($daftarMenuTerdampak as $menuTerdampak) {
      $menuTerdampak->update(['availability_status' => $menuTerdampak->recipe->availabilityStatus()]);
    }
  }

  // angka takaran apa adanya: 3 desimal lalu nol di belakang dibuang (450.000 -> "450", 0.5 -> "0,5")
  private function formatAmount(float $value): string
  {
    return rtrim(rtrim(number_format($value, 3, ',', '.'), '0'), ',');
  }

  private function messages(): array
  {
    return [
      'table_number.required' => 'Pilih nomor meja.',
      'table_number.between' => 'Nomor meja harus antara 1 sampai 10.',
      'payment_method.required' => 'Pilih metode pembayaran.',
      'payment_method.in' => 'Metode pembayaran tidak dikenal.',
      'menus.required' => 'Tambahkan minimal satu menu.',
      'menus.*.menu_id.required' => 'Pilih menu.',
      'menus.*.menu_id.distinct' => 'Menu ini sudah dipilih di baris lain.',
      'menus.*.menu_id.exists' => 'Menu tidak ditemukan.',
      'menus.*.quantity.required' => 'Isi jumlah.',
      'menus.*.quantity.integer' => 'Jumlah harus bilangan bulat.',
      'menus.*.quantity.min' => 'Jumlah minimal 1.',
    ];
  }
}
