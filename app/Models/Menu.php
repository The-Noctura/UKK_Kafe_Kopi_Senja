<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
  protected $fillable = [
    'recipe_id',
    'menu_name',
    'kategori',
    'selling_price',
    'status',
    'availability_status'
  ];

  public function recipe(): BelongsTo
  {
    return $this->belongsTo(Recipe::class);
  }

  public function transactionDetails(): HasMany
  {
    return $this->hasMany(TransactionDetail::class);
  }

  // hitung ulang ketersediaan semua menu yang resepnya memakai salah satu bahan di $daftarIdBahan.
  // dipanggil setiap kali stok berubah (pesanan, pembatalan, stok masuk).
  // static karena tidak terikat ke satu menu: ia mencari sendiri menu mana yang terdampak
  public static function hitungUlangKetersediaan($daftarIdBahan): void
  {
    $daftarMenuTerdampak = self::whereNotNull('recipe_id')
      ->whereHas('recipe.recipeDetails', function ($kueri) use ($daftarIdBahan) {
        $kueri->whereIn('ingredient_id', $daftarIdBahan);
      })
      // muat resep, detail, dan bahan sekaligus; stok dibaca segar dari database
      ->with('recipe.recipeDetails.ingredient')
      ->get();

    foreach ($daftarMenuTerdampak as $menuTerdampak) {
      // aturan Tersedia/Habis hanya ada di satu tempat: Recipe::availabilityStatus()
      $menuTerdampak->update(['availability_status' => $menuTerdampak->recipe->availabilityStatus()]);
    }
  }
}
