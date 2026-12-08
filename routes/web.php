
<?php
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\CinemaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\SeatController;
use App\Http\Controllers\Admin\ShowtimeController;

// Trang chủ
// Trang chủ khách hàng
Route::get('/', [CinemaController::class, 'home'])
    ->name('home');

// Danh sách phim
Route::get('/movies', [CinemaController::class, 'index'])
    ->name('customer.movies.index');

// Chi tiết phim
Route::get('/movies/{slug}', [CinemaController::class, 'show'])
    ->name('customer.movies.show');

// Đăng ký và đăng nhập
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

// Đăng xuất
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
// Chức năng đặt vé của khách hàng
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::get('/showtimes/{showtime}/booking',
            [BookingController::class, 'create'])
            ->name('bookings.create');

        Route::post('/showtimes/{showtime}/booking',
            [BookingController::class, 'store'])
            ->name('bookings.store');

        Route::get('/bookings',
            [BookingController::class, 'index'])
            ->name('bookings.index');

        Route::get('/bookings/{booking}',
            [BookingController::class, 'show'])
            ->name('bookings.show');
    });
// Khu vực Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
    require __DIR__ . '/admin_stage4.php';
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Quản lý thể loại
        Route::resource('genres', GenreController::class)
            ->except(['show']);

        // Thùng rác phim
        Route::get('movies/trash', [MovieController::class, 'trash'])
            ->name('movies.trash');

        Route::patch('movies/{id}/restore', [MovieController::class, 'restore'])
            ->name('movies.restore');

        // Quản lý phim
        Route::resource('movies', MovieController::class)
            ->except(['show']);

        // Quản lý phòng chiếu
        Route::resource('rooms', RoomController::class)
            ->except(['show']);

        // Quản lý ghế
        Route::get('rooms/{room}/seats', [SeatController::class, 'index'])
            ->name('rooms.seats.index');

        Route::post('rooms/{room}/seats', [SeatController::class, 'store'])
            ->name('rooms.seats.store');

        Route::put('rooms/{room}/seats/{seat}', [SeatController::class, 'update'])
            ->name('rooms.seats.update');

        Route::delete('rooms/{room}/seats/{seat}', [SeatController::class, 'destroy'])
            ->name('rooms.seats.destroy');

        // Quản lý suất chiếu
        Route::resource('showtimes', ShowtimeController::class)
            ->except(['show']);
    });
