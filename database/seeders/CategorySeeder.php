<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;


class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            [
                'name' => 'Electronic',
                'slug' => Str::slug('Electronic'),
                'description' => "Lorem ipsum dolor sit amet consectetur, adipisicing elit. Suscipit nulla sint sequi corrupti placeat vel, autem, beatae adipisci est quo quasi quod! Repellendus!",
            ],
            [
                'name' => 'Furniture',
                'slug' => Str::slug('Furniture'),
                'description' => "Lorem ipsum dolor sit amet consectetur, adipisicing elit. Suscipit nulla sint sequi corrupti placeat vel, autem, beatae adipisci est quo quasi quod! Repellendus!",
            ],
            [
                'name' => 'Stationery',
                'slug' => Str::slug('Stationary'),
                'description' => "Lorem ipsum dolor sit amet consectetur, adipisicing elit. Suscipit nulla sint sequi corrupti placeat vel, autem, beatae adipisci est quo quasi quod! Repellendus!",
            ],
        ]);
    }
}
