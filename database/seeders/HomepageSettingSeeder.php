<?php

namespace Database\Seeders;

use App\Models\HomepageSetting;
use Illuminate\Database\Seeder;

class HomepageSettingSeeder extends Seeder
{
    public function run(): void
    {
        HomepageSetting::updateOrCreate(['id' => 1], [
            'hero_ticket_url'   => '#',
            'hero_title1'       => 'SEVENTH WONDER',
            'hero_subtitle'     => 'PERFORMS',
            'hero_title2'       => 'FLEETWOOD MAC',
            'quote3_text'       => 'PHENOMENAL SHOW! ABSOLUTELY WORLD-CLASS!!!!! SUPERSTARS',
            'quote3_author'     => null,
            'about_title'       => 'ABOUT SEVENTH WONDER PERFORMS FLEETWOOD MAC',
            'about_content'     => "<p>Get ready for an unforgettable night of music magic! Presented by Fleetwood Mac's former co-manager, Dennis Dunstan, this electrifying performance will bring the entire Rumours album to life, note-for-note, alongside a collection of the band's greatest hits. It's not just a show—it's a full-blown celebration of one of the most iconic bands in rock history!</p>\n<p>After a sold-out performance at the Sydney Opera House in February 2026, where they debuted Seventh Wonder Orchestrated (featuring a 30-piece orchestra), Seventh Wonder Performs Fleetwood Mac is more than a tribute act; it's a powerhouse experience that captures the very essence of Fleetwood Mac's unforgettable sound. With flawless, note-perfect renditions of the band's legendary tracks, this show has earned rave reviews for its authenticity, emotional depth, and incredible performances. Recognised as one of the world's leading Fleetwood Mac shows, Seventh Wonder is setting the bar for tribute bands everywhere!</p>\n<p>With the stamp of approval from Dennis Dunstan, who managed Fleetwood Mac for over a decade, this performance is a must-see for any true music lover. \"Fleetwood Mac's music is timeless, and this show is the ultimate celebration of their artistry,\" says Dunstan. \"It's an experience you won't want to miss!\"</p>",
            'partner_heading'   => 'PARTNER WITH US',
            'partner_description' => "Extraordinary music is born from collaboration — and Seventh Wonder Performs Fleetwood Mac is no exception. Seventh Wonder is open to exploring corporate, philanthropic and cultural partnership opportunities.",
            'partner_btn_text'  => 'EXPLORE PARTNERSHIP OPPORTUNITIES',
            'partner_btn_url'   => 'https://seventhwonder.com.au/partner_with_us.php',
            'contact_au_name'   => 'Marc Mancini',
            'contact_au_company' => 'AAA Entertainment',
            'contact_au_email'  => 'marc@aaaentertainment.com.au',
            'contact_intl_name' => 'Dennis Dunstan',
            'contact_intl_company' => 'Frontrow Management',
            'contact_intl_email' => 'frontrowmanagement@gmail.com',
        ]);
    }
}
