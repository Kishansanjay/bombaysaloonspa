@extends('layouts.app')
@section('title')
    Contact Us - Bombay Salon & Spa
@endsection
@section('metatag')
    <!-- Meta Name & Property Starts Here  -->

    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Bombay Salon & Spa" />
    <meta name="robots" content="index, follow">
    <link rel='canonical' href="http://bombaysalonspa.test/contact" />
    <meta property="og:url" content="http://bombaysalonspa.test/contact" />
    <meta name="title" content="Contact Us - Bombay Salon & Spa">
    <meta property="og:title" content="Contact Us - Bombay Salon & Spa" />
    <meta name="description"
        content="Our salon is located in Memphis, Southaven, and Cordova. Find location specific contact details here.">
    <meta property="og:description"
        content="Our salon is located in Memphis, Southaven, and Cordova. Find location specific contact details here." />

    <!-- Meta Name & Property Ends Here -->
@endsection
@section('content')
    <section class="page_title bg-contact s-overlay ls title-overlay s-py-25">
        <div class="container">
            <div class="row">
                <div class="fw-divider-space hidden-below-lg mt-130"></div>
                <div class="fw-divider-space hidden-above-lg mt-60"></div>
                <div class="col-md-12 text-center">
                    <h1>Contacts</h1>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Contacts
                        </li>
                    </ol>
                </div>
                <div class="fw-divider-space hidden-below-lg mt-130"></div>
                <div class="fw-divider-space hidden-above-lg mt-60"></div>
            </div>
        </div>
    </section>
    <section class="ls">
        <section class="ls bss-locations-section s-pt-70 s-pb-20 s-pb-sm-70 s-py-lg-100 s-py-xl-160">
            <div class="container">
                <div class="text-center mb-5">
                    <span class="bss-vacancy-eyebrow">See Our Salons</span>
                    <h3 class="special-heading text-center mb-2">Our Locations</h3>
                    <p class="bss-vacancy-sub mb-0">Visit any of our six convenient locations across Memphis, Cordova,
                        Collierville &amp; Southaven.</p>
                </div>

                @php
                    $locations = [
                        [
                            'tag' => 'Memphis • Hackcross',
                            'address' => '3810 Hackcross Rd, Ste. 105<br>Memphis, TN 38125',
                            'phone' => '(901) 737-2123',
                            'tel' => '+19017372123',
                            'url' => route('location.memphis.one'),
                            'image' => asset('web_site/images/locations/hackcross.webp'),
                            'hours' => [['Mon – Sat', '10:00 AM – 7:00 PM'], ['Sun', '12:00 PM – 6:00 PM']],
                        ],
                        [
                            'tag' => 'Cordova, TN',
                            'address' => '1347 N. Germantown Pkwy.<br>Cordova, TN 38016',
                            'phone' => '(901) 756-7078',
                            'tel' => '+19017567078',
                            'url' => route('location.cordova'),
                            'image' => asset('web_site/images/locations/cordova.webp'),
                            'hours' => [['Mon – Sat', '10:00 AM – 7:00 PM'], ['Sun', 'Closed']],
                        ],
                        [
                            'tag' => 'Memphis • S. Perkins',
                            'address' => '2711 S. Perkins Rd.<br>Memphis, TN 38118',
                            'phone' => '(901) 363-5577',
                            'tel' => '+19013635577',
                            'url' => route('location.memphis.two'),
                            'image' => asset('web_site/images/locations/perkins.webp'),
                            'hours' => [['Mon – Sat', '10:00 AM – 7:00 PM'], ['Sun', 'Closed']],
                        ],
                        [
                            'tag' => 'Southaven, MS',
                            'address' => '7075 Malco Blvd, Ste. 111<br>Southaven, MS 38671',
                            'phone' => '(662) 510-5360',
                            'tel' => '+16625105360',
                            'url' => route('location.southaven'),
                            'image' => asset('web_site/images/locations/southaven.webp'),
                            'hours' => [
                                ['Mon', '10:00 AM – 6:00 PM'],
                                ['Tue – Sat', '10:00 AM – 7:00 PM'],
                                ['Sun', '12:00 PM – 6:00 PM'],
                            ],
                        ],
                        [
                            'tag' => 'Memphis • Spottswood',
                            'address' => '4692 Spottswood Ave.<br>Memphis, TN 38117',
                            'phone' => '(901) 207-3620',
                            'tel' => '+19012073620',
                            'url' => route('location.memphis.three'),
                            'image' => asset('web_site/images/locations/spottswood.webp'),
                            'hours' => [
                                ['Mon', '10:00 AM – 6:00 PM'],
                                ['Tue – Sat', '10:00 AM – 7:00 PM'],
                                ['Sun', '12:00 PM – 6:00 PM'],
                            ],
                        ],
                        [
                            'tag' => 'Collierville, TN',
                            'address' => '942 W. Poplar Ave, Ste. 4<br>Collierville, TN 38017',
                            'phone' => '(901) 457-7300',
                            'tel' => '+19014577300',
                            'url' => route('location.collierville'),
                            'image' => asset('web_site/images/locations/collierville.webp'),
                            'hours' => [['Mon – Sat', '10:00 AM – 7:00 PM'], ['Sun', '12:00 PM – 6:00 PM']],
                        ],
                    ];
                @endphp

                <div class="row">
                    @foreach ($locations as $loc)
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="bss-location-card">
                                <a href="{{ $loc['url'] }}" class="bss-loc-card-link"
                                    aria-label="View {{ $loc['tag'] }} location details"></a>
                                <div class="bss-loc-bg" style="background-image: url('{{ $loc['image'] }}');"
                                    aria-hidden="true"></div>

                                <div class="bss-loc-hero">
                                    <div class="bss-loc-hero-top">
                                        <span class="bss-loc-pin" aria-hidden="true">
                                            <i class="fa fa-map-marker"></i>
                                        </span>
                                        <span class="bss-loc-divider" aria-hidden="true"></span>
                                        <span class="bss-loc-badge">{{ $loc['tag'] }}</span>
                                    </div>

                                    <h4 class="bss-loc-title">Bombay Salon &amp; Spa</h4>
                                    <p class="bss-loc-address">{!! $loc['address'] !!}</p>

                                    <a href="tel:{{ $loc['tel'] }}" class="bss-loc-phone">
                                        <i class="fa fa-phone" aria-hidden="true"></i>
                                        <span>{{ $loc['phone'] }}</span>
                                    </a>
                                </div>

                                <div class="bss-loc-hours">
                                    <div class="bss-loc-hours-head">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                        <span>Business Hours</span>
                                    </div>
                                    <ul class="bss-loc-hours-list">
                                        @foreach ($loc['hours'] as $h)
                                            <li>
                                                <span class="bss-hour-day">{{ $h[0] }}</span>
                                                <span
                                                    class="bss-hour-time {{ $h[1] === 'Closed' ? 'is-closed' : '' }}">{{ $h[1] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <a href="{{ $loc['url'] }}" class="bss-loc-view-link">
                                        View Location <i class="fa fa-angle-right ml-1" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <section class="background-contact s-pt-60 s-pt-lg-100 s-pt-xl-150 s-pb-60 s-pb-xl-90 c-mb-20 c-gutter-60">
            <div class="container">
                <div class="row">
                    <div class="fw-divider-space hidden-above-lg mt-20"></div>
                    <div class="col-lg-12 col-xl-12 animate" data-animation="scaleAppear">
                        <h3 class="mt-0 mb-35 text-capitalize">Send Us Message</h3>
                        <form class="contact-form c-mb-20 c-gutter-20" method="post" name="contactForm" id='contactForm'>
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input type="text" name='name' id='name1' class="form-control"
                                            placeholder="name">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input type="tel" name='phone' id='phone' class="form-control"
                                            placeholder="Phone Number">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <input type="email" name='email' id='email' class="form-control"
                                            placeholder="email">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <textarea rows="4" cols="45" name='message' id='message' class="form-control" placeholder="message"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="fw-divider-space hidden-below-lg mt-0"></div>
                                    <div class="form-group">
                                        <button type="submit" id="btn_sub1" class="btn btn-maincolor">send
                                            message</button>
                                        <button type="button" disabled="" class="btn btn-maincolor"
                                            style="display: none;" id="btn_sub2">
                                            <i class="fa fa-spinner fa-spin"></i>
                                            Sending....
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <div class="fw-divider-space hidden-below-lg mt-50"></div>
        <div class="fw-divider-space hidden-xs hidden-above-lg mt-20"></div>
    </section>
    <section id="section-map" aria-label="section-map" class="no-top no-bottom">
        <iframe src="https://www.google.com/maps/d/embed?mid=1qZUpPmkabhZ1fP5gjQB4sHczQOMtJvRE" width="100%"
            height="380"></iframe>
    </section>
@endsection
@section('stylecontent')
@endsection
@section('scriptcontent')
    <script>
        $("#contactForm").on('submit', (function(e) { //alert();
            if (e.isDefaultPrevented()) {} else {
                $("#btn_sub1").hide();
                $("#btn_sub2").show();
                e.preventDefault();
                $.ajax({
                    url: '{{ URL::route('contact.store') }}', // Url to which the request is send
                    type: "POST", // Type of request to be send, called as method
                    data: new FormData(
                        this
                        ), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                    contentType: false, // The content type used when sending data to the server.
                    cache: false, // To unable request pages to be cached
                    processData: false, // To send DOMDocument or non processed data file it is set to false
                    success: function(data) // A function to be called if request succeeds
                    {
                        if (data['status']) {
                            $.NotificationApp.send("Congratulation !", data.message, "top-right",
                                "#937d69", "success");
                            // alert('Message is Submited Successfully!')
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        } else {
                            if (data['statusCode'] == '101') {
                                $.NotificationApp.send("Warning !", data.message, "top-right",
                                    "#937d69", "warning");
                            } else if (data['statusCode'] == '102') {
                                $.NotificationApp.send("Error !", data.message, "top-right", "#937d69",
                                    "error");
                            } else {
                                $.NotificationApp.send("Warning !", data.message, "top-right",
                                    "#937d69", "warning");
                            }
                        }
                        $("#btn_sub1").show();
                        $("#btn_sub2").hide();
                    }
                });
            }
        }));
    </script>
@endsection
