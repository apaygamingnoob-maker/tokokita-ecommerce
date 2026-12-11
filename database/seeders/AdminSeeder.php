<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tokokita.test'],
            [
                'name' => 'Administrator Toko Kita',
                'password' => Hash::make('Admin123'),
                'role' => 'admin',
                'phone' => '083214542167',
                'address' => 'Kantor Toko Kita',
            ]
        );
    }
}
