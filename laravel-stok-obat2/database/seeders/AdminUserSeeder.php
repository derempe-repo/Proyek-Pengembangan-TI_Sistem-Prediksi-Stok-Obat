<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Akun demo tunggal untuk mengakses sistem.
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@apotekowi.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin12345'),
            ]
        );
    }
}
