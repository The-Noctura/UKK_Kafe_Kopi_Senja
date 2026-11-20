<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
  /** @use HasFactory<UserFactory> */
  use HasFactory, Notifiable;

  // must_change_password ikut di sini supaya bisa diisi lewat update()
  protected $fillable = ['username', 'nomor_telepon', 'password', 'must_change_password'];

  protected $hidden = ['password', 'remember token'];

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      'email_verified_at' => 'datetime',
      'password' => 'hashed',
      // kolom boolean terbaca sebagai true/false, bukan 1/0
      'must_change_password' => 'boolean',
    ];
  }



  public function cashierTransaction(): HasMany
  {
    return $this->hasMany(Transaction::class, 'cashier_id');
  }

  public function customerTransaction(): HasMany
  {
    return $this->hasMany(Transaction::class, 'customer_id');
  }
}
