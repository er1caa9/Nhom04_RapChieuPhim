@csrf

<div class="mb-3">

    <label class="form-label">
        Mã phòng <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="room_code"
        class="form-control @error('room_code') is-invalid @enderror"
        value="{{ old('room_code', $room->room_code ?? '') }}"
        placeholder="Ví dụ: P03"
        required>

    @error('room_code')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label class="form-label">
        Tên phòng <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="room_name"
        class="form-control @error('room_name') is-invalid @enderror"
        value="{{ old('room_name', $room->room_name ?? '') }}"
        placeholder="Ví dụ: Phòng chiếu số 3"
        required>

    @error('room_name')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-4">

    <label class="form-label">
        Trạng thái phòng
    </label>

    @php
    $currentStatus = old('status', $room->status ?? 'active');
    @endphp

    <select name="status" class="form-select">

        <option value="active"
            @selected($currentStatus==='active' )>
            Đang hoạt động
        </option>

        <option value="inactive"
            @selected($currentStatus==='inactive' )>
            Ngừng hoạt động
        </option>

        <option value="maintenance"
            @selected($currentStatus==='maintenance' )>
            Đang bảo trì
        </option>

    </select>

</div>

<div class="alert alert-info">
    <i class="bi bi-info-circle me-2"></i>
    Sức chứa sẽ được hệ thống tự động tính dựa trên số ghế đang hoạt động.
</div>

<div class="d-flex gap-2">

    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-save me-2"></i>
        {{ $buttonText }}
    </button>

    <a href="{{ route('admin.rooms.index') }}"
        class="btn btn-light border">
        Quay lại
    </a>

</div>