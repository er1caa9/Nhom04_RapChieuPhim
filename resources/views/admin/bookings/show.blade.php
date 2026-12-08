@extends('layouts.admin')

@section('title', 'Chi tiết đơn đặt vé')

@section('page-heading')

<h3>Chi tiết đơn đặt vé</h3>
<p>{{ $booking->booking_code }}</p>

@endsection

@section('content')

<a class="btn btn-outline-secondary mb-3"
   href="{{ route('admin.bookings.index') }}">

    Quay lại danh sách

</a>

<div class="content-card mb-4">

    <div class="row g-3">

        <div class="col-md-6">

            <h5>Khách hàng</h5>

            <p>{{ $booking->user?->name }}</p>

            <p>{{ $booking->user?->email }}</p>

            <p>
                {{ $booking->user?->phone ?? 'Chưa cập nhật' }}
            </p>

        </div>

        <div class="col-md-6">

            <h5>Thông tin đơn</h5>

            <p>
                Ngày đặt:
                {{ $booking->booked_at?->format('H:i d/m/Y') }}
            </p>

            <p>
                Trạng thái:

                {{ [
                    'confirmed' => 'Đã xác nhận',
                    'pending' => 'Chờ xác nhận',
                    'cancelled' => 'Đã hủy'
                ][$booking->booking_status] ?? $booking->booking_status }}
            </p>

            <p>
                Thanh toán:

                {{ [
                    'paid' => 'Đã thanh toán',
                    'unpaid' => 'Chưa thanh toán'
                ][$booking->payment_status] ?? $booking->payment_status }}
            </p>

            <h4 class="text-primary">

                {{ number_format($booking->total_amount, 0, ',', '.') }} đ

            </h4>

        </div>

    </div>

</div>

<div class="content-card mb-4">

    <h5 class="mb-3">Danh sách vé</h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead class="table-light">

                <tr>
                    <th>Mã vé</th>
                    <th>Phim</th>
                    <th>Phòng</th>
                    <th>Suất chiếu</th>
                    <th>Ghế</th>
                    <th>Giá</th>
                    <th>Trạng thái</th>
                </tr>

            </thead>

            <tbody>

            @forelse($booking->tickets as $ticket)

                <tr>

                    <td>{{ $ticket->ticket_code }}</td>

                    <td>
                        {{ $ticket->showtime?->movie?->title ?? 'Không còn hiển thị' }}
                    </td>

                    <td>
                        {{ $ticket->showtime?->room?->room_name ?? '—' }}
                    </td>

                    <td>
                        {{ $ticket->showtime?->start_at?->format('H:i d/m/Y') }}
                    </td>

                    <td>
                        {{ $ticket->seat?->row_label }}{{ $ticket->seat?->seat_number }}
                    </td>

                    <td>
                        {{ number_format($ticket->price, 0, ',', '.') }} đ
                    </td>

                    <td>

                        {{ [
                            'valid' => 'Hợp lệ',
                            'used' => 'Đã sử dụng',
                            'cancelled' => 'Đã hủy'
                        ][$ticket->ticket_status] ?? $ticket->ticket_status }}

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center">
                        Chưa có vé.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="content-card">

    <h5 class="mb-3">Giao dịch thanh toán</h5>

    <div class="table-responsive">

        <table class="table">

            <thead class="table-light">

                <tr>
                    <th>Mã giao dịch</th>
                    <th>Phương thức</th>
                    <th>Số tiền</th>
                    <th>Trạng thái</th>
                    <th>Thời gian</th>
                </tr>

            </thead>

            <tbody>

            @forelse($booking->payments as $payment)

                <tr>

                    <td>{{ $payment->transaction_code }}</td>

                    <td>
                        {{ $payment->method === 'demo'
                            ? 'Mô phỏng'
                            : $payment->method }}
                    </td>

                    <td>
                        {{ number_format($payment->amount, 0, ',', '.') }} đ
                    </td>

                    <td>
                        {{ $payment->status === 'paid'
                            ? 'Đã thanh toán'
                            : $payment->status }}
                    </td>

                    <td>
                        {{ $payment->paid_at?->format('H:i d/m/Y') ?? '—' }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        Chưa có giao dịch.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection