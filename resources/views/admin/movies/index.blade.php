@extends('layouts.admin')

@section('title', 'Quản lý phim')

@section('content')

{{-- Tiêu đề --}}
<div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

    <div>
        <h3 class="fw-bold mb-1">Quản lý phim</h3>
        <p class="text-secondary mb-0">
            Quản lý danh sách phim của rạp chiếu phim.
        </p>
    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('admin.movies.trash') }}"
            class="btn btn-outline-danger">
            <i class="bi bi-trash me-1"></i>
            Thùng rác
        </a>

        <a href="{{ route('admin.movies.create') }}"
            class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Thêm phim
        </a>

    </div>

</div>

<div class="content-card">

    {{-- Tìm kiếm và bộ lọc --}}
    <form action="{{ route('admin.movies.index') }}"
        method="GET"
        class="row g-3 mb-4">

        <div class="col-lg-4 col-md-6">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Tìm tên phim hoặc đạo diễn..."
                value="{{ request('search') }}">
        </div>

        <div class="col-lg-3 col-md-6">
            <select name="genre_id" class="form-select">
                <option value="">Tất cả thể loại</option>

                @foreach($genres as $genre)
                <option
                    value="{{ $genre->id }}"
                    @selected(request('genre_id')==$genre->id)
                    >
                    {{ $genre->name }}
                </option>
                @endforeach

            </select>
        </div>

        <div class="col-lg-3 col-md-6">
            <select name="status" class="form-select">

                <option value="">Tất cả trạng thái</option>

                <option value="draft"
                    @selected(request('status')==='draft' )>
                    Bản nháp
                </option>

                <option value="now_showing"
                    @selected(request('status')==='now_showing' )>
                    Đang chiếu
                </option>

                <option value="coming_soon"
                    @selected(request('status')==='coming_soon' )>
                    Sắp chiếu
                </option>

                <option value="inactive"
                    @selected(request('status')==='inactive' )>
                    Ngừng hoạt động
                </option>

            </select>
        </div>

        <div class="col-lg-2 col-md-6 d-flex gap-2">

            <button type="submit" class="btn btn-primary flex-grow-1">
                <i class="bi bi-search"></i>
            </button>

            <a href="{{ route('admin.movies.index') }}"
                class="btn btn-outline-secondary">
                <i class="bi bi-arrow-clockwise"></i>
            </a>

        </div>

    </form>

    {{-- Bảng phim --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>STT</th>
                    <th>Poster</th>
                    <th>Thông tin phim</th>
                    <th>Thể loại</th>
                    <th>Thời lượng</th>
                    <th>Suất chiếu</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>

                @forelse($movies as $movie)

                <tr>

                    <td>
                        {{ $movies->firstItem() + $loop->index }}
                    </td>

                    <td>
                        @if($movie->poster_path)
                        <img
                            src="{{ asset('storage/' . $movie->poster_path) }}"
                            alt="{{ $movie->title }}"
                            style="width:65px;height:90px;object-fit:cover;border-radius:7px;">
                        @else
                        <div
                            class="bg-light text-secondary d-flex align-items-center justify-content-center rounded"
                            style="width:65px;height:90px;">
                            <i class="bi bi-image fs-3"></i>
                        </div>
                        @endif
                    </td>

                    <td style="min-width:180px;">
                        <div class="fw-bold">
                            {{ $movie->title }}
                        </div>

                        <small class="text-secondary">
                            {{ $movie->director ?? 'Chưa cập nhật đạo diễn' }}
                        </small>
                    </td>

                    <td style="min-width:150px;">

                        @forelse($movie->genres as $genre)
                        <span class="badge bg-info-subtle text-info mb-1">
                            {{ $genre->name }}
                        </span>
                        @empty
                        <span class="text-secondary">
                            Chưa phân loại
                        </span>
                        @endforelse

                    </td>

                    <td>
                        {{ $movie->duration }} phút
                    </td>

                    <td>
                        {{ $movie->showtimes_count }}
                    </td>

                    <td>
                        @switch($movie->status)

                        @case('now_showing')
                        <span class="badge bg-success">
                            Đang chiếu
                        </span>
                        @break

                        @case('coming_soon')
                        <span class="badge bg-primary">
                            Sắp chiếu
                        </span>
                        @break

                        @case('draft')
                        <span class="badge bg-secondary">
                            Bản nháp
                        </span>
                        @break

                        @default
                        <span class="badge bg-danger">
                            Ngừng hoạt động
                        </span>

                        @endswitch
                    </td>

                    <td style="min-width:120px;">

                        <div class="d-flex gap-2">

                            <a
                                href="{{ route('admin.movies.edit', $movie) }}"
                                class="btn btn-warning btn-sm"
                                title="Chỉnh sửa">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form
                                action="{{ route('admin.movies.destroy', $movie) }}"
                                method="POST"
                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa phim này?')">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    title="Xóa">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="8" class="text-center py-5">
                        <i class="bi bi-film fs-1 text-secondary"></i>

                        <p class="text-secondary mt-2 mb-0">
                            Không tìm thấy phim nào.
                        </p>
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Phân trang --}}
    <div class="d-flex justify-content-end mt-3">
        {{ $movies->links() }}
    </div>

</div>

@endsection