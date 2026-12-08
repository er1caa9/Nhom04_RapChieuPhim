@extends('layouts.admin')

@section('title', 'Quản lý khách hàng')

@section('page-heading')

<h3>Quản lý khách hàng</h3>
<p>Tra cứu và quản lý trạng thái tài khoản khách hàng.</p>

@endsection

@section('content')

<div class="content-card">

    <form action="{{ route('admin.users.index') }}"
          method="GET"
          class="d-flex flex-wrap gap-2 mb-4">

        <input class="form-control"
               style="max-width:420px"
               name="search"
               value="{{ $search }}"
               placeholder="Tên, email hoặc số điện thoại">

        <button class="btn btn-primary">
            Tìm kiếm
        </button>

        <a href="{{ route('admin.users.index') }}"
           class="btn btn-outline-secondary">

            Xóa lọc

        </a>

    </form>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Điện thoại</th>
                    <th>Số đơn</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>

            </thead>

            <tbody>

            @forelse($users as $user)

                <tr>

                    <td>{{ $user->id }}</td>

                    <td>{{ $user->name }}</td>

                    <td>{{ $user->email }}</td>

                    <td>{{ $user->phone ?? '—' }}</td>

                    <td>{{ $user->bookings_count }}</td>

                    <td>

                        <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">

                            {{ $user->is_active
                                ? 'Hoạt động'
                                : 'Đã khóa' }}

                        </span>

                    </td>

                    <td>

                        <form method="POST"
                              action="{{ route('admin.users.status', $user) }}"
                              onsubmit="return confirm('Bạn có chắc muốn đổi trạng thái tài khoản này?')">

                            @csrf
                            @method('PATCH')

                            <input type="hidden"
                                   name="is_active"
                                   value="{{ $user->is_active ? 0 : 1 }}">

                            <button class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">

                                {{ $user->is_active
                                    ? 'Khóa'
                                    : 'Mở khóa' }}

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7"
                        class="text-center text-secondary py-4">

                        Không có khách hàng.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    {{ $users->links() }}

</div>

@endsection