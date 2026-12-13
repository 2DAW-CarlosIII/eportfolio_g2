<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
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
