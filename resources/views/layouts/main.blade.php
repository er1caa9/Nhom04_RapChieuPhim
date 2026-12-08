
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Cinema') | Cinema</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
    background: #0f172a;
    color: #f8fafc;
    font-family: Arial, sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.hero {
    background: linear-gradient(
        120deg, #1e293b, #172554, #111827
    );
    border-radius: 18px;
    padding: 65px;
}

.movie-card {
    background: #1e293b;
    color: white;
    border: 1px solid #334155;
    border-radius: 12px;
    overflow: hidden;
    transition: 0.25s;
}

.movie-card:hover {
    transform: translateY(-5px);
    border-color: #facc15;
}

.movie-poster {
    width: 100%;
    aspect-ratio: 2 / 3;
    object-fit: cover;
}

.poster-placeholder {
    aspect-ratio: 2 / 3;
    background: #334155;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 50px;
}

.movie-description {
    color: #cbd5e1;
}
.cinema-banner {
    background: linear-gradient(
        120deg, #0b1120, #172554, #1e293b
    );
    padding: 45px 10%;
    min-height: 420px;
    display: flex;
    align-items: center;
}

.cinema-banner > .row {
    width: 100%;
    margin: 0;
}

.banner-poster {
    width: 100%;
    max-width: 240px;
    aspect-ratio: 2 / 3;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 10px 30px #00000060;
}

#movieBanner .carousel-control-prev,
#movieBanner .carousel-control-next {
    width: 7%;
}

@media (max-width: 768px) {
    .cinema-banner {
        padding: 30px 12%;
        min-height: auto;
    }

    .banner-poster {
        max-width: 160px;
        margin-top: 15px;
    }

    .cinema-banner h1 {
        font-size: 28px;
    }

    .movie-card h5 {
        font-size: 16px;
    }

    .movie-card .card-body {
        padding: 12px;
    }

    .movie-card .btn {
        font-size: 13px;
    }
}
    </style>
    
    @stack('styles')
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-camera-reels-fill"></i>
            CINEMA
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#customerNavbar"
                aria-label="Mở menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="customerNavbar">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Trang chủ
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('customer.movies.index', ['status' => 'now_showing']) }}">
                        Phim đang chiếu
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('customer.movies.index', ['status' => 'coming_soon']) }}">
                        Phim sắp chiếu
                    </a>
                </li>

            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-lg-0">

                @guest

                    <a href="{{ route('login') }}"
                       class="btn btn-outline-light">
                        Đăng nhập
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-warning">
                        Đăng ký
                    </a>

                @else

                    <span class="text-white">
                        <i class="bi bi-person-circle"></i>
                        {{ Auth::user()->name }}
                    </span>

                    @if(Auth::user()->role === 'admin')

    <a href="{{ route('admin.dashboard') }}"
       class="btn btn-warning">
        Quản trị
    </a>

@elseif(Auth::user()->role === 'customer')

    <a href="{{ route('customer.bookings.index') }}"
       class="btn btn-outline-warning">

        <i class="bi bi-ticket-perforated"></i>
        Vé của tôi

    </a>

@endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button class="btn btn-outline-danger">
                            Đăng xuất
                        </button>
                    </form>

                @endguest

            </div>

        </div>
    </div>
</nav>

<main class="container py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')

</main>

<footer class="py-4 mt-5">
    <div class="container">
        <div class="row gy-3">

            <div class="col-md-6">
                <h4 class="text-warning fw-bold">CINEMA</h4>
                <p>Hệ thống đặt vé xem phim trực tuyến.</p>
                <p>Đồ án môn Lập trình mã nguồn mở - HUIT</p>
            </div>

            <div class="col-md-6 text-md-end">
                <h5 class="text-white">Liên kết nhanh</h5>

                <a class="text-light text-decoration-none"
                   href="{{ route('home') }}">
                    Trang chủ
                </a>

                <span class="mx-2">|</span>

                <a class="text-light text-decoration-none"
                   href="{{ route('customer.movies.index') }}">
                    Danh sách phim
                </a>
            </div>

        </div>

        <hr>

        <p class="text-center mb-0">
            &copy; {{ date('Y') }} Cinema Management
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
