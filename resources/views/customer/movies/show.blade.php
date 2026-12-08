
@extends('layouts.main')

@section('title', $movie->title)

@section('content')

<a href="{{ route('customer.movies.index') }}"
   class="btn btn-outline-light mb-4">

    <i class="bi bi-arrow-left"></i>
    Danh sách phim

</a>

<div class="row g-4 mb-5">

    <!-- Poster -->
    <div class="col-md-4 col-lg-3">

        @if($movie->poster_path)

            <img src="{{ asset('storage/' . $movie->poster_path) }}"
                 class="movie-poster rounded"
                 alt="{{ $movie->title }}">

        @else

            <div class="poster-placeholder rounded">
                <i class="bi bi-film"></i>
            </div>

        @endif

    </div>

    <!-- Thông tin phim -->
    <div class="col-md-8 col-lg-9">

        <h1 class="fw-bold text-warning">
            {{ $movie->title }}
        </h1>

        <div class="mb-4">

            <span class="badge bg-danger fs-6">
                {{ $movie->age_rating }}
            </span>

            @if($movie->status === 'now_showing')

                <span class="badge bg-success fs-6">
                    Đang chiếu
                </span>

            @else

                <span class="badge bg-primary fs-6">
                    Sắp chiếu
                </span>

            @endif

        </div>

        <p>
            <strong>Thể loại:</strong>
            {{ $movie->genres->pluck('name')->implode(', ') }}
        </p>

        <p>
            <strong>Thời lượng:</strong>
            {{ $movie->duration }} phút
        </p>

        <p>
            <strong>Đạo diễn:</strong>
            {{ $movie->director ?? 'Đang cập nhật' }}
        </p>

        <p>
            <strong>Diễn viên:</strong>
            {{ $movie->cast ?? 'Đang cập nhật' }}
        </p>

        <p>
            <strong>Ngày khởi chiếu:</strong>
            {{ $movie->release_date?->format('d/m/Y') ?? 'Đang cập nhật' }}
        </p>

        <h4 class="mt-4">Nội dung phim</h4>

        <p class="movie-description lh-lg">
            {{ $movie->description ?? 'Đang cập nhật' }}
        </p>

        @if($movie->trailer_url &&
            in_array(parse_url($movie->trailer_url, PHP_URL_SCHEME), ['https', 'http'], true))

            <a href="{{ $movie->trailer_url }}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-outline-warning">

                <i class="bi bi-play-circle"></i>
                Xem Trailer

            </a>

        @endif

        <a href="#showtimes" class="btn btn-warning">

            <i class="bi bi-calendar-event"></i>
            Xem lịch chiếu

        </a>

    </div>

</div>

<!-- Lịch chiếu -->
<section id="showtimes" style="scroll-margin-top: 100px">

    <h2 class="section-title">LỊCH CHIẾU</h2>

    @forelse($showtimes as $date => $items)

        <div class="filter-panel mb-4">

            <h5 class="text-warning mb-3">

                <i class="bi bi-calendar3"></i>
                {{ $date }}

            </h5>

            <div class="row g-3">

                @foreach($items as $showtime)

                    <div class="col-6 col-md-4 col-lg-3">

                        <div class="border border-secondary rounded p-3 text-center">

                            <h4 class="fw-bold">
                                {{ $showtime->start_at->format('H:i') }}
                            </h4>

                            <p class="movie-description mb-2">
                                {{ $showtime->room->room_name }}
                            </p>

                            <p class="text-warning fw-bold mb-2">
                                {{ number_format($showtime->base_price, 0, ',', '.') }} đ
                            </p>

                            @if($movie->status === 'now_showing')

    @if(auth()->check() && auth()->user()->role === 'admin')

        <span class="badge bg-secondary">
            Dành cho khách hàng
        </span>

    @else

        <a href="{{ route('customer.bookings.create', $showtime->id) }}"
           class="btn btn-warning w-100 mt-2 fw-bold">

            Đặt vé

        </a>

    @endif

@else

    <span class="badge bg-secondary">
        Sắp mở bán
    </span>

@endif

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    @empty

        <div class="alert alert-secondary">
            Hiện tại phim chưa có lịch chiếu sắp tới.
            Vui lòng quay lại sau.
        </div>

    @endforelse

</section>

@endsection
