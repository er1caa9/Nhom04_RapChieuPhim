@csrf

<div class="mb-4">

    <label class="form-label">
        Tên thể loại <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        name="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $genre->name ?? '') }}"
        placeholder="Ví dụ: Hành động, Hài, Kinh dị..."
        required>

    @error('name')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-4">

    <label class="form-label">
        Mô tả thể loại
    </label>

    <textarea
        name="description"
        rows="4"
        class="form-control @error('description') is-invalid @enderror"
        placeholder="Nhập mô tả chi tiết về thể loại phim...">{{ old('description', $genre->description ?? '') }}</textarea>

    @error('description')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-4">

    <label class="form-label">
        Trạng thái hoạt động
    </label>

    <select
        name="is_active"
        class="form-select @error('is_active') is-invalid @enderror">

        <option value="1"
            @selected((string) old('is_active', isset($genre) ? (int) $genre->is_active : 1) === '1')>
            Đang hoạt động
        </option>

        <option value="0"
            @selected((string) old('is_active', isset($genre) ? (int) $genre->is_active : 1) === '0')>
            Ngừng hoạt động
        </option>

    </select>

    @error('is_active')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<hr>

<div class="d-flex gap-2">

    <button type="submit" class="btn btn-primary px-4">

        <i class="bi bi-save me-2"></i>
        {{ $buttonText }}

    </button>

    <a href="{{ route('admin.genres.index') }}"
        class="btn btn-light border px-4">

        <i class="bi bi-arrow-left me-2"></i>
        Quay lại

    </a>

</div>