<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@estoque.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('123456'),
            ]
        );
    }
}
