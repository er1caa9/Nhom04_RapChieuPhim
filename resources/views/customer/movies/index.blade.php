
@extends('layouts.main')

@section('title', 'Danh sách phim')

@section('content')

<h2 class="section-title">DANH SÁCH PHIM</h2>

<div class="filter-panel mb-4">

    <form action="{{ route('customer.movies.index') }}"
      method="GET"
      id="movieSearchForm">

        <div class="row g-3">

            <div class="col-md-4">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Tìm tên phim, đạo diễn..."
                       value="{{ is_string(request('search')) ? request('search') : '' }}">

            </div>

            <div class="col-md-3">

                <select name="genre_id" class="form-select">

                    <option value="">Tất cả thể loại</option>

                    @foreach($genres as $genre)

                        <option value="{{ $genre->id }}"
                            @selected(request('genre_id') == $genre->id)>

                            {{ $genre->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3">

                <select name="status" class="form-select">

                    <option value="">Tất cả trạng thái</option>

                    <option value="now_showing"
                        @selected(request('status') === 'now_showing')>
                        Đang chiếu
                    </option>

                    <option value="coming_soon"
                        @selected(request('status') === 'coming_soon')>
                        Sắp chiếu
                    </option>

                </select>

            </div>

            <div class="col-md-2 d-flex gap-2">

                <button class="btn btn-warning flex-grow-1">
                    <i class="bi bi-search"></i>
                    Tìm
                </button>

                <a href="{{ route('customer.movies.index') }}"
                   class="btn btn-outline-light">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>

            </div>

        </div>

    </form>

</div>
<div id="movieResults" aria-live="polite">
<p class="text-light">
    Tìm thấy {{ $movies->total() }} phim
</p>

<div class="row g-4">

    @forelse($movies as $movie)

        @include('customer.movies.card', ['movie' => $movie])

    @empty

        <div class="col-12 text-center py-5">

            <i class="bi bi-search display-4 text-secondary"></i>

            <h4 class="mt-3">
                Không tìm thấy phim phù hợp
            </h4>

            <a href="{{ route('customer.movies.index') }}"
               class="btn btn-warning mt-3">
                Xem tất cả phim
            </a>

        </div>

    @endforelse

</div>

<div class="mt-5 d-flex justify-content-center">
    {{ $movies->links() }}
</div>
</div>
@endsection
@push('scripts')

<script>
    const form = document.getElementById('movieSearchForm');
    const results = document.getElementById('movieResults');

    let activeRequest;

    async function loadMovies(url) {

        if (activeRequest) {
            activeRequest.abort();
        }

        const request = new AbortController();
        activeRequest = request;

        results.style.opacity = '0.5';
        results.setAttribute('aria-busy', 'true');

        try {

            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: request.signal
            });

            if (!response.ok) {
                throw new Error('Không thể tải danh sách phim');
            }

            const html = await response.text();

            const doc = new DOMParser()
                .parseFromString(html, 'text/html');

            const newResults =
                doc.getElementById('movieResults');

            if (!newResults) {
                throw new Error('Không tìm thấy kết quả');
            }

            if (activeRequest !== request) return;

            results.innerHTML = newResults.innerHTML;

            window.history.pushState({}, '', url);

        } catch (error) {

            if (error.name !== 'AbortError'
                && activeRequest === request) {

                window.location.href = url;
            }

        } finally {

            if (activeRequest === request) {

                results.style.opacity = '1';

                results.removeAttribute('aria-busy');
            }
        }
    }

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        const params = new URLSearchParams(
            new FormData(form)
        );

        const url = new URL(form.action);

        url.search = params.toString();

        loadMovies(url.href);
    });

    form.querySelectorAll('select').forEach(select => {

        select.addEventListener('change', function () {
            form.requestSubmit();
        });
    });

    results.addEventListener('click', function (event) {

        const link = event.target.closest('.pagination a');

        if (!link || !link.href
            || event.ctrlKey || event.metaKey
            || event.shiftKey || event.altKey) return;

        event.preventDefault();

        loadMovies(link.href);
    });

    window.addEventListener('popstate', function () {
        window.location.reload();
    });
</script>

@endpush
