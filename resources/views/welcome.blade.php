@php
$video = \App\Models\sevenvideo::where('active', true)->latest()->first();
$first = \App\Models\First::latest()->first();
$second = \App\Models\Second::latest()->first();

$socials = \App\Models\SocialLink::all();
$blogs = \App\Models\Blog::latest()->take(2)->get()

@endphp
@php
    use App\Models\Event;

    $events = Event::orderBy('event_date')->get();
@endphp

@php
function getYoutubeEmbedUrl($url) {
    preg_match('/v=([^&]+)/', $url, $matches);
    return isset($matches[1]) ? 'https://www.youtube.com/embed/' . $matches[1] : null;
}
@endphp
@extends('layouts.app')
<script>

    const filterButtons = document.querySelectorAll('.state-btn');
    const cards = document.querySelectorAll('.date-card');

    filterButtons.forEach(button => {

        button.addEventListener('click', () => {

            const selectedState = button.dataset.state;

            filterButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            button.classList.add('active');

            cards.forEach(card => {

                if (
                    selectedState === 'ALL' ||
                    card.dataset.state === selectedState
                ) {
                    card.style.display = 'block';
                }
                else {
                    card.style.display = 'none';
                }

            });

        });

    });

</script>

@section('title', 'SevenWonders')
@section('content')

<a href="#" target="_blank">
    <button class="floating-ticket-btn">
      BUY TICKETS
    </button>
<center>
<a href="" style="text-decoration: none;" target="blank"><div class="alert">JUST ANNOUNCED: Seventh Wonder live at Sydney Opera House | Feb 14 2026 | On sale Thurs Dec 11</div></a>
</center>
<section class="hero-section d-flex align-items-center justify-content-center text-center position-relative">

    <!-- Background Video -->
    <video autoplay muted loop playsinline class="bg-video">
        <source src="{{ asset('videos/Seventh Wonder Reel 9_16.mp4') }}" type="video/mp4">
        Your browser does not support HTML5 video.
    </video>
    

    <!-- Dark Overlay -->
   <div class="hero-overlay ">
  <h2 class="hero-title">SEVENTH WONDER</h2>
  <h5 class="hero-subtitle">PERFORMS</h5>
  <h1 class="hero-main">FLEETWOOD MAC</h1>
</div>

    <!-- Buy Tickets Button -->
     <a href="#" class="floating-ticket-btn">Buy Tickets</a>
    

</section>






<!-- ===== QUOTE SECTION ===== -->
@if($first)
<section class="review-section"
  style="background-image: url('{{ asset('storage/' . $first->image) }}');">
  <div class="review-content ">
    <blockquote>
      {!! nl2br(e($first->description)) !!}
    </blockquote>
    <div class="author">{{ $first->name }}</div>
  </div>
</section>
@endif



<!-- ===== EVENT SECTION ===== -->
@php

    $nextEvent = \App\Models\Event::whereDate('event_date', '>=', now())
        ->orderBy('event_date', 'asc')
        ->first();

@endphp

@if($nextEvent)

    @php

        $daysToGo = now()->startOfDay()->diffInDays(
            \Carbon\Carbon::parse($nextEvent->event_date),
            false
        );

    @endphp
<section class="review-sectiona"
style="background-image: url('{{ asset('storage/' . $nextEvent->images) }}');">
  <blockquote  > "{{ $daysToGo }} DAYS UNTIL OUR NEXT SHOW:"</blockquote>
  <div style="font-size:1.4rem; margin-bottom:15px;">
    <span class="mb-1"  style="color:#dab263; font-weight:bold;">
      {{ \Carbon\Carbon::parse($nextEvent->event_date)->format('l F d Y') }} </span><br>
    {{ $nextEvent->venue }},
            {{ $nextEvent->city }},
            {{ $nextEvent->state }} </div>
  <a href="{{ $nextEvent->ticket_url }}" target="_blank">
    <button class="state-btn5">
      BUY TICKETS
    </button>
  </a>
</section>
@endif
{{-- <script>
// Countdown for next event
(function(){
  const target = new Date("2026-05-15T23:59:00").getTime();
  const el = document.getElementById("countdown-timer");
  if(!el) return;
  const intv = setInterval(function(){
    const now = Date.now(), diff = target - now;
    if (diff < 0) { clearInterval(intv); el.textContent = "TODAY WE ARE PERFORMING AT:"; return; }
    const days = Math.floor(diff / (1000*60*60*24));
    el.textContent = (days===1? "1 DAY" : days + " DAYS") + " UNTIL OUR NEXT SHOW:";
  }, 1000);
})();
</script> --}}

<section class="review-sectionaa ">
<div class="w-100" style="color:#ffffff;background-color:#282E34 ;padding:25px 25px;">
  <blockquote  >SEE US LIVE!</blockquote>  

  <div class="ac">
   <button class="state-btn2" data-state="" aria-current="true">BE NOTIFIED OF SHOWS</button>
  </div><br>

  <!-- State filter buttons + location button -->
      <div class="state-filter-wrap" id="stateFilter">
      <button class="state-btn4">All</button>
              <button class="state-btn4" data-state="NSW">
          NSW        </button>
              <button class="state-btn4" data-state="QLD">
          QLD        </button>
              <button class="state-btn4" data-state="VIC">
          VIC        </button>
            <button class="state-btn3" id="useLocationBtn" style="background:#111;color:#fff;border-color:#444;" aria-current="true">📍 Use my location</button>
    </div>
    <script>
