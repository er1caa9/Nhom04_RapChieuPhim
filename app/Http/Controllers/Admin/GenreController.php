<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGenreRequest;
use App\Http\Requests\UpdateGenreRequest;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\Builder;

class GenreController extends Controller
{
    // Hiển thị danh sách thể loại
    public function index(Request $request): View
    {
        $query = Genre::query()->withCount('movies');

        // Tìm kiếm theo tên hoặc mô tả
        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function (Builder $q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // Lọc trạng thái
        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $genres = $query
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.genres.index', compact('genres'));
    }

    // Hiển thị form thêm
    public function create(): View
    {
        return view('admin.genres.create');
    }

    // Lưu thể loại mới
    public function store(StoreGenreRequest $request): RedirectResponse
    {
        Genre::create($request->validated());

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Thêm thể loại phim thành công!');
    }

    // Hiển thị form chỉnh sửa
    public function edit(Genre $genre): View
    {
        return view('admin.genres.edit', compact('genre'));
    }

    // Cập nhật thể loại
    public function update(
        UpdateGenreRequest $request,
        Genre $genre
    ): RedirectResponse {
        $genre->update($request->validated());

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Cập nhật thể loại thành công!');
    }

    // Xóa thể loại
    public function destroy(Genre $genre): RedirectResponse
    {
        // Không cho xóa thể loại đang được sử dụng
        if ($genre->movies()->exists()) {
            return back()->with(
                'error',
                'Không thể xóa thể loại đang được sử dụng bởi phim.'
            );
        }

        $genre->delete();

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Xóa thể loại thành công!');
    }
}