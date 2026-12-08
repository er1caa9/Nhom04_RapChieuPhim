<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SeatController extends Controller
{
    // Hiển thị sơ đồ ghế của phòng
    public function index(Room $room): View
    {
        $seats = $room->seats()
            ->orderBy('row_label')
            ->orderBy('seat_number')
            ->get();

        $seatRows = $seats->groupBy('row_label');

        // Khóa chỉnh sửa sơ đồ khi phòng đã có lịch chiếu
        $layoutLocked = $room->showtimes()->exists()
            || $room->seats()->whereHas('tickets')->exists()
            || $room->seats()->whereHas('showtimeSeats')->exists();

        $room->loadCount('showtimes');

        return view(
            'admin.rooms.seats.index',
            compact('room', 'seats', 'seatRows', 'layoutLocked')
        );
    }

    // Thêm ghế
    public function store(
        Request $request,
        Room $room
    ): RedirectResponse {

        if ($room->showtimes()->exists()) {
            return back()->with(
                'error',
                'Không thể thay đổi sơ đồ ghế khi phòng đã có lịch chiếu.'
            );
        }

        $request->merge([
            'row_label' => strtoupper(
                trim((string) $request->input('row_label'))
            ),
        ]);

        $data = $request->validate([
            'row_label' => [
                'required',
                'string',
                'max:3',
                'regex:/^[A-Z]{1,3}$/',
            ],

            'seat_number' => [
                'required',
                'integer',
                'min:1',
                'max:100',

                Rule::unique('seats', 'seat_number')
                    ->where(fn($query) => $query
                        ->where('room_id', $room->id)
                        ->where('row_label', $request->row_label)),
            ],

            'seat_type' => [
                'required',
                Rule::in(['standard', 'vip', 'couple']),
            ],
        ], [
            'row_label.required' => 'Vui lòng nhập hàng ghế.',
            'row_label.regex' => 'Hàng ghế chỉ gồm các chữ cái A-Z.',
            'seat_number.required' => 'Vui lòng nhập số ghế.',
            'seat_number.unique' => 'Vị trí ghế này đã tồn tại.',
            'seat_type.required' => 'Vui lòng chọn loại ghế.',
        ]);

        $seat = $room->seats()->create([
            ...$data,
            'status' => 'active',
        ]);

        $this->refreshCapacity($room);

        return back()->with(
            'success',
            'Thêm ghế ' . $seat->row_label . $seat->seat_number . ' thành công!'
        );
    }

    // Cập nhật ghế
    public function update(
        Request $request,
        Room $room,
        Seat $seat
    ): RedirectResponse {

        abort_unless($seat->room_id === $room->id, 404);

        if ($room->showtimes()->exists()) {
            return back()->with(
                'error',
                'Không thể sửa sơ đồ ghế khi phòng đã có lịch chiếu.'
            );
        }

        $request->merge([
            'row_label' => strtoupper(
                trim((string) $request->input('row_label'))
            ),
        ]);

        $data = $request->validate([
            'row_label' => [
                'required',
                'string',
                'max:3',
                'regex:/^[A-Z]{1,3}$/',
            ],

            'seat_number' => [
                'required',
                'integer',
                'min:1',
                'max:100',

                Rule::unique('seats', 'seat_number')
                    ->where(fn($query) => $query
                        ->where('room_id', $room->id)
                        ->where('row_label', $request->row_label))
                    ->ignore($seat->id),
            ],

            'seat_type' => [
                'required',
                Rule::in(['standard', 'vip', 'couple']),
            ],

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        $seat->update($data);

        $this->refreshCapacity($room);

        return back()->with(
            'success',
            'Cập nhật thông tin ghế thành công!'
        );
    }

    // Xóa ghế
    public function destroy(
        Room $room,
        Seat $seat
    ): RedirectResponse {

        abort_unless($seat->room_id === $room->id, 404);

        if ($room->showtimes()->exists()) {
            return back()->with(
                'error',
                'Không thể xóa ghế khi phòng đã có lịch chiếu.'
            );
        }

        if (
            $seat->tickets()->exists()
            || $seat->showtimeSeats()->exists()
        ) {
            return back()->with(
                'error',
                'Ghế đã phát sinh dữ liệu vé nên không thể xóa.'
            );
        }

        $seat->delete();

        $this->refreshCapacity($room);

        return back()->with(
            'success',
            'Xóa ghế thành công!'
        );
    }

    // Tự động cập nhật sức chứa phòng
    private function refreshCapacity(Room $room): void
    {
        $capacity = $room->seats()
            ->where('status', 'active')
            ->count();

        $room->update([
            'capacity' => $capacity,
        ]);
    }
}
