<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Showtime;
use App\Models\ShowtimeSeat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    // Hiển thị sơ đồ ghế
    public function create(Showtime $showtime)
{
    $showtime->load(['movie', 'room']);

    abort_unless($this->canBook($showtime), 404);

    $seats = $showtime->showtimeSeats()
        ->with('seat')
        ->get()
        ->filter(fn ($item) => $item->seat !== null)
        ->sortBy([
            ['seat.row_label', 'asc'],
            ['seat.seat_number', 'asc'],
        ]);

    foreach ($seats as $item) {
        $item->display_price = $this->seatPrice(
            $showtime,
            $item->seat->seat_type
        );
    }

    $rows = $seats->groupBy('seat.row_label');

    return view('customer.bookings.create', compact(
        'showtime',
        'rows'
    ));
}

    // Xử lý đặt vé và thanh toán mô phỏng
    public function store(Request $request, Showtime $showtime)
    {
        $data = $request->validate([
            'seat_ids' => ['required', 'array', 'min:1', 'max:8'],
            'seat_ids.*' => ['required', 'integer', 'distinct'],
        ], [
            'seat_ids.required' => 'Vui lòng chọn ít nhất một ghế.',
            'seat_ids.max' => 'Chỉ được đặt tối đa 8 ghế mỗi lần.',
            'seat_ids.*.distinct' => 'Danh sách ghế bị trùng.',
        ]);

        $booking = DB::transaction(function () use (
            $request, $showtime, $data
        ) {
            // Khóa suất chiếu trong quá trình đặt vé
            $showtime = Showtime::lockForUpdate()
                ->findOrFail($showtime->id);

            $showtime->load(['movie', 'room']);

            if (!$this->canBook($showtime)) {
                throw ValidationException::withMessages([
                    'seat_ids' => 'Suất chiếu không còn nhận đặt vé.',
                ]);
            }

            // Khóa các ghế khách hàng đã chọn
            $seats = ShowtimeSeat::with('seat')
                ->where('showtime_id', $showtime->id)
                ->whereIn('seat_id', $data['seat_ids'])
                ->orderBy('seat_id')
                ->lockForUpdate()
                ->get();

            if ($seats->count() !== count($data['seat_ids'])) {
                throw ValidationException::withMessages([
                    'seat_ids' => 'Danh sách ghế không hợp lệ.',
                ]);
            }

            $total = 0;

            foreach ($seats as $item) {
                if ($item->status !== 'available'
                    || !$item->seat
                    || $item->seat->status !== 'active'
                    || $item->seat->room_id != $showtime->room_id) {

                    throw ValidationException::withMessages([
                        'seat_ids' => 'Có ghế không còn trống. Vui lòng chọn lại.',
                    ]);
                }

                // Kiểm tra thêm dữ liệu vé đã tồn tại
                if ($showtime->tickets()
                    ->where('seat_id', $item->seat_id)
                    ->exists()) {

                    throw ValidationException::withMessages([
                        'seat_ids' => 'Ghế đã được đặt. Vui lòng chọn ghế khác.',
                    ]);
                }

                $total += $this->seatPrice(
                    $showtime,
                    $item->seat->seat_type
                );
            }

            // Tạo đơn đặt vé
            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'booking_code' => 'BK' . Str::upper(Str::random(16)),
                'booked_at' => now(),
                'total_amount' => $total,
                'booking_status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_method' => 'demo',
            ]);

            // Tạo vé và cập nhật trạng thái ghế
            foreach ($seats as $item) {

                $booking->tickets()->create([
                    'showtime_id' => $showtime->id,
                    'seat_id' => $item->seat_id,
                    'ticket_code' => 'TK' . Str::upper(Str::random(20)),
                    'price' => $this->seatPrice(
                        $showtime,
                        $item->seat->seat_type
                    ),
                    'ticket_status' => 'valid',
                ]);

                $item->update([
                    'status' => 'booked',
                    'held_by_user_id' => null,
                    'hold_expires_at' => null,
                ]);
            }

            // Lưu giao dịch thanh toán mô phỏng
            $booking->payments()->create([
                'amount' => $total,
                'method' => 'demo',
                'transaction_code' => 'PAY' . Str::upper(Str::random(20)),
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            return $booking;

        }, 3);

        return redirect()
            ->route('customer.bookings.show', $booking->id)
            ->with('success', 'Đặt vé thành công!');
    }

    // Lịch sử đặt vé cá nhân
    public function index(Request $request)
    {
        $bookings = Booking::with([
                'tickets.showtime.movie',
                'tickets.seat',
            ])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('booked_at')
            ->paginate(10);

        return view('customer.bookings.index', compact('bookings'));
    }

    // Chi tiết đơn đặt vé
    public function show(Request $request, Booking $booking)
    {
        abort_unless(
            (int) $booking->user_id === (int) $request->user()->id,
            403
        );

        $booking->load([
            'tickets.showtime.movie',
            'tickets.showtime.room',
            'tickets.seat',
            'payments',
        ]);

        return view('customer.bookings.show', compact('booking'));
    }

    // Kiểm tra suất chiếu có thể đặt vé
    private function canBook(Showtime $showtime): bool
    {
        return $showtime->status === 'scheduled'
            && $showtime->start_at->isFuture()
            && $showtime->movie?->status === 'now_showing'
            && $showtime->room?->status === 'active';
    }

    // Tính giá vé theo loại ghế
    private function seatPrice(Showtime $showtime, string $type): int
    {
        $base = (float) $showtime->base_price;

        return (int) round(match ($type) {
            'vip' => $base + 20000,
            'couple' => $base * 2,
            default => $base,
        });
    }
}
