<?php

// use App ini digunakan untuk mengimpor class Post yang ada di dalam folder Models

use App\Models\Category;
use App\Models\Post;
use App\Models\User;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('home', ['title' => 'home-page']);
});
Route::get('/about', function () {
    return view('about', ['title' => 'John Doe']);
});

Route::get('/posts', function () {


 

     return view('posts', ['title' => 'Blog', 'posts'=> Post::Filter(request(['search','category', 'author']))->latest()->paginate(5)->withQueryString()]);
   
 });

// karena laravel find nya menggunakan id dan kita maunya menggunakan slug
// Route Model Binding di Laravel adalah fitur yang membuat Laravel otomatis mengambil data model dari database berdasarkan parameter rute
// disini kita menggunakan Post $post, artinya kita akan mengambil data model Post berdasarkan slug yang diberikan
// $post:slug artinya kita akan mengambil data model Post berdasarkan slug yang diberikan di url
// jadi ketika kita mengakses /posts/slug-post, laravel akan otomatis mencari post dengan slug slug-post
// jika tidak ditemukan, laravel akan mengembalikan 404 not found


Route::get('/posts/{post:slug}', function (Post $post) {


    return view('post', [
        'title' => 'single-post',
        'post' => $post
    ]);
});

// Route Model Binding untuk User
// kita akan mengambil data model user yang sesuai dengan usernya 
// menampilkan semua post yang dibuat oleh user tersebut
// ini bisa dilakukan karena kita sudah mendefinisikan relasi antara User dan Post di model User
Route::get('/authors/{user:username}', function (User $user) {


    return view('posts', [
        'title' => count($user->posts) . ' Artikel by ' . $user->name,
        'posts' => $user->posts //posts ini diambil dari models posts yang 
        //sudah didefinisikan relasinya di model User
    ]);
});

// Route Model Binding untuk Category
// kita akan mengambil data model category yang sesuai dengan slugnya
// menampilkan semua post yang memiliki  category tersebut
// ini bisa dilakukan karena kita sudah mendefinisikan relasi antara Category dan Post di model category
Route::get('/categories/{category:slug}', function (Category $category) {


    return view('posts', [
        'title' => 'Post in ' . $category->name,
        'posts' => $category->posts //posts ini diambil dari models Category yang 
        //sudah didefinisikan relasinya di model Category
    ]);
});







Route::get('/contact', function () {
    return view('contact', ['title' => '@izashry']);
});
