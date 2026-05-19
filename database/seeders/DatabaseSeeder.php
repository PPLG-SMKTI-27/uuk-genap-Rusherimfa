<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\categories;
use Illuminate\Database\CategoriesSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
    
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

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


        $categories = [
            ['category_name' => 'Sembako', 'description' => 'Kebutuhan pokok sehari-hari seperti beras, minyak, gula, dll.'],
            ['category_name' => 'Alat Tulis', 'description' => 'Perlengkapan tulis menulis seperti pulpen, pensil, buku, dll.'],
            ['category_name' => 'Minuman', 'description' => 'Berbagai jenis minuman kemasan dan minuman segar.'],
            ['category_name' => 'Snack & Camilan', 'description' => 'Makanan ringan dan camilan berbagai merek.'],
            ['category_name' => 'Kebersihan', 'description' => 'Produk kebersihan rumah tangga dan personal.'],
        ];

        foreach ($categories as $category) {
            
            categories::firstOrCreate(
                ['category_name' => $category['category_name']], 
                ['description' => $category['description']]
            );
        }
    }
}
