@extends('layouts.main')

@section('title', 'Lịch sử đặt vé')

@section('content')

<h2 class="section-title">LỊCH SỬ ĐẶT VÉ</h2>

<div class="filter-panel">

    <div class="table-responsive">

        <table class="table table-dark table-hover align-middle">

            <thead>

                <tr>
                    <th>Mã đơn</th>
                    <th>Tên phim</th>
                    <th>Ngày đặt</th>
                    <th>Ghế</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Thao tác</th>
                </tr>

            </thead>

            <tbody>

                @forelse($bookings as $booking)

                    <tr>

                        <td class="text-warning">
                            {{ $booking->booking_code }}
                        </td>

                        <td>
                            {{ $booking->tickets->first()?->showtime?->movie?->title ?? '---' }}
                        </td>

                        <td>
                            {{ $booking->booked_at->format('H:i - d/m/Y') }}
                        </td>

                        <td>
                            {{ $booking->tickets->map(
                                fn($ticket) =>
                                    $ticket->seat?->row_label .
                                    $ticket->seat?->seat_number
                            )->implode(', ') }}
                        </td>

                        <td class="text-warning fw-bold">

                            {{ number_format($booking->total_amount, 0, ',', '.') }} đ

                        </td>

                        <td>

                            @if($booking->payment_status === 'paid')

                                <span class="badge bg-success">
                                    Đã thanh toán
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Chưa thanh toán
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('customer.bookings.show', $booking->id) }}"
                               class="btn btn-warning btn-sm">

                                Chi tiết

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-5">

                            Bạn chưa đặt vé xem phim nào.

                            <div class="mt-3">

                                <a href="{{ route('customer.movies.index') }}"
                                   class="btn btn-warning">

                                    Khám phá phim

                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>

</div>

@endsection
