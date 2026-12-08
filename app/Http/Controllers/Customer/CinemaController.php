<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Http\Request;

class CinemaController extends Controller
{
    // Trang chủ
    public function home()
    {
        $nowShowing = Movie::with('genres')
            ->where('status', 'now_showing')
            ->latest()
            ->take(4)
            ->get();

        $comingSoon = Movie::with('genres')
            ->where('status', 'coming_soon')
            ->orderBy('release_date')
            ->take(4)
            ->get();

        return view('home', compact(
            'nowShowing',
            'comingSoon'
        ));
    }

    // Danh sách phim
    public function index(Request $request)
    {
        $query = Movie::with('genres')
            ->whereIn('status', [
                'now_showing',
                'coming_soon'
            ]);

        $search = $request->query('search');

        if (is_string($search) && trim($search) !== '') {
            $keyword = trim($search);

            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('director', 'like', "%{$keyword}%");
            });
        }

        if (in_array($request->status, [
            'now_showing',
            'coming_soon'
        ], true)) {
            $query->where('status', $request->status);
        }

        if (is_scalar($request->genre_id)
            && ctype_digit((string) $request->genre_id)) {

            $query->whereHas('genres', function ($q) use ($request) {
                $q->where('genres.id', $request->genre_id)
                    ->where('genres.is_active', true);
            });
        }

        $movies = $query->latest()
            ->paginate(8)
            ->withQueryString();

        $genres = Genre::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('customer.movies.index', compact(
            'movies',
            'genres'
        ));
    }

    // Chi tiết phim
    public function show(string $slug)
    {
        $movie = Movie::with('genres')
            ->where('slug', $slug)
            ->whereIn('status', [
                'now_showing',
                'coming_soon'
            ])
            ->firstOrFail();

        $showtimes = $movie->showtimes()
            ->with('room')
            ->where('status', 'scheduled')
            ->where('start_at', '>', now())
            ->whereHas('room', function ($q) {
                $q->where('status', 'active');
            })
            ->orderBy('start_at')
            ->get()
            ->groupBy(function ($showtime) {
                return $showtime->start_at->format('d/m/Y');
            });

        return view('customer.movies.show', compact(
            'movie',
            'showtimes'
        ));
    }
}
