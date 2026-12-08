@extends('layouts.main')

@section('title', 'Đăng nhập')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h3 class="text-center mb-4">
                    Đăng nhập
                </h3>

                @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>
                    </div>

                    <div class="form-check mb-3">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            value="1">
                        <label class="form-check-label">
                            Ghi nhớ đăng nhập
                        </label>
                    </div>

                    <button class="btn btn-primary w-100">
                        Đăng nhập
                    </button>

                </form>

                <p class="text-center mt-3 mb-0">
                    Chưa có tài khoản?
                    <a href="{{ route('register') }}">Đăng ký</a>
                </p>

            </div>
        </div>

    </div>
</div>

@endsection