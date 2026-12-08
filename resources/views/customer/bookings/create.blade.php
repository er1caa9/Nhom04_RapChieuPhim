@extends('layouts.main')

@section('title', 'Chọn ghế')

@push('styles')
<style>
    .screen {
        max-width: 550px;
        margin: 0 auto 40px;
        padding: 12px;
        border-top: 5px solid #fff;
        border-radius: 50% 50% 0 0;
        background: #334155;
        text-align: center;
        letter-spacing: 5px;
        box-shadow: 0 -8px 30px #ffffff25;
    }

    .seat {
        width: 43px;
        height: 43px;
        border-radius: 8px 8px 4px 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12px;
        font-weight: bold;
        color: white;
        flex-shrink: 0;
    }

    .seat.standard {
        background: #475569;
    }

    .seat.vip {
        background: #7c3aed;
    }

    .seat.couple {
        background: #db2777;
        width: 86px;
    }

    .seat.occupied {
        background: #991b1b;
        cursor: not-allowed;
        opacity: .7;
    }

    .seat-input:checked + .seat {
        background: #facc15;
        color: #111827;
    }

    .seat-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 10px;
        min-width: max-content;
    }

    .row-label {
        width: 24px;
        color: #94a3b8;
        font-weight: bold;
        text-align: center;
    }

    .seat-map {
        overflow-x: auto;
        padding-bottom: 12px;
    }

    .legend {
        width: 18px;
        height: 18px;
        display: inline-block;
        border-radius: 4px;
        vertical-align: middle;
    }
</style>
@endpush

@section('content')

<h2 class="section-title">CHỌN GHẾ XEM PHIM</h2>

<div class="filter-panel mb-4">

    <h3 class="text-warning">
        {{ $showtime->movie->title }}
    </h3>

    <div class="d-flex flex-wrap gap-4">

        <span>
            <i class="bi bi-calendar3"></i>
            {{ $showtime->start_at->format('d/m/Y') }}
        </span>

        <span>
            <i class="bi bi-clock"></i>
            {{ $showtime->start_at->format('H:i') }}
        </span>

        <span>
            <i class="bi bi-door-open"></i>
            {{ $showtime->room->room_name }}
        </span>

    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form action="{{ route('customer.bookings.store', $showtime->id) }}"
      method="POST"
      id="bookingForm">

    @csrf

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="filter-panel">

                <div class="screen">MÀN HÌNH</div>

                <div class="seat-map">

                    @forelse($rows as $rowLabel => $seats)

                        <div class="seat-row">

                            <span class="row-label">
                                {{ $rowLabel }}
                            </span>

                            @foreach($seats as $item)

                                @php
                                    $seat = $item->seat;

                                    $available =
                                        $item->status === 'available'
                                        && $seat->status === 'active';

                                    $seatName =
                                        $seat->row_label . $seat->seat_number;
                                @endphp

                                <input type="checkbox"
                                       class="seat-input visually-hidden"
                                       name="seat_ids[]"
                                       value="{{ $seat->id }}"
                                       id="seat-{{ $seat->id }}"
                                       data-name="{{ $seatName }}"
                                       data-price="{{ $item->display_price }}"
                                       @disabled(!$available)>

                                <label for="seat-{{ $seat->id }}"
                                       class="seat {{ $available ? $seat->seat_type : 'occupied' }}"
                                       title="{{ $seatName }} - {{ number_format($item->display_price, 0, ',', '.') }} đ">

                                    {{ $seatName }}

                                </label>

                            @endforeach

                        </div>

                    @empty

                        <p class="text-center">
                            Chưa có sơ đồ ghế cho suất chiếu này.
                        </p>

                    @endforelse

                </div>

                <div class="d-flex justify-content-center flex-wrap gap-3 mt-4 small">

                    <span>
                        <span class="legend" style="background:#475569"></span>
                        Ghế thường
                    </span>

                    <span>
                        <span class="legend" style="background:#7c3aed"></span>
                        VIP
                    </span>

                    <span>
                        <span class="legend" style="background:#db2777"></span>
                        Ghế đôi
                    </span>

                    <span>
                        <span class="legend" style="background:#facc15"></span>
                        Đang chọn
                    </span>

                    <span>
                        <span class="legend" style="background:#991b1b"></span>
                        Không thể đặt
                    </span>

                </div>

            </div>
        </div>

        <div class="col-lg-4">

            <div class="filter-panel">

                <h4 class="text-warning fw-bold">
                    THÔNG TIN ĐẶT VÉ
                </h4>

                <hr>

                <p>
                    <strong>Phim:</strong>
                    {{ $showtime->movie->title }}
                </p>

                <p>
                    <strong>Suất chiếu:</strong>
                    {{ $showtime->start_at->format('H:i - d/m/Y') }}
                </p>

                <p>
                    <strong>Phòng:</strong>
                    {{ $showtime->room->room_name }}
                </p>

                <hr>

                <p>
                    <strong>Ghế đã chọn:</strong>
                    <span id="selectedSeats" class="text-warning">
                        Chưa chọn
                    </span>
                </p>

                <p>
                    <strong>Số lượng:</strong>
                    <span id="seatCount">0</span>
                </p>

                <hr>

                <p>Tổng tiền:</p>

                <h2 class="text-warning fw-bold" id="totalPrice">
                    0 đ
                </h2>

                <div class="alert alert-secondary small mt-3">
                    Đây là thanh toán mô phỏng,
                    không phát sinh giao dịch tiền thật.
                </div>

                <button type="submit"
                        id="bookingButton"
                        class="btn btn-warning w-100 fw-bold"
                        disabled>

                    Xác nhận đặt vé

                </button>

                <a href="{{ route('customer.movies.show', $showtime->movie->slug) }}"
                   class="btn btn-outline-light w-100 mt-2">
                    Quay lại
                </a>

            </div>
        </div>

    </div>
</form>

@endsection

@push('scripts')
<script>
    const seats = document.querySelectorAll('.seat-input');
    const bookingForm = document.getElementById('bookingForm');
    const bookingButton = document.getElementById('bookingButton');

    function updateBooking() {

        const selected = [...seats].filter(
            seat => seat.checked && !seat.disabled
        );

        const names = selected.map(seat => seat.dataset.name);

        const total = selected.reduce(
            (sum, seat) => sum + Number(seat.dataset.price),
            0
        );

        document.getElementById('selectedSeats').textContent =
            names.length ? names.join(', ') : 'Chưa chọn';

        document.getElementById('seatCount').textContent =
            selected.length;

        document.getElementById('totalPrice').textContent =
            total.toLocaleString('vi-VN') + ' đ';

        bookingButton.disabled = selected.length === 0;
    }

    seats.forEach(seat => {
        seat.addEventListener('change', function () {

            const count = document.querySelectorAll(
                '.seat-input:checked'
            ).length;

            if (count > 8) {
                this.checked = false;
                alert('Bạn chỉ được chọn tối đa 8 ghế.');
            }

            updateBooking();
        });
    });

    bookingForm.addEventListener('submit', function (e) {

        if (!confirm('Bạn có chắc chắn muốn đặt vé không?')) {
            e.preventDefault();
            return;
        }

        bookingButton.disabled = true;
        bookingButton.textContent = 'Đang xử lý...';
    });

    updateBooking();
</script>
@endpush
