<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Bambank (Kasir)',
            'username' => 'kasir',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
        ]);

        User::create([
            'name' => 'Ndii (Pemilik Usaha)',
            'username' => 'pemilik',
            'password' => Hash::make('pemilik123'),
            'role' => 'pemilik',
        ]);
    }
}
