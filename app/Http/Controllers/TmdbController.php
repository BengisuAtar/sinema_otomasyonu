<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Movie;
use Illuminate\Support\Str;

class TmdbController extends Controller
{
    public function fetchMovies()
    {
        $sayac = 0; // Kaç film eklendiğini takip etmek için

        // Herhangi bir dil veya tür şartı olmadan sadece genel popüler filmleri çekiyoruz (İlk 8 Sayfa = 160 Film)
        for ($page = 1; $page <= 8; $page++) {
            $response = Http::withoutVerifying()
                ->withToken(env('TMDB_TOKEN'))
                ->get(env('TMDB_BASE_URL') . '/movie/popular', [
                    'language' => 'tr-TR', 
                    'page' => $page          
                ]);

            if ($response->successful()) {
                $movies = $response->json('results');
                foreach ($movies as $movie) {
                    if ($this->kaydet($movie)) {
                        $sayac++;
                    }
                }
            }
        }

        return "Şahane! Toplam {$sayac} adet popüler film herhangi bir kısıtlama olmadan başarıyla çekildi ve vitrine eklendi.";
    }

    /**
     * Veritabanına kaydetme işlemi
     */
    private function kaydet($movie)
    {
        // Afişi olmayan filmleri listeye almıyoruz ki tasarım bozulmasın
        if (empty($movie['poster_path'])) {
            return false;
        }

        Movie::updateOrCreate(
            ['tmdb_id' => $movie['id']],
            [
                'title' => $movie['title'],
                'slug' => Str::slug($movie['title']) . '-' . $movie['id'], 
                'overview' => $movie['overview'] ?? '',
                'poster_path' => $movie['poster_path'], 
                'release_date' => !empty($movie['release_date']) ? $movie['release_date'] : null,
                'vote_average' => $movie['vote_average'],
                'genres' => $movie['genre_ids'] ?? [], 
            ]
        );

        return true;
    }
}