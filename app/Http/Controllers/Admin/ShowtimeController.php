<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShowtimeRequest;
use App\Http\Requests\UpdateShowtimeRequest;
use App\Models\Movie;
use App\Models\Room;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ShowtimeController extends Controller
{
    /**
     * Danh sách suất chiếu.
     */
    public function index(Request $request): View
    {
        $query = Showtime::with(['movie', 'room'])
            ->withCount('tickets');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->whereHas('movie', function ($movieQuery) use ($keyword) {
                    $movieQuery->where('title', 'like', "%{$keyword}%");
                })->orWhereHas('room', function ($roomQuery) use ($keyword) {
                    $roomQuery->where('room_name', 'like', "%{$keyword}%")
                        ->orWhere('room_code', 'like', "%{$keyword}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('start_at', $request->date);
        }

        if ($request->filled('movie_id')) {
            $query->where('movie_id', $request->movie_id);
        }

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        $showtimes = $query->orderByDesc('start_at')
            ->paginate(10)
            ->withQueryString();

        $movies = Movie::orderBy('title')->get();
        $rooms = Room::orderBy('room_name')->get();

        return view('admin.showtimes.index', compact(
            'showtimes',
            'movies',
            'rooms'
        ));
    }

    /**
     * Form thêm suất chiếu.
     */
    public function create(): View
    {
        $movies = Movie::whereIn('status', [
            'now_showing',
            'coming_soon',
        ])->orderBy('title')->get();

        $rooms = Room::where('status', 'active')
            ->orderBy('room_name')
            ->get();

        return view('admin.showtimes.create', compact('movies', 'rooms'));
    }

    /**
     * Lưu suất chiếu mới.
     */
    public function store(StoreShowtimeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $movie = Movie::findOrFail($data['movie_id']);

$data['end_at'] = Carbon::parse($data['start_at'])
    ->addMinutes((int) $movie->duration)
    ->toDateTimeString();
        $room = Room::findOrFail($data['room_id']);

        if ($data['status'] !== 'cancelled' && $this->hasScheduleConflict(
            $data['room_id'],
            $data['start_at'],
            $data['end_at']
        )) {
            return back()
                ->withInput()
                ->with('error', 'Phòng chiếu đã có suất chiếu trùng thời gian.');
        }

        if ($room->status !== 'active') {
            return back()
                ->withInput()
                ->with('error', 'Phòng chiếu hiện không hoạt động.');
        }

        $seats = $room->seats()
            ->where('status', 'active')
            ->get(['id']);

        if ($seats->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Phòng chiếu chưa có ghế hoạt động. Vui lòng thêm ghế trước.');
        }

        DB::transaction(function () use ($data, $seats) {
            $showtime = Showtime::create($data);

            $showtime->showtimeSeats()->createMany(
                $seats->map(fn ($seat) => [
                    'seat_id' => $seat->id,
                    'status' => $data['status'] === 'scheduled'
    ? 'available'
    : 'unavailable',
                ])->all()
            );
        });

        return redirect()
            ->route('admin.showtimes.index')
            ->with('success', 'Thêm suất chiếu và khởi tạo sơ đồ ghế thành công.');
    }

    /**
     * Form chỉnh sửa suất chiếu.
     */
    public function edit(Showtime $showtime): View
    {
        $showtime->load(['movie', 'room']);

        $movies = Movie::orderBy('title')->get();
        $rooms = Room::orderBy('room_name')->get();

        return view('admin.showtimes.edit', compact(
            'showtime',
            'movies',
            'rooms'
        ));
    }

    /**
     * Cập nhật suất chiếu.
     */
    public function update(
        UpdateShowtimeRequest $request,
        Showtime $showtime
    ): RedirectResponse {
        $data = $request->validated();
        $movie = Movie::findOrFail($data['movie_id']);

$data['end_at'] = Carbon::parse($data['start_at'])
    ->addMinutes((int) $movie->duration)
    ->toDateTimeString();
        if ($showtime->tickets()->exists()) {
            return back()
                ->withInput()
                ->with('error', 'Suất chiếu đã phát sinh vé, không thể chỉnh sửa để bảo vệ lịch sử đặt vé.');
        }

        $room = Room::findOrFail($data['room_id']);

        if ($room->status !== 'active') {
            return back()
                ->withInput()
                ->with('error', 'Phòng chiếu hiện không hoạt động.');
        }

        if ($this->hasScheduleConflict(
            $data['room_id'],
            $data['start_at'],
            $data['end_at'],
            $showtime->id
        )) {
            return back()
                ->withInput()
                ->with('error', 'Phòng chiếu đã có suất chiếu trùng thời gian.');
        }

        $seats = $room->seats()
            ->where('status', 'active')
            ->get(['id']);

        if ($seats->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Phòng chiếu chưa có ghế hoạt động.');
        }

        DB::transaction(function () use ($showtime, $data, $seats) {
            $showtime = Showtime::lockForUpdate()
    ->findOrFail($showtime->id);

if ($showtime->tickets()->exists()) {
    throw \Illuminate\Validation\ValidationException::withMessages([
        'showtime' => 'Suất chiếu đã phát sinh vé, không thể chỉnh sửa.',
    ]);
}
            $showtime->update($data);

            // Chưa có vé nên có thể đồng bộ lại danh sách ghế.
            $showtime->showtimeSeats()->delete();

            $showtime->showtimeSeats()->createMany(
                $seats->map(fn ($seat) => [
                    'seat_id' => $seat->id,
                    'status' => 'available',
                ])->all()
            );
        });

        return redirect()
            ->route('admin.showtimes.index')
            ->with('success', 'Cập nhật suất chiếu thành công.');
    }

    /**
     * Hủy suất chiếu thay vì xóa dữ liệu.
     */
    public function destroy(Showtime $showtime): RedirectResponse
    {
        if ($showtime->tickets()->exists()) {
            return back()->with(
                'error',
                'Suất chiếu đã có vé được tạo. Không thể hủy để bảo vệ dữ liệu đặt vé.'
            );
        }

        DB::transaction(function () use ($showtime) {
            $showtime = Showtime::lockForUpdate()
    ->findOrFail($showtime->id);

if ($showtime->tickets()->exists()) {
    throw \Illuminate\Validation\ValidationException::withMessages([
        'showtime' => 'Suất chiếu đã có vé, không thể hủy.',
    ]);
}
    $showtime->update(['status' => 'cancelled']);

    $showtime->showtimeSeats()->update([
        'status' => 'unavailable',
        'held_by_user_id' => null,
        'hold_expires_at' => null,
    ]);
});

        return redirect()
            ->route('admin.showtimes.index')
            ->with('success', 'Đã hủy suất chiếu thành công.');
    }

    /**
     * Kiểm tra trùng thời gian trong cùng phòng.
     */
    private function hasScheduleConflict(
    int|string $roomId,
    string $startAt,
    string $endAt,
    ?int $ignoreId = null
): bool {
    $startAt = Carbon::parse($startAt)->toDateTimeString();
    $endAt = Carbon::parse($endAt)->toDateTimeString();

    return Showtime::where('room_id', $roomId)
        ->where('status', '!=', 'cancelled')
        ->when($ignoreId, function ($query) use ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        })
        ->where('start_at', '<', $endAt)
        ->where('end_at', '>', $startAt)
        ->exists();
}
}
