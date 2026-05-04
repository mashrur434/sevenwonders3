<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        Blog::truncate();

        Blog::insert([
            [
                'title'       => '50 Fascinating Facts About John McVie Every Fleetwood Mac Fan Should Know',
                'description' => "When we talk about Fleetwood Mac, we often focus on the drama — the breakups, the lineup changes, the legendary ego clashes. But behind every iconic song, every sold-out arena, and every timeless recording, there was a steady, unshakeable heartbeat: John McVie. As the band's co-founder and lifelong bassist, McVie wasn't just a musician — he was the foundation. Without him, Fleetwood Mac as we know it simply wouldn't exist.\n\nHere are 50 fascinating facts about John McVie that every true fan should know.",
                'post_date'   => '2026-04-25',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => '50 Fascinating Facts About Christine McVie Every Fleetwood Mac Fan Should Know',
                'description' => "While Fleetwood Mac is often associated with drama, mystique, and iconic personalities, one member brought a sense of calm, warmth, and musical elegance that balanced it all — Christine McVie. As the band's keyboardist, vocalist, and songwriter, she gifted the world some of its most beloved songs: \"Everywhere\", \"Little Lies\", \"Oh Daddy\", and \"Songbird\". Yet for many, her story remains undertold.\n\nHere are 50 fascinating facts about Christine McVie, the heart of Fleetwood Mac.",
                'post_date'   => '2026-03-22',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => '50 Fascinating Facts About Stevie Nicks Every Fleetwood Mac Fan Should Know',
                'description' => "Stevie Nicks, the enchanting songstress of Fleetwood Mac, has captivated audiences with her mystical presence and unforgettable voice. From her iconic stage outfits to her poetic lyrics, Nicks has left an indelible mark on the world of rock music.\n\nHere are 50 fascinating facts about Stevie Nicks that every true fan should know.",
                'post_date'   => '2026-02-15',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
