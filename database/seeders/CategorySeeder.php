<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bakso',
                'icon' => 'heroicon-o-fire',
                'color' => 'danger',
                'sort_order' => 1,
            ],
            [
                'name' => 'Mie Ayam',
                'icon' => 'heroicon-o-beaker',
                'color' => 'warning',
                'sort_order' => 2,
            ],
            [
                'name' => 'Nasi',
                'icon' => 'heroicon-o-home',
                'color' => 'success',
                'sort_order' => 3,
            ],
            [
                'name' => 'Minuman',
                'icon' => 'heroicon-o-cube',
                'color' => 'info',
                'sort_order' => 4,
            ],
            [
                'name' => 'Cemilan',
                'icon' => 'heroicon-o-sparkles',
                'color' => 'secondary',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'icon' => $cat['icon'],
                    'color' => $cat['color'],
                    'sort_order' => $cat['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
