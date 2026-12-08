@extends('layouts.admin')

@section('title', 'Quản lý phòng chiếu')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

    <div>
        <h3 class="fw-bold mb-1">Quản lý phòng chiếu</h3>
        <p class="text-secondary mb-0">
            Quản lý phòng và sức chứa của rạp.
        </p>
    </div>

    <a href="{{ route('admin.rooms.create') }}"
        class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>
        Thêm phòng
    </a>

</div>

<div class="content-card">

    <form method="GET"
        action="{{ route('admin.rooms.index') }}"
        class="row g-3 mb-4">

        <div class="col-md-5">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                class="form-control"
                placeholder="Tìm mã phòng hoặc tên phòng...">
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

                <option value="maintenance"
                    @selected(request('status')==='maintenance' )>
                    Bảo trì
                </option>

            </select>
        </div>

        <div class="col-md-4">
            <button class="btn btn-primary">
                <i class="bi bi-search me-1"></i>
                Tìm kiếm
            </button>

            <a href="{{ route('admin.rooms.index') }}"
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
                    <th>Mã phòng</th>
                    <th>Tên phòng</th>
                    <th>Sức chứa</th>
                    <th>Suất chiếu</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>

                @forelse($rooms as $room)

                <tr>

                    <td>
                        {{ $rooms->firstItem() + $loop->index }}
                    </td>

                    <td>
                        <span class="fw-bold">
                            {{ $room->room_code }}
                        </span>
                    </td>

                    <td>
                        {{ $room->room_name }}
                    </td>

                    <td>
                        <i class="bi bi-people text-primary me-1"></i>
                        {{ $room->active_seats_count }} ghế
                    </td>

                    <td>
                        {{ $room->showtimes_count }}
                    </td>

                    <td>

                        @if($room->status === 'active')
                        <span class="badge bg-success">
                            Hoạt động
                        </span>
                        @elseif($room->status === 'maintenance')
                        <span class="badge bg-warning text-dark">
                            Bảo trì
                        </span>
                        @else
                        <span class="badge bg-secondary">
                            Ngừng hoạt động
                        </span>
                        @endif

                    </td>

                    <td style="min-width:190px;">

                        <div class="d-flex gap-2">

                            <a href="{{ route('admin.rooms.seats.index', $room) }}"
                                class="btn btn-info btn-sm text-white"
                                title="Sơ đồ ghế">
                                <i class="bi bi-grid-3x3-gap"></i>
                            </a>

                            <a href="{{ route('admin.rooms.edit', $room) }}"
                                class="btn btn-warning btn-sm"
                                title="Chỉnh sửa">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form
                                action="{{ route('admin.rooms.destroy', $room) }}"
                                method="POST"
                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa phòng này?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                    title="Xóa">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-building fs-1 text-secondary"></i>
                        <p class="text-secondary mt-2">
                            Chưa có phòng chiếu nào.
                        </p>
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="d-flex justify-content-end">
        {{ $rooms->links() }}
    </div>

</div>

@endsection