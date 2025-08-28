<?php

namespace App\Models;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// class ini mewarisi class abstrak yang namanya Model (dibuat oleh laravel) yang memiliki banyak fungsi 
// dan laravel akan memetakan class Post dengan sebuah tabel di database yang bernama posts
// karena laravel mengikuti konvensi penamaan tabel, yaitu versi jamaknya  dari nama class
class Post extends Model 
{
    // jika nama tabel tidak sesuai dengan konvensi, kita bisa mendeklarasikan nama tabelnya
    // protected $table = 'nama_tabel';

    // jika primary key nya bukan id, kita bisa mendeklarasikan nama primary keynya
    // protected $primaryKey = 'nama_primary_key';
    use HasFactory;

    // apa saja yang tidak boleh diisi manual yaitu id 
    // karena id akan diisi otomatis oleh laravel
    protected $guarded = ['id'];

    // jika kita ingin mengambil relasi author dan category secara otomatis ketika mengambil data post
    // kita bisa menggunakan properti $with
    // ini akan mengoptimalkan query yang dihasilkan oleh laravel
    // disebut eager loading
    // author dan category adalah relasi yang sudah didefinisikan di bawah
    protected $with = ['author', 'category'];

    public function author(): BelongsTo
    {
        // Setiap post dimiliki oleh satu user (One-to-Many dari sisi post)
        // Artinya: satu user bisa memiliki banyak post,
        // tetapi satu post hanya dimiliki oleh satu user.
        // post belongs to  ke table user
        return $this->belongsTo(User::class);
    }

    // relasi antara post dan category
    public function category(): BelongsTo
    {
        // Setiap post dimiliki oleh satu kategori (One-to-Many dari sisi post)
        // tetapi satu post hanya dimiliki oleh satu kategori.
        // post belongs to ke table category
        return $this->belongsTo(Category::class);
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        // Filter by search
        if (isset($filters['search']) && $filters['search']) {
            $query->where('title', 'like', '%' . $filters['search'] . '%');
        }

        // Filter by category
        if (isset($filters['category']) && $filters['category']) {
            $query->whereHas('category', function ($q) use ($filters) {
                $q->where('slug', $filters['category']);
            });
        }

        // Filter by category
        if (isset($filters['author']) && $filters['author']) {
            $query->whereHas('author', function ($q) use ($filters) {
                $q->where('username', $filters['author']);
            });
        }
    }
    
}
