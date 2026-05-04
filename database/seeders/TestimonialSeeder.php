<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        Testimonial::truncate();

        Testimonial::insert([
            [
                'type'        => 'quote1',
                'image'       => null,
                'description' => '"ON FIRST HEARING SEVENTH WONDER ORCHESTRATED ... IT GAVE ME GOOSEBUMPS! REALLY, SPOOKY GOOD!"',
                'author_name' => 'NICK FLEETWOOD',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'type'        => 'quote2',
                'image'       => null,
                'description' => '"SUCH AN EMPOWERING AND INSPIRATIONAL TRIBUTE. BLOOM\'S VOICE & THE WAY THE SHOW IS ARRANGED IS PURE BRILLIANCE."',
                'author_name' => null,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'type'        => 'quote3',
                'image'       => null,
                'description' => 'PHENOMENAL SHOW! ABSOLUTELY WORLD-CLASS!!!!! SUPERSTARS',
                'author_name' => null,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
