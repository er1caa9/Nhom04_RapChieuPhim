@extends('layouts.admin')

@section('title', 'Chỉnh sửa suất chiếu')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Chỉnh sửa suất chiếu</h3>
        <p class="text-muted mb-0">
            Cập nhật thông tin suất chiếu #{{ $showtime->id }}
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Thông tin suất chiếu</h5>
        </div>

        <div class="card-body p-4">
            @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('admin.showtimes.update', $showtime) }}"
                method="POST">
                @csrf
                @method('PUT')

                @include('admin.showtimes._form')
            </form>
        </div>
    </div>
</div>
@endsection