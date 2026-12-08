
<div class="col-6 col-md-4 col-lg-3">

    <div class="card movie-card h-100">

        <a href="{{ route('customer.movies.show', $movie->slug) }}">

            @if($movie->poster_path)

                <img src="{{ asset('storage/' . $movie->poster_path) }}"
                     class="movie-poster"
                     alt="{{ $movie->title }}"
                     loading="lazy">

            @else

                <div class="poster-placeholder">
                    <i class="bi bi-film"></i>
                </div>

            @endif

        </a>

        <div class="card-body d-flex flex-column">

            <div class="mb-2">

                @if($movie->status === 'now_showing')
                    <span class="badge bg-success">
                        Đang chiếu
                    </span>
                @else
                    <span class="badge bg-primary">
                        Sắp chiếu
                    </span>
                @endif

                <span class="badge bg-danger">
                    {{ $movie->age_rating }}
                </span>

            </div>

            <h5 class="fw-bold text-white">
                {{ $movie->title }}
            </h5>

            <p class="movie-description small">
                {{ $movie->genres->pluck('name')->implode(', ') }}
            </p>

            <p class="movie-description small">
                <i class="bi bi-clock"></i>
                {{ $movie->duration }} phút
            </p>

            <a href="{{ route('customer.movies.show', $movie->slug) }}"
               class="btn btn-warning w-100 mt-auto fw-bold">
                Xem chi tiết
            </a>

        </div>
    </div>
</div>
