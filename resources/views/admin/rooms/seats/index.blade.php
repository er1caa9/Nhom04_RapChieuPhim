@extends('layouts.admin')

@section('title', 'Sơ đồ ghế phòng chiếu')

@section('content')

{{-- Tiêu đề trang --}}
<div class="mb-4">
    <div class="d-flex gap-2 align-items-center mb-2">
        <a href="{{ route('admin.rooms.index') }}"
            class="text-decoration-none text-secondary">
            Quản lý phòng
        </a>

        <i class="bi bi-chevron-right small"></i>
        <span class="text-primary">Sơ đồ ghế</span>
    </div>

    <div class="d-flex justify-content-between flex-wrap align-items-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-grid-3x3-gap text-primary me-2"></i>
                Sơ đồ ghế - {{ $room->room_name }}
            </h3>
            <p class="text-secondary mb-0">
                Mã phòng: <strong>{{ $room->room_code }}</strong>
            </p>
        </div>

        <a href="{{ route('admin.rooms.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại
        </a>
    </div>
</div>

{{-- Thông báo validation --}}
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <div class="fw-semibold mb-1">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Không thể thực hiện thao tác. Vui lòng kiểm tra:
    </div>
    <ul class="mb-0 ps-4">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"
        aria-label="Đóng"></button>
</div>
@endif

{{-- Cảnh báo khi sơ đồ ghế đã bị khóa --}}
@if($layoutLocked)
<div class="alert alert-warning" role="alert">
    <i class="bi bi-lock-fill me-2"></i>
    <strong>Sơ đồ ghế đã được khóa.</strong>
    Phòng này đã có lịch chiếu hoặc dữ liệu ghế/vé liên quan.
    Để bảo vệ lịch sử đặt vé, hệ thống chỉ cho phép xem sơ đồ, không cho
    thêm, sửa hoặc xóa ghế.
</div>
@endif

