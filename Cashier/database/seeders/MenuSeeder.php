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
            // Kopi (category_id: 1)
            [
                'category_id' => 1,
                'name' => 'Espresso',
                'description' => 'Kopi espresso single shot',
                'price' => 15000,
                'is_available' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Americano',
                'description' => 'Espresso dengan air panas',
                'price' => 18000,
                'is_available' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Cappuccino',
                'description' => 'Espresso dengan susu dan foam',
                'price' => 22000,
                'is_available' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Latte',
                'description' => 'Espresso dengan susu steamed',
                'price' => 25000,
                'is_available' => true,
            ],
            // Non Kopi (category_id: 2)
            [
                'category_id' => 2,
                'name' => 'Teh Tarik',
                'description' => 'Teh dengan susu',
                'price' => 12000,
                'is_available' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Chocolate',
                'description' => 'Cokelat panas',
                'price' => 20000,
                'is_available' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Lemon Tea',
                'description' => 'Teh lemon segar',
                'price' => 15000,
                'is_available' => true,
            ],
            // Makanan Berat (category_id: 3)
            [
                'category_id' => 3,
                'name' => 'Nasi Goreng',
                'description' => 'Nasi goreng spesial',
                'price' => 25000,
                'is_available' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Mie Goreng',
                'description' => 'Mie goreng spesial',
                'price' => 22000,
                'is_available' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Sandwich',
                'description' => 'Sandwich isi ayam dan sayur',
                'price' => 20000,
                'is_available' => true,
            ],
            // Snack (category_id: 4)
            [
                'category_id' => 4,
                'name' => 'French Fries',
                'description' => 'Kentang goreng crispy',
                'price' => 15000,
                'is_available' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Onion Rings',
                'description' => 'Bawang bombay goreng tepung',
                'price' => 18000,
                'is_available' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Pisang Goreng',
                'description' => 'Pisang goreng crispy',
                'price' => 12000,
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
