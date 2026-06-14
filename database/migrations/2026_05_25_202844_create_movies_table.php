<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tmdb_id')->unique()->nullable(); // TMDb API'den gelecek eşsiz ID
            $table->string('title');
            $table->string('slug')->unique(); // SEO uyumlu URL'ler için
            $table->text('overview')->nullable(); // Film özeti
            $table->string('poster_path')->nullable(); // Afiş görseli URL'si
            $table->date('release_date')->nullable();
            $table->decimal('vote_average', 3, 1)->default(0); // 8.5 gibi puanlamalar için
            $table->json('genres')->nullable(); // Kategorileri JSON formatında tutarak performansı artırıyoruz
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};

