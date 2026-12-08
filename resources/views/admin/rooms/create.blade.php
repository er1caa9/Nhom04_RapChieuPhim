@extends('layouts.admin')

@section('title', 'Thêm phòng chiếu')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Thêm phòng chiếu</h3>
    <p class="text-secondary">
        Nhập thông tin phòng chiếu mới.
    </p>
</div>

<div class="content-card" style="max-width:800px;">

    <form action="{{ route('admin.rooms.store') }}"
        method="POST">

        @include('admin.rooms._form', [
        'buttonText' => 'Lưu phòng chiếu'
        ])

    </form>

</div>

@endsection