<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="google-site-verification" content="DIo_XTWJCab1KttgMLgvQOnAPpf-27e_ud5cEomMULs" />
    <meta name="yandex-verification" content="5fd5e45bc68ece15" />

    <title>@yield('title')</title>
    @yield('metatag')
    <link rel="stylesheet" href="{{ asset('web_site/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('web_site/css/animations.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('web_site/css/font-awesome.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('web_site/css/flaticon.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('web_site/css/main.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('web_site/css/footer.css') }}" type="text/css">
    <link rel="shortcut icon" href="{{ asset('web_site/images/favicon.webp') }}" />
    <link href="{{ asset('panel/assets/libs/jquery-toast/jquery.toast.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Vidaloka&display=swap"
        rel="stylesheet">
    <meta name="robots" content="follow" />
    <link rel='dns-prefetch' href='//fonts.googleapis.com' />
    <link rel='dns-prefetch' href='//ajax.googleapis.com' />
    <link rel='dns-prefetch' href='//apis.google.com' />
    <link rel='dns-prefetch' href='//google-analytics.com' />
    <link rel='dns-prefetch' href='//www.google-analytics.com' />
    <link rel='dns-prefetch' href='//ssl.google-analytics.com' />
    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Corporation",
          "name": "Bombay Salon & Spa",
          "alternateName": "Bombay Salon",
          "url": "http://bombaysalonspa.test/",
          "logo": "http://bombaysalonspa.test/web_site/images/bombaysalon.webp",
          "sameAs": [
            "https://www.facebook.com/bombaysalonspa/",
            "https://www.instagram.com/bombaysalonspa/"
          ]
        }
        </script>

    <script type="text/javascript">
        var _paq = window._paq || [];
        /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
        _paq.push(["setDocumentTitle", document.domain + "/" + document.title]);
        _paq.push(["setCookieDomain", "*.www.bombaysalonspa.com"]);
        _paq.push(["setDoNotTrack", true]);
        _paq.push(['trackPageView']);
        _paq.push(['enableLinkTracking']);
        (function() {
            var u = "https://bombaysalonspa.matomo.cloud/";
            _paq.push(['setTrackerUrl', u + 'matomo.php']);
            _paq.push(['setSiteId', '1']);
            var d = document,
                g = d.createElement('script'),
                s = d.getElementsByTagName('script')[0];
            g.type = 'text/javascript';
            g.async = true;
            g.defer = true;
            g.src = '//cdn.matomo.cloud/bombaysalonspa.matomo.cloud/matomo.js';
            s.parentNode.insertBefore(g, s);
        })();
    </script>


    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-BLBWNF0BCV"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-BLBWNF0BCV');
    </script>


    <noscript>
        <p><img src="https://bombaysalonspa.matomo.cloud/matomo.php?idsite=1&amp;rec=1" style="border:0;"
                alt="threading" loading="lazy" /></p>
    </noscript>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
        integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w=="
        crossorigin="anonymous" />

    <script src="http://bombaysalonspa.test/web_site/images/parallax/about-us.webp"></script>
    <style>
        .page_header .btn {
            margin-bottom: 10px;
        }

        /* Holiday Offer Announcement Marquee Bar */
        .bss-holiday-bar {
            position: relative;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: linear-gradient(90deg, #4b040c 0%, #860a14 50%, #4b040c 100%);
            border-bottom: 1.5px solid #d4af37;
            color: #fff8ee;
            padding: 7px 18px;
            font-family: var(--font-poppins), 'Poppins', sans-serif;
            overflow: hidden;
        }

        .bss-marquee-viewport {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 4%, #000 96%, transparent 100%);
            mask-image: linear-gradient(90deg, transparent 0%, #000 4%, #000 96%, transparent 100%);
        }

        .bss-marquee-track {
            display: flex;
            width: max-content;
            animation: bssMarqueeScroll 32s linear infinite;
        }

        .bss-holiday-bar:hover .bss-marquee-track {
            animation-play-state: paused;
        }

        .bss-marquee-group {
            display: flex;
            align-items: center;
            gap: 28px;
            padding-right: 28px;
            white-space: nowrap;
            font-size: 12.5px;
            letter-spacing: 0.3px;
        }

        .bss-marquee-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #fff6e6;
        }

        .bss-marquee-item strong {
            color: #f3cf6d;
            font-weight: 700;
        }

        .bss-marquee-sep {
            color: #d4af37;
            font-size: 11px;
        }

        @keyframes bssMarqueeScroll {
            0% {
                transform: translate3d(0, 0, 0);
            }

            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }

        .bss-marquee-btn {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0px 16px;
            border-radius: 999px;
            border: 1px solid #f7e3a1;
            background: linear-gradient(135deg, #f5e1b0 0%, #d4af37 100%);
            color: #4b050f;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            white-space: nowrap;
        }

        .bss-marquee-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 16px rgba(212, 175, 55, 0.45);
        }

        @media (max-width: 768px) {
            .bss-holiday-bar {
                padding: 6px 10px;
                gap: 8px;
            }

            .bss-marquee-group {
                font-size: 11.5px;
                gap: 20px;
                padding-right: 20px;
            }

            .bss-marquee-btn {
                padding: 5px 11px;
                font-size: 11px;
            }
        }
    </style>
    @yield('stylesheetsection')
</head>

<body>
    @yield('schema')
    <div id="canvas">
        <div id="box_wrapper">

            <section class="page_topline ls ms s-py-5 c-my-10">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-sm-4 text-left">
                        </div>
                        <div class="col-sm-4 col-6 text-center">
                            <a href="{{ url('/') }}" class="logo">
                                <img data-src="{{ asset('web_site/images/bombaysalon.webp') }}" class="lazy"
                                    alt="bombaysalon" loading="lazy">
                            </a>
                        </div>
                        <div class="col-sm-4 col-6 text-right">
                            <div class="header-includ">
                            </div>
                            <div class="top-includ top-2 headercontact hidden-md hidden-lg">
                                <div class="dropdown">
                                    <a class="" href="#" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        <a target="_blank" href="https://www.facebook.com/bombaysalonspa/"
                                            class="fa fa-facebook" title="facebook" style="color: #810b1b;"></a>
                                        <a target="_blank"
                                            href="https://www.instagram.com/explore/locations/507522332/bombay-salon-spa?hl=en"
                                            class="fa fa-instagram" title="instagram" style="color: #810b1b;"></a>
                                        <a target="_blank" href="https://www.yelp.com/biz/bombay-salon-and-spa-memphis"
                                            class="fa fa-yelp" title="Yelp" style="color: #810b1b;"></a>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <header class="page_header ls justify-nav-center header3">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-9">
                            <nav class="top-nav">
                                <ul class="nav sf-menu">
                                    <li>
                                        <a href="{{ url('/') }}">Home</a>
                                    </li>
                                    <li>
                                        <a href="{{ URL::route('services.view') }}">Services</a>
                                        <ul>
                                            <li><a href="{{ URL::route('threading.view') }}">Threading</a></li>
                                            <li><a href="{{ URL::route('waxing.view') }}">Waxing</a></li>
                                            <li><a href="{{ URL::route('skin-care.view') }}">Skin Care</a></li>
                                            <li><a href="{{ URL::route('hair-cut.view') }}">Hair Services</a></li>
                                            <li><a href="{{ URL::route('heena-and-piercing.view') }}">Henna &
                                                    Piercing</a></li>
                                            <li><a href="{{ URL::route('eyelashes.view') }}">Lashes & Brows</a></li>
                                            <li><a href="#">Party & Wedding</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="{{ URL::route('career_opening.view') }}">Career Opportunity</a>
                                    </li>
                                    <!--<li>-->
                                    <!--   <a href="{{ route('reward.view') }}">Rewards & Coupons</a>-->
                                    <!--</li>-->
                                    <li>
                                        <a href="{{ route('blog.show') }}">Blog</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('contact.view') }}">Contact us</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <div class="col-md-3">
                            <p class="social-icons top-3 socialmt5">
                                <!--<a target="_blank" href="https://www.facebook.com/bombaysalonspa/" class="fa fa-facebook" title="facebook" style="color: #810b1b;"></a>-->
                                <!--<a target="_blank" href="https://www.instagram.com/bombaysalonspa/" class="fa fa-instagram" title="instagram" style="color: #810b1b;"></a>-->

                                <!--<a href="{{ url('/') }}#appointment" class="btn btn-outline-maincolor nav-btn">BOOK NOW</a>-->
                                <a href="https://bombaysalonspa.zenoti.com/webstoreNew/services/5ae02a80-7ee2-43ab-904c-4c4dc492eb3d"
                                    class="btn btn-outline-maincolor nav-btn mb-0">BOOK NOW</a>
                            </p>
                        </div>
                    </div>
                </div>
                <span class="toggle_menu"><span></span></span>
            </header>
            <div class="bss-holiday-bar" role="region" aria-label="Holiday Gift Card Offers">
                <div class="bss-marquee-viewport">
                    <div class="bss-marquee-track">
                        <div class="bss-marquee-group">
                            <span class="bss-marquee-item"><strong>✦ THE SEASON OF GIVING:</strong> Holiday Gift Card
                                Specials</span>
                            <span class="bss-marquee-sep" aria-hidden="true">✦</span>
                            <span class="bss-marquee-item">🎁 Get a <strong>$10 BONUS</strong> on gift card purchases
                                of <strong>$50 or more</strong></span>
                            <span class="bss-marquee-sep" aria-hidden="true">✦</span>
                            <span class="bss-marquee-item">✨ Get a <strong>$20 BONUS</strong> on gift card purchases of
                                <strong>$100 or more</strong></span>
                            <span class="bss-marquee-sep" aria-hidden="true">✦</span>
                            <span class="bss-marquee-item">💆‍♀️ Relaxing Facials &bull; Beautiful Hairstyles &bull;
                                Lashes &amp; Brows &bull; Threading &amp; Waxing</span>
                            <span class="bss-marquee-sep" aria-hidden="true">✦</span>
                            <span class="bss-marquee-item">📅 Offer valid through <strong>January 31,
                                    2027</strong></span>
                        </div>
                        <div class="bss-marquee-group" aria-hidden="true">
                            <span class="bss-marquee-item"><strong>✦ THE SEASON OF GIVING:</strong> Holiday Gift Card
                                Specials</span>
                            <span class="bss-marquee-sep">✦</span>
                            <span class="bss-marquee-item">🎁 Get a <strong>$10 BONUS</strong> on gift card purchases
                                of <strong>$50 or more</strong></span>
                            <span class="bss-marquee-sep">✦</span>
                            <span class="bss-marquee-item">✨ Get a <strong>$20 BONUS</strong> on gift card purchases of
                                <strong>$100 or more</strong></span>
                            <span class="bss-marquee-sep">✦</span>
                            <span class="bss-marquee-item">💆‍♀️ Relaxing Facials &bull; Beautiful Hairstyles &bull;
                                Lashes &amp; Brows &bull; Threading &amp; Waxing</span>
                            <span class="bss-marquee-sep">✦</span>
                            <span class="bss-marquee-item">📅 Offer valid through <strong>January 31,
                                    2027</strong></span>
                        </div>
                    </div>
                </div>
                <button type="button" class="bss-marquee-btn" data-open-holiday-offer>
                    <span>View Holiday Offer</span>
                    <span aria-hidden="true">✦</span>
                </button>
            </div>

            @yield('content')
            <footer class="page_footer overflow-hidden ls s-pt-10 s-overlay s-parallax">
                <div class="container">
                    <div class="row">
                        <div class="divider-20  d-none d-xl-block"></div>

                        <div class="col-md-4">
                            <h5 class="bold">Quick Links</h5>
                            <ul class="list1">
                                <li><a class="text-white" href="{{ url('/') }}">Home</a></li>
                                <li><a class="text-white" href="{{ route('services.view') }}">Services</a></li>
                                <li><a class="text-white" href="{{ URL::route('career_opening.view') }}">Career
                                        Opportunity</a></li>
                                <!--<li><a class="text-white" href="{{ route('reward.view') }}">Rewards & Coupons</a></li>-->
                                <li><a class="text-white" href="{{ route('blog.show') }}">Blog</a></li>
                                <li><a class="text-white" href="{{ route('contact.view') }}">Contact us</a></li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h5 class="bold">Our Services</h5>
                            <ul class="list1">
                                <li><a href="{{ URL::route('threading.view') }}">Threading</a></li>
                                <li><a href="{{ URL::route('waxing.view') }}">Waxing</a></li>
                                <li><a href="{{ URL::route('skin-care.view') }}">Skin Care</a></li>
                                <li><a href="{{ URL::route('hair-cut.view') }}">Hair Services</a></li>
                                <li><a href="{{ URL::route('heena-and-piercing.view') }}">Henna & Piercing</a></li>
                                <li><a href="{{ URL::route('eyelashes.view') }}">Lashes & Brows</a></li>
                                <li><a href="#">Party & Wedding</a></li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <div class="widget widget_mailchimp">
                                <h5 class="bold">Subscribe Newsletter</h5>
                                <form class="signup" method="post" name="subForm" id='subForm'>
                                    @csrf
                                    <label for="mailchimp_email1">
                                        <span class="screen-reader-text">Subscribe:</span>
                                    </label>
                                    <i class="flaticon-envelope"></i>
                                    <input id="mailchimp_email1" name="email" type="email"
                                        class="form-control mailchimp_email" placeholder="Emailid">
                                    <button type="submit" class="search-submit" id="btn_sub1">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                    <div class="response"></div>
                                </form>
                            </div>
                            <div class="widget widget_social_buttons">
                                <a target="_blank" href="https://www.facebook.com/bombaysalonspa/"
                                    class="fa fa-facebook " title="facebook" style="color: #fff;"></a>
                                <a target="_blank" href="https://www.instagram.com/bombaysalonnspa/"
                                    class="fa fa-instagram " title="instagram" style="color: #fff;"></a>
                                <a target="_blank" href="https://www.yelp.com/biz/bombay-salon-and-spa-memphis"
                                    class="fa fa-yelp" title="Yelp" style="color: #fff;"></a>
                                <a target="_blank" href="https://www.tiktok.com/@bombaysalonspa" class=""
                                    title="tiktok" style="color: #fff;"><i class="fab fa-tiktok fa-2x"></i></a>
                            </div>
                        </div>
                        <div class="divider-20  d-none d-xl-block"></div>
                    </div>
                </div>
            </footer>
            <section class="page_copyright ls overflow-visible footercolor">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="fw-divider-space hidden-below-md mt-50"></div>
                        <div class="fw-divider-space hidden-above-md mt-20"></div>
                        <div class="col-md-12 text-center animate" data-animation="scaleAppear">
                            <p>
                                Copyright &copy; 2022 All Rights Reserved to Bombay Salon & Spa only.
                            </p>
                        </div>
                        <div class="fw-divider-space hidden-below-md mt-50"></div>
                        <div class="fw-divider-space hidden-above-md mt-20"></div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <div id="myModal" class="modal fade" role="dialog" data-backdrop="static">
        <div class="modal-dialog" style="padding-top: 168px;">
            <div class="modal-content">
                <div class="modal-body">
                    <p>Please note your appointment is not confirmed until you receive a confirmation email or text. If
                        you do not receive any email or text, please call at your preferred location.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btnClose" class="btn btn-default">OK</button>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('web_site/js/compressed.js') }}"></script>
    <script src="{{ asset('web_site/js/main.js') }}"></script>
    <script src="{{ asset('web_site/js/vendor/modernizr-custom.js') }}"></script>
    <script src="{{ asset('panel/assets/js/app.min.js') }}"></script>
    <script src="{{ asset('panel/assets/libs/jquery-toast/jquery.toast.min.js') }}"></script>
    <script src="{{ asset('panel/assets/js/pages/toastr.init.js') }}"></script>
    <script>
        var currentTab = 0; // Current tab is set to be the first tab (0)
        showTab(currentTab); // Display the current tab

        function showTab(n) {
            // This function will display the specified tab of the form...
            var x = document.getElementsByClassName("tab");
            x[n].style.display = "block";
            //... and fix the Previous/Next buttons:
            if (n == 0) {
                document.getElementById("prevBtn").style.display = "none";
            } else {
                document.getElementById("btn_sub1").style.display = "inline";
            }
            if (n == (x.length - 1)) {
                document.getElementById("prevBtn").innerHTML = "Previous";
            } else {
                document.getElementById("nextBtn").innerHTML = "Next";
            }
            //... and run a function that will display the correct step indicator:
            fixStepIndicator(n)
        }

        function nextPrev(n) {
            // This function will figure out which tab to display
            var x = document.getElementsByClassName("tab");
            // Exit the function if any field in the current tab is invalid:
            if (n == 1 && !validateForm()) return false;
            // Hide the current tab:

            if (n == 1) {
                $("#nextBtn").css("display", "none");
            }

            x[currentTab].style.display = "none";
            // Increase or decrease the current tab by 1:
            currentTab = currentTab + n;
            // if you have reached the end of the form...
            if (currentTab >= x.length) {
                // ... the form gets submitted:
                $("#reservation_form").trigger("submit");
                return false;
            }
            // Otherwise, display the correct tab:
            showTab(currentTab);
        }

        function validateForm() {
            // This function deals with validation of the form fields
            var x, y, i, valid = true;
            x = document.getElementsByClassName("tab");
            y = x[currentTab].getElementsByTagName("input");
            // A loop that checks every input field in the current tab:
            for (i = 0; i < y.length; i++) {
                // If a field is empty...
                if (y[i].value == "") {
                    // add an "invalid" class to the field:
                    y[i].className += " invalid";
                    // and set the current valid status to false
                    valid = false;
                }
            }
            // If the valid status is true, mark the step as finished and valid:
            if (valid) {
                document.getElementsByClassName("step")[currentTab].className += " finish";
            }
            return valid; // return the valid status
        }

        function fixStepIndicator(n) {
            // This function removes the "active" class of all steps...
            var i, x = document.getElementsByClassName("step");
            for (i = 0; i < x.length; i++) {
                x[i].className = x[i].className.replace(" active", "");
            }
            //... and adds the "active" class on the current step:
            x[n].className += " active";
        }
    </script>
    <script>
        $(function() {
            $('#disableTimeRangesExample').timepicker({
                'disableTimeRanges': [
                    ['7:01pm', '11:46pm'],
                    ['12am', '10am']
                ]
            });
        });
    </script>
    <script src="{{ asset('website/js/pikaday.js') }}"></script>
    <script>
        var picker = new Pikaday({
            field: document.getElementById('datepicker'),
            firstDay: 1,
            minDate: new Date(new Date().getTime() + 86400000),
            maxDate: new Date(2050, 12, 31),
            yearRange: [2000, 2050]
        });
    </script>
    <script type="text/javascript" src="{{ asset('website/js/wickedpicker.min.js') }}"></script>
    <script type="text/javascript">
        //var twelveHour = $('.timepicker-12-hr').wickedpicker();
        //$('.time').text('//JS Console: ' + twelveHour.wickedpicker('time'));
        //$('.timepicker-24-hr').wickedpicker({ twentyFour: true, timeSeparator: ':' });
        //$('.timepicker-12-hr-clearable').wickedpicker({clearable: true});
        var options = {
            now: "<?php echo date('H:i', time() + 60 * 60 * 2); ?>", //hh:mm 24 hour format only, defaults to current time
            twentyFour: false, //Display 24 hour format, defaults to false
            showSeconds: false, //Whether or not to show seconds,
            timeSeparator: ' : ', // The string to put in between hours and minutes (and seconds)
            clearable: false //Make the picker's input clearable (has clickable "x")
        };
        $('.timepicker-12-hr').wickedpicker(options);
    </script>
    @yield('scriptcontent')
    <script>
        $(document).on('change', '#store', function(event) {
            $.post('{{ route('change.stylist') }}', {
                'sid': $(this).val(),
                _token: '{{ csrf_token() }}'
            }, function(data) {
                $('#stylist').html(data);
            });
            $("#btnClose").on("click", function() {
                window.location.href = '{{ url('thank-you') }}';
            })
        });

        $("#reservation_form").on('submit', (function(e) {
            if (e.isDefaultPrevented()) {} else {
                e.preventDefault();
                // if(confirm("Please Note: \n Your Appointment request has been sent. Please Wait until you receive a Confirmation Email or text. if you do not receive your Confirmation, please call at your favorite location")){

                $("#btn_sub1").hide();
                $("#btn_sub2").show();

                $.ajax({
                    url: '{{ URL::route('reservation.store') }}', // Url to which the request is send
                    type: "POST", // Type of request to be send, called as method
                    data: new FormData(
                        this
                    ), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                    contentType: false, // The content type used when sending data to the server.
                    cache: false, // To unable request pages to be cached
                    processData: false, // To send DOMDocument or non processed data file it is set to false
                    success: function(data) // A function to be called if request succeeds
                    {
                        // if(data['status']){
                        //     $.NotificationApp.send("Please Wait until you receive a Confirmation Email or text. if you do not receive your Confirmation, please call at your favorite location !", data.message, "mid-center", "#aa0315", "success");
                        //      $.NotificationApp.send("Congratulation !", data.message, "top-right", "#937d69", "success");
                        //     setTimeout(function () {
                        //         location.reload();
                        //     },2000);
                        if (data['status']) {
                            // $.NotificationApp.send("Please Wait until you receive a Confirmation Email or text. if you do not receive your Confirmation, please call at your favorite location !", data.message, "mid-center", "#aa0315", "success");
                            $("#myModal").modal('show')
                            // $.NotificationApp.send("Congratulation !", data.message, "top-right", "#937d69", "success");
                            // setTimeout(function () {
                            //     location.reload();
                            // },2000);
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
                    },
                    error: function(data) {
                        console.log(data);
                        $("#btn_sub1").show();
                        $("#btn_sub2").hide();
                    }
                });

                // }

            }
        }));

        setTimeout(function(e) {
            $(".c_logo_light").attr('src', '{{ asset('website/images/logo.png') }}');
            $(".c_logo_dark").attr('src', '{{ asset('website/images/logo_light.png') }}');
        }, 1000);
    </script>
    <script>
        (function(g, e, o, t, l, y) {
            var l = g.getElementsByTagName(e)[0],
                y = g.createElement(e);
            y.async = true;
            var a = window,
                b = g.documentElement,
                c = g.getElementsByTagName('body')[0],
                w = a.innerWidth || b.clientWidth || c.clientWidth,
                h = a.innerHeight || b.clientHeight || c.clientHeight;
            y.src = '//geo-targetly.com/geopopup?id=-M-svDBOnjuGXzU5BoAI&refurl=' + g.referrer + '&winurl=' +
                encodeURIComponent(window.location) + '&cw=' + w + '&ch=' + h;
            l.parentNode.insertBefore(y, l);
        })(document, 'script', 'style', 'head');
    </script>
    <script>
        (function(g, e, o, t, l, y) {
            var l = g.getElementsByTagName(e)[0],
                y = g.createElement(e);
            y.async = true;
            var a = window,
                b = g.documentElement,
                c = g.getElementsByTagName('body')[0],
                w = a.innerWidth || b.clientWidth || c.clientWidth,
                h = a.innerHeight || b.clientHeight || c.clientHeight;
            y.src = '//geo-targetly.com/geopopup?id=-M-yGa9k_QZPrpHPYodt&refurl=' + g.referrer + '&winurl=' +
                encodeURIComponent(window.location) + '&cw=' + w + '&ch=' + h;
            l.parentNode.insertBefore(y, l);
        })(document, 'script', 'style', 'head');
    </script>
    <script>
        function DisplayAlert() {
            var newLine = "\r\n"
            var msg = "Your Reservation Request has been Sent wait.."
            msg += newLine;
            msg += "Until Confirmation By Email, Text Message and Phone";

            alert(msg);
        }
    </script>
    <script>
        $("#subForm").on('submit', (function(e) { //alert();
            if (e.isDefaultPrevented()) {} else {
                debugger;
                $("#btn_sub1").hide();
                $("#btn_sub2").show();
                e.preventDefault();
                $.ajax({
                    url: '{{ URL::route('subscribetest.storetest') }}', // Url to which the request is send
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
                            alert('Your Email is Subscribed!')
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
                    },
                    error: function(data) {
                        debugger;
                    }
                });
            }
        }));
    </script>
    <script>
        /* lazyload.js (c) Lorenzo Giuliani
         * MIT License (http://www.opensource.org/licenses/mit-license.html)
         *
         * expects a list of:  
         * `<img src="blank.gif" data-src="my_image.png" width="600" height="400" class="lazy" loading="lazy">`
         */

        ! function(window) {
            var $q = function(q, res) {
                    if (document.querySelectorAll) {
                        res = document.querySelectorAll(q);
                    } else {
                        var d = document,
                            a = d.styleSheets[0] || d.createStyleSheet();
                        a.addRule(q, 'f:b');
                        for (var l = d.all, b = 0, c = [], f = l.length; b < f; b++)
                            l[b].currentStyle.f && c.push(l[b]);

                        a.removeRule(0);
                        res = c;
                    }
                    return res;
                },
                addEventListener = function(evt, fn) {
                    window.addEventListener ?
                        this.addEventListener(evt, fn, false) :
                        (window.attachEvent) ?
                        this.attachEvent('on' + evt, fn) :
                        this['on' + evt] = fn;
                },
                _has = function(obj, key) {
                    return Object.prototype.hasOwnProperty.call(obj, key);
                };

            function loadImage(el, fn) {
                var img = new Image(),
                    src = el.getAttribute('data-src');
                img.onload = function() {
                    if (!!el.parent)
                        el.parent.replaceChild(img, el)
                    else
                        el.src = src;

                    fn ? fn() : null;
                }
                img.src = src;
            }

            function elementInViewport(el) {
                var rect = el.getBoundingClientRect()

                return (
                    rect.top >= 0 &&
                    rect.left >= 0 &&
                    rect.top <= (window.innerHeight || document.documentElement.clientHeight)
                )
            }

            var images = new Array(),
                query = $q('img.lazy'),
                processScroll = function() {
                    for (var i = 0; i < images.length; i++) {
                        if (elementInViewport(images[i])) {
                            loadImage(images[i], function() {
                                images.splice(i, i);
                            });
                        }
                    };
                };
            // Array.prototype.slice.call is not callable under our lovely IE8 
            for (var i = 0; i < query.length; i++) {
                images.push(query[i]);
            };

            processScroll();
            addEventListener('scroll', processScroll);

        }(this);

        document.addEventListener('click', function(e) {
            var trigger = e.target.closest ? e.target.closest('[data-open-holiday-offer]') : null;
            if (!trigger) return;
            e.preventDefault();
            if (typeof window.openHolidayOffer === 'function') {
                window.openHolidayOffer();
            } else {
                window.location.href = '{{ url('/') }}?offer=1';
            }
        });
    </script>
</body>

</html>
