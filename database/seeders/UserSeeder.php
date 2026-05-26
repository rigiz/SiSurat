<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Ahmad Danu',
            'email'    => 'admin@surat.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Kusuma Budi',
            'email'    => 'kabag@surat.com',
            'password' => Hash::make('password123'),
            'role'     => 'kabag',
        ]);
    }
}
