@extends('layouts.admin')

@section('title', 'Quản lý suất chiếu')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Quản lý suất chiếu</h3>
            <p class="text-muted mb-0">Theo dõi lịch chiếu phim trong rạp</p>
        </div>

        <a href="{{ route('admin.showtimes.create') }}"
            class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Thêm suất chiếu
        </a>
    </div>

    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.showtimes.index') }}">
                <div class="row g-3">
                    <div class="col-lg-3">
                        <label class="form-label">Tìm kiếm</label>
                        <input type="text" name="keyword"
                            class="form-control"
                            value="{{ request('keyword') }}"
                            placeholder="Tên phim hoặc phòng...">
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Phim</label>
                        <select name="movie_id" class="form-select">
                            <option value="">Tất cả phim</option>
                            @foreach ($movies as $movie)
                            <option value="{{ $movie->id }}"
                                @selected(request('movie_id')==$movie->id)>
                                {{ $movie->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Phòng</label>
                        <select name="room_id" class="form-select">
                            <option value="">Tất cả phòng</option>
                            @foreach ($rooms as $room)
                            <option value="{{ $room->id }}"
                                @selected(request('room_id')==$room->id)>
                                {{ $room->room_code }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Ngày chiếu</label>
                        <input type="date" name="date" class="form-control"
                            value="{{ request('date') }}">
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="">Tất cả</option>
                            <option value="scheduled"
                                @selected(request('status')=='scheduled' )>
                                Đã lên lịch
                            </option>
                            <option value="cancelled"
                                @selected(request('status')=='cancelled' )>
                                Đã hủy
                            </option>
                            <option value="completed"
                                @selected(request('status')=='completed' )>
                                Đã hoàn thành
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-1 d-flex align-items-end">
                        <button class="btn btn-primary w-100" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('admin.showtimes.index') }}"
                        class="btn btn-sm btn-light border">
                        Xóa bộ lọc
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Phim</th>
                            <th>Phòng</th>
                            <th>Bắt đầu</th>
                            <th>Kết thúc</th>
                            <th>Giá vé</th>
                            <th>Số vé</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($showtimes as $showtime)
                        <tr>
                            <td>{{ $showtime->id }}</td>

                            <td class="fw-semibold">
                                {{ $showtime->movie->title ?? 'Phim đã bị xóa' }}
                            </td>

                            <td>
                                {{ $showtime->room->room_code ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $showtime->start_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                {{ $showtime->end_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                {{ number_format($showtime->base_price, 0, ',', '.') }} đ
                            </td>

                            <td>{{ $showtime->tickets_count }}</td>

                            <td>
                                @if ($showtime->status == 'scheduled')
                                <span class="badge bg-primary">Đã lên lịch</span>
                                @elseif ($showtime->status == 'cancelled')
                                <span class="badge bg-danger">Đã hủy</span>
                                @elseif ($showtime->status == 'completed')
                                <span class="badge bg-success">Hoàn thành</span>
                                @else
                                <span class="badge bg-secondary">
                                    {{ $showtime->status }}
                                </span>
                                @endif
                            </td>

                            <td class="text-end">
                                @if ($showtime->status != 'cancelled')
                                <a href="{{ route('admin.showtimes.edit', $showtime) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Chỉnh sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.showtimes.destroy', $showtime) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('Bạn có chắc muốn hủy suất chiếu này?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Hủy suất chiếu">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                                @else
                                <span class="text-muted small">Đã hủy</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                Chưa có suất chiếu nào.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $showtimes->links() }}
            </div>
        </div>
    </div>
</div>
@endsection