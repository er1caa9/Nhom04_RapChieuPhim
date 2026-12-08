@extends('layouts.admin')

@section('title', 'Quản lý thể loại phim')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Quản lý thể loại phim</h3>
        <p class="text-secondary mb-0">
            Quản lý danh mục thể loại phim của rạp.
        </p>
    </div>

    <a href="{{ route('admin.genres.create') }}"
        class="btn btn-primary">
        + Thêm thể loại
    </a>
</div>

<div class="content-card">

    <form method="GET"
        action="{{ route('admin.genres.index') }}"
        class="row g-2 mb-4">

        <div class="col-md-5">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Nhập tên thể loại..."
                value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Tất cả trạng thái</option>
                <option value="active"
                    @selected(request('status')==='active' )>
                    Đang hoạt động
                </option>
                <option value="inactive"
                    @selected(request('status')==='inactive' )>
                    Ngừng hoạt động
                </option>
            </select>
        </div>

        <div class="col-md-4">
            <button class="btn btn-primary">
                Tìm kiếm
            </button>

            <a href="{{ route('admin.genres.index') }}"
                class="btn btn-outline-secondary">
                Làm mới
            </a>
        </div>

    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>STT</th>
                    <th>Tên thể loại</th>
                    <th>Mô tả</th>
                    <th>Số phim</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>

                @forelse($genres as $genre)
                <tr>
                    <td>
                        {{ $genres->firstItem() + $loop->index }}
                    </td>

                    <td class="fw-semibold">
                        {{ $genre->name }}
                    </td>

                    <td>
                        {{ $genre->description ?? 'Chưa có mô tả' }}
                    </td>

                    <td>
                        {{ $genre->movies_count }}
                    </td>

                    <td>
                        @if($genre->is_active)
                        <span class="badge bg-success">
                            Hoạt động
                        </span>
                        @else
                        <span class="badge bg-secondary">
                            Ngừng hoạt động
                        </span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex gap-2">

                            <a
                                href="{{ route('admin.genres.edit', $genre) }}"
                                class="btn btn-warning btn-sm">
                                Sửa
                            </a>

                            <form
                                action="{{ route('admin.genres.destroy', $genre) }}"
                                method="POST"
                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa thể loại này?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Xóa
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center py-4">
                        Không tìm thấy thể loại phim.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="d-flex justify-content-end">
        {{ $genres->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection