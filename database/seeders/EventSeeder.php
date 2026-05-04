<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::truncate();

        $events = [
            ['2026-05-15', 'Queensland Performing Arts Centre',                          'Brisbane',       'QLD', -27.4701250, 153.0210720, 'https://qtix.com.au/seventh-wonder',                         1],
            ['2026-05-16', "Anita's Theatre - featuring Strings from Sydney Pops Orchestra", 'Thirroul',   'NSW', -34.3149000, 150.9213000, 'https://anitas.com.au/seventh-wonder',                    2],
            ['2026-05-22', 'Goulburn Performing Arts Centre',                            'Goulburn',       'NSW', -34.7545000, 149.7202000, 'https://goulburnpac.com.au/seventh-wonder',               3],
            ['2026-05-23', 'Griffith Regional Theatre',                                  'Griffith',       'NSW', -34.2902000, 146.0400000, 'https://griffiththeatre.com.au/seventh-wonder',            4],
            ['2026-06-12', 'Drum Theatre',                                               'Dandenong',      'VIC', -37.9875000, 145.2140000, 'https://drumtheatre.com.au/seventh-wonder',               5],
            ['2026-06-13', 'Wangaratta Performing Arts Centre',                          'Wangaratta',     'VIC', -36.3583000, 146.3127000, 'https://wangarattapac.com.au/seventh-wonder',             6],
            ['2026-07-17', 'Manning Entertainment Centre',                               'Taree',          'NSW', -31.9100000, 152.4600000, 'https://manningentertainment.com.au/seventh-wonder',      7],
            ['2026-07-18', 'Glasshouse',                                                 'Port Macquarie', 'NSW', -31.4314000, 152.9089000, 'https://glasshouse.org.au/seventh-wonder',                8],
            ['2026-07-24', 'The Art House',                                              'Wyong',          'NSW', -33.2828000, 151.4230000, 'https://thearthousewyong.com.au/seventh-wonder',          9],
            ['2026-07-25', 'Performing Arts Culture Cessnock',                           'Cessnock',       'NSW', -32.8347000, 151.3569000, 'https://pac.nsw.gov.au/seventh-wonder',                   10],
            ['2026-07-31', 'Redcliffe Entertainment Centre',                             'Redcliffe',      'QLD', -27.2300000, 153.1000000, 'https://redcliffeentertainment.com.au/seventh-wonder',    11],
            ['2026-08-01', 'Armitage Centre',                                            'Toowoomba',      'QLD', -27.5598000, 151.9507000, 'https://armitagecentre.com.au/seventh-wonder',            12],
            ['2026-11-14', 'Twin Towns Services Club',                                   'Tweed Heads',    'NSW', -28.1759000, 153.5452000, 'https://twintowns.com.au/seventh-wonder',                 13],
        ];

        foreach ($events as [$date, $venue, $city, $state, $latitude, $longitude, $ticket_url, $order]) {
            Event::create([
                'event_date'  => $date,
                'venue'       => $venue,
                'city'        => $city,
                'state'       => $state,
                'latitude'    => $latitude,
                'longitude'   => $longitude,
                'ticket_url'  => $ticket_url,
                'image'       => null,
                'is_active'   => true,
                'sort_order'  => $order,
            ]);
        }
    }
}
