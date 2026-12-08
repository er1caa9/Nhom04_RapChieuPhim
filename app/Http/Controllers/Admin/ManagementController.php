<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ManagementController extends Controller
{
    public function bookings(Request $request)
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:paid,unpaid'],
        ]);

        $search = trim($data['search'] ?? '');
        $status = $data['status'] ?? '';

        $bookings = Booking::with('user')->withCount('tickets')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($u) use ($search) {
                            $u->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status !== '', fn ($q) => $q->where('payment_status', $status))
            ->orderByDesc('booked_at')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('admin.bookings.index', compact(
            'bookings', 'search', 'status'
        ));
    }

    public function bookingShow(Booking $booking)
    {
        $booking->load([
            'user',
            'tickets.seat',
            'tickets.showtime.movie',
            'tickets.showtime.room',
            'payments'
        ]);

        return view('admin.bookings.show', compact('booking'));
    }

    public function payments(Request $request)
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:100']
        ]);

        $search = trim($data['search'] ?? '');

        $payments = Payment::with('booking.user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('transaction_code', 'like', "%{$search}%")
                        ->orWhereHas('booking', fn ($b) =>
                            $b->where('booking_code', 'like', "%{$search}%")
                        );
                });
            })
            ->orderByDesc('paid_at')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('admin.payments.index', compact(
            'payments', 'search'
        ));
    }

    public function users(Request $request)
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:100']
        ]);

        $search = trim($data['search'] ?? '');

        $users = User::where('role', 'customer')
            ->withCount('bookings')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function userStatus(Request $request, User $user)
    {
        abort_unless($user->role === 'customer', 403);

        $data = $request->validate([
            'is_active' => ['required', 'boolean']
        ]);

        $user->update([
            'is_active' => (bool) $data['is_active']
        ]);

        return back()->with(
            'success',
            'Đã cập nhật trạng thái tài khoản khách hàng.'
        );
    }

    public function revenue(Request $request)
    {
        $data = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $from = $data['from'] ?? now()->startOfMonth()->toDateString();
        $to = $data['to'] ?? now()->toDateString();

        $start = Carbon::parse($from)->startOfDay();
        $end = Carbon::parse($to)->startOfDay();

        if ($end->lt($start) || $start->diffInDays($end) > 365) {
            return redirect()->route('admin.revenue.index')
                ->with(
                    'error',
                    'Khoảng ngày không hợp lệ (tối đa 366 ngày).'
                );
        }

        $query = Payment::where('status', 'paid')
            ->where('paid_at', '>=', $start)
            ->where('paid_at', '<', $end->copy()->addDay());

        $total = (clone $query)->sum('amount');

        $count = (clone $query)->count();

        $orders = (clone $query)->distinct()->count('booking_id');

        $daily = (clone $query)
            ->selectRaw('DATE(paid_at) AS day, COUNT(*) AS payment_count, SUM(amount) AS revenue')
            ->groupByRaw('DATE(paid_at)')
            ->orderByDesc('day')
            ->get();

        return view('admin.revenue.index', compact(
            'from', 'to', 'total', 'count', 'orders', 'daily'
        ));
    }
}