@extends('layouts.admin')

@section('title', 'Thêm suất chiếu')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Thêm suất chiếu</h3>
            <p class="text-muted mb-0">Tạo lịch chiếu phim mới cho rạp</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Thông tin suất chiếu</h5>
        </div>

        <div class="card-body p-4">
            @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('admin.showtimes.store') }}" method="POST">
                @csrf
                @include('admin.showtimes._form')
            </form>
        </div>
    </div>
</div>
@endsection