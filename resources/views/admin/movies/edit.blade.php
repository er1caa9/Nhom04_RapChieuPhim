@extends('layouts.admin')

@section('title', 'Chỉnh sửa phim')

@section('content')

<div class="mb-4">

    <div class="d-flex gap-2 align-items-center mb-2">
        <a href="{{ route('admin.movies.index') }}"
            class="text-decoration-none text-secondary">
            Quản lý phim
        </a>

        <i class="bi bi-chevron-right small"></i>

        <span class="text-primary">Chỉnh sửa</span>
    </div>

    <h3 class="fw-bold mb-1">
        <i class="bi bi-pencil-square text-warning me-2"></i>
        Chỉnh sửa phim
    </h3>

    <p class="text-secondary mb-0">
        Cập nhật thông tin phim: {{ $movie->title }}
    </p>

</div>

<div class="content-card">

    <form
        action="{{ route('admin.movies.update', $movie) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.movies._form', [
        'movie' => $movie,
        'buttonText' => 'Cập nhật phim'
        ])

    </form>

</div>

@endsection