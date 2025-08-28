<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;
    

    protected $fillable = ['name', 'slug'];

    // Relasi ke model Post
    // satu kategori bisa memiliki banyak post
    // jadi kita buat relasi one to many
    // di model Category
    // dengan nama method posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
