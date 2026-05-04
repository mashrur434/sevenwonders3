<?php

namespace Database\Seeders;

use App\Models\Video;
use Illuminate\Database\Seeder;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        Video::truncate();

        Video::insert([
            [
                'title'       => 'Seventh Wonder - Now Touring - Celebrating The Rumours Tour 50th Anniversary',
                'youtube_url' => 'https://www.youtube.com/watch?v=bsYkGGSp3SA',
                'sort_order'  => 1,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Seventh Wonder Performs Fleetwood Mac Orchestra',
                'youtube_url' => 'https://www.youtube.com/watch?v=gLk0U_c9U3E',
                'sort_order'  => 2,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => "'Fleetwood Mac' (Mirage) 'We Made It Happen' — That was absolutely amazing",
                'youtube_url' => 'https://www.youtube.com/watch?v=m1mqf2vFF1g',
                'sort_order'  => 3,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'The Chain [Fleetwood Mac cover] by Seventh Wonder',
                'youtube_url' => 'https://www.youtube.com/watch?v=09839DpTctU',
                'sort_order'  => 4,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
