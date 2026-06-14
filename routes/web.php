<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Support\Facades\DB;


Route::get('/', function (Request $request) {
    $query = \App\Models\Movie::query();

   
    if ($request->has('search') && $request->search != '') {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    
    if ($request->has('genre') && $request->genre != '') {
        
        
        $genreMap = [
            'Aksiyon'     => ['Action', '28', 'Aksiyon'],
            'Komedi'      => ['Comedy', '35', 'Komedi'],
            'Dram'        => ['Drama', '18', 'Dram'],
            'Bilim Kurgu' => ['Science Fiction', 'Sci-Fi', '878', 'Bilim Kurgu'],
            'Korku'       => ['Horror', '27', 'Korku'],
            'Animasyon'   => ['Animation', '16', 'Animasyon'],
            'Gerilim'     => ['Thriller', '53', 'Gerilim'],
            'Gizem'       => ['Mystery', '9648', 'Gizem']
        ];

        
        $searchTerms = $genreMap[$request->genre] ?? [$request->genre];

        $query->where(function($q) use ($searchTerms) {
            foreach ($searchTerms as $term) {
              
                $q->orWhere('genres', 'like', '%' . $term . '%')
                  ->orWhere('genre', 'like', '%' . $term . '%');
            }
        });
    }

   
    $movies = $query->paginate(20)->appends($request->query());

    return view('welcome', compact('movies'));
});

Route::get('/dashboard', function () {
   
    $totalUsers = User::count();
    $totalMovies = \App\Models\Movie::count();
    $totalReviews = DB::table('movie_user')->whereNotNull('rating')->count();

    return view('dashboard', compact('totalUsers', 'totalMovies', 'totalReviews'));
})->middleware(['auth', 'verified', 'admin'])->name('dashboard');
    
  
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
});

require __DIR__.'/auth.php';
use App\Http\Controllers\TmdbController;


Route::get('/fetch-movies', [TmdbController::class, 'fetchMovies']);

use App\Http\Controllers\MovieController;


Route::get('/film/{movie:slug}', [MovieController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('movie.show');
    
Route::post('/film/{movie}/toggle', [MovieController::class, 'toggleStatus'])
    ->middleware(['auth', 'verified'])
    ->name('movie.toggle');
    
Route::get('/filmlerim', [MovieController::class, 'myMovies'])
    ->middleware(['auth', 'verified'])
    ->name('movies.my');
    Route::post('/film/{movie}/review', [MovieController::class, 'addReview'])
    ->middleware(['auth', 'verified'])
    ->name('movie.review');
    
Route::delete('/film/{movie}/review/{user}', [MovieController::class, 'deleteReview'])
    ->middleware(['auth', 'verified'])
    ->name('movie.review.delete');