<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $users = [
      [
        'role' => 'manajer',
        'username' => 'asep',
        'nomor_telepon' => '081234567891',
        'password' => 'password123',
      ],
      [
        'role' => 'kasir',
        'username' => 'ujang',
        'nomor_telepon' => '081234567892',
        'password' => 'password123',
      ],
      [
        'role' => 'pelanggan',
        'nomor_telepon' => '081234567893',
        'password' => 'password123',
      ],
    ];

    foreach ($users as $userData) {
      $identity = isset($userData['username'])
        ? ['username' => $userData['username']]
        : ['nomor_telepon' => $userData['nomor_telepon']];

      $user = User::updateOrCreate(
        $identity,
        [
          'username' => $userData['username'] ?? null,
          'nomor_telepon' => $userData['nomor_telepon'],
          'password' => $userData['password'],
        ],
      );

      $user->role = $userData['role'];
      $user->save();
    }
  }
}
