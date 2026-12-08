<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Seat;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'room_code' => 'P01',
                'room_name' => 'Phòng chiếu số 1',
            ],
            [
                'room_code' => 'P02',
                'room_name' => 'Phòng chiếu số 2',
            ],
        ];

        foreach ($rooms as $data) {
            $room = Room::updateOrCreate(
                ['room_code' => $data['room_code']],
                [
                    'room_name' => $data['room_name'],
                    'capacity' => 20,
                    'status' => 'active',
                ]
            );

            $rows = ['A', 'B', 'C', 'D'];

            foreach ($rows as $row) {
                for ($number = 1; $number <= 5; $number++) {

                    Seat::updateOrCreate(
                        [
                            'room_id' => $room->id,
                            'row_label' => $row,
                            'seat_number' => $number,
                        ],
                        [
                            'seat_type' => in_array($row, ['C', 'D'])
                                ? 'vip'
                                : 'standard',
                            'status' => 'active',
                        ]
                    );
                }
            }
        }
    }
}