const states = [
    { name: "NSW", lat: -33.8688, lon: 151.2093 }, // Sydney
    { name: "QLD", lat: -27.4698, lon: 153.0251 }, // Brisbane
    { name: "VIC", lat: -37.8136, lon: 144.9631 }  // Melbourne
];

// Haversine formula
function getDistance(lat1, lon1, lat2, lon2) {

    const R = 6371;

    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;

    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(lat1 * Math.PI / 180) *
        Math.cos(lat2 * Math.PI / 180) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);

    return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

// FILTER FUNCTION
function filterState(state) {

    state = state.toLowerCase();

    document.querySelectorAll(".event-item").forEach(item => {

        const itemState = (item.dataset.state || "").toLowerCase();

        item.style.display =
            (state === "all" || itemState === state)
            ? "block"
            : "none";
    });

    // active button
    document.querySelectorAll(".state-btn").forEach(btn => {

        btn.classList.remove("active");

        const btnState = (btn.dataset.state || "").toLowerCase();

        if (btnState === state) {
            btn.classList.add("active");
        }
    });
}

// BUTTON CLICK FILTER
document.querySelectorAll(".state-btn").forEach(btn => {

    btn.addEventListener("click", function () {

        const state = this.dataset.state || "all";

        filterState(state);
    });

});

// GEOLOCATION BUTTON
document.getElementById("useLocationBtn").addEventListener("click", function () {

    if (!navigator.geolocation) {
        alert("Geolocation not supported");
        return;
    }

    navigator.geolocation.getCurrentPosition(function (position) {

        const userLat = position.coords.latitude;
        const userLon = position.coords.longitude;

        let nearest = null;
        let minDistance = Infinity;

        states.forEach(state => {

            const dist = getDistance(
                userLat,
                userLon,
                state.lat,
                state.lon
            );

            if (dist < minDistance) {
                minDistance = dist;
                nearest = state.name;
            }
        });

        filterState(nearest);

        alert("Nearest state: " + nearest);

    }, function () {

        alert("Location permission denied");

    });

});
</script>
  
  <!-- Nearest show summary (no action buttons) -->
  <div class="nearest-wrap " id="nearestWrap" aria-live="polite">
    <div class="nearest-title">Nearest show to you</div>
    <div id="nearestSummary">Detecting your location…</div>
    <div class="nearest-error" id="nearestError"></div>
  </div>

  <div class="dates w-100" id="datesGrid">
    @foreach($events as $event)
    @php
      $eventDate = \Carbon\Carbon::parse($event->event_date);

      $daysToGo = now()->startOfDay()->diffInDays(
     $eventDate,
     false
);

    @endphp
      <div class="date-card" data-eid="1" data-state="{{ $event->state }}" data-city="{{ $event->city }}" data-venue="{{ $event->venue }}">
      <!-- Ribbon -->
      <div class="ribbon "><span> {{ $daysToGo }} days to go</span></div>

      
      <div>
        <strong><span style="color:#dab263; margin-top:5px;">{{ \Carbon\Carbon::parse($event->event_date)->format('l F d Y') }}</span></strong><br>
        {{ $event->venue }}<br>
        <span style="color:#dab263; margin-top:1px;">{{ $event->city }}, {{ $event->state }}</span><br>
        <div class="mt-2 mb-2">
        
        <a href="{{ $event->ticket_url ?? '#' }}"
   class="state-btn"
   target="_blank">

    BUY TICKETS

