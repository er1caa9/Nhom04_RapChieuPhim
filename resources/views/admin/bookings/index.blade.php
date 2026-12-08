@extends('layouts.admin')

@section('title', 'Quản lý đơn đặt vé')

@section('page-heading')
<h3>Quản lý đơn đặt vé</h3>
<p>Tra cứu đơn và vé xem phim của khách hàng.</p>
@endsection

@section('content')

<div class="content-card">

    <form method="GET"
          action="{{ route('admin.bookings.index') }}"
          class="row g-2 mb-4">

        <div class="col-md-6">
            <input class="form-control"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Mã đơn, tên hoặc email khách hàng">
        </div>

        <div class="col-md-4">
            <select name="status" class="form-select">

                <option value="">
                    Tất cả trạng thái thanh toán
                </option>

                <option value="paid"
                    @selected($status === 'paid')>
                    Đã thanh toán
                </option>

                <option value="unpaid"
                    @selected($status === 'unpaid')>
                    Chưa thanh toán
                </option>

            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">

            <button class="btn btn-primary flex-grow-1">
                Tìm
            </button>

            <a class="btn btn-outline-secondary"
               href="{{ route('admin.bookings.index') }}">
                Xóa lọc
            </a>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Số vé</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái đơn</th>
                    <th>Thanh toán</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>

            @forelse($bookings as $booking)

                <tr>

                    <td class="fw-semibold">
                        {{ $booking->booking_code }}
                    </td>

                    <td>
                        {{ $booking->user?->name }}

                        <div class="small text-secondary">
                            {{ $booking->user?->email }}
                        </div>
                    </td>

                    <td>
                        {{ $booking->booked_at?->format('H:i d/m/Y') }}
                    </td>

                    <td>{{ $booking->tickets_count }}</td>

                    <td class="fw-semibold">
                        {{ number_format($booking->total_amount, 0, ',', '.') }} đ
                    </td>

                    <td>
                        {{ [
                            'confirmed' => 'Đã xác nhận',
                            'pending' => 'Chờ xác nhận',
                            'cancelled' => 'Đã hủy'
                        ][$booking->booking_status] ?? $booking->booking_status }}
                    </td>

                    <td>
                        <span class="badge {{ $booking->payment_status === 'paid' ? 'bg-success' : 'bg-secondary' }}">

                            {{ [
                                'paid' => 'Đã thanh toán',
                                'unpaid' => 'Chưa thanh toán'
                            ][$booking->payment_status] ?? $booking->payment_status }}

                        </span>
                    </td>

                    <td>

                        <a class="btn btn-outline-primary btn-sm"
                           href="{{ route('admin.bookings.show', $booking) }}">

                            Chi tiết

                        </a>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8"
                        class="text-center text-secondary py-4">
                        Không có đơn đặt vé.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $bookings->links() }}
    </div>

</div>

@endsection