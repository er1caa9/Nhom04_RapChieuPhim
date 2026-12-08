<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Quản trị rạp chiếu phim') | Cinema Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    @stack('styles')

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #253047;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 250px;
            background: #101c35;
            color: white;
            overflow-y: auto;
            z-index: 1000;
            transition: .25s;
        }

        .sidebar-brand {
            height: 75px;
            display: flex;
            align-items: center;
            padding: 0 22px;
            font-size: 19px;
            font-weight: bold;
            color: white;
            border-bottom: 1px solid #293955;
            white-space: nowrap;
        }

        .sidebar-brand i {
            color: #60a5fa;
            font-size: 23px;
        }

        .sidebar-title {
            padding: 23px 20px 8px;
            font-size: 11px;
            color: #8492ab;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            padding: 8px 12px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 8px;
            text-decoration: none;
            color: #cbd5e1;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #263b5b;
            color: white;
        }

        .sidebar-menu a.active {
            border-left: 3px solid #60a5fa;
            padding-left: 12px;
        }

        .sidebar-menu a i {
            font-size: 18px;
            width: 22px;
            text-align: center;
        }

        /* MAIN */
        .admin-main {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: .25s;
        }

        /* TOPBAR */
        .admin-topbar {
            min-height: 75px;
            padding: 0 30px;
            background: white;
            border-bottom: 1px solid #e8ebf1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            gap: 15px;
        }

        .admin-topbar h5 {
            font-size: 17px;
            font-weight: 600;
            margin: 0;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .admin-user-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf1ff;
            color: #3159b7;
            border-radius: 50%;
            font-size: 18px;
        }

        /* PAGE CONTENT */
        .page-content {
            padding: 30px;
            flex: 1;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h3 {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .page-heading p {
            color: #8492a6;
            margin: 0;
            font-size: 14px;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .04);
        }

        /* FORM */
        .form-label {
            font-weight: 600;
            color: #253047;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            padding: 11px 13px;
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4169e1;
            box-shadow: 0 0 0 .2rem rgba(65, 105, 225, .12);
        }

        /* BUTTON */
        .btn {
            border-radius: 7px;
        }

        /* FOOTER */
        .admin-footer {
            padding: 18px 30px;
            background: white;
            border-top: 1px solid #e8ebf1;
            color: #8492a6;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
            }

            .sidebar-brand {
                font-size: 0;
                padding: 5px;
                justify-content: center;
            }

            .sidebar-brand i {
                font-size: 23px;
                margin: 0 !important;
            }

            .sidebar-title {
                display: none;
            }

            .sidebar-menu {
                padding: 8px 5px;
            }

            .sidebar-menu a {
                justify-content: center;
                padding: 13px 5px;
                font-size: 0;
            }

            .sidebar-menu a.active {
                padding-left: 5px;
            }

            .sidebar-menu a i {
                font-size: 19px;
            }

            .admin-main {
                margin-left: 75px;
            }

            .page-content {
                padding: 15px;
            }

            .admin-topbar {
                padding: 0 15px;
            }

            .admin-topbar h5 {
                font-size: 14px;
            }

            .admin-footer {
                padding: 15px;
            }

            .content-card {
                padding: 16px;
            }
        }

        @media (max-width: 480px) {
            .admin-user-name {
                display: none;
            }

            .admin-topbar {
                gap: 5px;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="sidebar-brand">
            <i class="bi bi-camera-reels-fill me-2"></i>
            CINEMA ADMIN
        </div>

        {{-- Tổng quan --}}
        <div class="sidebar-title">Tổng quan</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard

            </a>

        </nav>

        {{-- Quản lý dữ liệu --}}
        <div class="sidebar-title">Quản lý dữ liệu</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.genres.index') }}"
                class="{{ request()->routeIs('admin.genres.*') ? 'active' : '' }}">

                <i class="bi bi-tags-fill"></i>
                Thể loại phim

            </a>

            <a href="{{ route('admin.movies.index') }}"
                class="{{ request()->routeIs('admin.movies.*') ? 'active' : '' }}">

                <i class="bi bi-film"></i>
                Quản lý phim

            </a>

            <a href="{{ route('admin.rooms.index') }}"
                class="{{ request()->routeIs('admin.rooms.*') && !request()->routeIs('admin.rooms.seats.*') ? 'active' : '' }}">

                <i class="bi bi-building"></i>
                Phòng chiếu

            </a>

            <a href="{{ route('admin.rooms.index') }}"
                class="{{ request()->routeIs('admin.rooms.seats.*') ? 'active' : '' }}">

                <i class="bi bi-grid-3x3-gap"></i>
                Quản lý ghế

            </a>

            <a href="{{ route('admin.showtimes.index') }}"
                class="{{ request()->routeIs('admin.showtimes.*') ? 'active' : '' }}">

                <i class="bi bi-calendar-event"></i>
                Suất chiếu

            </a>

        </nav>

        {{-- Quản lý giao dịch --}}
        <div class="sidebar-title">Quản lý giao dịch</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.bookings.index') }}"
                class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">

                <i class="bi bi-ticket-perforated"></i>
                Đơn đặt vé

            </a>

            <a href="{{ route('admin.payments.index') }}"
                class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">

                <i class="bi bi-credit-card"></i>
                Thanh toán

            </a>

        </nav>

        {{-- Hệ thống --}}
        <div class="sidebar-title">Hệ thống</div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.users.index') }}"
                class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>
                Người dùng

            </a>

            <a href="{{ route('admin.revenue.index') }}"
                class="{{ request()->routeIs('admin.revenue.*') ? 'active' : '' }}">

                <i class="bi bi-bar-chart-line"></i>
                Báo cáo doanh thu

            </a>

        </nav>

    </aside>

    {{-- MAIN --}}
    <div class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">

            <h5>
                <i class="bi bi-camera-reels me-2 text-primary"></i>
                Hệ thống quản lý rạp chiếu phim
            </h5>

            <div class="d-flex align-items-center gap-3">

                <div class="admin-user">

                    <div class="admin-user-icon">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <span class="admin-user-name fw-semibold">
                        {{ Auth::user()->name ?? 'Quản trị viên' }}
                    </span>

                </div>

                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit"
                        class="btn btn-outline-danger btn-sm">

                        <i class="bi bi-box-arrow-right me-1"></i>

                        <span class="d-none d-sm-inline">
                            Đăng xuất
                        </span>

                    </button>

                </form>

            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <main class="page-content">

            {{-- FLASH SUCCESS --}}
            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show"
                    role="alert">

                    <i class="bi bi-check-circle me-2"></i>

                    {{ session('success') }}

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

            {{-- FLASH ERROR --}}
            @if(session('error'))

                <div class="alert alert-danger alert-dismissible fade show"
                    role="alert">

                    <i class="bi bi-exclamation-circle me-2"></i>

                    {{ session('error') }}

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

            {{-- VALIDATION ERRORS --}}
            @if($errors->any())

                <div class="alert alert-danger alert-dismissible fade show"
                    role="alert">

                    <strong>

                        <i class="bi bi-exclamation-triangle me-1"></i>

                        Vui lòng kiểm tra lại thông tin:

                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

            {{-- PAGE HEADING --}}
            @hasSection('page-heading')

                <div class="page-heading">

                    @yield('page-heading')

                </div>

            @endif

            {{-- CONTENT --}}
            @yield('content')

        </main>

        {{-- FOOTER --}}
        <footer class="admin-footer">

            <div class="d-flex justify-content-between flex-wrap gap-2">

                <span>

                    © {{ date('Y') }} Cinema Management.
                    Hệ thống quản lý rạp chiếu phim.

                </span>

                <span>

                    <i class="bi bi-shield-check me-1"></i>
                    Admin Panel

                </span>

            </div>

        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>