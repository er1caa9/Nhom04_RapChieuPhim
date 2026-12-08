
@extends('layouts.main')

@section('title', 'Trang chủ')

@section('content')

<!-- Banner -->
@if($nowShowing->isNotEmpty())

<div id="movieBanner"
     class="carousel slide mb-5"
     data-bs-ride="carousel"
     data-bs-interval="5000">

    <div class="carousel-inner rounded-4">

        @foreach($nowShowing as $movie)

        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">

            <div class="cinema-banner">

                <div class="row align-items-center g-4">

                    <div class="col-md-8">

                        <span class="badge bg-warning text-dark mb-3">
                            PHIM NỔI BẬT
                        </span>

                        <h1 class="display-5 fw-bold text-white">
                            {{ $movie->title }}
                        </h1>

                        <p class="text-warning">
                            {{ $movie->genres->pluck('name')->implode(', ') }}
                        </p>

                        <p class="text-light">
                            <i class="bi bi-clock"></i>
                            {{ $movie->duration }} phút
                        </p>

                        <p class="movie-description">
                            {{ \Illuminate\Support\Str::limit($movie->description ?? 'Khám phá bộ phim hấp dẫn tại CINEMA.', 220) }}
                        </p>

                        <a href="{{ route('customer.movies.show', $movie->slug) }}"
                           class="btn btn-warning btn-lg fw-bold">
                            <i class="bi bi-ticket-perforated"></i>
                            Xem phim
                        </a>

                    </div>

                    <div class="col-md-4 text-center">

                        @if($movie->poster_path)

                            <img src="{{ asset('storage/' . $movie->poster_path) }}"
                                 class="banner-poster"
                                 alt="{{ $movie->title }}">

                        @else

                            <div class="poster-placeholder rounded">
                                <i class="bi bi-film"></i>
                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>

    @if($nowShowing->count() > 1)

        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#movieBanner"
                data-bs-slide="prev"
                aria-label="Phim trước">

            <span class="carousel-control-prev-icon"></span>

        </button>

        <button class="carousel-control-next"
                type="button"
                data-bs-target="#movieBanner"
                data-bs-slide="next"
                aria-label="Phim tiếp theo">

            <span class="carousel-control-next-icon"></span>

        </button>

    @endif

</div>

@else

<section class="hero mb-5">

    <h1 class="text-warning fw-bold">
        CINEMA
    </h1>

    <p>Chào mừng bạn đến với hệ thống đặt vé xem phim.</p>

</section>

@endif

<!-- Phim đang chiếu -->
<section class="mb-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

        <h2 class="section-title">PHIM ĐANG CHIẾU</h2>

        <a href="{{ route('customer.movies.index', ['status' => 'now_showing']) }}"
           class="text-warning text-decoration-none">
            Xem tất cả
            <i class="bi bi-arrow-right"></i>
        </a>

    </div>

    <div class="row g-4">

        @forelse($nowShowing as $movie)

            @include('customer.movies.card', ['movie' => $movie])

        @empty

            <p class="text-light">
                Hiện chưa có phim đang chiếu.
            </p>

        @endforelse

    </div>

</section>

<!-- Phim sắp chiếu -->
<section class="mb-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

        <h2 class="section-title">PHIM SẮP CHIẾU</h2>

        <a href="{{ route('customer.movies.index', ['status' => 'coming_soon']) }}"
           class="text-warning text-decoration-none">
            Xem tất cả
            <i class="bi bi-arrow-right"></i>
        </a>

    </div>

    <div class="row g-4">

        @forelse($comingSoon as $movie)

            @include('customer.movies.card', ['movie' => $movie])

        @empty

            <p class="text-light">
                Hiện chưa có phim sắp chiếu.
            </p>

        @endforelse

    </div>

</section>

@endsection
