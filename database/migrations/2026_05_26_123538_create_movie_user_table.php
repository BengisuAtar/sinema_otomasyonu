<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movie_user', function (Blueprint $table) {
            $table->id();
            
            // Hangi kullanıcı? (Silinirse verileri de silinsin: cascadeOnDelete)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Hangi film?
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            
            // Durum: 'watched' (İzledim) veya 'watchlist' (Listemde)
            $table->string('status')->default('watched'); 
            
            // Kullanıcının filme verdiği kendi puanı (ileride eklenebilir)
            $table->tinyInteger('rating')->nullable(); 
            
            $table->timestamps();

            // Bir kullanıcı aynı filmi iki kez ekleyemesin diye kilit koyuyoruz
            $table->unique(['user_id', 'movie_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movie_user');
    }
};