@extends('layouts.admin')

@section('title', 'Dashboard quản trị')

@section('content')

{{-- Tiêu đề Dashboard --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Tổng quan hệ thống</h2>

        <p class="text-secondary mb-0">
            Chào mừng trở lại, {{ Auth::user()->name }}!
            Đây là bảng điều khiển quản lý rạp chiếu phim.
        </p>
    </div>

    <div class="mt-3 mt-md-0">
        <span class="badge bg-success-subtle text-success px-3 py-2">
            <i class="bi bi-circle-fill me-1"></i>
            Hệ thống đang hoạt động
        </span>
    </div>

</div>

{{-- Thống kê tổng quan --}}
<div class="row g-3 mb-4">

    {{-- Tổng số phim --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-secondary mb-2">Tổng số phim</p>

                        <h3 class="fw-bold mb-0">
                            {{ number_format($stats['movies'] ?? 0) }}
                        </h3>
                    </div>

                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="bi bi-film fs-3"></i>
                    </div>

                </div>

                <div class="mt-3 text-secondary small">
                    Phim trong hệ thống
                </div>

            </div>
        </div>
    </div>

    {{-- Tổng số thể loại --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-secondary mb-2">Thể loại phim</p>

                        <h3 class="fw-bold mb-0">
                            {{ number_format($stats['genres'] ?? 0) }}
                        </h3>
                    </div>

                    <div class="rounded-3 p-3 bg-warning-subtle text-warning">
                        <i class="bi bi-tags fs-3"></i>
                    </div>

                </div>

                <div class="mt-3 text-secondary small">
                    Danh mục thể loại
                </div>

            </div>
        </div>
    </div>

    {{-- Tổng số phòng chiếu --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-secondary mb-2">Phòng chiếu</p>

                        <h3 class="fw-bold mb-0">
                            {{ number_format($stats['rooms'] ?? 0) }}
                        </h3>
                    </div>

                    <div class="rounded-3 p-3 bg-success-subtle text-success">
                        <i class="bi bi-display fs-3"></i>
                    </div>

                </div>

                <div class="mt-3 text-secondary small">
                    Tổng số phòng chiếu
                </div>

            </div>
        </div>
    </div>

    {{-- Tổng số suất chiếu --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-secondary mb-2">Suất chiếu</p>

                        <h3 class="fw-bold mb-0">
                            {{ number_format($stats['showtimes'] ?? 0) }}
                        </h3>
                    </div>

                    <div class="rounded-3 p-3 bg-info-subtle text-info">
                        <i class="bi bi-calendar-event fs-3"></i>
                    </div>

                </div>

                <div class="mt-3 text-secondary small">
                    Tổng số suất chiếu
                </div>

            </div>
        </div>
    </div>

</div>

{{-- Thống kê giao dịch --}}
<div class="row g-3 mb-4">

    {{-- Tổng đơn đặt vé --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="bi bi-ticket-perforated fs-3"></i>
                    </div>

                    <div>

                        <p class="text-secondary mb-1">
                            Tổng đơn đặt vé
                        </p>

                        <h3 class="fw-bold mb-0">
                            {{ number_format($stats['bookings'] ?? 0) }}
                        </h3>

                        <a href="{{ route('admin.bookings.index') }}"
                           class="small text-decoration-none">
                            Xem danh sách đơn đặt vé
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>
        </div>
    </div>

    {{-- Tổng doanh thu --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">

                <div class="d-flex align-items-center gap-3">

                    <div class="rounded-3 p-3 bg-success-subtle text-success">
                        <i class="bi bi-cash-stack fs-3"></i>
                    </div>

                    <div>

                        <p class="text-secondary mb-1">
                            Tổng doanh thu mô phỏng
                        </p>

                        <h3 class="fw-bold text-success mb-0">
                            {{ number_format($stats['revenue'] ?? 0, 0, ',', '.') }}
                            <small class="fs-6">VNĐ</small>
                        </h3>

                        <small class="text-secondary">
                            Tính trên các giao dịch đã thanh toán
                        </small>

                        <div>
                            <a href="{{ route('admin.revenue.index') }}"
                               class="small text-decoration-none">
                                Xem báo cáo doanh thu
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>

</div>

{{-- Tiêu đề quản lý hệ thống --}}
<div class="mb-3">

    <h4 class="fw-bold mb-1">
        Quản lý hệ thống
    </h4>

    <p class="text-secondary">
        Truy cập nhanh các chức năng quản trị rạp chiếu phim.
    </p>

</div>

{{-- Danh sách chức năng --}}
@php

    $modules = [

        [
            'title' => 'Quản lý phim',
            'description' => 'Quản lý thông tin phim, nội dung, poster, đạo diễn và diễn viên.',
            'icon' => 'bi-film',
            'color' => 'primary',
            'route' => 'admin.movies.index'
        ],

        [
            'title' => 'Quản lý thể loại',
            'description' => 'Thêm, sửa, xóa và quản lý danh mục thể loại phim.',
            'icon' => 'bi-tags',
            'color' => 'warning',
            'route' => 'admin.genres.index'
        ],

        [
            'title' => 'Quản lý phòng chiếu',
            'description' => 'Quản lý danh sách phòng, sức chứa và trạng thái hoạt động.',
            'icon' => 'bi-display',
            'color' => 'success',
            'route' => 'admin.rooms.index'
        ],

        [
            'title' => 'Quản lý ghế',
            'description' => 'Quản lý sơ đồ ghế, ghế thường, ghế VIP, ghế đôi và trạng thái ghế.',
            'icon' => 'bi-grid-3x3-gap',
            'color' => 'info',
            'route' => 'admin.rooms.index'
        ],

        [
            'title' => 'Quản lý suất chiếu',
            'description' => 'Sắp xếp lịch chiếu, quản lý thời gian, phòng chiếu và giá vé.',
            'icon' => 'bi-calendar-event',
            'color' => 'danger',
            'route' => 'admin.showtimes.index'
        ],

        [
            'title' => 'Quản lý đơn đặt vé',
            'description' => 'Theo dõi thông tin đặt vé, chi tiết vé, khách hàng và trạng thái đơn.',
            'icon' => 'bi-ticket-perforated',
            'color' => 'success',
            'route' => 'admin.bookings.index'
        ],

        [
            'title' => 'Quản lý thanh toán',
            'description' => 'Quản lý giao dịch, mã thanh toán, số tiền và trạng thái thanh toán.',
            'icon' => 'bi-credit-card',
            'color' => 'primary',
            'route' => 'admin.payments.index'
        ],

        [
            'title' => 'Quản lý người dùng',
            'description' => 'Tra cứu thông tin khách hàng, lịch sử đặt vé, khóa và mở khóa tài khoản.',
            'icon' => 'bi-people',
            'color' => 'dark',
            'route' => 'admin.users.index'
        ],

        [
            'title' => 'Báo cáo thống kê',
            'description' => 'Theo dõi doanh thu mô phỏng, số giao dịch và số đơn đã thanh toán.',
            'icon' => 'bi-bar-chart-line',
            'color' => 'info',
            'route' => 'admin.revenue.index'
        ]

    ];

@endphp

<div class="row g-3">

    @foreach($modules as $module)

        <div class="col-xl-4 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body p-4 d-flex flex-column align-items-start">

                    <div class="rounded-3 p-3 bg-{{ $module['color'] }}-subtle text-{{ $module['color'] }} d-inline-block mb-3">

                        <i class="bi {{ $module['icon'] }} fs-2"></i>

                    </div>

                    <h5 class="fw-bold">

                        {{ $module['title'] }}

                    </h5>

                    <p class="text-secondary small">

                        {{ $module['description'] }}

                    </p>

                    <a href="{{ route($module['route']) }}"
                       class="btn btn-outline-primary btn-sm mt-auto">

                        Truy cập chức năng

                        <i class="bi bi-arrow-right ms-1"></i>

                    </a>

                </div>

            </div>

        </div>

    @endforeach

</div>

{{-- Thông tin hệ thống --}}
<div class="card border-0 shadow-sm mt-4">

    <div class="card-body p-3">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

            <div>

                <strong>Hệ thống quản lý rạp chiếu phim</strong>

                <p class="text-secondary small mb-0">
                    Quản trị và vận hành hoạt động rạp chiếu phim.
                </p>

            </div>

            <span class="text-secondary small">

                &copy; {{ date('Y') }} Cinema Management

            </span>

        </div>

    </div>

</div>

@endsection