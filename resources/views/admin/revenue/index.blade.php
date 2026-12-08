@extends('layouts.admin')

@section('title', 'Báo cáo doanh thu')

@section('page-heading')

<h3>Báo cáo doanh thu</h3>
<p>Thống kê giao dịch đã thanh toán theo ngày thanh toán (doanh thu mô phỏng).</p>

@endsection

@section('content')

<div class="content-card mb-4">

    <form method="GET"
          action="{{ route('admin.revenue.index') }}"
          class="row g-3 align-items-end">

        <div class="col-md-4">

            <label class="form-label" for="from">
                Từ ngày
            </label>

            <input class="form-control"
                   id="from"
                   type="date"
                   name="from"
                   value="{{ $from }}"
                   required>

        </div>

        <div class="col-md-4">

            <label class="form-label" for="to">
                Đến ngày
            </label>

            <input class="form-control"
                   id="to"
                   type="date"
                   name="to"
                   value="{{ $to }}"
                   required>

        </div>

        <div class="col-md-4 d-flex gap-2">

            <button class="btn btn-primary">
                Thống kê
            </button>

            <a href="{{ route('admin.revenue.index') }}"
               class="btn btn-outline-secondary">

                Tháng này

            </a>

        </div>

    </form>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">

        <div class="content-card h-100">

            <p class="text-secondary">
                Tổng doanh thu
            </p>

            <h3 class="text-success fw-bold">

                {{ number_format($total, 0, ',', '.') }} đ

            </h3>

        </div>

    </div>

    <div class="col-md-4">

        <div class="content-card h-100">

            <p class="text-secondary">
                Giao dịch thành công
            </p>

            <h3 class="fw-bold">
                {{ number_format($count) }}
            </h3>

        </div>

    </div>

    <div class="col-md-4">

        <div class="content-card h-100">

            <p class="text-secondary">
                Số đơn có thanh toán
            </p>

            <h3 class="fw-bold">
                {{ number_format($orders) }}
            </h3>

        </div>

    </div>

</div>

<div class="content-card">

    <h5 class="mb-3">Doanh thu theo ngày</h5>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead class="table-light">

                <tr>
                    <th>Ngày</th>
                    <th>Số giao dịch</th>
                    <th>Doanh thu</th>
                    <th>Tỷ trọng trong kỳ</th>
                </tr>

            </thead>

            <tbody>

            @forelse($daily as $day)

                @php($percent = $total > 0 ? max(0, min(100, 100 * $day->revenue / $total)) : 0)

                <tr>

                    <td>
                        {{ \Illuminate\Support\Carbon::parse($day->day)->format('d/m/Y') }}
                    </td>

                    <td>{{ $day->payment_count }}</td>

                    <td class="fw-semibold">

                        {{ number_format($day->revenue, 0, ',', '.') }} đ

                    </td>

                    <td style="min-width:150px">

                        <div class="progress" style="height:10px">

                            <div class="progress-bar bg-success"
                                 style="width:{{ $percent }}%">
                            </div>

                        </div>

                        <small>
                            {{ number_format($percent, 1, ',', '.') }}%
                        </small>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        class="text-center text-secondary py-4">

                        Không có doanh thu trong khoảng thời gian này.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection