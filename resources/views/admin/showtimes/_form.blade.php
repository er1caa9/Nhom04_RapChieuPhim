@php
$showtime = $showtime ?? null;
@endphp

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Vui lòng kiểm tra lại thông tin:</strong>
    <ul class="mb-0 mt-2">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Phim <span class="text-danger">*</span></label>
        <select name="movie_id" class="form-select" required>
            <option value="">-- Chọn phim --</option>
            @foreach ($movies as $movie)
<option value="{{ $movie->id }}"
    data-duration="{{ $movie->duration }}"                @selected(old('movie_id', $showtime?->movie_id) == $movie->id)>
                {{ $movie->title }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Phòng chiếu <span class="text-danger">*</span></label>
        <select name="room_id" class="form-select" required>
            <option value="">-- Chọn phòng --</option>
            @foreach ($rooms as $room)
            <option value="{{ $room->id }}"
                @selected(old('room_id', $showtime?->room_id) == $room->id)>
                {{ $room->room_code }} - {{ $room->room_name }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Thời gian bắt đầu <span class="text-danger">*</span></label>
        <input type="datetime-local"
            name="start_at"
            class="form-control"
            value="{{ old('start_at', $showtime?->start_at?->format('Y-m-d\TH:i')) }}"
            required>
    </div>

    <div class="col-md-6">

    <label class="form-label">
        Thời gian kết thúc
    </label>

    <input type="datetime-local"
           name="end_at"
           class="form-control bg-light"
           id="end_at"
           readonly>

    <small class="text-secondary">
        Tự động tính dựa trên thời lượng phim.
    </small>

</div>

    <div class="col-md-6">
        <label class="form-label">Giá vé (VNĐ) <span class="text-danger">*</span></label>
        <input type="number"
            name="base_price"
            class="form-control"
            min="0"
            step="1000"
            value="{{ old('base_price', $showtime?->base_price ?? 80000) }}"
            required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select" required>
            <option value="scheduled"
                @selected(old('status', $showtime?->status ?? 'scheduled') == 'scheduled')>
                Đã lên lịch
            </option>
            <option value="cancelled"
                @selected(old('status', $showtime?->status) == 'cancelled')>
                Đã hủy
            </option>
            <option value="completed"
                @selected(old('status', $showtime?->status) == 'completed')>
                Đã hoàn thành
            </option>
        </select>
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.showtimes.index') }}" class="btn btn-light border">
        Quay lại
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>
        {{ $showtime ? 'Cập nhật suất chiếu' : 'Lưu suất chiếu' }}
    </button>
</div>
@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const movie = document.querySelector('[name="movie_id"]');
        const start = document.querySelector('[name="start_at"]');
        const end = document.getElementById('end_at');

        function calculateEndTime() {

            const option = movie.options[movie.selectedIndex];
            const duration = Number(option?.dataset.duration);

            if (!start.value || !duration || duration <= 0) {
                end.value = '';
                return;
            }

            const endTime = new Date(start.value + 'Z');

            endTime.setUTCMinutes(
                endTime.getUTCMinutes() + duration
            );

            end.value = endTime.toISOString().slice(0, 16);
        }

        movie.addEventListener('change', calculateEndTime);
        start.addEventListener('change', calculateEndTime);
        start.addEventListener('input', calculateEndTime);

        calculateEndTime();
    });
</script>

@endpush
