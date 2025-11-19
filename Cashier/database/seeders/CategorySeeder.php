<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kopi',
                'type' => 'minuman',
                'description' => 'Berbagai jenis kopi pilihan',
            ],
            [
                'name' => 'Non Kopi',
                'type' => 'minuman',
                'description' => 'Minuman non kopi',
            ],
            [
                'name' => 'Makanan Berat',
                'type' => 'makanan',
                'description' => 'Menu makanan berat',
            ],
            [
                'name' => 'Snack',
                'type' => 'cemilan',
                'description' => 'Cemilan dan snack',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
