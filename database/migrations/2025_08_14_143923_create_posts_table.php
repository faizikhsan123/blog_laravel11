<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
         
            // author id akan terhubung ke tabel users
            // dengan foreign key yang nama tabelnya users
            // dan indexnya bernama posts_author_id
       
            $table->foreignId('author_id')->constrained(
                table: 'users',
                // table posts yang terhubung dengan author_id
                indexName: 'posts_author_id'
            );

            // jadi kita buat category_id di table posts
            // yang akan terhubung ke tabel categories
            // yang nama fieldnya category_id
            // dan indexnya bernama posts_category_id
            // ini relasi antar tabel posts dan categories
            $table->foreignId('category_id')->constrained(
                table: 'categories',
                // table posts yang terhubung dengan category_id
                indexName: 'posts_category_id'
            );
          
        

           

          
          
            $table->string('slug')->unique();
            $table->text('body');
            
            // timestamp kapan dibuat dan kapan diupdate
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
