@extends('layouts.main')

@section('title', 'Chi tiết vé')
@push('styles')

<style>
    @media print {

        nav,
        footer,
        button,
        .btn,
        .alert {
            display: none !important;
        }

        body,
        main,
        .filter-panel {
            background: white !important;
            color: black !important;
            box-shadow: none !important;
        }

        .filter-panel *,
        .text-warning,
        .text-success,
        .movie-description {
            color: black !important;
        }

        .border {
            border-color: #999 !important;
            break-inside: avoid;
        }

        main {
            width: 100% !important;
            max-width: 100% !important;
        }

        .col-lg-8 {
            width: 100% !important;
        }

        .badge {
            background: transparent !important;
            border: 1px solid #999;
        }
    }
</style>

@endpush
@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="filter-panel">

            <div class="text-center mb-4">

                <i class="bi bi-check-circle-fill text-success display-1"></i>

                <h2 class="text-success fw-bold mt-3">
                    {{ $booking->booking_status === 'confirmed'
                        ? 'ĐẶT VÉ THÀNH CÔNG'
                        : 'THÔNG TIN ĐẶT VÉ' }}
                </h2>

                <p class="movie-description">
                    Cảm ơn bạn đã lựa chọn CINEMA.
                </p>

            </div>

            <hr>

            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <p>Mã đơn đặt vé:</p>

                    <h5 class="text-warning">
                        {{ $booking->booking_code }}
                    </h5>

                </div>

                <div class="col-md-6">

                    <p>Ngày đặt vé:</p>

                    <h5>
                        {{ $booking->booked_at->format('H:i - d/m/Y') }}
                    </h5>

                </div>

            </div>

            @foreach($booking->tickets as $ticket)

                <div class="border border-secondary rounded p-3 mb-3">

                    <div class="row g-3">

                        <div class="col-md-8">

                            <h4 class="text-warning">
                                {{ $ticket->showtime?->movie?->title ?? 'Phim' }}
                            </h4>

                            <p>
                                <strong>Phòng:</strong>
                                {{ $ticket->showtime?->room?->room_name }}
                            </p>

                            <p>
                                <strong>Suất chiếu:</strong>
                                {{ $ticket->showtime?->start_at?->format('H:i - d/m/Y') }}
                            </p>

                            <p>
                                <strong>Ghế:</strong>

                                <span class="badge bg-warning text-dark fs-6">
                                    {{ $ticket->seat?->row_label }}{{ $ticket->seat?->seat_number }}
                                </span>
                            </p>

                            <p class="mb-0">
                                <strong>Mã vé:</strong>
                                {{ $ticket->ticket_code }}
                            </p>

                        </div>

                        <div class="col-md-4 text-md-end">

                            <i class="bi bi-ticket-perforated display-4 text-warning"></i>

                            <h5 class="mt-3">
                                {{ number_format($ticket->price, 0, ',', '.') }} đ
                            </h5>

                        </div>

                    </div>

                </div>

            @endforeach

            <hr>

            <div class="d-flex justify-content-between">

                <h4>Tổng tiền:</h4>

                <h3 class="text-warning fw-bold">
                    {{ number_format($booking->total_amount, 0, ',', '.') }} đ
                </h3>

            </div>

            <p>
                Trạng thái thanh toán:

                @if($booking->payment_status === 'paid')
                    <span class="badge bg-success">
                        Đã thanh toán
                    </span>
                @else
                    <span class="badge bg-secondary">
                        Chưa thanh toán
                    </span>
                @endif

            </p>

            <p class="movie-description small">
                Phương thức: Thanh toán mô phỏng
            </p>

            <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">

                <a href="{{ route('customer.bookings.index') }}"
                   class="btn btn-warning">
                    Lịch sử đặt vé
                </a>

                <a href="{{ route('home') }}"
                   class="btn btn-outline-light">
                    Về trang chủ
                </a>

                <button onclick="window.print()"
                        class="btn btn-outline-info">

                    <i class="bi bi-printer"></i>
                    In vé

                </button>

            </div>

        </div>

    </div>

</div>

@endsection
