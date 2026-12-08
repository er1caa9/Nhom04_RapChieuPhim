<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            [
                'name' => 'Hành động',
                'description' => 'Các bộ phim hành động',
                'is_active' => true,
            ],
            [
                'name' => 'Hài',
                'description' => 'Các bộ phim hài',
                'is_active' => true,
            ],
            [
                'name' => 'Tình cảm',
                'description' => 'Các bộ phim tình cảm',
                'is_active' => true,
            ],
            [
                'name' => 'Kinh dị',
                'description' => 'Các bộ phim kinh dị',
                'is_active' => true,
            ],
            [
                'name' => 'Hoạt hình',
                'description' => 'Các bộ phim hoạt hình',
                'is_active' => true,
            ],
            [
                'name' => 'Khoa học viễn tưởng',
                'description' => 'Các bộ phim khoa học viễn tưởng',
                'is_active' => true,
            ],
        ];

        foreach ($genres as $genre) {
            Genre::updateOrCreate(
                ['name' => $genre['name']],
                $genre
            );
        }
    }
}