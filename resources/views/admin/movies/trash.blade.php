@extends('layouts.admin')

@section('title', 'Thùng rác phim')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">
            <i class="bi bi-trash text-danger me-2"></i>
            Thùng rác phim
        </h3>

        <p class="text-secondary mb-0">
            Quản lý và khôi phục các phim đã xóa mềm.
        </p>
    </div>

    <a href="{{ route('admin.movies.index') }}"
        class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Quay lại danh sách phim
    </a>

</div>

<div class="content-card">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>STT</th>
                    <th>Poster</th>
                    <th>Tên phim</th>
                    <th>Thể loại</th>
                    <th>Ngày xóa</th>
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
                            style="width:55px;height:75px;object-fit:cover;border-radius:6px;"
                            alt="{{ $movie->title }}">
                        @else
                        <i class="bi bi-image fs-2 text-secondary"></i>
                        @endif

                    </td>

                    <td class="fw-semibold">
                        {{ $movie->title }}
                    </td>

                    <td>
                        @foreach($movie->genres as $genre)
                        <span class="badge bg-info-subtle text-info">
                            {{ $genre->name }}
                        </span>
                        @endforeach
                    </td>

                    <td>
                        {{ $movie->deleted_at?->format('d/m/Y H:i') }}
                    </td>

                    <td>

                        <form
                            action="{{ route('admin.movies.restore', $movie->id) }}"
                            method="POST"
                            onsubmit="return confirm('Bạn có chắc chắn muốn khôi phục phim này?')">

                            @csrf
                            @method('PATCH')

                            <button class="btn btn-success btn-sm">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                Khôi phục
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center py-5">

                        <i class="bi bi-trash3 fs-1 text-secondary"></i>

                        <p class="text-secondary mt-2 mb-0">
                            Thùng rác hiện không có phim nào.
                        </p>

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="d-flex justify-content-end">
        {{ $movies->links() }}
    </div>

</div>

@endsection