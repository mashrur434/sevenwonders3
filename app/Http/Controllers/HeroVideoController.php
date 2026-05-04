<?php



namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Event;
use App\Models\HomepageSetting;
use App\Models\SocialLink;
use App\Models\Testimonial;
use App\Models\Video;

class HeroVideoController extends Controller
{
    public function index()
    {
        $settings = HomepageSetting::instance();

        $quote1 = Testimonial::active()
            ->where('type', 'quote1')
            ->latest('id')
            ->first();

        $quote2 = Testimonial::active()
            ->where('type', 'quote2')
            ->latest('id')
            ->first();

        $quote3 = Testimonial::active()
            ->where('type', 'quote3')
            ->latest('id')
            ->first();

        $socials = SocialLink::active()
            ->orderBy('sort_order', 'asc')
            ->get();

        $blogs = Blog::active()
            ->latest('post_date')
            ->paginate(2)
            ->withQueryString();

        $events = Event::active()
            ->orderBy('sort_order', 'asc')
            ->orderBy('event_date', 'asc')
            ->get();

        $nextEvent = Event::active()
            ->upcoming()
            ->orderBy('event_date', 'asc')
            ->first();

        $videos = Video::active()
            ->orderBy('sort_order', 'asc')
            ->get();

        $states = $events->pluck('state')
            ->filter()
            ->unique()
            ->values();

        $nextEventDaysToGo = $nextEvent
            ? now()->startOfDay()->diffInDays($nextEvent->event_date, false)
            : null;

        return view('welcome', compact(
            'settings',
            'quote1',
            'quote2',
            'quote3',
            'socials',
            'blogs',
            'events',
            'nextEvent',
            'nextEventDaysToGo',
            'videos',
            'states'
        ));
    }
}
