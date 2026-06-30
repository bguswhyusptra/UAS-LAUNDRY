<?php
// database/seeders/UserSeeder.php
// SOAL 02 & 03: data user dari database untuk login

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Kuchex',
            'email'    => 'admin@kuchex.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name'     => 'Operator',
            'email'    => 'operator@kuchex.com',
            'password' => Hash::make('password'),
        ]);
    }
}
