<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MovieController extends Controller
{
    // Hiển thị danh sách phim
    public function index(Request $request): View
    {
        $query = Movie::with('genres')
            ->withCount('showtimes');

        // Tìm kiếm phim
        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function (Builder $q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('director', 'like', "%{$keyword}%");
            });
        }

        // Lọc thể loại
        if ($request->filled('genre_id')) {
            $genreId = $request->genre_id;

            $query->whereHas('genres', function (Builder $q) use ($genreId) {
                $q->where('genres.id', $genreId);
            });
        }

        // Lọc trạng thái
        $allowedStatuses = [
            'draft',
            'now_showing',
            'coming_soon',
            'inactive',
        ];

        if (in_array($request->status, $allowedStatuses, true)) {
            $query->where('status', $request->status);
        }

        $movies = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $genres = Genre::orderBy('name')->get();

        return view(
            'admin.movies.index',
            compact('movies', 'genres')
        );
    }

    // Hiển thị form thêm phim
    public function create(): View
    {
        $genres = Genre::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.movies.create', compact('genres'));
    }

    // Lưu phim mới
    public function store(StoreMovieRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $genreIds = $data['genres'];

        unset($data['genres']);

        $poster = $request->file('poster');

        unset($data['poster']);

        // Tạo slug tự động
        $data['slug'] = $this->generateUniqueSlug($data['title']);

        // Upload poster
        if ($poster) {
            $path = $poster->store('posters', 'public');

            if (!$path) {
                return back()
                    ->withErrors(['poster' => 'Không thể lưu poster.'])
                    ->withInput();
            }

            $data['poster_path'] = $path;
        }

        // Lưu phim và liên kết thể loại
        DB::transaction(function () use ($data, $genreIds) {
            $movie = Movie::create($data);

            $movie->genres()->sync($genreIds);
        });

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Thêm phim thành công!');
    }

    // Hiển thị form chỉnh sửa
    public function edit(Movie $movie): View
    {
        $genres = Genre::orderBy('name')->get();

        $movie->load('genres');

        return view(
            'admin.movies.edit',
            compact('movie', 'genres')
        );
    }

    // Cập nhật phim
    public function update(
        UpdateMovieRequest $request,
        Movie $movie
    ): RedirectResponse {
        $data = $request->validated();

        $genreIds = $data['genres'];

        unset($data['genres']);

        $poster = $request->file('poster');

        unset($data['poster']);

        $data['slug'] = $this->generateUniqueSlug(
            $data['title'],
            $movie
        );

        $oldPoster = $movie->poster_path;
        $newPoster = null;

        // Chỉ thay poster khi Admin tải ảnh mới
        if ($poster) {
            $newPoster = $poster->store('posters', 'public');

            if (!$newPoster) {
                return back()
                    ->withErrors(['poster' => 'Không thể lưu poster mới.'])
                    ->withInput();
            }

            $data['poster_path'] = $newPoster;
        }

        DB::transaction(function () use ($movie, $data, $genreIds) {
            $movie->update($data);

            $movie->genres()->sync($genreIds);
        });

        // Xóa poster cũ sau khi cập nhật thành công
        if ($newPoster && $oldPoster) {
            Storage::disk('public')->delete($oldPoster);
        }

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Cập nhật phim thành công!');
    }

    // Xóa mềm phim
    public function destroy(Movie $movie): RedirectResponse
    {
        // Không xóa phim đã có lịch chiếu
        if ($movie->showtimes()->exists()) {
            return back()->with(
                'error',
                'Phim đã có lịch chiếu nên không thể xóa. Hãy chuyển trạng thái phim sang ngừng hoạt động.'
            );
        }

        $movie->delete();

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Đã xóa phim thành công!');
    }

    // Tạo slug duy nhất cho phim
    private function generateUniqueSlug(
        string $title,
        ?Movie $ignoreMovie = null
    ): string {
        $baseSlug = Str::slug($title);

        if ($baseSlug === '') {
            $baseSlug = 'movie';
        }

        $slug = $baseSlug;
        $number = 1;

        while (
            Movie::withTrashed()
            ->where('slug', $slug)
            ->when(
                $ignoreMovie,
                fn(Builder $q) => $q->where(
                    'id',
                    '!=',
                    $ignoreMovie->id
                )
            )
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $number;
            $number++;
        }

        return $slug;
    }
    // Hiển thị danh sách phim đã xóa mềm
    public function trash(): View
    {
        $movies = Movie::onlyTrashed()
            ->with('genres')
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view('admin.movies.trash', compact('movies'));
    }

    // Khôi phục phim
    public function restore(int $id): RedirectResponse
    {
        $movie = Movie::withTrashed()->findOrFail($id);

        if (!$movie->trashed()) {
            return redirect()
                ->route('admin.movies.index')
                ->with('error', 'Phim này hiện không nằm trong thùng rác.');
        }

        $movie->restore();

        return redirect()
            ->route('admin.movies.trash')
            ->with('success', 'Khôi phục phim thành công!');
    }
}
