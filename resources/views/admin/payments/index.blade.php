@extends('layouts.admin')

@section('title', 'Quản lý thanh toán')

@section('page-heading')

<h3>Quản lý thanh toán</h3>
<p>Danh sách giao dịch. Các giao dịch demo không phát sinh tiền thật.</p>

@endsection

@section('content')

<div class="content-card">

    <form action="{{ route('admin.payments.index') }}"
          method="GET"
          class="d-flex flex-wrap gap-2 mb-4">

        <input class="form-control flex-grow-1"
               style="max-width:420px"
               name="search"
               value="{{ $search }}"
               placeholder="Mã giao dịch hoặc mã đơn">

        <button class="btn btn-primary">
            Tìm kiếm
        </button>

        <a class="btn btn-outline-secondary"
           href="{{ route('admin.payments.index') }}">

            Xóa lọc

        </a>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>Mã giao dịch</th>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Phương thức</th>
                    <th>Số tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày thanh toán</th>
                </tr>

            </thead>

            <tbody>

            @forelse($payments as $payment)

                <tr>

                    <td>
                        {{ $payment->transaction_code ?? '—' }}
                    </td>

                    <td>

                        <a href="{{ route('admin.bookings.show', $payment->booking_id) }}">

                            {{ $payment->booking?->booking_code }}

                        </a>

                    </td>

                    <td>
                        {{ $payment->booking?->user?->name }}
                    </td>

                    <td>
                        {{ $payment->method === 'demo'
                            ? 'Mô phỏng'
                            : $payment->method }}
                    </td>

                    <td class="fw-semibold">

                        {{ number_format($payment->amount, 0, ',', '.') }} đ

                    </td>

                    <td>

                        <span class="badge {{ $payment->status === 'paid' ? 'bg-success' : 'bg-secondary' }}">

                            {{ [
                                'paid' => 'Đã thanh toán',
                                'pending' => 'Đang chờ',
                                'failed' => 'Thất bại'
                            ][$payment->status] ?? $payment->status }}

                        </span>

                    </td>

                    <td>
                        {{ $payment->paid_at?->format('H:i d/m/Y') ?? '—' }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7"
                        class="text-center text-secondary py-4">

                        Không có giao dịch.

                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    {{ $payments->links() }}

</div>

@endsection