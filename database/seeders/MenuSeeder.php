<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Nasi Goreng',
                'category' => 'makanan',
                'price' => 25000,
                'description' => 'Nasi goreng spesial dengan telur, ayam, dan sayuran'
            ],
            [
                'name' => 'Ayam Bakar',
                'category' => 'makanan',
                'price' => 30000,
                'description' => 'Ayam bakar dengan bumbu rempah khas'
            ],
            [
                'name' => 'Sate Ayam',
                'category' => 'makanan',
                'price' => 20000,
                'description' => 'Sate ayam dengan bumbu kacang'
            ],
            [
                'name' => 'Gado-Gado',
                'category' => 'makanan',
                'price' => 18000,
                'description' => 'Sayuran rebus dengan bumbu kacang'
            ],
            [
                'name' => 'Es Teh Manis',
                'category' => 'minuman',
                'price' => 5000,
                'description' => 'Teh manis dingin'
            ],
            [
                'name' => 'Jus Jeruk',
                'category' => 'minuman',
                'price' => 10000,
                'description' => 'Jus jeruk segar'
            ],
            [
                'name' => 'Kopi Hitam',
                'category' => 'minuman',
                'price' => 8000,
                'description' => 'Kopi hitam panas'
            ],
            [
                'name' => 'Air Mineral',
                'category' => 'minuman',
                'price' => 3000,
                'description' => 'Air mineral dalam kemasan'
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