{{-- Thông tin sức chứa --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3">
                <p class="text-secondary mb-1">Tổng số ghế</p>
                <h3 class="fw-bold mb-0">{{ $seats->count() }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3">
                <p class="text-secondary mb-1">Ghế hoạt động</p>
                <h3 class="fw-bold text-success mb-0">
                    {{ $seats->where('status', 'active')->count() }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3">
                <p class="text-secondary mb-1">Số suất chiếu</p>
                <h3 class="fw-bold text-primary mb-0">
                    {{ $room->showtimes_count ?? 0 }}
                </h3>
            </div>
        </div>
    </div>
</div>

{{-- Sơ đồ ghế trực quan --}}
<div class="content-card mb-4">
    <h5 class="fw-bold text-center mb-4">
        <i class="bi bi-display me-2"></i>
        SƠ ĐỒ PHÒNG CHIẾU
    </h5>

    <div class="mx-auto text-center bg-dark text-white py-2 rounded mb-5"
        style="max-width: 500px;">
        MÀN HÌNH CHIẾU
    </div>

    @forelse($seatRows as $row => $rowSeats)
    <div class="d-flex justify-content-center align-items-center gap-2 mb-3 flex-wrap">
        <strong class="text-secondary" style="width: 25px;">
            {{ $row }}
        </strong>

        @foreach($rowSeats as $seat)
        @php
        $seatColor = match ($seat->status) {
        'inactive' => 'bg-secondary text-white',
        default => match ($seat->seat_type) {
        'vip' => 'bg-warning text-dark',
        'couple' => 'bg-info text-dark',
        default => 'bg-primary text-white',
        },
        };
        @endphp

        <div class="rounded text-center d-flex align-items-center justify-content-center {{ $seatColor }}"
            style="width: 44px; height: 38px; font-size: 12px; font-weight: 700;"
            title="Ghế {{ $seat->row_label }}{{ $seat->seat_number }} - {{ $seat->seat_type }} - {{ $seat->status }}">
            {{ $seat->row_label }}{{ $seat->seat_number }}
        </div>
        @endforeach
    </div>
    @empty
    <p class="text-center text-secondary py-4 mb-0">
        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
        Phòng chưa có ghế. Hãy thêm ghế để tạo sơ đồ.
    </p>
    @endforelse

    {{-- Chú giải --}}
    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
        <span class="d-inline-flex align-items-center gap-2">
            <span class="badge bg-primary">&nbsp;</span>
            Ghế thường
        </span>
        <span class="d-inline-flex align-items-center gap-2">
            <span class="badge bg-warning">&nbsp;</span>
            Ghế VIP
        </span>
        <span class="d-inline-flex align-items-center gap-2">
            <span class="badge bg-info">&nbsp;</span>
            Ghế đôi
        </span>
        <span class="d-inline-flex align-items-center gap-2">
            <span class="badge bg-secondary">&nbsp;</span>
            Ngừng hoạt động
        </span>
    </div>
</div>

{{-- Chỉ cho chỉnh sửa sơ đồ khi phòng chưa phát sinh lịch chiếu/dữ liệu liên quan --}}
@if(!$layoutLocked)

{{-- Thêm ghế mới --}}
<div class="content-card mb-4">
    <h5 class="fw-bold mb-3">
        <i class="bi bi-plus-circle text-primary me-2"></i>
        Thêm ghế mới
    </h5>

    <form action="{{ route('admin.rooms.seats.store', $room) }}"
        method="POST"
        class="row g-3 align-items-end">
        @csrf

        <div class="col-md-3">
            <label for="row_label" class="form-label">Hàng ghế</label>
            <input type="text"
                id="row_label"
                name="row_label"
                class="form-control @error('row_label') is-invalid @enderror"
                placeholder="Ví dụ: A"
                maxlength="3"
                value="{{ old('row_label') }}"
                required>
            @error('row_label')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="seat_number" class="form-label">Số ghế</label>
            <input type="number"
                id="seat_number"
                name="seat_number"
                class="form-control @error('seat_number') is-invalid @enderror"
                placeholder="Ví dụ: 1"
                min="1"
                max="100"
                value="{{ old('seat_number') }}"
                required>
            @error('seat_number')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="seat_type" class="form-label">Loại ghế</label>
            <select id="seat_type"
                name="seat_type"
                class="form-select @error('seat_type') is-invalid @enderror">
                <option value="standard" @selected(old('seat_type', 'standard' )==='standard' )>
                    Ghế thường
                </option>
                <option value="vip" @selected(old('seat_type')==='vip' )>
                    Ghế VIP
                </option>
                <option value="couple" @selected(old('seat_type')==='couple' )>
                    Ghế đôi
                </option>
            </select>
            @error('seat_type')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-plus-lg me-1"></i>
                Thêm ghế
            </button>
        </div>
    </form>
</div>

{{-- Danh sách và chỉnh sửa ghế --}}
<div class="content-card">
    <h5 class="fw-bold mb-3">
        <i class="bi bi-list-ul text-primary me-2"></i>
        Danh sách chi tiết ghế
    </h5>

    {{-- Khai báo mỗi form cập nhật đúng một lần, bên ngoài table.
             Các input/select/button trong bảng liên kết bằng thuộc tính form. --}}
    @foreach($seats as $seat)
    <form id="seat-form-{{ $seat->id }}"
        action="{{ route('admin.rooms.seats.update', [$room, $seat]) }}"
        method="POST">
        @csrf
        @method('PUT')
    </form>
    @endforeach

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hàng</th>
                    <th>Số ghế</th>
                    <th>Loại ghế</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                @forelse($seats as $seat)
                <tr>
                    <td>
                        <input form="seat-form-{{ $seat->id }}"
                            type="text"
                            name="row_label"
                            class="form-control"
                            value="{{ $seat->row_label }}"
                            maxlength="3"
                            required
                            style="width: 85px;">
                    </td>

                    <td>
                        <input form="seat-form-{{ $seat->id }}"
                            type="number"
                            name="seat_number"
                            class="form-control"
                            value="{{ $seat->seat_number }}"
                            min="1"
                            max="100"
                            required
                            style="width: 90px;">
                    </td>

                    <td>
                        <select form="seat-form-{{ $seat->id }}"
                            name="seat_type"
                            class="form-select"
                            style="min-width: 130px;">
                            <option value="standard" @selected($seat->seat_type === 'standard')>
                                Thường
                            </option>
                            <option value="vip" @selected($seat->seat_type === 'vip')>
                                VIP
                            </option>
                            <option value="couple" @selected($seat->seat_type === 'couple')>
                                Ghế đôi
                            </option>
                        </select>
                    </td>

                    <td>
                        <select form="seat-form-{{ $seat->id }}"
                            name="status"
                            class="form-select"
                            style="min-width: 150px;">
                            <option value="active" @selected($seat->status === 'active')>
                                Hoạt động
                            </option>
                            <option value="inactive" @selected($seat->status === 'inactive')>
                                Ngừng hoạt động
                            </option>
                        </select>
                    </td>

                    <td>
                        <div class="d-flex gap-2">
                            <button type="submit"
                                form="seat-form-{{ $seat->id }}"
                                class="btn btn-warning btn-sm"
                                title="Cập nhật ghế">
                                <i class="bi bi-save"></i>
                            </button>

                            <form action="{{ route('admin.rooms.seats.destroy', [$room, $seat]) }}"
                                method="POST"
                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa ghế này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    title="Xóa ghế">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-secondary py-4">
                        Phòng chưa có ghế nào.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@else

{{-- Phòng bị khóa: vẫn cho xem danh sách ghế ở chế độ chỉ đọc --}}
<div class="content-card">
    <h5 class="fw-bold mb-3">
        <i class="bi bi-list-ul text-primary me-2"></i>
        Danh sách chi tiết ghế
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hàng</th>
                    <th>Số ghế</th>
                    <th>Loại ghế</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seats as $seat)
                <tr>
                    <td>{{ $seat->row_label }}</td>
                    <td>{{ $seat->seat_number }}</td>
                    <td>
                        @switch($seat->seat_type)
                        @case('vip')
                        <span class="badge bg-warning text-dark">VIP</span>
                        @break
                        @case('couple')
                        <span class="badge bg-info text-dark">Ghế đôi</span>
                        @break
                        @default
                        <span class="badge bg-primary">Thường</span>
                        @endswitch
                    </td>
                    <td>
                        @if($seat->status === 'active')
                        <span class="badge bg-success">Hoạt động</span>
                        @else
                        <span class="badge bg-secondary">Ngừng hoạt động</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-secondary py-4">
                        Phòng chưa có ghế nào.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endif

@endsection