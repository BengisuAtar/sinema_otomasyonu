<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Movie extends Model
{
    use HasFactory;

    // Toplu veri eklemeye (Mass Assignment) izin verilen sütunlar
    protected $fillable = [
        'tmdb_id',
        'title',
        'slug',
        'overview',
        'poster_path',
        'release_date',
        'vote_average',
        'genres',
    ];

    // Veritabanındaki JSON veriyi otomatik olarak Array'e çevirir (Modern Laravel Özelliği)
    protected $casts = [
        'genres' => 'array',
        'release_date' => 'date',
        'vote_average' => 'decimal:1',
    ];

    /**
     * Bu filmi izleyen veya listesine ekleyen kullanıcılar
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('status', 'rating', 'review') // Pivot tablodaki ekstra veriler
                    ->withTimestamps();
    }
}

