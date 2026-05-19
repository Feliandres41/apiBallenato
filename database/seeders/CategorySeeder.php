<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;


class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            ['name' => 'Paseo',    'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Merengue', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Son',      'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Puya',     'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
