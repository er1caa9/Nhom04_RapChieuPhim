<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Room;
use App\Models\Showtime;
use App\Models\ShowtimeSeat;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ShowtimeSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = [
            [
                'movie' => 'hanh-trinh-anh-sao',
                'room' => 'P01',
                'time' => '10:00:00',
            ],
            [
                'movie' => 'bi-an-thanh-pho',
                'room' => 'P01',
                'time' => '14:00:00',
            ],
            [
                'movie' => 'hanh-trinh-anh-sao',
                'room' => 'P02',
                'time' => '11:00:00',
            ],
            [
                'movie' => 'bi-an-thanh-pho',
                'room' => 'P02',
                'time' => '16:00:00',
            ],
        ];

        foreach ($schedules as $data) {

            $movie = Movie::where(
                'slug',
                $data['movie']
            )->firstOrFail();

            $room = Room::where(
                'room_code',
                $data['room']
            )->firstOrFail();

            // Tạo suất chiếu vào ngày mai
            $start = Carbon::now()
                ->addDay()
                ->setTimeFromTimeString($data['time']);

            $end = $start->copy()
                ->addMinutes($movie->duration);

            $showtime = Showtime::updateOrCreate(
                [
                    'movie_id' => $movie->id,
                    'room_id' => $room->id,
                    'start_at' => $start->toDateTimeString(),
                ],
                [
                    'end_at' => $end->toDateTimeString(),
                    'base_price' => 75000,
                    'status' => 'scheduled',
                ]
            );

            // Tạo trạng thái ghế cho suất chiếu
            $seats = $room->seats()
                ->where('status', 'active')
                ->get();

            foreach ($seats as $seat) {
                ShowtimeSeat::firstOrCreate(
                    [
                        'showtime_id' => $showtime->id,
                        'seat_id' => $seat->id,
                    ],
                    [
                        'status' => 'available',
                    ]
                );
            }
        }
    }
}