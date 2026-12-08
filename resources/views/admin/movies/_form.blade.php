@php
$selectedGenres = old(
'genres',
isset($movie)
? $movie->genres->pluck('id')->all()
: []
);

$selectedGenres = array_map(
'intval',
(array) $selectedGenres
);
@endphp

<div class="row g-4">

    {{-- Cột thông tin phim --}}
    <div class="col-lg-8">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-info-circle text-primary me-2"></i>
            Thông tin cơ bản
        </h5>

        {{-- Tên phim --}}
        <div class="mb-3">

            <label class="form-label">
                Tên phim <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="title"
                class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $movie->title ?? '') }}"
                placeholder="Nhập tên phim..."
                required>

            @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        {{-- Mô tả --}}
        <div class="mb-3">

            <label class="form-label">Mô tả phim</label>

            <textarea
                name="description"
                rows="5"
                class="form-control @error('description') is-invalid @enderror"
                placeholder="Nhập nội dung giới thiệu phim...">{{ old('description', $movie->description ?? '') }}</textarea>

            @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        {{-- Thời lượng và ngày chiếu --}}
        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">
                    Thời lượng (phút) <span class="text-danger">*</span>
                </label>

                <input
                    type="number"
                    name="duration"
                    min="1"
                    max="600"
                    class="form-control @error('duration') is-invalid @enderror"
                    value="{{ old('duration', $movie->duration ?? '') }}"
                    required>

                @error('duration')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-6">

                <label class="form-label">Ngày khởi chiếu</label>

                <input
                    type="date"
                    name="release_date"
                    class="form-control @error('release_date') is-invalid @enderror"
                    value="{{ old('release_date', isset($movie) && $movie->release_date ? $movie->release_date->format('Y-m-d') : '') }}">

                @error('release_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

        </div>

        <hr class="my-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-camera-video text-primary me-2"></i>
            Thông tin sản xuất
        </h5>

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">Đạo diễn</label>

                <input
                    type="text"
                    name="director"
                    class="form-control @error('director') is-invalid @enderror"
                    value="{{ old('director', $movie->director ?? '') }}"
                    placeholder="Nhập tên đạo diễn...">

                @error('director')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="col-md-6">

                <label class="form-label">Phân loại độ tuổi</label>

                <input
                    type="text"
                    name="age_rating"
                    class="form-control @error('age_rating') is-invalid @enderror"
                    value="{{ old('age_rating', $movie->age_rating ?? '') }}"
                    placeholder="Ví dụ: P, T13, T16, T18">

                @error('age_rating')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

        </div>

        <div class="mb-3 mt-3">

            <label class="form-label">Diễn viên</label>

            <textarea
                name="cast"
                rows="3"
                class="form-control @error('cast') is-invalid @enderror"
                placeholder="Nhập tên diễn viên...">{{ old('cast', $movie->cast ?? '') }}</textarea>

            @error('cast')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">Đường dẫn trailer</label>

            <input
                type="url"
                name="trailer_url"
                class="form-control @error('trailer_url') is-invalid @enderror"
                value="{{ old('trailer_url', $movie->trailer_url ?? '') }}"
                placeholder="https://www.youtube.com/...">

            @error('trailer_url')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

    </div>

    {{-- Cột poster và phân loại --}}
    <div class="col-lg-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-image text-primary me-2"></i>
            Poster phim
        </h5>

        @if(isset($movie) && $movie->poster_path)

        <div class="mb-3 text-center">

            <img
                src="{{ asset('storage/' . $movie->poster_path) }}"
                alt="Poster hiện tại"
                class="img-thumbnail"
                style="width:180px;height:250px;object-fit:cover;">

            <p class="text-secondary small mt-2">
                Poster hiện tại
            </p>

        </div>

        @endif

        <div class="mb-4">

            <input
                type="file"
                name="poster"
                class="form-control @error('poster') is-invalid @enderror"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

            <small class="text-secondary d-block mt-2">
                JPG, JPEG, PNG, WEBP. Tối đa 4MB.
                Không bắt buộc khi chỉnh sửa.
            </small>

            @error('poster')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
            @enderror

        </div>

        <hr>

        {{-- Trạng thái --}}
        <h5 class="fw-bold mb-3">
            Trạng thái phim
        </h5>

        <select
            name="status"
            class="form-select @error('status') is-invalid @enderror">

            @php
            $currentStatus = old(
            'status',
            $movie->status ?? 'coming_soon'
            );
            @endphp

            <option value="draft"
                @selected($currentStatus==='draft' )>
                Bản nháp
            </option>

            <option value="now_showing"
                @selected($currentStatus==='now_showing' )>
                Đang chiếu
            </option>

            <option value="coming_soon"
                @selected($currentStatus==='coming_soon' )>
                Sắp chiếu
            </option>

            <option value="inactive"
                @selected($currentStatus==='inactive' )>
                Ngừng hoạt động
            </option>

        </select>

        @error('status')
        <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <hr>

        {{-- Thể loại --}}
        <h5 class="fw-bold mb-3">
            Thể loại phim <span class="text-danger">*</span>
        </h5>

        <div class="border rounded-3 p-3">

            @forelse($genres as $genre)

            <div class="form-check mb-2">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="genres[]"
                    value="{{ $genre->id }}"
                    id="genre_{{ $genre->id }}"
                    @checked(in_array($genre->id, $selectedGenres))
                >

                <label
                    class="form-check-label"
                    for="genre_{{ $genre->id }}">
                    {{ $genre->name }}
                </label>

            </div>

            @empty

            <p class="text-danger mb-0">
                Chưa có thể loại phim. Vui lòng tạo thể loại trước.
            </p>

            @endforelse

        </div>

        @error('genres')
        <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror

        @error('genres.*')
        <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror

    </div>

</div>

<hr class="my-4">

<div class="d-flex flex-wrap gap-2">

    <button type="submit" class="btn btn-primary px-4">

        <i class="bi bi-save me-2"></i>
        {{ $buttonText }}

    </button>

    <a href="{{ route('admin.movies.index') }}"
        class="btn btn-light border px-4">

        <i class="bi bi-arrow-left me-2"></i>
        Quay lại

    </a>

</div>