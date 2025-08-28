<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat 100 post dengan memanfaatkan user & category yang sudah ada
        Post::factory(100)
            ->recycle(User::all())
            ->recycle(Category::all())
            ->create();
    }
}
