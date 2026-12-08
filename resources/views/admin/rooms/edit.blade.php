@extends('layouts.admin')

@section('title', 'Chỉnh sửa phòng chiếu')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Chỉnh sửa phòng chiếu</h3>
    <p class="text-secondary">
        Cập nhật thông tin {{ $room->room_name }}.
    </p>
</div>

<div class="content-card" style="max-width:800px;">

    <form action="{{ route('admin.rooms.update', $room) }}"
        method="POST">

        @method('PUT')

        @include('admin.rooms._form', [
        'room' => $room,
        'buttonText' => 'Cập nhật phòng'
        ])

    </form>

</div>

@endsection