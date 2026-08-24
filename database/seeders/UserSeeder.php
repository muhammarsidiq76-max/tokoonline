<?php


namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin Toko
        User::firstOrCreate(
            ['email' => 'admin@tokokita.com'],
            [
                'name' => 'Admin Toko',
                'password' => Hash::make('admin12345'),
                'phone' => '087842089307',
                'address' => 'Jl. Toko Utama No. 1, Jakarta',
                'role' => 'admin',
            ]
        );

        // 2. Akun Pembeli (Buyer)
        User::firstOrCreate(
            ['email' => 'pembeli@gmail.com'],
            [
                'name' => 'Pembeli Pertama',
                'password' => Hash::make('password123'),
                'phone' => '089876543210',
                'address' => 'Jl. Mawar Raya No. 45, Bogor',
                'role' => 'buyer',
            ]
        );

        $this->call([
            UserSeeder::class,
        ]);
    }
}

