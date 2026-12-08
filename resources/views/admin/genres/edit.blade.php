@extends('layouts.admin')

@section('title', 'Chỉnh sửa thể loại')

@section('content')

<div class="content-card">

    <h3 class="fw-bold mb-4">Chỉnh sửa thể loại phim</h3>

    <form action="{{ route('admin.genres.update', $genre) }}"
          method="POST">

        @method('PUT')

        @include('admin.genres._form', [
            'genre' => $genre,
            'buttonText' => 'Cập nhật'
        ])

    </form>

</div>

@endsection