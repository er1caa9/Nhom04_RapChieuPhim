@extends('layouts.admin')

@section('title', 'Thêm phim mới')

@section('content')

<div class="mb-4">

    <div class="d-flex gap-2 align-items-center mb-2">
        <a href="{{ route('admin.movies.index') }}"
            class="text-decoration-none text-secondary">
            Quản lý phim
        </a>

        <i class="bi bi-chevron-right small"></i>

        <span class="text-primary">Thêm mới</span>
    </div>

    <h3 class="fw-bold mb-1">
        <i class="bi bi-plus-circle text-primary me-2"></i>
        Thêm phim mới
    </h3>

    <p class="text-secondary mb-0">
        Nhập các thông tin cần thiết để thêm phim vào hệ thống.
    </p>

</div>

<div class="content-card">

    <form
        action="{{ route('admin.movies.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        @include('admin.movies._form', [
        'buttonText' => 'Lưu phim'
        ])

    </form>

</div>

@endsection