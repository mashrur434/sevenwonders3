<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        SocialLink::truncate();

        SocialLink::insert([
            [
                'name'       => 'Facebook',
                'icon'       => 'fa fa-facebook',
                'url'        => 'https://www.facebook.com/SeventhWonderAU',
                'sort_order' => 1,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Instagram',
                'icon'       => 'fa fa-instagram',
                'url'        => 'https://www.instagram.com/seventhwonder_fleetwoodmac/',
                'sort_order' => 2,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Spotify',
                'icon'       => 'fa fa-spotify',
                'url'        => 'https://open.spotify.com/artist/5z339zPGyxmBt0LLmKtBto',
                'sort_order' => 3,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
