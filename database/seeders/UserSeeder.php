<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@culturamanzanillo.cu'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
            ]
        );

        User::factory()->count(5)->create();
    }
}