</a>
        </div>
      </div>
    </div>
      @endforeach
      {{-- <div class="date-card" data-eid="2" data-state="NSW" data-city="Thirroul" data-venue="Anita's Theatre - featuring Strings from Sydney Pops Orchestra">
      <!-- Ribbon -->
      <div class="ribbon "><span>19 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Saturday May 16 2026</span></strong><br>
        Anita's Theatre - featuring Strings from Sydney Pops Orchestra<br>
        <span style="color:#dab263;">Thirroul, NSW</span><br>
        <div class="mt-2 mb-2">
        <button  class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="3" data-state="NSW" data-city="Goulburn" data-venue="Goulburn Performing Arts Centre">
      <!-- Ribbon -->
      <div class="ribbon "><span>25 days to go</span></div>
<div>
        <strong><span style="color:#dab263;">Friday May 22 2026</span></strong><br>
        Goulburn Performing Arts Centre<br>
        <span style="color:#dab263;">Goulburn, NSW</span><br>
        <div class="mt-2 mb-2">
        <button  class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="4" data-state="NSW" data-city="Griffith" data-venue="Griffith Regional Theatre">
      <!-- Ribbon -->
      <div class="ribbon "><span>26 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Saturday May 23 2026</span></strong><br>
        Griffith Regional Theatre<br>
        <span style="color:#dab263;">Griffith, NSW</span><br>
        <div class="mt-2 mb-2">
        <button  class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="5" data-state="VIC" data-city="Dandenong" data-venue="Drum Theatre">
      <!-- Ribbon -->
      <div class="ribbon "><span>46 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Friday June 12 2026</span></strong><br>
        Drum Theatre<br>
        <span style="color:#dab263;">Dandenong, VIC</span><br>
        <div class="mt-2 mb-2">
        <button  class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="6" data-state="VIC" data-city="Wangaratta" data-venue="Wangaratta Performing Arts Centre">
      <!-- Ribbon -->
      <div class="ribbon "><span>47 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Saturday June 13 2026</span></strong><br>
        Wangaratta Performing Arts Centre<br>
        <span style="color:#dab263;">Wangaratta, VIC</span><br>
        <div class="mt-2 mb-2">
        <button  class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="7" data-state="NSW" data-city="Taree" data-venue="Manning Entertainment Centre">
      <!-- Ribbon -->
      <div class="ribbon "><span>81 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Friday July 17 2026</span></strong><br>
        Manning Entertainment Centre<br>
        <span style="color:#dab263;">Taree, NSW</span><br>
        <div class="mt-2 mb-2">
        <button  class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="8" data-state="NSW" data-city="Port Macquarie" data-venue="Glasshouse">
      <!-- Ribbon -->
      <div class="ribbon "><span>82 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Saturday July 18 2026</span></strong><br>
        Glasshouse<br>
        <span style="color:#dab263;">Port Macquarie, NSW</span><br>
        <div class="mt-2 mb-2">
        <button  class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="9" data-state="NSW" data-city="Wyong" data-venue="The Art House">
      <!-- Ribbon -->
      <div class="ribbon "><span>88 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Friday July 24 2026</span></strong><br>
        The Art House<br>
        <span style="color:#dab263;">Wyong, NSW</span><br>
        <div class="mt-2 mb-2">
        <button  class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="10" data-state="NSW" data-city="Cessnock" data-venue="Performing Arts Culture Cessnock">
      <!-- Ribbon -->
      <div class="ribbon "><span>89 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Saturday July 25 2026</span></strong><br>
        Performing Arts Culture Cessnock<br>
        <span style="color:#dab263;">Cessnock, NSW</span><br>
        <div class="mt-2 mb-2">
        <button  class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="11" data-state="QLD" data-city="Redcliffe" data-venue="Redcliffe Entertainment Centre">
      <!-- Ribbon -->
      <div class="ribbon "><span>95 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Friday July 31 2026</span></strong><br>
        Redcliffe Entertainment Centre<br>
        <span style="color:#dab263;">Redcliffe, QLD</span><br>
        <div class="mt-2 mb-2">
        <button  class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="12" data-state="QLD" data-city="Toowoomba" data-venue="Armitage Centre">
      <!-- Ribbon -->
      <div class="ribbon "><span>96 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Saturday August 01 2026</span></strong><br>
        Armitage Centre<br>
        <span style="color:#dab263;">Toowoomba, QLD</span><br>
        <div class="mt-2 mb-2">
        <button class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
      <div class="date-card" data-eid="13" data-state="NSW" data-city="Tweed Heads" data-venue="Twin Towns Services Club">
      <!-- Ribbon -->
      <div class="ribbon "><span>201 days to go</span></div>

      <div>
        <strong><span style="color:#dab263;">Saturday November 14 2026</span></strong><br>
        Twin Towns Services Club<br>
        <span style="color:#dab263;">Tweed Heads, NSW</span><br>
        <div class="mt-2 mb-2">
        <button class="state-btn">BUY TICKETS</button>
        </div>
      </div>
    </div>
    </div>
</div> --}}
</section>


<div class="aaaaa d-flex flex-column" style="color:#000;background-color:white;text-align:center;padding-bottom:5px;padding-top:30px">
  <blockquote >GET SOCIAL WITH US</blockquote> 
  <div class="socialmediaicons  ">
     @foreach($socials as $social)
    
      <a href="{{ $social->url }}"
           target="_blank"
           class="social-link {{ strtolower($social->name) }}">

            <i class="{{ $social->icon }}"></i>

        </a>
         @endforeach
         </div>
         
         
         
      {{-- <a href="{{ $social->url }}" target="_blank" class="social-link"></a>
      <a href="" target="new" class="fa fa-twitter"></a>
      <a href="" target="new" class="fa fa-youtube"></a>
      <a href="https://www.instagram.com/seventhwonder_fleetwoodmac/" target="new" class="fa fa-instagram"></a>
      <a href="" target="new" class="tiktok"></a>
      <a href="https://open.spotify.com/artist/5z339zPGyxmBt0LLmKtBto?si=Pk9YfMR1RCCfR4i2tJVv6Q" target="new" class="fa fa-spotify"></a>
      <a href="" target="new" class="fa fa-apple"></a> --}}
    
  
  <center>
    <div class=""><a href="" style="text-decoration:none;font-weight:bold;" target="blank"><div class="store storebutton"></div></a></div></center>
    <center><div><!-- Begin Brevo Form -->
<!-- START - We recommend to place the below code in head tag of your website html  -->
 </div>
