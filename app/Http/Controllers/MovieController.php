<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use App\Models\User;

class MovieController extends Controller
{
    // $movie parametresi, URL'deki slug'a göre filmi otomatik bulup getirir
    public function show(Movie $movie)
    {
        // Filmi, 'movies.show' isimli yeni bir görünüme gönderiyoruz
        return view('movies.show', compact('movie'));
    }
   public function toggleStatus(Request $request, Movie $movie)
    {
        $status = $request->input('status', 'watched'); // 'watched' veya 'watchlist' gelecek
        $user = auth()->user();

        $existing = $user->movies()->where('movie_id', $movie->id)->first();

        if ($existing) {
            // Eğer aynı butona tekrar bastıysa (örneğin 'İzledim'i kaldırmak istiyorsa)
            if ($existing->pivot->status === $status) {
                // Eğer kullanıcının bir yorumu veya puanı varsa, satırı SİLME!
                if (!is_null($existing->pivot->rating) || !is_null($existing->pivot->review)) {
                    // Sadece durumunu 'none' yaparak listelerden düşür (Veritabanı null hatası vermez)
                    $user->movies()->updateExistingPivot($movie->id, ['status' => 'none']);
                } else {
                    // Eğer puanı veya yorumu yoksa, veritabanını meşgul etme, tamamen temizle
                    $user->movies()->detach($movie->id);
                }
            } else {
                // Farklı bir duruma geçirdiyse (Listemden -> İzledime) güncelle
                $user->movies()->updateExistingPivot($movie->id, ['status' => $status]);
            }
        } else {
            // Hiç kaydı yoksa yeni ekle
            $user->movies()->attach($movie->id, ['status' => $status]);
        }

        return back();
    }
    public function myMovies()
    {
        $user = auth()->user();

        // Giriş yapmış kullanıcının sadece 'izlediği' filmleri çekiyoruz
        $watchedMovies = $user->movies()->where('status', 'watched')->get();

        // Giriş yapmış kullanıcının sadece 'izleme listesindeki' filmleri çekiyoruz
        $watchlistMovies = $user->movies()->where('status', 'watchlist')->get();

        return view('movies.my-movies', compact('watchedMovies', 'watchlistMovies'));
    }
    public function addReview(Request $request, Movie $movie)
    {
        // Gelen veriyi kontrol et
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        $user = auth()->user();
        $existing = $user->movies()->where('movie_id', $movie->id)->first();

        if ($existing) {
            // Kullanıcının kaydı varsa sadece puan ve yorumu güncelle
            $user->movies()->updateExistingPivot($movie->id, [
                'rating' => $request->rating,
                'review' => $request->review,
            ]);
        } else {
            // Kaydı yoksa, "İzledim" durumuyla birlikte puanı ekle
            $user->movies()->attach($movie->id, [
                'status' => 'watched',
                'rating' => $request->rating,
                'review' => $request->review,
            ]);
        }

        return back(); // Sayfayı yenile
    }
    public function deleteReview(Movie $movie, User $user)
    {
        // Güvenlik Kontrolü: Yorumu sadece sahibi VEYA bir Admin silebilir
        if (auth()->id() !== $user->id && !auth()->user()->is_admin) {
            abort(403, 'Bu yorumu silme yetkiniz bulunmamaktadır.');
        }

        // Kullanıcının bu filmdeki kaydını bul
        $existing = $user->movies()->where('movie_id', $movie->id)->first();

        if ($existing) {
            // Filmi listesinden çıkarmadan SADECE puanı ve yorumu sıfırla
            $user->movies()->updateExistingPivot($movie->id, [
                'rating' => null,
                'review' => null,
            ]);
        }

        return back();
    }
}