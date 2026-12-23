@extends('layouts.app')

@section('title')
    Bombay Salon &amp; Spa — Memphis Hackcross | Beauty Salon &amp; Spa
@endsection

@section('metatag')
    <meta name="description"
        content="Visit Bombay Salon &amp; Spa at 3810 Hackcross Rd, Ste. 105, Memphis, TN 38125. Book threading, waxing, skin care, hair services, henna, lashes &amp; brows.">
@endsection

@section('content')
    <section class="ls bss-locpage-section">
        <div class="container">
            <!-- 1. Compact 2-Column Split: Location Sidebar (Left) + Photo Gallery Mosaic (Right) -->
            <div class="bss-locpage-split">
                <!-- Left Column: Crimson Card + Business Hours + Map -->
                <div class="bss-locpage-left-col">
                    <div class="bss-loc-hero bss-locpage-crimson">
                        <div class="bss-loc-hero-top">
                            <span class="bss-loc-pin" aria-hidden="true">
                                <i class="fa fa-map-marker"></i>
                            </span>
                            <span class="bss-loc-divider" aria-hidden="true"></span>
                            <span class="bss-loc-badge">Memphis &bull; Hackcross</span>
                        </div>

                        <h1 class="bss-loc-title">Bombay Salon &amp; Spa</h1>
                        <p class="bss-loc-address">
                            3810 Hackcross Rd, Ste. 105<br>
                            Memphis, TN 38125
                        </p>

                        {{-- <a href="tel:+19017372123" class="bss-loc-phone">
                            <i class="fa fa-phone" aria-hidden="true"></i>
                            <span>(901) 737-2123</span>
                        </a> --}}
                        <a href="https://bombaysalonspa.zenoti.com/webstoreNew/services/5ae02a80-7ee2-43ab-904c-4c4dc492eb3d"
                            class="bss-loc-phone">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                            <span>Book Appointment</span>
                        </a>
                    </div>

                    <div class="bss-locpage-hours-box">
                        <div class="bss-locpage-hero-bg"
                            style="background-image: url('{{ asset('web_site/images/locations/hackcross.webp') }}');"
                            aria-hidden="true"></div>
                        <div class="bss-locpage-hours-inner">
                            <div class="bss-loc-hours-head">
                                <i class="fa fa-calendar" aria-hidden="true"></i>
                                <span>Business Hours</span>
                            </div>
                            <ul class="bss-loc-hours-list">
                                <li>
                                    <span class="bss-hour-day">Mon &ndash; Sat</span>
                                    <span class="bss-hour-time">10:00 AM &ndash; 7:00 PM</span>
                                </li>
                                <li>
                                    <span class="bss-hour-day">Sun</span>
                                    <span class="bss-hour-time">12:00 PM &ndash; 6:00 PM</span>
                                </li>
                            </ul>
                            <div class="bss-locpage-compact-actions">
                                <a href="tel:+19017372123" class="bss-locpage-call-outline">
                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                    <span>Call Now</span>
                                </a>
                                <a href="https://www.google.com/maps/search/?api=1&query=3810+Hackcross+Rd+Ste+105+Memphis+TN+38125"
                                    target="_blank" rel="noopener noreferrer" class="bss-locpage-pill-btn">
                                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                                    <span>Directions</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bss-locpage-map-wrap bss-locpage-side-map">
                        <iframe title="Bombay Salon & Spa Memphis Hackcross Map"
                            src="https://maps.google.com/maps?q=3810%20Hackcross%20Rd%20Ste%20105%20Memphis%20TN%2038125&t=&z=14&ie=UTF8&iwloc=&output=embed"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>

                <!-- Right Column: Photo Gallery Showcase Mosaic -->
                <div class="bss-locpage-right-col">
                    <div class="bss-gallery-header">
                        <div>
                            <span class="bss-vacancy-eyebrow mb-1">Inside Our Salon</span>
                            <h2 class="bss-locpage-sec-title mb-1">Photo Gallery</h2>
                            <p class="bss-locpage-sec-sub mb-0">Take a look inside our salon and explore our services.</p>
                        </div>
                        <span class="bss-gallery-count">
                            <i class="fa fa-picture-o mr-1" aria-hidden="true"></i> 8 Photos
                        </span>
                    </div>

                    @php
                        $galleryItems = [
                            ['file' => '01.webp', 'alt' => 'Bombay Salon Waxing', 'cls' => 'is-spotlight'],
                            ['file' => '02.webp', 'alt' => 'Bombay Salon Threading', 'cls' => 'is-wide'],
                            ['file' => '03.webp', 'alt' => 'Bombay Salon Facial', 'cls' => ''],
                            ['file' => '04.webp', 'alt' => 'Bombay Salon Hairstyle', 'cls' => ''],
                            ['file' => '05.webp', 'alt' => 'Bombay Salon Skin Care', 'cls' => ''],
                            ['file' => '06.webp', 'alt' => 'Bombay Salon Spa Room', 'cls' => ''],
                            ['file' => '07.webp', 'alt' => 'Bombay Salon Henna', 'cls' => ''],
                            ['file' => '08.webp', 'alt' => 'Bombay Salon Eyebrow', 'cls' => ''],
                        ];
                    @endphp

                    <div class="bss-gallery-mosaic">
                        @foreach ($galleryItems as $item)
                            <a href="{{ asset('web_site/images/square/' . $item['file']) }}"
                                class="photoswipe-link bss-mosaic-item {{ $item['cls'] }}" data-width="800"
                                data-height="800">
                                <img src="{{ asset('web_site/images/square/' . $item['file']) }}" alt="{{ $item['alt'] }}"
                                    loading="lazy">
                                <span class="bss-mosaic-zoom" aria-hidden="true">
                                    <i class="fa fa-search-plus"></i>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- 4. Our Services (Bento Photo Grid) -->
            <div class="bss-locpage-services">
                <div class="text-center mb-4">
                    <h2 class="bss-locpage-sec-title mb-1">Our Services</h2>
                    <p class="bss-locpage-sec-sub mb-0">
                        A complete range of salon and spa services at our Memphis &bull; Hackcross location.
                    </p>
                </div>

                @php
                    $locServices = [
                        [
                            'label' => 'Threading',
                            'subtitle' => 'Precision Brow & Facial Shaping',
                            'image' => asset('web_site/images/gallery/threading.webp'),
                            'alt' => 'threading salon in memphis',
                            'url' => route('threading.view'),
                            'featured' => true,
                        ],
                        [
                            'label' => 'Waxing',
                            'subtitle' => 'Gentle Smooth Skin Care',
                            'image' => asset('web_site/images/gallery/waxing.webp'),
                            'alt' => 'waxing service in memphis',
                            'url' => route('waxing.view'),
                            'featured' => false,
                        ],
                        [
                            'label' => 'Hair Style',
                            'subtitle' => 'Cuts, Styling & Treatments',
                            'image' => asset('web_site/images/gallery/hairstyle.webp'),
                            'alt' => 'hairstyle service in memphis',
                            'url' => route('hair-cut.view'),
                            'featured' => false,
                        ],
                        [
                            'label' => 'Eye Lashes',
                            'subtitle' => 'Extensions & Brow Lifts',
                            'image' => asset('web_site/images/gallery/eyelashes.webp'),
                            'alt' => 'eyelash extension in memphis',
                            'url' => route('eyelashes.view'),
                            'featured' => false,
                        ],
                        [
                            'label' => 'Makeup',
                            'subtitle' => 'Bridal & Event Glam',
                            'image' => asset('web_site/images/gallery/makeup.webp'),
                            'alt' => 'facial service in memphis',
                            'url' => route('skin-care.view'),
                            'featured' => false,
                        ],
                        [
                            'label' => 'Henna',
                            'subtitle' => 'Artisan Henna & Piercing',
                            'image' => asset('web_site/images/gallery/heena.webp'),
                            'alt' => 'heena service in memphis',
                            'url' => route('heena-and-piercing.view'),
                            'featured' => false,
                        ],
                        [
                            'label' => 'Skin Care',
                            'subtitle' => 'Rejuvenating Facials',
                            'image' => asset('web_site/images/gallery/facial.webp'),
                            'alt' => 'skin care service in memphis',
                            'url' => route('skin-care.view'),
                            'featured' => false,
                        ],
                    ];
                @endphp

                <div class="bss-locpage-bento">
                    @foreach ($locServices as $srv)
                        <a href="{{ $srv['url'] }}" class="bss-bento-card {{ $srv['featured'] ? 'is-featured' : '' }}">
                            <img src="{{ $srv['image'] }}" alt="{{ $srv['alt'] }}" loading="lazy">
                            <div class="bss-bento-overlay">
                                <span class="bss-bento-title">{{ $srv['label'] }}</span>
                                <span class="bss-bento-sub">{{ $srv['subtitle'] }}</span>
                                <span class="bss-bento-link">
                                    Explore <i class="fa fa-angle-right ml-1" aria-hidden="true"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- 5. Book Your Appointment CTA Banner -->
            <div class="bss-locpage-book">
                <div class="bss-locpage-book-bg"
                    style="background-image: url('{{ asset('web_site/images/locations/book-towels.webp') }}');"
                    aria-hidden="true"></div>

                <div class="bss-locpage-book-inner bss-locpage-book-cta-row">
                    <div class="bss-locpage-book-copy">
                        <span class="bss-vacancy-eyebrow mb-1">Online Booking</span>
                        <h2 class="bss-locpage-sec-title mb-1">Book Your Appointment</h2>
                        <p class="bss-locpage-sec-sub mb-0">
                            Schedule your salon or spa service at our Memphis &bull; Hackcross location online in seconds.
                        </p>
                    </div>

                    <div class="bss-locpage-book-actions">
                        <a href="https://bombaysalonspa.zenoti.com/webstoreNew/services/5ae02a80-7ee2-43ab-904c-4c4dc492eb3d"
                            target="_blank" rel="noopener noreferrer"
                            class="bss-locpage-pill-btn bss-book-zenoti-btn">
                            <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                            <span>Book Now</span>
                            <i class="fa fa-angle-right ml-1" aria-hidden="true"></i>
                        </a>
                        <a href="tel:+19017372123" class="bss-locpage-call-outline bss-book-call-btn">
                            <i class="fa fa-phone" aria-hidden="true"></i>
                            <span>(901) 737-2123</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
