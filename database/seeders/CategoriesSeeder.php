<?php 

namespace Database\Seeders;

use App\Models\categories;
use App\Models\Category; // Pastikan namespace model kamu benar
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder 
{
    public function run(): void 
    {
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
