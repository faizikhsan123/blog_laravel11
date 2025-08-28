<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            // untuk author_id yang akan terhubung ke tabel users
            // dengan foreign key yang nama tabelnya users
            // dan indexnya bernama posts_author_id
            // jadi setiap post akan memiliki author_id yang merupakan id dari user
            // yang diambil dari  model User 
            // yang dibuat dengan factory User::factory()
            'author_id' => User::factory(),

            // jadi kita buat category_id di table posts 
            // yang akan terhubung ke tabel categories
            // yang nama fieldnya category_id
            // ini di factory PostFactory
            'category_id' => Category::factory(),
           
            
            
          
            

            'slug' => Str::slug(fake()->sentence()),
            'body' => fake()->paragraphs(3, true),
        ];
    }
}
