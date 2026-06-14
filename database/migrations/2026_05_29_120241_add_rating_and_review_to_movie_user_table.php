<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('movie_user', function (Blueprint $table) {
            // Sütun zaten var mı diye kontrol ediyoruz, yoksa ekliyoruz
            if (!Schema::hasColumn('movie_user', 'rating')) {
                $table->tinyInteger('rating')->nullable()->after('status');
            }
            
            if (!Schema::hasColumn('movie_user', 'review')) {
                $table->text('review')->nullable()->after('rating');
            }
        });
    }

    public function down(): void
    {
        Schema::table('movie_user', function (Blueprint $table) {
            if (Schema::hasColumn('movie_user', 'rating')) {
                $table->dropColumn('rating');
            }
            if (Schema::hasColumn('movie_user', 'review')) {
                $table->dropColumn('review');
            }
        });
    }
};