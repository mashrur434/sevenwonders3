@extends('layouts.app')

@section('title', 'SevenWonders')

@push('styles')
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
    <style>
        .review-section3 {
            background: url('{{ asset('images/i.jpg') }}') no-repeat center center;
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
    <style>
        .review-sectiond {
            background-size: cover;
            background-position: center;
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

        .social-section .socialmediaicons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            aspect-ratio: 1 / 1;
            border-radius: 4px;
        }
    </style>
@endpush

@section('content')
    <section class="hero-section d-flex align-items-center justify-content-center text-center position-relative">

        <!-- Background Video -->
        <video autoplay muted loop playsinline class="bg-video">
            <source
                src="{{ $settings->hero_video ? asset('storage/' . ltrim($settings->hero_video, '/')) : asset('videos/Seventh Wonder Reel 9_16.mp4') }}"
                type="video/mp4">
            Your browser does not support HTML5 video.
        </video>


        <!-- Dark Overlay -->
        <div class="hero-overlay ">
            <h2 class="hero-title">{{ $settings->hero_title1 }}</h2>
            <h5 class="hero-subtitle">{{ $settings->hero_subtitle }}</h5>
            <h1 class="hero-main">{{ $settings->hero_title2 }}</h1>
        </div>

    </section>






    <!-- ===== QUOTE SECTION ===== -->
    @if ($quote1)
        <section class="review-section"
            style="background-image: url('{{ $quote1->image ? asset('storage/' . $quote1->image) : asset('images/m.jpg') }}');">
            <div class="review-content ">
                <p class="quote-text-main">
                    {!! nl2br(e($quote1->description)) !!}
                </p>
                <div class="author">{{ $quote1->author_name }}</div>
            </div>
        </section>
    @endif



    <!-- ===== EVENT SECTION ===== -->
    @if ($nextEvent)
        <section class="next-event-section"
            style="background-image: url('{{ $nextEvent->image ? asset('storage/' . $nextEvent->image) : asset('images/hero-bg.jpg') }}');">
            <h2 class="next-event-title">"{{ $nextEventDaysToGo }} DAYS UNTIL OUR NEXT SHOW:"</h2>
            <div style="font-size:1.4rem; margin-bottom:15px;">
                <span class="mb-1" style="color:#dab263; font-weight:bold;">
                    {{ $nextEvent->formatted_date }} </span><br>
                {{ $nextEvent->venue }},
                {{ $nextEvent->city }},
                {{ $nextEvent->state }}
            </div>
            <a href="{{ $nextEvent->ticket_url ?: '#' }}" target="_blank">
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

    <section id="events-section" class="events-list-section ">
        <div class="w-100" style="color:#ffffff;background-color:#282E34 ;padding:25px 25px;">
            <h2 class="events-list-title">SEE US LIVE!</h2>

            <div class="events-cta-wrap">
                <a href="#subscribe-section" class="state-btn2" aria-current="true">BE NOTIFIED OF SHOWS</a>
            </div><br>

            <!-- State filter buttons + location button -->
            <div class="state-filter-wrap" id="stateFilter">
                <button class="state-btn4 state-filter-btn" data-state="">All</button>
                @foreach ($states as $state)
                    <button class="state-btn4 state-filter-btn" data-state="{{ $state }}">
                        {{ $state }}
                    </button>
                @endforeach
                <button type="button" class="state-btn3 state-filter-btn" id="useLocationBtn"
                    style="background:#111;color:#fff;border-color:#444;" aria-current="true">📍 Use my
                    location</button>
            </div>

            <!-- Nearest show summary (no action buttons) -->
            <div class="nearest-wrap " id="nearestWrap" aria-live="polite">
                <div class="nearest-title">Nearest show to you</div>
                <div id="nearestSummary">Detecting your location…</div>
                <div class="nearest-error" id="nearestError"></div>
            </div>

            <div class="dates w-100" id="datesGrid">
                @foreach ($events as $event)
                    <div class="date-card" data-eid="{{ $loop->iteration }}" data-state="{{ $event->state }}"
                        data-city="{{ $event->city }}" data-venue="{{ $event->venue }}"
                        data-lat="{{ $event->latitude }}" data-lng="{{ $event->longitude }}">
                        <!-- Ribbon -->
                        <div class="ribbon "><span> {{ $event->days_to_go }} days to go</span></div>


                        <div>
                            <strong><span
                                    style="color:#dab263; margin-top:5px;">{{ $event->formatted_date }}</span></strong><br>
                            {{ $event->venue }}<br>
                            <span style="color:#dab263; margin-top:1px;">{{ $event->city }},
                                {{ $event->state }}</span><br>
                            <div class="mt-2 mb-2">

                                <a href="{{ $event->ticket_url ?? '#' }}" class="state-btn" target="_blank">

                                    BUY TICKETS

                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </section>


    <div class="social-section d-flex flex-column"
        style="color:#000;background-color:white;text-align:center;padding-bottom:5px;padding-top:30px">
        <h2 class="social-section-title">GET SOCIAL WITH US</h2>
        <div class="socialmediaicons  ">
            @foreach ($socials as $social)
                <a href="{{ $social->url }}" target="_blank" class="social-link {{ strtolower($social->name) }}">

                    <i class="{{ $social->icon }}"></i>

                </a>
            @endforeach
        </div>






        <center>
            <div class=""><a href="" style="text-decoration:none;font-weight:bold;" target="blank">
                    <div class="store storebutton"></div>
                </a></div>
        </center>
        <center>
            <div><!-- Begin Brevo Form --></div>
            <div id="subscribe-section" class="sib-form"
                style="text-align: center;
         background-color: transparent;                                           ">
                <div id="sib-form-container" class="sib-form-container">
                    <div id="sib-container" class="sib-container--large sib-container--vertical"
                        style="text-align:center; background-color:transparent; max-width:540px; border-width:0px; border-color:#ffffff; border-style:solid;">
                        @if (session('success'))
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

                                            <label class="entry__label"
                                                style="font-weight: 700; text-align:left; font-size:16px; text-align:left; font-weight:700; font-family:Helvetica, sans-serif; color:#3c4858;"
                                                for="EMAIL" data-required="*">Join our mailing list to be the first
                                                to hear all the latest news, tour dates, exclusive pre-sales and
                                                more!</label>

                                            <div class="entry__field">
                                                <input type="email" name="email" placeholder="EMAIL" id="EMAIL"
                                                    autocomplete="off" placeholder="EMAIL" data-required="true"
                                                    required="" class="input " required>
                                                {{-- <input class="input " type="text" id="EMAIL" name="EMAIL" autocomplete="off" placeholder="EMAIL" data-required="true" required=""> --}}
                                            </div>
                                        </div>

                                        <label class="entry__error entry__error--primary"
                                            style="font-size:16px; text-align:left; font-family:Helvetica, sans-serif; color:#661d1d; background-color:#ffeded; border-radius:3px; border-color:#ff4949;">
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div style="padding: 8px 0; padding-bottom: 10px">
                                <div class="sib-form-block" style="text-align: center">
                                    <button class="sib-form-block__button sib-form-block__button-with-loader"
                                        style="font-size:16px; text-align:center; font-weight:700; font-family:Helvetica, sans-serif; color:#FFFFFF; background-color:#3E4857; border-width:0px;"
                                        form="sib-form" type="submit">
                                        <svg class="icon clickable__icon progress-indicator__icon sib-hide-loader-icon"
                                            viewBox="0 0 512 512" style="">
                                            <path
                                                d="M460.116 373.846l-20.823-12.022c-5.541-3.199-7.54-10.159-4.663-15.874 30.137-59.886 28.343-131.652-5.386-189.946-33.641-58.394-94.896-95.833-161.827-99.676C261.028 55.961 256 50.751 256 44.352V20.309c0-6.904 5.808-12.337 12.703-11.982 83.556 4.306 160.163 50.864 202.11 123.677 42.063 72.696 44.079 162.316 6.031 236.832-3.14 6.148-10.75 8.461-16.728 5.01z">
                                            </path>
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
            <!-- End Brevo Form -->
    </div>
    </center>
    </div>

    <center>
        <a href="" style="text-decoration: none;" target="blank">
            <font color="">
                <div class="bgimg-6">
                    <div class="musicsection"></div>
                </div>
            </font>
        </a>
    </center>

    <section class="review-section3"
        style="background-image: url('{{ $quote3 && $quote3->image ? asset('storage/' . $quote3->image) : asset('images/i.jpg') }}');">
        <div class="bgimg-2">
            <div class="bg-text-center">
                <p class="quote3-text">{!! $quote3 ? nl2br(e($quote3->description)) : '' !!}</p>
                <div class="star-rating">★ ★ ★ ★ ★</div>

            </div>
        </div>
    </section>

    <div class="about-section" style="color:#000;background-color:#cdae78;">
        <h2 class="about-section-title">{{ $settings->about_title }}</h2>
        <div style="text-align: justify; margin-left: 25px; margin-right: 25px;">
            {!! $settings->about_content !!}
        </div>
    </div>

    <section class="review-sectiond"
        @if ($quote2) style="background-image: url('{{ $quote2->image ? asset('storage/' . $quote2->image) : asset('images/j.jpg') }}');background-attachment: fixed;" @endif>

        <div class="overlay d-flex flex-column align-items-center justify-content-center">

            @if ($quote2)
                <p class="john quote2-text">
                    {!! nl2br(e($quote2->description)) !!}
                </p>
            @endif

            <div class="star-rating">★ ★ ★ ★ ★</div>

        </div>

    </section>

    <center>
        <div style="color:#000;background-color:#f0f0f0;text-align:center;">
        </div>
    </center>

    <center>
        <pre><div class="newsection"></div></pre>
    </center>
    <center>
        <div class="video-section"
            style="color:#000;background-color:#cdae78;text-align:center;padding-top:40px;padding-bottom:30px">
            <font color="#000"></font>
            <h2 class="video-section-title">VIDEO</h2>

            <section class="video-gallery">
                @foreach ($videos as $video)
                    @if ($video->embed_url)
                        <div class="video-wrapper">
                            <iframe width="560" height="315" src="{{ $video->embed_url }}" frameborder="0"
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



    <div id="blog" class="blog" style="color:#000;background-color:#FFFFFF;">
        <h2 class="blog-section-title">BLOG</h2>
        <div class="mb-7 blog-list">
            @foreach ($blogs as $blog)
                <h3 class="blog-post-title">
                    <a href="{{ route('blogs.show', $blog) }}" style="color:inherit; text-decoration:none;">
                        {!! nl2br(e($blog->title)) !!}
                    </a>
                </h3>
                <div class="post-date">
                    Posted: <span>{{ $blog->formatted_date }}</span>
                </div>

                <p class="blog-desc">
                    {{ \Illuminate\Support\Str::limit($blog->description, 260) }}
                    <a href="{{ route('blogs.show', $blog) }}">Read more</a>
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
        @if ($blogs->hasPages())
            <section class="blog-pagination-wrap">
                <div class="blog-pagination-inner">
                    {{ $blogs->fragment('blog')->onEachSide(1)->links('vendor.pagination.blog-bootstrap-5') }}
                </div>
            </section>
        @endif

        <div class="partner-section" style="color:#fff;background-color:black;text-align:center ;">
            <h2 style="margin-bottom:20px; margin-top: 40px;">{{ $settings->partner_heading }}</h2>

            <p style="max-width:800px;margin:0 auto 25px;">
                {{ $settings->partner_description }}
            </p>

            <div class="mb-4">
                <a href="{{ $settings->partner_btn_url ?: '#' }}" class="sw-gold-btn">
                    {{ $settings->partner_btn_text }}
                </a>
            </div>
        </div>

        <!-- <div style="color:#000;background-color:#dab263;padding:25px 20px;text-align:center;z-index:9;position:relative;">
                                         <div class="section-divider"><img src="gold-swirl-min.png" alt="gold swirl" loading="lazy"></div>
                                         <h2 class="mb-5">CONTACT</h2><pre><p><strong>Seventh Wonder is presented by former Fleetwood Mac co-Manager, and Personal Manager to Mick Fleetwood, Dennis Dunstan.<br></strong><br><strong>Australian Enquiries:</strong><br>Marc Mancini<br>AAA Entertainment<br>marc@aaaentertainment.com.au</p>
<p><strong>International Enquiries:</strong><br>Dennis Dunstan<br>Frontrow Management<br>frontrowmanagement@gmail.com</p>
<p class="mt-10"><a href="http://seventhwonder.com.au/privacypolicy.php" target="new">View our Privacy Policy</a>&nbsp;</p></pre>
                                         <br><br><center>
                                           Copyright © <script>
                                               document.write(new Date().getFullYear())
                                           </script>2026 Seventh Wonder performs Fleetwood Mac.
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

        @push('scripts')
            <script>
                (function() {
                    function qs(name) {
                        const p = new URLSearchParams(window.location.search);
                        const v = p.get(name);
                        return v === null ? '' : v;
                    }

                    function setQueryParam(state) {
                        const url = new URL(window.location.href);
                        if (state) {
                            url.searchParams.set('state', state);
                        } else {
                            url.searchParams.delete('state');
                        }
                        history.replaceState({}, '', url);
                    }

                    function applyFilter(state) {
                        const cards = document.querySelectorAll('.date-card');
                        cards.forEach(card => {
                            const s = (card.getAttribute('data-state') || '').trim();
                            const show = !state || s.toLowerCase() === state.toLowerCase();
                            card.style.display = show ? '' : 'none';
                        });
                        document.querySelectorAll('.state-filter-btn').forEach(btn => {
                            const b = (btn.getAttribute('data-state') || '').trim();
                            if ((state === '' && b === '') || (b.toLowerCase() === state.toLowerCase())) {
                                btn.classList.add('active');
                                btn.setAttribute('aria-current', 'true');
                            } else {
                                btn.classList.remove('active');
                                btn.removeAttribute('aria-current');
                            }
                        });
                        setQueryParam(state);
                    }
                    // clicks (state buttons only; location handled separately below)
                    document.addEventListener('click', function(e) {
                        const t = e.target.closest('.state-filter-btn');
                        if (!t) return;
                        if (t.id === 'useLocationBtn') return; // geolocation handled below
                        applyFilter((t.getAttribute('data-state') || '').trim());
                    });
                    // on load (respect ?state=)
                    document.addEventListener('DOMContentLoaded', function() {
                        applyFilter((qs('state') || '').trim());
                    });
                })();
            </script>
            <script>
                (function() {
                    const STATE_CENTROIDS = {
                        "NSW": {
                            lat: -31.2532,
                            lng: 146.9211
                        },
                        "VIC": {
                            lat: -36.9848,
                            lng: 144.3909
                        },
                        "QLD": {
                            lat: -20.9176,
                            lng: 142.7028
                        },
                        "WA": {
                            lat: -27.6728,
                            lng: 121.6283
                        },
                        "SA": {
                            lat: -30.0002,
                            lng: 136.2092
                        },
                        "TAS": {
                            lat: -41.4545,
                            lng: 145.9707
                        },
                        "ACT": {
                            lat: -35.4735,
                            lng: 149.0124
                        },
                        "NT": {
                            lat: -19.4914,
                            lng: 132.5509
                        }
                    };

                    const nearestWrap = document.getElementById('nearestWrap');
                    const nearestSummary = document.getElementById('nearestSummary');
                    const nearestError = document.getElementById('nearestError');
                    const useLocationBtn = document.getElementById('useLocationBtn');

                    let nearestCardId = null; // data-eid of nearest card

                    function toRad(d) {
                        return d * Math.PI / 180;
                    }

                    function haversine(a, b, c, d) {
                        const R = 6371,
                            dLat = toRad(c - a),
                            dLon = toRad(d - b);
                        const s = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(a)) * Math.cos(toRad(c)) * Math.sin(dLon / 2) ** 2;
                        return R * 2 * Math.atan2(Math.sqrt(Math.max(0, s)), Math.sqrt(Math.max(0, 1 - s)));
                    }

                    function getEventCoord(card) {
                        const lat = parseFloat(card.getAttribute('data-lat'));
                        const lng = parseFloat(card.getAttribute('data-lng'));
                        if (!Number.isNaN(lat) && !Number.isNaN(lng)) return {
                            lat,
                            lng,
                            precise: true
                        };
                        const st = (card.getAttribute('data-state') || '').trim().toUpperCase();
                        if (STATE_CENTROIDS[st]) return {
                            ...STATE_CENTROIDS[st],
                            precise: false
                        };
                        return null;
                    }

                    function computeNearest(userLat, userLng) {
                        const cards = [...document.querySelectorAll('.date-card')];
                        let best = null;
                        cards.forEach(card => {
                            const c = getEventCoord(card);
                            if (!c) return;
                            const d = haversine(userLat, userLng, c.lat, c.lng);
                            if (!best || d < best.distanceKm) {
                                best = {
                                    card,
                                    distanceKm: d
                                };
                            }
                        });
                        return best;
                    }

                    function describeCard(card) {
                        const dateTxt = card.querySelector('span[style*="color:#dab263"]')?.textContent || '';
                        const venue = (card.getAttribute('data-venue') || '').trim();
                        const city = (card.getAttribute('data-city') || '').trim();
                        const state = (card.getAttribute('data-state') || '').trim();
                        const eid = (card.getAttribute('data-eid') || '').trim();
                        return {
                            dateTxt,
                            venue,
                            city,
                            state,
                            eid
                        };
                    }

                    function highlightNearest(card) {
                        document.querySelectorAll('.date-card.nearest').forEach(c => c.classList.remove('nearest'));
                        card.classList.add('nearest');
                        if (!card.hasAttribute('tabindex')) card.setAttribute('tabindex', '-1'); // a11y focusable
                        return card;
                    }

                    function centerCard(card) {
                        // allow layout to update first if we just toggled displays
                        requestAnimationFrame(() => card.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        }));
                    }

                    function showOnlyNearest() {
                        if (!nearestCardId) return;
                        document.querySelectorAll('.date-card').forEach(card => {
                            const show = (card.getAttribute('data-eid') || '') === String(nearestCardId);
                            card.style.display = show ? '' : 'none';
                        });
                        document.querySelectorAll('.state-filter-btn').forEach(b => b.classList.remove('active'));
                        if (useLocationBtn) useLocationBtn.classList.add('active');

                        const card = document.querySelector('.date-card.nearest');
                        if (card) centerCard(card);
                    }

                    function showAllButKeepNearest() {
                        document.querySelectorAll('.date-card').forEach(card => {
                            card.style.display = '';
                        });
                        const allBtn = document.querySelector('.state-filter-btn[data-state=""]');
                        if (allBtn) {
                            document.querySelectorAll('.state-filter-btn').forEach(b => b.classList.remove('active'));
                            allBtn.classList.add('active');
                        }
                        const card = document.querySelector('.date-card.nearest');
                        if (card) centerCard(card);
                    }

                    function updateNearestPanel(card) {
                        const info = describeCard(card);
                        nearestSummary.innerHTML = `
      <div><strong>${info.dateTxt}</strong></div>
      <div>${info.venue}, ${info.city}, ${info.state}</div>
    `;
                        nearestWrap.style.display = 'block';
                        nearestCardId = info.eid || null;
                    }

                    function showNearest(userLat, userLng) {
                        const nearest = computeNearest(userLat, userLng);
                        if (!nearest) {
                            nearestError.textContent = "Couldn't evaluate nearest show.";
                            nearestError.style.display = 'block';
                            return;
                        }
                        const card = highlightNearest(nearest.card);
                        updateNearestPanel(card);
                    }

                    async function getLocationAndRun() {
                        if (!nearestWrap) return;
                        nearestWrap.style.display = 'block';
                        nearestSummary.textContent = "Detecting your location…";
                        nearestError.style.display = 'none';

                        const finish = (lat, lng) => {
                            showNearest(lat, lng);
                            showOnlyNearest(); // filter to only nearest and center it
                        };

                        if (navigator.geolocation) {
                            navigator.geolocation.getCurrentPosition(
                                pos => finish(pos.coords.latitude, pos.coords.longitude),
                                async () => {
                                    try {
                                        const r = await fetch('https://ipapi.co/json/');
                                        const j = await r.json();
                                        if (j && typeof j.latitude === 'number' && typeof j.longitude ===
                                            'number') {
                                            finish(j.latitude, j.longitude);
                                        } else {
                                            throw new Error('No IP location');
                                        }
                                    } catch (_e) {
                                        nearestError.textContent =
                                            "We couldn't access your location. Choose a state above.";
                                        nearestError.style.display = 'block';
                                        nearestSummary.textContent = "Select a state to browse shows near you.";
                                    }
                                }, {
                                    enableHighAccuracy: false,
                                    timeout: 7000,
                                    maximumAge: 300000
                                }
                            );
                        }
                    }

                    // Button: Use my location
                    if (useLocationBtn) useLocationBtn.addEventListener('click', getLocationAndRun);

                    // When user clicks "All", re-show everything, keep .nearest highlighted, and center it
                    document.addEventListener('click', function(e) {
                        const t = e.target.closest('.state-filter-btn');
                        if (!t) return;
                        const state = (t.getAttribute('data-state') || '').trim();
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
                window.onscroll = function() {
                    scrollFunction()
                };

                function scrollFunction() {
                    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                        if (mybutton) mybutton.style.display = "block";
                    } else {
                        if (mybutton) mybutton.style.display = "none";
                    }
                    var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
                    var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                    var scrolled = (winScroll / height) * 100;
                    var bar = document.getElementById("myBar");
                    if (bar) bar.style.width = scrolled + "%";
                }

                function topFunction() {
                    document.body.scrollTop = 0;
                    document.documentElement.scrollTop = 0;
                }
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', e => {
                        e.preventDefault();
                        var target = document.querySelector(anchor.getAttribute('href'));
                        if (target) target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    });
                });
            </script>
        @endpush
    @endsection
