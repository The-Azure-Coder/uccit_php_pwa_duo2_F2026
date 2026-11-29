<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // The starter kit's hashed cast stores this demo password as a hash.
        User::firstOrCreate(
            ['email' => 'tyresemorgan@gmail.com'],
            [
                'name' => 'Tyrese Morgan',
                'password' => 'Pa$$word01',
            ],
        );
    }
}