<style>
  @font-face {
    font-display: block;
    font-family: Roboto;
    src: url(https://assets.brevo.com/font/Roboto/Latin/normal/normal/7529907e9eaf8ebb5220c5f9850e3811.woff2) format("woff2"), url(https://assets.brevo.com/font/Roboto/Latin/normal/normal/25c678feafdc175a70922a116c9be3e7.woff) format("woff")
  }

  @font-face {
    font-display: fallback;
    font-family: Roboto;
    font-weight: 600;
    src: url(https://assets.brevo.com/font/Roboto/Latin/medium/normal/6e9caeeafb1f3491be3e32744bc30440.woff2) format("woff2"), url(https://assets.brevo.com/font/Roboto/Latin/medium/normal/71501f0d8d5aa95960f6475d5487d4c2.woff) format("woff")
  }

  @font-face {
    font-display: fallback;
    font-family: Roboto;
    font-weight: 700;
    src: url(https://assets.brevo.com/font/Roboto/Latin/bold/normal/3ef7cf158f310cf752d5ad08cd0e7e60.woff2) format("woff2"), url(https://assets.brevo.com/font/Roboto/Latin/bold/normal/ece3a1d82f18b60bcce0211725c476aa.woff) format("woff")
  }

  #sib-container input:-ms-input-placeholder {
    text-align: left;
    font-family: Helvetica, sans-serif;
    color: #c0ccda;
  }

  #sib-container input::placeholder {
    text-align: left;
    font-family: Helvetica, sans-serif;
    color: #c0ccda;
  }

  #sib-container a {
    text-decoration: underline;
    color: #2BB2FC;
  }
</style>
<link rel="stylesheet" href="https://sibforms.com/forms/end-form/build/sib-styles.css">
<!--  END - We recommend to place the above code in head tag of your website html -->

