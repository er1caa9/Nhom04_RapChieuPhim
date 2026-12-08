<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RoomController extends Controller
{
    // Danh sách phòng chiếu
    public function index(Request $request): View
    {
        $query = Room::query()
            ->withCount([
                'seats as active_seats_count' => function ($q) {
                    $q->where('status', 'active');
                },
            ])
            ->withCount('showtimes');

        // Tìm kiếm
        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function (Builder $q) use ($keyword) {
                $q->where('room_code', 'like', "%{$keyword}%")
                    ->orWhere('room_name', 'like', "%{$keyword}%");
            });
        }

        // Lọc trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rooms = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.rooms.index', compact('rooms'));
    }

    // Form thêm phòng
    public function create(): View
    {
        return view('admin.rooms.create');
    }

    // Lưu phòng mới
    public function store(StoreRoomRequest $request): RedirectResponse
    {
        Room::create([
            ...$request->validated(),
            'capacity' => 0,
        ]);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Thêm phòng chiếu thành công!');
    }

    // Form chỉnh sửa
    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', compact('room'));
    }

    // Cập nhật phòng
    public function update(
        UpdateRoomRequest $request,
        Room $room
    ): RedirectResponse {
        $room->update($request->validated());

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Cập nhật phòng chiếu thành công!');
    }

    // Xóa mềm phòng
    public function destroy(Room $room): RedirectResponse
    {
        // Không xóa phòng đã phát sinh suất chiếu
        if ($room->showtimes()->exists()) {
            return back()->with(
                'error',
                'Không thể xóa phòng đã có lịch chiếu.'
            );
        }

        // Bảo vệ lịch sử vé
        if ($room->seats()->whereHas('tickets')->exists()) {
            return back()->with(
                'error',
                'Không thể xóa phòng có ghế đã phát sinh vé.'
            );
        }

        DB::transaction(function () use ($room) {

            // Chưa có lịch chiếu nên có thể xóa sơ đồ ghế
            $room->seats()->delete();

            // Xóa mềm phòng chiếu
            $room->delete();
        });

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Xóa phòng chiếu thành công!');
    }
}
