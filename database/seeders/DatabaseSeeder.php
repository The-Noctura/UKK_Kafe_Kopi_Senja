<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  use WithoutModelEvents;

  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    User::create([
      'role' => 'manajer',
      'username' => 'asep',
      'nomor_telepon' => '081234567891',
      'password' => 'password123',
    ]);

    User::create([
      'role' => 'kasir',
      'username' => 'ujang',
      'nomor_telepon' => '081234567892',
      'password' => 'password123',
    ]);
  }
}
