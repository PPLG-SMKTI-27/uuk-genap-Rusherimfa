<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        User::factory()->create([
            'email' => 'admin@linux.com',
            'name' => 'Administrator',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    

        User::factory()->create([
            'email' => 'petugas@linux.com',
            'name' => 'Petugas Kasir',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);
    }
}
