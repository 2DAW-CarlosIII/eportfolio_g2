<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Ana López',
            'email' => 'ana.lopez@eportfolio.test',
            'password' => Hash::make('ana-secreta'),
        ]);

        User::factory(3)->create();
    }
}
