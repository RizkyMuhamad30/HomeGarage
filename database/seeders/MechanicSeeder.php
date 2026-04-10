<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MechanicSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'mekanik@bengkel.com'],
            [
                'name' => 'Mekanik Demo',
                'password' => Hash::make('password'),
            ]
        );
    }
}
