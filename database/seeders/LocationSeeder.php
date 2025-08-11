<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;


class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Location::insert([
            [
                'name' => 'Class 1',
                'slug' => Str::slug('Class 1'),
                'description' => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae eum voluptatum enim ea dignissimos non necessitatibus error quos culpa? Consectetur neque mollitia obcaecati ea?",
            ],
            [
                'name' => 'Class 2',
                'slug' => Str::slug('Class 2'),
                'description' => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae eum voluptatum enim ea dignissimos non necessitatibus error quos culpa? Consectetur neque mollitia obcaecati ea?",
            ],
            [
                'name' => 'Class 3',
                'slug' => Str::slug('Class 3'),
                'description' => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae eum voluptatum enim ea dignissimos non necessitatibus error quos culpa? Consectetur neque mollitia obcaecati ea?",
            ],
            [
                'name' => 'Class 4',
                'slug' => Str::slug('Class 4'),
                'description' => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae eum voluptatum enim ea dignissimos non necessitatibus error quos culpa? Consectetur neque mollitia obcaecati ea?",
            ],
            [
                'name' => 'Class 5',
                'slug' => Str::slug('Class 5'),
                'description' => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Repudiandae eum voluptatum enim ea dignissimos non necessitatibus error quos culpa? Consectetur neque mollitia obcaecati ea?",
            ],
        ]);
    }
}
