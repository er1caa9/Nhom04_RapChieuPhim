<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        $movies = [
            [
                'title' => 'Hành Trình Ánh Sao',
                'slug' => 'hanh-trinh-anh-sao',
                'description' => 'Một chuyến phiêu lưu khám phá vũ trụ.',
                'duration' => 120,
                'release_date' => now()->subDays(10),
                'age_rating' => 'P',
                'director' => 'Nguyễn Văn An',
                'cast' => 'Diễn viên A, Diễn viên B',
                'poster_path' => null,
                'trailer_url' => null,
                'status' => 'now_showing',
                'genres' => ['Hành động', 'Khoa học viễn tưởng'],
            ],
            [
                'title' => 'Bí Ẩn Thành Phố',
                'slug' => 'bi-an-thanh-pho',
                'description' => 'Một câu chuyện bí ẩn tại thành phố lớn.',
                'duration' => 105,
                'release_date' => now()->subDays(5),
                'age_rating' => 'T13',
                'director' => 'Trần Văn Bình',
                'cast' => 'Diễn viên C, Diễn viên D',
                'poster_path' => null,
                'trailer_url' => null,
                'status' => 'now_showing',
                'genres' => ['Kinh dị', 'Hành động'],
            ],
            [
                'title' => 'Ngày Hè Rực Rỡ',
                'slug' => 'ngay-he-ruc-ro',
                'description' => 'Câu chuyện vui nhộn về tuổi trẻ.',
                'duration' => 110,
                'release_date' => now()->addDays(10),
                'age_rating' => 'P',
                'director' => 'Lê Văn Cường',
                'cast' => 'Diễn viên E, Diễn viên F',
                'poster_path' => null,
                'trailer_url' => null,
                'status' => 'coming_soon',
                'genres' => ['Hài', 'Tình cảm'],
            ],
            [
                'title' => 'Vũ Trụ Kỳ Diệu',
                'slug' => 'vu-tru-ky-dieu',
                'description' => 'Thế giới hoạt hình đầy màu sắc.',
                'duration' => 95,
                'release_date' => now()->addDays(20),
                'age_rating' => 'P',
                'director' => 'Phạm Văn Dũng',
                'cast' => 'Diễn viên G, Diễn viên H',
                'poster_path' => null,
                'trailer_url' => null,
                'status' => 'coming_soon',
                'genres' => ['Hoạt hình'],
            ],
        ];

        foreach ($movies as $data) {
            $genreNames = $data['genres'];
            unset($data['genres']);

            $movie = Movie::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            $genreIds = Genre::whereIn('name', $genreNames)
                ->pluck('id')
                ->toArray();

            $movie->genres()->sync($genreIds);
        }
    }
}