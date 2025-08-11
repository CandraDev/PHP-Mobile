<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Item::insert([
            [
                'name' => 'Student Chair',
                'code' => 'CH-1',
                'quantity' => 30,
                'condition' => 'Normal',
                'location_id' => 1,
                'category_id' => 2,
            ],
            [
                'name' => 'Student Table',
                'code' => 'TB-1',
                'quantity' => 14,
                'condition' => 'Normal',
                'location_id' => 1,
                'category_id' => 2,
            ],
        ]);
    }
}
