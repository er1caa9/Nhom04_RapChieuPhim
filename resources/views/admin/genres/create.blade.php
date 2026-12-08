@extends('layouts.admin')

@section('title', 'Thêm thể loại phim')

@section('content')

<div class="mb-4">

    <div class="d-flex align-items-center gap-2 mb-2">

        <a href="{{ route('admin.genres.index') }}"
            class="text-decoration-none text-secondary">
            Quản lý thể loại
        </a>

        <i class="bi bi-chevron-right small"></i>

        <span class="text-primary">
            Thêm mới
        </span>

    </div>

    <h3 class="fw-bold mb-1">
        <i class="bi bi-plus-circle text-primary me-2"></i>
        Thêm thể loại phim
    </h3>

    <p class="text-secondary mb-0">
        Nhập thông tin để thêm một thể loại phim mới vào hệ thống.
    </p>

</div>

<div class="content-card" style="max-width: 900px;">

    <form action="{{ route('admin.genres.store') }}"
        method="POST">

        @include('admin.genres._form', [
        'buttonText' => 'Lưu thể loại'
        ])

    </form>

</div>

@endsection