<?php
namespace Database\Seeders;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        //
        Category::create([
            'name' => 'web development',
            'slug' => 'web-development',
            'color' => 'red',
        ]);

        Category::create([
            'name' => 'mobile development',
            'slug' => 'mobile-development',
            'color' => 'blue',
        ]);

        Category::create([
            'name' => 'data science',
            'slug' => 'data-science',
            'color' => 'green',
        ]);

        Category::create([
            'name' => 'machine learning',
            'slug' => 'machine-learning',
            'color' => 'purple',
        ]);

        Category::create([
            'name' => 'artificial intelligence',
            'slug' => 'artificial-intelligence',
            'color' => 'orange',
        ]);
    }
}
