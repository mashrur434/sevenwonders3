<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Seventh Wonder')</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Montserrat:wght@400;600&display=swap"
        rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script async="" src="https://connect.facebook.net/en_US/fbevents.js"></script>
    <script src="https://code.iconify.design/2/2.1.2/iconify.min.js"></script>
    @stack('styles')
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(n)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1137225043731066');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=1137225043731066&ev=PageView&noscript=1" /></noscript>
</head>

<body>

    <!-- Top Navigation Bar -->

    <a href="{{ url('/#events-section') }}" class="floating-ticket-btn">
        <i class="bi bi-ticket-perforated" style="color:#ff69b4; font-size:1.1em; margin-right:6px;"></i>BUY TICKETS
    </a>


    <main>
        @yield('content')
    </main>


    @if ($layoutSettings)
        <section class="contact-section">
            <div class="d-flex flex-column s ">
                <img src="{{ $layoutSettings->contact_logo ? asset('storage/' . $layoutSettings->contact_logo) : asset('images/gold-swirl-min.png') }}"
                    alt="gold swirl" class="swirl-img">

                <h3 class="contact-title fw-bold">CONTACT</h3>

                <p class="intro-text">
                    Seventh Wonder is presented by former Fleetwood Mac co-Manager,
                    and Personal Manager to Mick Fleetwood, Dennis Dunstan.
                </p>

                <div class="contact-block">
                    <h4 class="contact-heading">Australian Enquiries:</h4>

                    <div class="q d-flex flex-column">
                        <div>{{ $layoutSettings->contact_au_name }}</div>
                        <div>{{ $layoutSettings->contact_au_company }}</div>
                        <div>{{ $layoutSettings->contact_au_email }}</div>
                    </div>
                </div>

                <div class="contact-block">
                    <h4 class="contact-heading mt-4">International Enquiries:</h4>
                    <div class="q d-flex flex-column">
                        <div>{{ $layoutSettings->contact_intl_name }}</div>
                        <div>{{ $layoutSettings->contact_intl_company }}</div>
                        <div>{{ $layoutSettings->contact_intl_email }}</div>
                    </div>
                </div>

                <div class="mt-4 mb-1 ">
                    <a href="#" class="privacy-link">View our Privacy Policy</a>
                </div>

                <div class="copyright mt-4">
                    Copyright © {{ now()->year }} Seventh Wonder performs Fleetwood Mac.
                </div>

                <div class="social-icons">
                    @foreach ($layoutSocials as $social)
                        <a href="{{ $social->url }}" target="_blank"
                            class="social-link {{ strtolower($social->name) }}">
                            <i class="{{ $social->icon }}"></i>
                        </a>
                    @endforeach
                </div>

                <div class="footer-text">
                    Built by AAA Entertainment Pty Ltd
                </div>
            </div>
        </section>
    @endif



    <!-- Bootstrap Link -->
    <footer></footer>

    @stack('scripts')

</body>

</html>
