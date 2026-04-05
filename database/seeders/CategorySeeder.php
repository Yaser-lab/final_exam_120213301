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
    public function run()
    {
    $categories = [
        ['name' => 'Web Development'],
        ['name' => 'Mobile Apps'],
        ['name' => 'UI/UX Design'],
        ['name' => 'Quality Assurance'],
        ['name' => 'DevOps'],
    ];

    foreach ($categories as $cat) {
        Category::create($cat);
    }
    }
}