<!-- START - We recommend to place the below code where you want the form in your website html  -->
<div class="sib-form" style="text-align: center;
         background-color: transparent;                                           ">
  <div id="sib-form-container" class="sib-form-container">
    <div id="sib-container" class="sib-container--large sib-container--vertical" style="text-align:center; background-color:transparent; max-width:540px; border-width:0px; border-color:#ffffff; border-style:solid;">
      @if(session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif
      <form id="sib-form" method="POST" action="{{ route('subscribe') }}">
         @csrf
        <div style="padding: 8px 0;">
          <div class="sib-input sib-form-block">
            <div class="form__entry entry_block">
              <div class="form__label-row ">
                
                <label class="entry__label" style="font-weight: 700; text-align:left; font-size:16px; text-align:left; font-weight:700; font-family:Helvetica, sans-serif; color:#3c4858;" for="EMAIL" data-required="*">Join our mailing list to be the first to hear all the latest news, tour dates, exclusive pre-sales and more!</label>

                <div class="entry__field">
                  <input type="email"
           name="email"
           placeholder="EMAIL"
           id="EMAIL" autocomplete="off" placeholder="EMAIL" data-required="true" required=""
           class="input "
           required>
                  {{-- <input class="input " type="text" id="EMAIL" name="EMAIL" autocomplete="off" placeholder="EMAIL" data-required="true" required=""> --}}
                </div>
              </div>

              <label class="entry__error entry__error--primary" style="font-size:16px; text-align:left; font-family:Helvetica, sans-serif; color:#661d1d; background-color:#ffeded; border-radius:3px; border-color:#ff4949;">
              </label>
            </div>
          </div>
        </div>
        
        <div style="padding: 8px 0; padding-bottom: 10px">
          <div class="sib-form-block" style="text-align: center">
            <button class="sib-form-block__button sib-form-block__button-with-loader" style="font-size:16px; text-align:center; font-weight:700; font-family:Helvetica, sans-serif; color:#FFFFFF; background-color:#3E4857; border-width:0px;" form="sib-form" type="submit">
              <svg class="icon clickable__icon progress-indicator__icon sib-hide-loader-icon" viewBox="0 0 512 512" style="">
                <path d="M460.116 373.846l-20.823-12.022c-5.541-3.199-7.54-10.159-4.663-15.874 30.137-59.886 28.343-131.652-5.386-189.946-33.641-58.394-94.896-95.833-161.827-99.676C261.028 55.961 256 50.751 256 44.352V20.309c0-6.904 5.808-12.337 12.703-11.982 83.556 4.306 160.163 50.864 202.11 123.677 42.063 72.696 44.079 162.316 6.031 236.832-3.14 6.148-10.75 8.461-16.728 5.01z"></path>
              </svg>
              SUBSCRIBE
            </button>
          </div>
        </div>
        <input type="text" name="email_address_check" value="" class="input--hidden">
        <input type="hidden" name="locale" value="en">
        <input type="hidden" name="html_type" value="simple">
      </form>
    </div>
  </div>
</div>
<!-- END - We recommend to place the above code where you want the form in your website html  -->
<!-- End Brevo Form --></div></center>
</div>

<center>
  <a href="" style="text-decoration: none;" target="blank"><font color="">
  <div class="bgimg-6">
    <div class="musicsection"></div>
  </div>
  </font></a>
</center>

<style>
  .review-section3{
      background:  url('{{ asset('images/i.jpg') }}') no-repeat center center;
      background-size: cover;
  position: relative;
  padding: 80px 20px;
  color: #fff;
  text-align: center;
  display: block;
  height: 510px;
  width: 100%;
  background-attachment: fixed;
  
}
</style>

<section class="review-section3">
<div class="bgimg-2">
  <div class="bg-text-center">
     <blockquote >Phenomenal show!  Absolutely <br> world-class!!!!! Superstars</blockquote>
      <div class="star-rating">★ ★ ★ ★ ★</div>
    
  </div>
</div>
</section>

<div class="bbbbb" style="color:#000;background-color:#cdae78;">
  <blockquote >ABOUT Seventh Wonder performs Fleetwood Mac</blockquote>  
  <pre><p style="text-align: justify; margin-left: 25px; margin-right: 25px;">Get ready for an unforgettable night of music magic! Presented by Fleetwood Mac’s former co-manager, Dennis Dunstan, this electrifying performance will bring the entire Rumours album to life, note-for-note, alongside a collection of the band’s greatest hits. It’s not just a show—it’s a full-blown celebration of one of the most iconic bands in rock history!</p>
<p style="text-align: justify;margin-left: 25px; margin-right: 25px;">After a sold-out performance at the Sydney Opera House in February 2026, where they debuted Seventh Wonder Orchestrated (featuring a 30-piece orchestra), Seventh Wonder Performs Fleetwood Mac is more than a tribute act; it’s a powerhouse experience that captures the very essence of Fleetwood Mac’s unforgettable sound. With flawless, note-perfect renditions of the band’s legendary tracks, this show has earned rave reviews for its authenticity, emotional depth, and incredible performances. Recognized as one of the world’s leading Fleetwood Mac shows, Seventh Wonder is setting the bar for tribute bands everywhere!</p>
<p style="text-align: justify;margin-left: 25px; margin-right: 25px;">With the stamp of approval from Dennis Dunstan, who managed Fleetwood Mac for over a decade, this performance is a must-see for any true music lover. “Fleetwood Mac’s music is timeless, and this show is the ultimate celebration of their artistry,” says Dunstan. “It’s an experience you won’t want to miss!”</p>
<p style="text-align: center;margin-left: 25px; margin-right: 25px;">&nbsp;</p></pre>
</div>

<style>
.review-sectiond{
  background-size: cover;         /* scale to cover area */
  background-position: center;    /* center the image */
  background-repeat: no-repeat;  
  display: flex;
  align-items: center;
  justify-content: center;
   
  position: relative;
  padding: 80px 20px;
  color: #fff;
  text-align: center;
  height: 510px;
  width: 100%;
}
</style>

<section class="review-sectiond"
    @if($second)
        style="background-image: url('{{ asset('storage/' . $second->image) }}');background-attachment: fixed;"
    @endif
>

    <div class="overlay d-flex flex-column align-items-center justify-content-center">
        
        @if($second)
            <blockquote class="john">
                {!! nl2br(e($second->description)) !!}
            </blockquote>
        @endif

        <div class="star-rating">★ ★ ★ ★ ★</div>

    </div>

</section>

<center>
<div style="color:#000;background-color:#f0f0f0;text-align:center;">
  </div>
</center>

<center><pre><div class="newsection"></div></pre></center>
<center>
  <div class="ccccc" style="color:#000;background-color:#cdae78;text-align:center;padding-top:40px;padding-bottom:30px">
    <font color="#000"></font> <blockquote >VIDEO</blockquote>
    
    <section class="video-gallery">
    @foreach($heroes as $hero)

    @php
        preg_match('/v=([^&]+)/', $hero->youtube_link, $matches);
        $videoId = $matches[1] ?? null;
    @endphp

     @if($videoId)
        <div class="video-wrapper">
            <iframe width="560" height="315"
                src="https://www.youtube.com/embed/{{ $videoId }}"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>
    @endif

@endforeach 

{{-- <iframe width="560" height="315" src="https://www.youtube.com/watch?v=bsYkGGSp3SA" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>

<div class="video-wrapper"><iframe width="560" height="315" src="https://www.youtube.com/embed/gLk0U_c9U3E?si=OAeuv5khU5L1ZN9m" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe></div>

<div class="video-wrapper"><iframe width="560" height="315" src="https://www.youtube.com/embed/m1mqf2vFF1g?si=HC7X5mX3lIF491KH" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe></div></section> --}}
 </section>
</div>
</center>


 
<div class="blog" style="color:#000;background-color:#FFFFFF;">
   <blockquote >BLOG</blockquote>
   <div class="mb-7  v">
     @foreach($blogs as $blog)
    <blockquote >{!! nl2br(e($blog->title)) !!}</blockquote>
    <div class="post-date">
        Posted: <span>{{ \Carbon\Carbon::parse($blog->date)->format('F d, Y') }}</span>
      </div>

     <p class="blog-desc">
        {{ $blog->description }}
        // <a href="#">Read more</a>
      </p> 
      
      
  <div class="custom-line mb-4"></div>
  @endforeach 
</div>


{{-- // <div class="mb-5 mt-4  t">
// <blockquote >50 Fascinating Facts About Christine McVie Every Fleetwood  <br><span class="w"> Mac Fan Should Know</span></blockquote>
// <div class="post-date">
//         Posted: <span>March 20, 2026</span>
//       </div>
//        <p class="blog-desc">
//         While Fleetwood Mac is often associated with drama, mystique, and iconic personalities, one member brought a sense of calm, warmth, and musical elegance that balanced it <br> <span class="o"> all — Christine McVie. As the…... </span>
//         <a href="#">Read more</a>
//       </p> 
//       <div class="custom-line"></div> --}}
<section class="ff">
 <p class="ee"><strong>1</strong> <a href="index.php?page=2#blog"><font color="#000000">2</font></a> <a href="index.php?page=3#blog"><font color="#000000">3</font></a> <a href="index.php?page=4#blog"><font color="#000000">4</font></a> <a href="index.php?page=5#blog"><font color="#000000">5</font></a> <a href="index.php?page=6#blog"><font color="#000000">6</font></a> <a href="index.php?page=7#blog"><font color="#000000">7</font></a> <a href="index.php?page=8#blog"><font color="#000000">8</font></a> <a href="index.php?page=9#blog"><font color="#000000">9</font></a> <a href="index.php?page=10#blog"><font color="#000000">10</font></a> <a href="index.php?page=11#blog"><font color="#000000">11</font></a> <a href="index.php?page=12#blog"><font color="#000000">12</font></a> <a href="index.php?page=13#blog"><font color="#000000">13</font></a> <a href="index.php?page=14#blog"><font color="#000000">14</font></a> <a href="index.php?page=15#blog"><font color="#000000">15</font></a> <a href="index.php?page=16#blog"><font color="#000000">16</font></a> <a href="index.php?page=17#blog"><font color="#000000">17</font></a> <a href="index.php?page=2"><font color="#000000">Next</font></a></p>
      </section>

<div class="gh" style="color:#fff;background-color:black;text-align:center ;">
  <h2 style="margin-bottom:20px; margin-top: 40px;">PARTNER WITH US</h2>

  <p style="max-width:800px;margin:0 auto 25px;">
    Extraordinary music is born from collaboration — and Seventh Wonder Performs Fleetwood Mac is no exception. Seventh Wonder is open to exploring corporate, philanthropic and cultural partnership opportunities.
  </p>

  <div class="mb-4">
    <a href="https://seventhwonder.com.au/partner_with_us.php" class="sw-gold-btn">
      EXPLORE PARTNERSHIP OPPORTUNITIES
    </a>
  </div>
</div>

<section class="contact-section">
   <div class="d-flex flex-column s ">
  <!-- Top Image -->
  <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/36/Gold_swirl_icon.svg/512px-Gold_swirl_icon.svg.png"
       alt="gold swirl"
       class="swirl-img">

  <!-- Title -->
  <h3 class="contact-title fw-bold">CONTACT</h3>

  <!-- Intro -->
  <p class="intro-text">
    Seventh Wonder is presented by former Fleetwood Mac co-Manager,
    and Personal Manager to Mick Fleetwood, Dennis Dunstan.
  </p>

  <!-- Australian Enquiries -->
  <div class="contact-block">
    <h4 class="contact-heading">Australian Enquiries:</h4>

    <div class="q d-flex flex-column">
    <div>Marc Mancini </div> <div>  AAA Entertainment</div><div>marc@aaaentertainment.com.au</div>
    </div>
  </div>

  <!-- International Enquiries -->
  <div class="contact-block">
    <h4 class="contact-heading mt-4">International Enquiries:</h4>
    <div class="q d-flex flex-column">
    <div>Dennis Dunstan </div> <div>  Frontrow Management</div><div>frontrowmanagement@gmail.com</div>
    </div>
    

    
  </div>

  <div class="mt-4 mb-1 ">
  <!-- Privacy Policy -->
  <a href="#" class="privacy-link">View our Privacy Policy</a>
  </div>

  <!-- Copyright -->
  <div class="copyright mt-4">
    Copyright © 2026 2026 Seventh Wonder performs Fleetwood Mac.
  </div>

  <!-- Social Icons -->
  <div class="social-icons">
    @foreach($socials as $social)

    <a href="{{ $social->url }}"
           target="_blank"
           class="social-link {{ strtolower($social->name) }}">

            <i class="{{ $social->icon }}"></i>

        </a>
        @endforeach

    <a href="#" class="instagram">
      <i class="fab fa-instagram"></i>
    </a>

    <a href="#" class="spotify">
      <i class="fab fa-spotify"></i>
    </a>

  </div>

  <!-- Footer -->
  <div class="footer-text">
    Built by AAA Entertainment Pty Ltd
  </div>
  </div>

</section>

<!-- <div style="color:#000;background-color:#dab263;padding:25px 20px;text-align:center;z-index:9;position:relative;">
 <div class="section-divider"><img src="gold-swirl-min.png" alt="gold swirl" loading="lazy"></div>
 <h2 class="mb-5">CONTACT</h2><pre><p><strong>Seventh Wonder is presented by former Fleetwood Mac co-Manager, and Personal Manager to Mick Fleetwood, Dennis Dunstan.<br></strong><br><strong>Australian Enquiries:</strong><br>Marc Mancini<br>AAA Entertainment<br>marc@aaaentertainment.com.au</p>
<p><strong>International Enquiries:</strong><br>Dennis Dunstan<br>Frontrow Management<br>frontrowmanagement@gmail.com</p>
<p class="mt-10"><a href="http://seventhwonder.com.au/privacypolicy.php" target="new">View our Privacy Policy</a>&nbsp;</p></pre>
 <br><br><center>
   Copyright © <script>document.write(new Date().getFullYear())</script>2026 Seventh Wonder performs Fleetwood Mac. 
   <div class="socialmediaicons socialmediaicons2">
     <a href="https://www.facebook.com/SeventhWonderAU" target="new" class="fa fa-facebook"></a>
     <a href="" target="new" class="fa fa-twitter"></a>
     <a href="" target="new" class="fa fa-youtube"></a>
     <a href="https://www.instagram.com/seventhwonder_fleetwoodmac/" target="new" class="fa fa-instagram"></a>
     <a href="https://open.spotify.com/artist/5z339zPGyxmBt0LLmKtBto?si=Pk9YfMR1RCCfR4i2tJVv6Q" target="new" class="fa fa-spotify"></a>
     <a href="" target="new" class="fa fa-apple"></a>
   </div>
   <br>
   <a href="https://www.aaaentertainment.com.au" target="new"><font color="#000">Built by AAA Entertainment Pty Ltd</font></a>
 </center>
</div> -->

<script>
(function() {
  function qs(name){ const p=new URLSearchParams(window.location.search); const v=p.get(name); return v===null? '' : v; }
  function setQueryParam(state){
    const url = new URL(window.location.href);
    if(state){ url.searchParams.set('state', state); } else { url.searchParams.delete('state'); }
    history.replaceState({}, '', url);
  }
  function applyFilter(state){
    const cards = document.querySelectorAll('.date-card');
    cards.forEach(card=>{
      const s = (card.getAttribute('data-state')||'').trim();
      const show = !state || s.toLowerCase()===state.toLowerCase();
      card.style.display = show ? '' : 'none';
    });
    document.querySelectorAll('.state-btn').forEach(btn=>{
      const b = (btn.getAttribute('data-state')||'').trim();
      if ((state==='' && b==='') || (b.toLowerCase()===state.toLowerCase())){
        btn.classList.add('active'); btn.setAttribute('aria-current','true');
      } else { btn.classList.remove('active'); btn.removeAttribute('aria-current'); }
    });
    setQueryParam(state);
  }
  // clicks (state buttons only; location handled separately below)
  document.addEventListener('click', function(e){
    const t = e.target.closest('.state-btn'); if(!t) return;
    if (t.id === 'useLocationBtn') return; // geolocation handled below
    applyFilter((t.getAttribute('data-state')||'').trim());
  });
  // on load (respect ?state=)
  document.addEventListener('DOMContentLoaded', function(){
    applyFilter((qs('state')||'').trim());
  });
})();
</script>
<script>
(function(){
  const STATE_CENTROIDS = {
    "NSW":{lat:-31.2532,lng:146.9211},"VIC":{lat:-36.9848,lng:144.3909},
    "QLD":{lat:-20.9176,lng:142.7028},"WA": {lat:-27.6728,lng:121.6283},
    "SA": {lat:-30.0002,lng:136.2092},"TAS":{lat:-41.4545,lng:145.9707},
    "ACT":{lat:-35.4735,lng:149.0124},"NT": {lat:-19.4914,lng:132.5509}
  };

  const nearestWrap    = document.getElementById('nearestWrap');
  const nearestSummary = document.getElementById('nearestSummary');
  const nearestError   = document.getElementById('nearestError');
  const useLocationBtn = document.getElementById('useLocationBtn');

  let nearestCardId = null;   // data-eid of nearest card

  function toRad(d){ return d*Math.PI/180; }
  function haversine(a,b,c,d){
    const R=6371, dLat=toRad(c-a), dLon=toRad(d-b);
    const s=Math.sin(dLat/2)**2 + Math.cos(toRad(a))*Math.cos(toRad(c))*Math.sin(dLon/2)**2;
    return R*2*Math.atan2(Math.sqrt(Math.max(0,s)),Math.sqrt(Math.max(0,1-s)));
  }

  function getEventCoord(card){
    const lat=parseFloat(card.getAttribute('data-lat'));
    const lng=parseFloat(card.getAttribute('data-lng'));
    if(!Number.isNaN(lat)&&!Number.isNaN(lng)) return {lat,lng,precise:true};
    const st=(card.getAttribute('data-state')||'').trim().toUpperCase();
    if(STATE_CENTROIDS[st]) return {...STATE_CENTROIDS[st], precise:false};
    return null;
  }

  function computeNearest(userLat,userLng){
    const cards=[...document.querySelectorAll('.date-card')];
    let best=null;
    cards.forEach(card=>{
      const c=getEventCoord(card); if(!c) return;
      const d=haversine(userLat,userLng,c.lat,c.lng);
      if(!best || d<best.distanceKm){
        best={ card, distanceKm:d };
      }
    });
    return best;
  }

  function describeCard(card){
    const dateTxt = card.querySelector('span[style*="color:#dab263"]')?.textContent || '';
    const venue   = (card.getAttribute('data-venue')||'').trim();
    const city    = (card.getAttribute('data-city')||'').trim();
    const state   = (card.getAttribute('data-state')||'').trim();
    const eid     = (card.getAttribute('data-eid')||'').trim();
    return {dateTxt, venue, city, state, eid};
  }

  function highlightNearest(card){
    document.querySelectorAll('.date-card.nearest').forEach(c=>c.classList.remove('nearest'));
    card.classList.add('nearest');
    if (!card.hasAttribute('tabindex')) card.setAttribute('tabindex', '-1'); // a11y focusable
    return card;
  }

  function centerCard(card){
    // allow layout to update first if we just toggled displays
    requestAnimationFrame(()=> card.scrollIntoView({behavior:'smooth', block:'center'}));
  }

  function showOnlyNearest(){
    if(!nearestCardId) return;
    document.querySelectorAll('.date-card').forEach(card=>{
      const show = (card.getAttribute('data-eid')||'') === String(nearestCardId);
      card.style.display = show ? '' : 'none';
    });
    document.querySelectorAll('.state-btn').forEach(b=>b.classList.remove('active'));
    if (useLocationBtn) useLocationBtn.classList.add('active');

    const card = document.querySelector('.date-card.nearest');
    if (card) centerCard(card);
  }

  function showAllButKeepNearest(){
    document.querySelectorAll('.date-card').forEach(card=>{ card.style.display=''; });
    const allBtn = document.querySelector('.state-btn[data-state=""]');
    if (allBtn){
      document.querySelectorAll('.state-btn').forEach(b=>b.classList.remove('active'));
      allBtn.classList.add('active');
    }
    const card = document.querySelector('.date-card.nearest');
    if (card) centerCard(card);
  }

  function updateNearestPanel(card){
    const info = describeCard(card);
    nearestSummary.innerHTML = `
      <div><strong>${info.dateTxt}</strong></div>
      <div>${info.venue}, ${info.city}, ${info.state}</div>
    `;
    nearestWrap.style.display = 'block';
    nearestCardId = info.eid || null;
  }

  function showNearest(userLat,userLng){
    const nearest = computeNearest(userLat,userLng);
    if(!nearest){
      nearestError.textContent="Couldn't evaluate nearest show.";
      nearestError.style.display='block';
      return;
    }
    const card = highlightNearest(nearest.card);
    updateNearestPanel(card);
  }

  async function getLocationAndRun(){
    if (!nearestWrap) return;
    nearestWrap.style.display = 'block';
    nearestSummary.textContent = "Detecting your location…";
    nearestError.style.display = 'none';

    const finish = (lat,lng)=>{
      showNearest(lat,lng);
      showOnlyNearest(); // filter to only nearest and center it
    };

    if (navigator.geolocation){
      navigator.geolocation.getCurrentPosition(
        pos => finish(pos.coords.latitude, pos.coords.longitude),
        async () => {
          try {
            const r = await fetch('https://ipapi.co/json/');
            const j = await r.json();
            if (j && typeof j.latitude==='number' && typeof j.longitude==='number'){
              finish(j.latitude, j.longitude);
            } else {
              throw new Error('No IP location');
            }
          } catch(_e){
            nearestError.textContent = "We couldn't access your location. Choose a state above.";
            nearestError.style.display = 'block';
            nearestSummary.textContent = "Select a state to browse shows near you.";
          }
        },
        {enableHighAccuracy:false, timeout:7000, maximumAge:300000}
      );
    }
  }

  // Button: Use my location
  if (useLocationBtn) useLocationBtn.addEventListener('click', getLocationAndRun);

  // When user clicks "All", re-show everything, keep .nearest highlighted, and center it
  document.addEventListener('click', function(e){
    const t = e.target.closest('.state-btn');
    if(!t) return;
    const state = (t.getAttribute('data-state')||'').trim();
    if (state === '') showAllButKeepNearest();
  });

  // Auto-run with ?near=1
  const url = new URL(window.location.href);
  if (url.searchParams.get('near') === '1') getLocationAndRun();
})();
</script>
<script>
// Progress/scroll helpers (unchanged)
var mybutton = document.getElementById("myBtn");
window.onscroll = function() {scrollFunction()};
function scrollFunction() {
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) { if(mybutton) mybutton.style.display="block"; }
  else { if(mybutton) mybutton.style.display="none"; }
  var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
  var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
  var scrolled = (winScroll / height) * 100;
  var bar = document.getElementById("myBar"); if (bar) bar.style.width = scrolled + "%";
}
function topFunction(){ document.body.scrollTop=0; document.documentElement.scrollTop=0; }
document.querySelectorAll('a[href^="#"]').forEach(anchor=>{
  anchor.addEventListener('click', e=>{
    e.preventDefault();
    var target = document.querySelector(anchor.getAttribute('href'));
    if (target) target.scrollIntoView({behavior:'smooth'});
  });
});
</script>
@endsection