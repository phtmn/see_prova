<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => '#', 'slug' => '#', 'is_active' => 1],
            ['name' => 'Achados e Perdidos', 'slug' => 'achados-e-perdidos', 'is_active' => 1],            
        ];

        Category::insert($categories);
    }
}
