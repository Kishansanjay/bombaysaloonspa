@extends('layouts.app')
@section('title')
    Best Beauty Salon in Memphis, Southaven, Cordova
@endsection
@section('metatag')
    <!-- Meta Name & Property Starts Here  -->

    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Bombay Salon & Spa" />
    <meta name="robots" content="index, follow">
    <link rel='canonical' href="http://bombaysalonspa.test/" />
    <meta property="og:url" content="http://bombaysalonspa.test/" />
    <meta name="title" content="Best Beauty Salon in Memphis, Southaven, Cordova">
    <meta property="og:title" content="Best Beauty Salon in Memphis, Southaven, Cordova" />
    <meta name="description"
        content="You found the best beauty salon in Memphis, Cordova, and Southaven. We offer threading, waxing, facial, lash services and more. Check out our services.">
    <meta property="og:description"
        content="You found the best beauty salon in Memphis, Cordova, and Southaven. We offer threading, waxing, facial, lash services and more. Check out our services." />
    <meta name="keywords"
        content="best beauty salon, best salon, beauty salon, best beauty salon in memphis, best beauty salon in cordova, best beauty salon in southaven">
    <meta property="og:image" content="http://bombaysalonspa.test/web_site/images/bombaysalon.webp" />
    <meta property="og:image:secure_url" content="http://bombaysalonspa.test/web_site/images/bombaysalon.webp" />
    <meta property="og:image:width" content="600">
    <meta property="og:image:height" content="400">

    <!-- Preload LCP Hero Banner & Preconnect CDN -->
    <link rel="preload" as="image" href="{{ asset('web_site/images/banner/eyebrow.webp') }}" fetchpriority="high">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <!-- Meta Name & Property Ends Here -->
    <style>
        .txtleft {
            text-align: left;
        }

        @media(max-width: 650px) {
            .txtleft {
                text-align: revert;
            }

            .c-gutter-60 [class*=col-],
            .row.c-gutter-60>[class*=col-] {
                padding-left: 25px !important;
                padding-right: 25px !important;
            }

            .fs-13 {
                font-size: 21px !important;
            }

            .hello .hello-img {
                margin-top: 25px;
            }
        }
    </style>
@endsection

@section('schema')
    <script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "WebSite",
  "name": "bombaysalonspa",
  "url": "http://bombaysalonspa.test/",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "http://bombaysalonspa.test/{search_term_string}http://bombaysalonspa.test/",
    "query-input": "required name=search_term_string"
  }
}
</script>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "http://bombaysalonspa.test/"
  },
  "headline": "Beauty Salon and Spa In Memphis",
  "description": "Visit salon for elaborate self care.visit bombay salon and spa for eyebrow threading,tinting,brazilian waxing,keratin treatment.visit best salon of memphis today!",
  "image": "http://bombaysalonspa.test/web_site/images/banner/facial.webp",  
  "author": {
    "@type": "Person",
    "name": "bombaysalonspa"
  },  
  "publisher": {
    "@type": "Organization",
    "name": "",
    "logo": {
      "@type": "ImageObject",
      "url": ""
    }
  },
  "datePublished": "",
  "dateModified": "2023-05-24"
}
</script>
@endsection
@section('content')
    <section class="page_slider">
        <div class="flexslider nav-true">
            <ul class="slides">
                {{-- <li class="ls cover-image">
                    <img src="{{ asset('web_site/images/banner/o-gift-offer.webp') }}" loading="auto" alt="gift">
                </li>
                <li class="ls cover-image">
                    <img src="{{ asset('web_site/images/banner/gift-offer.webp') }}" loading="auto" alt="gift">
                </li> --}}
                <li class="ls cover-image">
                    <img src="{{ asset('web_site/images/banner/eyebrow.webp') }}" loading="eager" fetchpriority="high" decoding="sync" alt="eyebrow">
                </li>
                <li class="ls cover-image">
                    <img src="{{ asset('web_site/images/banner/eyelashes.webp') }}" loading="lazy" decoding="async" alt="eyelashes">
                </li>
                <li class="ls cover-image">
                    <img src="{{ asset('web_site/images/banner/hair.webp') }}" loading="lazy" decoding="async" alt="hair">
                </li>
                <li class="ls cover-image">
                    <img src="{{ asset('web_site/images/banner/facial.webp') }}" loading="lazy" decoding="async" alt="facial">
                </li>
            </ul>
        </div>
        <div class="prev-slide"></div>
        <div class="next-slide"></div>
    </section>
    <section class="main-gallery container-px-0 mt-10">
        <div class="container-fluid">
            <div class="row isotope-wrapper masonry-layout c-gutter-10 c-mb-10">
                <div class="col-xl-2 col-sm-6 ">
                    <div class="vertical-item item-gallery text-center ds">
                        <div class="item-media">
                            <img src="{{ asset('web_site/images/gallery/eyelashes.webp') }}" loading="eager"
                                class="rounded-0" alt=" eyelash extension in memphis">
                            <div class="media-links">
                                <a class="abs-link" title="Eye Lashes" href="{{ route('eyelashes.view') }}"></a>
                            </div>
                            <div class="galery-vertical">
                                <p>Eye Lashes</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-sm-6">
                    <div class="vertical-item item-gallery text-center ds">
                        <div class="item-media h-100 w-100 d-block">
                            <img src="{{ asset('web_site/images/gallery/makeup.webp') }}" loading="eager" class="rounded-0"
                                alt="facial service in memphis">
                            <div class="media-links">
                                <a class="abs-link" title="Makeup" href="{{ route('skin-care.view') }}"></a>
                            </div>
                            <div class="galery-vertical">
                                <p>Makeup</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6">
                    <div class="vertical-item item-gallery text-center ds">
                        <div class="item-media h-100 w-100 d-block">
                            <img src="{{ asset('web_site/images/gallery/waxing.webp') }}" class="rounded-0" loading="eager"
                                alt="waxing service in memphis">
                            <div class="media-links">
                                <a class="abs-link" title="WAXING" href="{{ route('waxing.view') }}"></a>
                            </div>
                            <div class="galery-gorizontal">
                                <h3>WAXING</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6">
                    <div class="vertical-item item-gallery text-center ds">
                        <div class="item-media h-100 w-100 d-block">
                            <img src="{{ asset('web_site/images/gallery/hairstyle.webp') }}" class="rounded-0"
                                loading="eager" alt="hairstyle service in memphis">
                            <div class="media-links">
                                <a class="abs-link" title="Hair Style" href="{{ route('hair-cut.view') }}"></a>
                            </div>
                            <div class="galery-gorizontal gallery-center">
                                <h3>Hair Style</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-sm-6">
                    <div class="vertical-item item-gallery text-center ds">
                        <div class="item-media h-100 w-100 d-block">
                            <img src="{{ asset('web_site/images/gallery/heena.webp') }}" class="rounded-0"
                                loading="eager" alt="heena service in memphis">
                            <div class="media-links">
                                <a class="abs-link" title="Heena" href="{{ route('heena-and-piercing.view') }}"></a>
                            </div>
                            <div class="galery-vertical title-right">
                                <p>Heena</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-sm-6">
                    <div class="vertical-item item-gallery text-center ds">
                        <div class="item-media h-100 w-100 d-block">
                            <img src="{{ asset('web_site/images/gallery/facial.webp') }}" class="rounded-0"
                                loading="eager" alt="skin care service in memphis">
                            <div class="media-links">
                                <a class="abs-link" title="Skin Care" href="{{ route('skin-care.view') }}"></a>
                            </div>
                            <div class="galery-vertical title-right">
                                <p>Skin Care</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6">
                    <div class="vertical-item item-gallery text-center ds">
                        <div class="item-media h-100 w-100 d-block">
                            <img src="{{ asset('web_site/images/gallery/threading.webp') }}" class="rounded-0"
                                loading="eager" alt="threading salon in memphis">
                            <div class="media-links">
                                <a class="abs-link" title="Threading" href="{{ route('threading.view') }}"></a>
                            </div>
                            <div class="galery-gorizontal gallery-center">
                                <h3>Threading </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="ls hello s-pt-50 s-pt-lg-100 s-pt-xl-150 c-mb-30 c-gutter-60">
        <div class="container">
            <div class="row">
                <div class="col-4 d-none d-md-block">
                    <img data-src="{{ asset('web_site/images/parallax/about-us.webp') }}" class="lazy"
                        alt="threading service in atlanta" loading="lazy">
                </div>
                <div class="col-md-8 col-12">
                    <div class="divider-60 d-none d-xl-block"></div>
                    <div class="title-section text-center text-md-left">
                        <span class="sub-title absolute-subtitle">welcome</span>
                        <h1 class="special-heading txtleft"> <span><span>B</span>ombay<br></span>Salon Spa</h1>
                    </div>
                    <div class="divider-15 d-none d-xl-block"></div>
                    <h2 class="fs-13">Experience That Redefine Beauty</h2>
                    <p class="text-justify fs-8">Designed Keeping in Mind to Provide Comfort, Care and Relaxation, Bombay
                        Salon has been redefining beauty since 2004. We started our journey with an aim to transform the
                        <b>Eyebrow Threading Salon Experience</b>. Bombay salon employs trained professionals who help you
                        achieve the look you always desired- Our team prides itself on crafting services that make you feel
                        wow! Eyebrow threading, Hair Styling, Henna and Skincare. We look forward to creating an ultimate
                        aura that keeps you coming back to us We are Scattered around 5 other locations catering our
                        services to men, women and children
                    </p>
                    <p class="text-justify fs-8">Ready to feel fabulous every day? Book an appointment at the Bombay Salon
                        & Spa today. </p>
                    <a href="#appointment" class="btn btn-outline-maincolor nav-btn divider-20">PAMPER YOURSELF NOW</a>

                    <div class="divider-40 d-none d-xl-block"></div>
                    <div class="row c-gutter-30 justify-content-start">
                        <div class="owl-carousel" data-loop="true" data-margin="30" data-nav="false" data-dots="true"
                            data-center="false" data-items="1" data-autoplay="true" data-responsive-xs="1"
                            data-responsive-sm="1" data-responsive-md="2" data-responsive-lg="3">
                            <a href="{{ URL::route('threading.view') }}">
                                <div class="step-item">
                                    <div class="hello-img text-center">
                                        <img class="lazy"
                                            data-src="{{ asset('web_site/images/home/threading_thumb.webp') }}"
                                            width="200" height="200" alt="Threading salon in atlanta" loading="lazy">
                                        <span>Threading</span>
                                    </div>
                                    <div class="hello-content text-center">
                                        <h3>01</h3>
                                        <br>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ URL::route('waxing.view') }}">
                                <div class="step-item">
                                    <div class="hello-item">
                                        <div class="hello-img text-center">
                                            <img class="lazy"
                                                data-src="{{ asset('web_site/images/home/wax_thumb.webp') }}"
                                                width="200" height="200" alt="Waxing service in atlanta" loading="lazy">
                                            <span>Waxing</span>
                                        </div>
                                        <div class="hello-content text-center">
                                            <h3>02</h3>
                                            <br>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ URL::route('skin-care.view') }}">
                                <div class="step-item">
                                    <div class="hello-item">
                                        <div class="hello-img text-center">
                                            <img class="lazy"
                                                data-src="{{ asset('web_site/images/home/skin_thumb.webp') }}"
                                                width="200" height="200" alt="Skin Care service in atlanta" loading="lazy">
                                            <span>Skin Care</span>
                                        </div>
                                        <div class="hello-content text-center">
                                            <h3>03</h3>
                                            <br>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ URL::route('hair-cut.view') }}">
                                <div class="step-item">
                                    <div class="hello-item">
                                        <div class="hello-img text-center">
                                            <img class="lazy"
                                                data-src="{{ asset('web_site/images/home/hair_thumb.webp') }}"
                                                width="200" height="200" alt="Hairstyle service in atlanta" loading="lazy">
                                            <span>Hair </span>
                                        </div>
                                        <div class="hello-content text-center">
                                            <h3>04</h3>
                                            <br>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ URL::route('heena-and-piercing.view') }}">
                                <div class="step-item">
                                    <div class="hello-item">
                                        <div class="hello-img text-center">
                                            <img class="lazy"
                                                data-src="{{ asset('web_site/images/home/heena_thumb.webp') }}"
                                                width="200" height="200" alt="Heena & Piercing service in atlanta" loading="lazy">
                                            <span>Heena & Piercing</span>
                                        </div>
                                        <div class="hello-content text-center">
                                            <h3>05</h3>
                                            <br>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ URL::route('eyelashes.view') }}">
                                <div class="step-item">
                                    <div class="hello-item">
                                        <div class="hello-img text-center">
                                            <img class="lazy"
                                                data-src="{{ asset('web_site/images/home/eye_thumb.webp') }}"
                                                width="200" height="200"
                                                alt="Eyelashes extension service in atlanta" loading="lazy">
                                            <span>Eyelashes</span>
                                        </div>
                                        <div class="hello-content text-center">
                                            <h3>06</h3>
                                            <br>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section
        class="ls ms s-overlay s-parallax video-section s-pt-295 s-pt-sm-410 s-pt-md-360 s-pb-md-100 s-pt-lg-395 s-pb-lg-150 s-pt-xl-430 s-pb-xl-230 s-pb-60">
        <div class="container">
            <div class="row">
                <div class="col-xl-2">
                    <h2 class="special-heading video-title text-center text-xl-left">Our Video Presentation</h2>
                </div>
                <div class="col-xl-10">
                    <div class="owl-carousel" data-loop="true" data-margin="30" data-nav="true" data-dots="true"
                        data-center="false" data-items="1" data-autoplay="true" data-responsive-xs="1"
                        data-responsive-sm="1" data-responsive-md="1" data-responsive-lg="1">
                        <div class="video-simple">
                            <a href="{{ asset('web_site/images/parallax/video_background.webp') }}"
                                class="photoswipe-link" data-width="800" data-height="800"
                                data-iframe="{{ asset('web_site/images/parallax/eyebrow-bombay.mp4') }}">
                                <img class="lazy"
                                    data-src="{{ asset('web_site/images/parallax/video_background.webp') }}"
                                    alt="heena salon in atlanta" loading="lazy">
                            </a>
                        </div>
                        <div class="video-simple">
                            <a href="{{ asset('web_site/images/parallax/video_background.webp') }}"
                                class="photoswipe-link" data-width="800" data-height="800"
                                data-iframe="@if (isset($vlink)) {{ $vlink[0]->vlink }} @endif">
                                <img class="lazy"
                                    data-src="{{ asset('web_site/images/parallax/video_background.webp') }}"
                                    alt="best threading salon in atlanta" loading="lazy">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="ls appointment s-pt-60 s-pt-md-0 container-px-xl-165 container-px-lg-40 container-px-md-10"
        id="appointment">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-6 col-xl-6 d-none d-md-block">
                    <img class="lazy" data-src="{{ asset('web_site/images/parallax/appointmenet-bg.webp') }}"
                        alt=" book an appointment now for threading" loading="lazy">
                </div>
                <div class="col-12 col-md-6 col-xl-6">
                    <form name="reservationForm" id="reservation_form" method="post"
                        class="appointment-form c-mb-20 c-gutter-20">
                        <div class="divider-150 d-none d-xl-block"></div>
                        <span class="sub-title text-center text-md-left">Client’s Quick</span>
                        <h2 class="special-heading text-center text-md-left">Make Reservation Now</h2>
                        <div class="divider-70 d-none d-xl-block"></div>
                        @csrf
                        {{--                    <input type="hidden" name="action" value="INSERT"  /> --}}
                        <div class="tab">
                            <div class="row">
                                <div class="col-sm-6">
                                    <p class="name career1">First Name :</p>
                                    <div class="form-group">
                                        <input type="text" name="fname" id="fname" class="form-control"
                                            placeholder="" required="">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <p class="name career1">Last Name :</p>
                                    <div class="form-group">
                                        <input type="text" name="lname" class="form-control" placeholder=""
                                            required="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <p class="name career1">Email Address :</p>
                                    <div class="form-group">
                                        <input type="email" name="email" class="form-control" placeholder=""
                                            required="">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <p class="name career1">Phone Number :</p>
                                    <div class="form-group">
                                        <input type="tel" name="mobile" class="form-control" placeholder=""
                                            required="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <p class="name career1">Select Date :</p>
                                    <div class="form-group">
                                        <input type="date" name="res_date" id="startdate1" class="form-control"
                                            placeholder="" required="">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <p class="name career1">Select Time :</p>
                                    <div class="form-group">
                                        <input type="text" name="res_time" class="form-control timepicker"
                                            placeholder="" required="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab">
                            <div class="row">
                                <div class="col-sm-12">
                                    <p class="name career1">Select Services :</p>
                                    <p class="name career2 text-center">Threading appointments are temporarily
                                        unavailable..Clients are requested to walk-in for threading services.</p>
                                    <div id="accordion01" role="tablist">
                                        <?php $service = \App\Helper\Helper::getMainCategoryList();
                                        $i = 1; ?>
                                        @if (isset($service))
                                            @foreach ($service as $st)
                                                <div class="card">
                                                    <div class="card-header" role="tab"
                                                        id="services{{ $i }}">
                                                        <h5>
                                                            <a class="d-flex justify-content-between align-items-center"
                                                                data-toggle="collapse" href="#ser{{ $i }}"
                                                                aria-expanded="true"
                                                                aria-controls="ser{{ $i }}">
                                                                <span>{{ $st->title }}</span>
                                                                {{-- <i class="fa fa-angle-down" aria-hidden="true"></i> --}}
                                                            </a>
                                                        </h5>
                                                    </div>
                                                    <div id="ser{{ $i }}" class="collapse show"
                                                        role="tabpanel" aria-labelledby="services{{ $i }}">
                                                        <div class="card-body">
                                                            <div class="bss-service-grid">
                                                                @foreach (\App\Helper\Helper::getServicesList($st->id) as $sr)
                                                                    <div
                                                                        class="form-check form-check-inline bss-service-check">
                                                                        <input type="checkbox" class="filled-in"
                                                                            id="thread{{ $sr->id }}"
                                                                            name="services[]" value="{{ $sr->id }}"
                                                                            <?php if ($st->id == '1') {
                                                                                echo 'disabled';
                                                                            } elseif ($sr->id == '3') {
                                                                                echo 'disabled';
                                                                            } ?>>
                                                                        <label
                                                                            for="thread{{ $sr->id }}">{{ $sr->title }}</label>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php $i++; ?>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <p class="name career1">Select Store:</p>
                                    <div class="form-group">
                                        <select id="store" name="store" class="form-control">
                                            <option selected value="">----- Select Store -----</option>
                                            @foreach (\App\Helper\Helper::getStoreList() as $lt)
                                                <option value="{{ $lt->id }}">{{ $lt->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <p class="name career1">Comments :</p>
                                    <div class="form-group">
                                        <textarea rows="4" required cols="45" name="comment" class="form-control" placeholder=""></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div style="overflow:auto;">
                            <div style="float:right;">
                                <button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
                                <button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
                                <button type="submit" id="btn_sub1" style="display: none;">Submit</button>
                                <button type="button" disabled="" style="display: none;" id="btn_sub2">
                                    <i class="fa fa-spinner fa-spin"></i>
                                    Sending....
                                </button>
                            </div>
                        </div>
                        <div style="text-align:center;margin-top: 5px;">
                            <span class="step"></span>
                            <span class="step"></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="ls service s-pt-70 s-pb-20 s-pb-sm-60 s-py-lg-100 s-pt-xl-160 s-pb-xl-100 c-mb-60">
        <div class="container">
            <div class="divider-30 d-none d-xl-block"></div>
            <div class="row">
                <div class="col-lg-6 animate" data-animation="slideLeft" data-delay="150">
                    <div class="item-content">
                        <h2 class="special-heading"><b>GET REWARDS</b> AND AVAIL OFFER</h2>
                        <p class="text-justify">
                            Collecting Points Is Easy And Redeeming Them For Our Rewards Is Even Easier. Each Time You Treat
                            Yourself With Our Services. you get exclusive access to exciting offers, contests and discounts.
                            grab the chance of becoming a member now! Link to rewards and offer
                        </p>
                        <div class="divider-20 d-none d-xl-block"></div>
                        <a class="btn btn-outline-maincolor nav-btn" href="{{ route('reward.view') }}">read more</a>
                    </div>
                </div>
                <div class="col-lg-6 animate" data-animation="slideRight" data-delay="150">
                    <div class="item-media">
                        <img class="lazy" data-src="{{ asset('web_site/images/home/reward.webp') }}"
                            alt="Brazilian waxing at bombay salon & spa" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="ls service s-pt-70 s-pb-20 s-pb-sm-60 s-py-lg-100 s-pt-xl-160 s-pb-xl-100 c-mb-60 animate"
        data-animation="scaleAppear" data-delay="150" style="background: #faebd7a6;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="item-media">
                        <img class="lazy" data-src="{{ asset('uploads/blog/1590837013.jpeg') }}"
                            alt="Safety Guidelines During Covid-19" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="item-content">
                        <h2 class="special-heading"><b>Safety Guidelines</b><br> During Covid-19 At <br>Bombay Salon Spa!
                        </h2>
                        <p class="text-justify">
                            We are following all the primary rules for our salons. The Salon volume is kept at a minimum of
                            50% with the stylist working at every assigned place within the distance of 6ft apart. While the
                            client enters the salon, they are allowed to wait in the line followed by checking of their
                            temperature. The stylist at our salons wears plastic shields and masks and the clients are
                            requested to wear the masks.
                        </p>
                        <div class="divider-20 d-none d-xl-block"></div>
                        <a class="btn btn-outline-maincolor nav-btn"
                            href="http://bombaysalonspa.test/blog/safety-guidelines-during-covid19-at-bombay-salon-spa">read
                            more</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ls s-py-60 s-py-md-70 s-py-lg-100 s-py-xl-160">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-sm-12">
                            <h3 class="special-heading text-center ourblog">Our Skills </h3>
                            <hr>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <p class="progress-title">Threading</p>
                            <div class="progress progress-spec">
                                <div class="progress-bar bg-maincolor" role="progressbar" data-transitiongoal="98"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-maincolor" role="progressbar" style="width: 75%"
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                            <p class="progress-title">Hair</p>
                            <div class="progress progress-spec">
                                <div class="progress-bar bg-maincolor2" role="progressbar" data-transitiongoal="94"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-maincolor" role="progressbar" style="width: 75%"
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                            <p class="progress-title">Facial</p>
                            <div class="progress progress-spec">
                                <div class="progress-bar bg-maincolor3" role="progressbar" data-transitiongoal="90"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-maincolor" role="progressbar" style="width: 75%"
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                            <p class="progress-title">Nail</p>
                            <div class="progress progress-spec">
                                <div class="progress-bar bg-maincolor4" role="progressbar" data-transitiongoal="92"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-maincolor" role="progressbar" style="width: 75%"
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <p class="progress-title">Eyelashes</p>
                            <div class="progress progress-spec">
                                <div class="progress-bar bg-maincolor" role="progressbar" data-transitiongoal="95"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-maincolor" role="progressbar" style="width: 75%"
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                            <p class="progress-title">Make Up</p>
                            <div class="progress progress-spec">
                                <div class="progress-bar bg-maincolor2" role="progressbar" data-transitiongoal="98"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-maincolor" role="progressbar" style="width: 75%"
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                            <p class="progress-title">Massage</p>
                            <div class="progress progress-spec">
                                <div class="progress-bar bg-maincolor3" role="progressbar" data-transitiongoal="90"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-maincolor" role="progressbar" style="width: 75%"
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                            <p class="progress-title">Waxing</p>
                            <div class="progress progress-spec">
                                <div class="progress-bar bg-maincolor3" role="progressbar" data-transitiongoal="95"
                                    aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-maincolor" role="progressbar" style="width: 95%"
                                        aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <article id="explore-5"
        class="cover-image ds s-overlay dark post type-post status-publish format-status has-post-thumbnail">
        <div class="post-thumbnail">
            <a href="{{ url('/') }}">
                <img class="lazy" data-src="{{ asset('web_site/images/parallax/review-background.webp') }}"
                    alt="waxing" style="height: 500px;" loading="lazy">
            </a>
        </div>
        <div class="item-content">
            <div class="entry-content">
                <h2 class="entry-title">
                    HAPPY EXPERIENCES OF OUR GUESTS
                </h2>
                <div class="owl-carousel" data-loop="true" data-margin="30" data-nav="true" data-dots="true"
                    data-center="false" data-items="1" data-autoplay="true" data-responsive-xs="1"
                    data-responsive-sm="1" data-responsive-md="1" data-responsive-lg="1">
                    @if (isset($review))
                        @foreach ($review as $rv)
                            <blockquote>
                                <p>
                                    <b>{{ $rv->name }}</b>
                                </p>
                                <p>
                                    {{ $rv->descp }}
                                </p>
                            </blockquote>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </article>
    <br><br>
    <section class=" post-section s-pt-xl-0 s-pb-50 s-pb-lg-100 s-pb-xl-140 container-px-xl-0 container-px-xl-20"
        section-blog>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="special-heading text-center ourblog">Our Blog </h2>
                    <br>
                    <div id="blog-carousel" class="owl-carousel" data-loop="true" data-margin="30" data-nav="true"
                        data-dots="true" data-center="true" data-items="1" data-autoplay="false" data-responsive-xs="1"
                        data-responsive-sm="1" data-responsive-md="3" data-responsive-lg="3">
                        @if (isset($blog))
                            @foreach ($blog as $bg)
                                <article
                                    class="text-center text-md-left vertical-item post type-post status-publish format-standard">
                                    <div class="item-media post-thumbnail">
                                        <a
                                            href="{{ route('blog.detail', ['name' => str_replace(' ', '-', $bg->blog_title)]) }}">
                                            <img data-src="{{ asset('uploads/blog/' . $bg->blog_photo) }}" class="lazy"
                                                height="550" width="370" alt="{{ $bg->img_alt }}" loading="lazy">
                                        </a>
                                    </div>
                                    <div class="item-content">
                                        <div class="entry-content">
                                            <h4 class="entry-title">
                                                <a class="blogtitle" atl="{{ $bg->img_alt }}"
                                                    href="{{ route('blog.detail', ['name' => str_replace(' ', '-', $bg->blog_title)]) }}">{{ $bg->blog_title }}<br /><br /></a>
                                            </h4>
                                            <p class="blogdesc blog_detail">
                                                {{ substr(strip_tags($bg->blog_text), 0, 150) . '....' }}
                                        </div>
                                        <div class="entry-meta">
                                            <span>{{ date('d', strtotime($bg->blog_date)) }}{{ date('F', strtotime($bg->blog_date)) }}</span>
                                            <a
                                                href="{{ route('blog.detail', ['name' => str_replace(' ', '-', $bg->blog_title)]) }}">read
                                                more</a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Christmas Holiday Offer Popup -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display:none;" aria-hidden="true">
        <symbol id="xm-hat" viewBox="0 0 64 64">
            <path d="M12 42 C14 20, 32 8, 52 16 C45 24, 44 33, 46 42 Z" fill="#b71324" />
            <path d="M11 40 Q30 35 48 41 Q49 47 45 48 Q28 44 12 47 Q9 45 11 40 Z" fill="#ffffff" />
            <circle cx="53" cy="17" r="6" fill="#ffffff" />
        </symbol>
    </svg>

    <div class="hol-pop" id="holidayOffer" role="dialog" aria-modal="true" aria-labelledby="holTitle"
        aria-hidden="true">
        <div class="hol-box">
            <canvas class="hol-snow" aria-hidden="true"></canvas>
            <div class="hol-progress"><span class="hol-progress-bar"></span></div>

            <div class="hol-top">
                <span class="foot-logo-hat hol-logo">
                    <img src="{{ asset('web_site/images/bombay-white-logo.webp') }}" alt="Bombay Salon and Spa" loading="lazy">
                    <svg class="logo-hat" aria-hidden="true" focusable="false">
                        <use href="#xm-hat" />
                    </svg>
                </span>
                <div class="hol-top-right">
                    <span class="hol-counter" aria-live="polite"><b id="holSlideNum">01</b> / 03</span>
                    <a href="https://bombaysalonspa.zenoti.com/webstoreNew/services" target="_blank" rel="noopener"
                        class="hol-top-cta">
                        <span>Book Now</span>
                    </a>
                    <button type="button" class="hol-close" aria-label="Close holiday offer">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="hol-slides">

                <!-- Slide 1: Season of Giving Hero (Crimson Velvet + Snowbank + PNG Shapes) -->
                <section class="hol-slide is-active hol-s1 hol-s1-season" aria-roledescription="slide"
                    aria-label="1 of 4">
                    <img src="{{ asset('web_site/images/holiday/christmas-ornaments.webp') }}" alt=""
                        class="hol-garland hol-garland-left" aria-hidden="true" loading="lazy">
                    <img src="{{ asset('web_site/images/holiday/christmas-ornaments.webp') }}" alt=""
                        class="hol-garland hol-garland-right" aria-hidden="true" loading="lazy">

                    <div class="hol-season-body">
                        {{-- <div class="hol-season-pill">
                            <span aria-hidden="true">✦</span>
                            <span>THE SEASON OF GIVING</span>
                            <span aria-hidden="true">✦</span>
                        </div> --}}

                        <div class="hol-season-script">Holiday</div>
                        <h2 class="hol-season-title" id="holTitle">Gift Card Specials</h2>

                        <div class="hol-gold-rule" aria-hidden="true">
                            <span></span><i></i><span></span>
                        </div>

                        <div class="hol-season-split">
                            <div class="hol-season-col">
                                <span class="hol-season-kicker">GET A</span>
                                <div class="hol-season-bonus">$10 BONUS</div>
                                <p>With gift card purchases<br><strong>of $50 or more</strong></p>
                            </div>
                            <div class="hol-season-divider" aria-hidden="true"></div>
                            <div class="hol-season-col">
                                <span class="hol-season-kicker">GET A</span>
                                <div class="hol-season-bonus">$20 BONUS</div>
                                <p>With gift card purchases<br><strong>of $100 or more</strong></p>
                            </div>
                        </div>

                        <p class="hol-season-sub">
                            <strong style="color:#f7df9c; display:block; margin-bottom:3px; font-size:14px;">Give the Gift
                                of Beauty!</strong>
                            Make someone's holiday extra special with a Bombay Salon &amp; Spa gift card. A little
                            pampering, a lot of happiness!
                        </p>

                        <div class="hol-row hol-row-center">
                            <button type="button" class="hol-cta hol-cta-shimmer" data-go-slide="1"
                                style="border:none; cursor:pointer;">
                                <span>Discover Holiday Magic <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M9 6l6 6-6 6" />
                                    </svg></span>
                            </button>
                        </div>
                    </div>

                    <!-- Rolling Snowbank Landscape + PNG Gift Box & Christmas Trees -->
                    <div class="hol-snowbank" aria-hidden="true">
                        <img class="hol-snowbank-svg"
                            src="{{ asset('web_site/images/holiday/christmas-ornaments-snow.webp') }}" alt="" loading="lazy">
                        {{-- <svg class="hol-snowbank-svg" viewBox="0 0 1200 130" preserveAspectRatio="none">
                            <path d="M0,78 C180,25 340,95 540,62 C740,28 930,96 1200,52 L1200,130 L0,130 Z"
                                fill="rgba(255,255,255,0.45)" />
                            <path d="M0,92 C210,48 420,115 680,74 C900,40 1050,95 1200,70 L1200,130 L0,130 Z"
                                fill="#f7f9fc" />
                            <path d="M0,108 C280,74 510,122 820,90 C1000,72 1110,106 1200,92 L1200,130 L0,130 Z"
                                fill="#ffffff" />
                        </svg> --}}
                        {{-- <img src="{{ asset('web_site/images/holiday/christmas-tree.webp') }}" alt=""
                            class="hol-bank-tree hol-bank-tree-l" loading="lazy">
                        <img src="{{ asset('web_site/images/holiday/holiday-gift-box.webp') }}" alt=""
                            class="hol-bank-box hol-bank-box-l" loading="lazy">
                        <img src="{{ asset('web_site/images/holiday/holiday-gift-box.webp') }}" alt=""
                            class="hol-bank-box hol-bank-box-r" loading="lazy">
                        <img src="{{ asset('web_site/images/holiday/christmas-tree.webp') }}" alt=""
                            class="hol-bank-tree hol-bank-tree-r" loading="lazy"> --}}
                    </div>
                </section>

                <!-- Slide 2: Give the Gift of Beauty & Relaxation -->
                <section class="hol-slide hol-s2 hol-theme-ivory" aria-roledescription="slide" aria-label="2 of 4">
                    <img src="{{ asset('web_site/images/holiday/christmas-ornaments.webp') }}" alt=""
                        class="hol-corner-ornament" aria-hidden="true" loading="lazy">
                    <div class="hol-specials-wrap">
                        <div class="hol-tree-col">
                            <div class="hol-tree-halo" aria-hidden="true"></div>
                            <img src="{{ asset('web_site/images/holiday/christmas-tree-with-happyness.webp') }}"
                                alt="Christmas Tree" class="hol-tree-png" loading="lazy">
                            <img src="{{ asset('web_site/images/holiday/holiday-gift-box.webp') }}" alt=""
                                class="hol-tree-gift-png" aria-hidden="true" loading="lazy">
                        </div>
                        <div class="hol-content hol-specials-content">
                            <div class="hol-eyebrow">
                                <span>✦ A GIFT THEY'LL LOVE ✦</span>
                            </div>

                            <h3 class="hol-h2">
                                Give Them a Beauty Experience <span>to Remember.</span>
                            </h3>

                            <p class="hol-sub hol-sub-tight" style="margin-bottom: 12px;">
                                From refreshing facials to beautiful hairstyles, give your loved ones the freedom to enjoy
                                their favorite beauty and spa services.
                            </p>

                            <div class="hol-s2-exp-grid">
                                <div class="hol-s2-exp-card">
                                    <span class="hol-s2-exp-ico" aria-hidden="true">✧</span>
                                    <div>
                                        <b>Relaxing Facials</b>
                                        <p>Refresh and pamper your skin.</p>
                                    </div>
                                </div>

                                <div class="hol-s2-exp-card">
                                    <span class="hol-s2-exp-ico" aria-hidden="true">✧</span>
                                    <div>
                                        <b>Beautiful Hairstyles</b>
                                        <p>A fresh look for every occasion.</p>
                                    </div>
                                </div>

                                <div class="hol-s2-exp-card">
                                    <span class="hol-s2-exp-ico" aria-hidden="true">✧</span>
                                    <div>
                                        <b>Lashes &amp; Brows</b>
                                        <p>Little details, beautiful results.</p>
                                    </div>
                                </div>

                                <div class="hol-s2-exp-card">
                                    <span class="hol-s2-exp-ico" aria-hidden="true">✧</span>
                                    <div>
                                        <b>Threading &amp; Waxing</b>
                                        <p>Beauty care made special.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="hol-row" style="margin-top: 12px;">
                                <button class="hol-cta hol-cta-shimmer" type="button" data-go-slide="2"
                                    style="border:none; cursor:pointer;">Find Your Nearest Salon</button>
                                {{-- <a href="https://bombaysalonspa.zenoti.com/webstoreNew/services" target="_blank"
                                    rel="noopener" class="hol-cta hol-cta-shimmer">
                                    <span>Find Your Nearest Salon <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 6l6 6-6 6" />
                </svg></span>
                                </a> --}}
                                <span class="hol-s2-tagline">Make this holiday season more beautiful!</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Slide 3: Interactive Beauty Experiences -->


                <!-- Slide 3: Your Holiday Gift Card Is Waiting! -->
                <section class="hol-slide hol-s4 hol-theme-ivory" aria-roledescription="slide" aria-label="3 of 3">
                    <img src="{{ asset('web_site/images/holiday/christmas-ornaments.webp') }}" alt=""
                        class="hol-corner-ornament" aria-hidden="true" loading="lazy">
                    <div class="hol-content hol-content-full">
                        <div class="hol-eyebrow">
                            <span>Our 6 Convenient Memphis-Area Locations</span>
                        </div>

                        <h3 class="hol-h2" style="margin-bottom: 6px;">
                            Your Holiday Gift Card <span>Is Waiting!</span>
                        </h3>

                        <p class="hol-sub hol-sub-tight" style="max-width: 560px; margin-bottom: 14px;">
                            Visit your nearest Bombay Salon &amp; Spa location to purchase a gift card and share the joy of
                            beauty.
                        </p>

                        <div class="hol-loc-grid">
                            <a href="{{ route('location.cordova') }}" class="hol-loc-card">
                                <b>Cordova</b>
                                <span>+1 901-756-7078</span>
                            </a>
                            <a href="{{ route('location.memphis.one') }}" class="hol-loc-card">
                                <b>Hackcross</b>
                                <span>+1 901-737-2123</span>
                            </a>
                            <a href="{{ route('location.memphis.two') }}" class="hol-loc-card">
                                <b>Perkins</b>
                                <span>+1 901-363-5577</span>
                            </a>
                            <a href="{{ route('location.memphis.three') }}" class="hol-loc-card">
                                <b>Spottswood</b>
                                <span>+1 901-207-3620</span>
                            </a>
                            <a href="{{ route('location.collierville') }}" class="hol-loc-card">
                                <b>Collierville</b>
                                <span>+1 901-457-7300</span>
                            </a>
                            <a href="{{ route('location.southaven') }}" class="hol-loc-card">
                                <b>Southaven</b>
                                <span>+1 662-510-5360</span>
                            </a>
                        </div>

                        <div class="hol-row hol-row-center">
                            <a href="https://bombaysalonspa.zenoti.com/webstoreNew/services"
                                class="hol-cta hol-cta-big hol-cta-shimmer">
                                <span>Get Your Gift Card Today <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M9 6l6 6-6 6" />
                                    </svg></span>
                            </a>
                        </div>

                        <div class="hol-note">
                            Cannot be combined with other promotions. Terms apply.
                        </div>
                    </div>
                </section>
            </div>

            <button type="button" class="hol-arrow hol-prev" aria-label="Previous slide">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M15 18l-6-6 6-6" />
                </svg>
            </button>
            <button type="button" class="hol-arrow hol-next" aria-label="Next slide">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 6l6 6-6 6" />
                </svg>
            </button>

            <div class="hol-dots">
                <button type="button" class="is-active" aria-label="Go to slide 1"></button>
                <button type="button" aria-label="Go to slide 2"></button>
                <button type="button" aria-label="Go to slide 3"></button>
            </div>

            <div class="hol-strip">
                <span>
                    Cannot be combined with other promotions. Terms apply.
                </span>
            </div>
        </div>
    </div>
@endsection
@section('stylesheetsection')
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background-color: #f1f1f1;
        }

        h1 {
            text-align: center;
        }

        input {
            padding: 10px;
            width: 100%;
            font-size: 17px;
            font-family: var(--font-poppins);
            border: 1px solid #aaaaaa;
        }

        input[type="checkbox"],
        input[type="radio"] {
            width: auto !important;
            padding: 0 !important;
            border: none !important;
        }

        .bss-service-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 16px;
        }

        .bss-service-check {
            margin: 0 !important;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .bss-service-check input[type="checkbox"] {
            margin: 0;
            cursor: pointer;
            accent-color: #810b1b;
        }

        .bss-service-check input[type="checkbox"]:disabled+label {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .bss-service-check label {
            margin: 0;
            font-size: 12px;
            cursor: pointer;
        }

        input.invalid {
            background-color: #ffdddd;
        }

        .tab {
            display: none;
        }

        button {
            background-color: #aa0315;
            color: #ffffff;
            border: none;
            padding: 5px 35px;
            font-size: 16px;
            font-family: var(--font-poppins);
            cursor: pointer;
        }

        button:hover {
            opacity: 0.8;
        }

        #prevBtn {
            background-color: #bbbbbb;
        }

        .step {
            height: 15px;
            width: 15px;
            margin: 0 2px;
            background-color: #bbbbbb;
            border: none;
            border-radius: 50%;
            display: inline-block;
            opacity: 0.5;
        }

        .step.active {
            opacity: 1;
        }

        .step.finish {
            background-color: #4CAF50;
        }

        /* Defer offscreen section layout/paint for faster initial load */
        section.service,
        section.s-parallax,
        section.ls.s-py-60 {
            content-visibility: auto;
            contain-intrinsic-size: 1px 550px;
        }

        /* =========================================================
                                                                                                                                               Christmas Holiday Offer Popup (#holidayOffer)
                                                                                                                                               ========================================================= */
        .hol-pop {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(18, 4, 8, 0.78);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.35s ease, visibility 0.35s ease;
        }

        .hol-pop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .hol-box {
            position: relative;
            width: 100%;
            max-width: 960px;
            min-height: 540px;
            border-radius: 22px;
            overflow: hidden;
            background: radial-gradient(circle at 50% 35%, #b41820 0%, #860a10 55%, #4e0307 100%);
            border: 2px solid rgba(235, 198, 120, 0.72);
            box-shadow: 0 28px 80px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(255, 240, 205, 0.15) inset;
            display: flex;
            flex-direction: column;
            transform: scale(0.95) translateY(12px);
            transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
            font-family: var(--font-poppins), 'Poppins', sans-serif;
        }

        .hol-pop.is-open .hol-box {
            transform: scale(1) translateY(0);
        }

        .hol-snow {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 4;
        }

        .hol-progress {
            position: relative;
            z-index: 6;
            height: 4px;
            width: 100%;
            background: rgba(255, 255, 255, 0.12);
        }

        .hol-progress-bar {
            display: block;
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #d4af37, #f7e3a1, #ffffff);
            will-change: width;
        }

        .hol-top {
            position: relative;
            z-index: 6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 22px;
            background: linear-gradient(180deg, rgba(25, 3, 7, 0.72), rgba(25, 3, 7, 0.25));
            border-bottom: 1px solid rgba(226, 187, 108, 0.22);
        }

        .hol-logo {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .hol-logo img {
            height: 40px;
            width: auto;
            display: block;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.4));
        }

        .hol-logo .logo-hat {
            position: absolute;
            top: -16px;
            right: 5px;
            width: 30px;
            height: 30px;
            transform: rotate(31deg);
            pointer-events: none;
        }

        .hol-top-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .hol-top-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 20px;
            border-radius: 999px;
            background: linear-gradient(135deg, #f5e1b0 0%, #d4af37 100%);
            color: #4b050f !important;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-decoration: none !important;
            box-shadow: 0 4px 14px rgba(212, 175, 55, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hol-top-cta:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(212, 175, 55, 0.5);
        }

        #holidayOffer button.hol-close {
            width: 36px;
            height: 36px;
            padding: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(245, 225, 176, 0.45);
            color: #fff6e6;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        #holidayOffer button.hol-close:hover {
            background: #aa0315;
            opacity: 1;
            transform: rotate(90deg);
        }

        #holidayOffer button.hol-close svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            stroke-width: 2.2;
            fill: none;
        }

        .hol-slides {
            position: relative;
            z-index: 3;
            flex: 1;
            display: flex;
        }

        .hol-slide {
            display: none;
            width: 100%;
            min-height: 430px;
            animation: holFadeIn 0.45s ease;
        }

        .hol-slide.is-active {
            display: flex;
        }

        @keyframes holFadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Luxury Ivory & Gold Slide Theme (matches reference image 1) */
        .hol-slide.hol-theme-ivory {
            background: radial-gradient(circle at 80% 20%, #fffaf0 0%, #f7ebd7 65%, #efe0c5 100%);
            color: #3a0b12;
        }

        .hol-split {
            display: grid;
            grid-template-columns: 42% 58%;
            width: 100%;
            align-items: stretch;
        }

        .hol-media {
            position: relative;
            overflow: hidden;
            border-top-right-radius: 220px 260px;
            border-bottom-right-radius: 220px 260px;
            border-right: 3px solid #d4af37;
            box-shadow: 8px 0 28px rgba(0, 0, 0, 0.28);
            background: #2b0208;
        }

        .hol-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hol-media::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(43, 2, 8, 0.08) 0%, rgba(43, 2, 8, 0.32) 100%);
            pointer-events: none;
        }

        .hol-pine-bl {
            position: absolute;
            bottom: 14px;
            left: 16px;
            z-index: 2;
            font-size: 26px;
            color: #fff6e6;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);
        }

        .hol-content {
            padding: 26px 48px 26px 34px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #fff8ee;
            text-align: left;
        }

        .hol-content-full {
            padding: 22px 58px;
            width: 100%;
            text-align: center;
            align-items: center;
        }

        .hol-theme-ivory .hol-content {
            color: #3a0b12;
            position: relative;
            z-index: 3;
            margin-bottom: 40px;
        }

        /* Christmas Lights */
        .hol-lights {
            display: flex;
            gap: 10px;
            margin-bottom: 14px;
        }

        .hol-lights i {
            width: 9px;
            height: 13px;
            border-radius: 50% 50% 45% 45%;
            display: inline-block;
            animation: holTwinkle 1.8s infinite alternate ease-in-out;
        }

        .hol-lights .b1 {
            background: #ff4d5a;
            box-shadow: 0 0 10px #ff4d5a;
            animation-delay: 0s;
        }

        .hol-lights .b2 {
            background: #ffd166;
            box-shadow: 0 0 10px #ffd166;
            animation-delay: 0.3s;
        }

        .hol-lights .b3 {
            background: #2ec4b6;
            box-shadow: 0 0 10px #2ec4b6;
            animation-delay: 0.6s;
        }

        .hol-lights .b4 {
            background: #f7e3a1;
            box-shadow: 0 0 10px #f7e3a1;
            animation-delay: 0.9s;
        }

        .hol-lights .b5 {
            background: #ff7b89;
            box-shadow: 0 0 10px #ff7b89;
            animation-delay: 1.2s;
        }

        @keyframes holTwinkle {
            0% {
                opacity: 0.45;
                transform: scale(0.92);
            }

            100% {
                opacity: 1;
                transform: scale(1.08);
            }
        }

        .hol-badge {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            padding: 5px 14px;
            border-radius: 999px;
            background: rgba(212, 175, 55, 0.16);
            border: 1px solid rgba(240, 211, 122, 0.6);
            color: #f7df9c;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .hol-eyebrow {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #f0d37a;
            margin-bottom: 6px;
        }

        .hol-theme-ivory .hol-eyebrow {
            color: #8b0c1e;
        }

        .hol-h1 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 36px;
            line-height: 1.15;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 12px;
        }

        .hol-h1 .gold,
        .hol-h2 .gold {
            color: #f3cf6d;
        }

        .hol-theme-ivory .hol-h2 .gold {
            color: #8b0c1e;
        }

        .hol-h1 .champagne {
            color: #f7e3a1;
            font-style: italic;
        }

        .hol-h2 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 27px;
            line-height: 1.22;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 14px;
        }

        .hol-h2-big {
            font-size: 32px;
        }

        .hol-theme-ivory .hol-h2 {
            color: #5f0713;
        }

        .hol-theme-ivory .hol-h2 span {
            color: #8e6122;
        }

        .hol-sub {
            font-size: 14px;
            line-height: 1.6;
            color: rgba(255, 245, 232, 0.9);
            margin: 0 0 20px;
        }

        .hol-theme-ivory .hol-sub {
            color: #563237;
        }

        .hol-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .hol-free {
            display: inline-flex;
            align-items: center;
            padding: 9px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff6e6;
            font-size: 12.5px;
            font-weight: 600;
        }

        .hol-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 24px;
            border-radius: 999px;
            background: linear-gradient(135deg, #f5e1b0 0%, #d4af37 100%);
            color: #4b050f !important;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hol-theme-ivory .hol-cta {
            background: linear-gradient(135deg, #8b0c1e 0%, #520410 100%);
            color: #fff8ee !important;
        }

        .hol-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.45);
        }

        .hol-cta-big {
            padding: 3px 28px;
            font-size: 14.5px;
            align-self: flex-start;
        }

        /* Slide 2 Grid */
        .hol-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            width: 100%;
            margin-bottom: 14px;
            text-align: left;
        }

        .hol-card {
            background: #ffffff;
            border: 1px solid rgba(184, 137, 42, 0.35);
            border-radius: 14px;
            padding: 12px 14px;
            box-shadow: 0 6px 16px rgba(95, 7, 19, 0.06);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .hol-card:hover {
            transform: translateY(-2px);
            border-color: #8b0c1e;
        }

        .hol-ico {
            font-size: 18px;
            display: inline-block;
            margin-bottom: 4px;
        }

        .hol-card b {
            display: block;
            font-size: 13px;
            color: #5f0713;
            margin-bottom: 3px;
        }

        .hol-card p {
            font-size: 11.5px;
            line-height: 1.45;
            color: #5a3c40;
            margin: 0;
        }

        .hol-checks {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px 22px;
            font-size: 12px;
            font-weight: 600;
            color: #6b0816;
        }

        /* Slide 3 Pricing */
        .hol-price-card {
            position: relative;
            background: rgba(255, 255, 255, 0.08);
            border: 1.5px solid rgba(240, 211, 122, 0.55);
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 14px;
        }

        .hol-star {
            position: absolute;
            top: 12px;
            right: 16px;
            font-size: 20px;
        }

        .hol-from {
            font-size: 12px;
            color: #f7df9c;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            font-weight: 600;
        }

        .hol-price {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 40px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.1;
            margin: 4px 0 10px;
        }

        .hol-price sup {
            font-size: 20px;
            color: #f3cf6d;
        }

        .hol-price span {
            font-family: var(--font-poppins), sans-serif;
            font-size: 13px;
            font-weight: 400;
            color: rgba(255, 245, 232, 0.8);
        }

        .hol-includes {
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 12.5px;
            color: #fff6e6;
        }

        .hol-includes li {
            position: relative;
            padding-left: 18px;
            margin-bottom: 4px;
        }

        .hol-includes li::before {
            content: '✦';
            position: absolute;
            left: 0;
            color: #f3cf6d;
        }

        .hol-scarcity {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .hol-scarcity>div {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(240, 211, 122, 0.28);
            border-radius: 12px;
            padding: 8px 10px;
            text-align: center;
        }

        .hol-scarcity strong {
            display: block;
            font-size: 17px;
            color: #f3cf6d;
            line-height: 1.15;
        }

        .hol-scarcity small {
            font-size: 11px;
            color: rgba(255, 245, 232, 0.85);
        }

        /* Slide 4 */
        .hol-tree {
            font-size: 30px;
            margin-bottom: 6px;
        }

        .hol-deadline {
            display: inline-block;
            align-self: flex-start;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(139, 12, 30, 0.12);
            border: 1px solid rgba(139, 12, 30, 0.3);
            color: #7e0a19;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .hol-note {
            margin-top: 12px;
            font-size: 12px;
            color: #6b454a;
        }

        /* Floating Christmas Tree & Corner Ornaments (PNG) */
        .hol-float-tree {
            position: absolute;
            right: -12px;
            bottom: -6px;
            width: 112px !important;
            height: auto !important;
            object-fit: contain !important;
            z-index: 3;
            filter: drop-shadow(0 8px 18px rgba(0, 0, 0, 0.55));
            pointer-events: none;
        }

        .hol-corner-ornament {
            position: absolute;
            top: 0px;
            left: 0px;
            width: 275px;
            height: auto;
            z-index: 2;
            pointer-events: none;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.16));
        }

        .hol-slide {
            position: relative;
        }

        .hol-bonus-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }

        .hol-bonus-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 13px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(240, 211, 122, 0.45);
            color: #fff6e6;
            font-size: 12px;
        }

        .hol-bonus-pill strong {
            color: #f3cf6d;
        }

        .hol-bonus-pill.is-highlight {
            background: rgba(212, 175, 55, 0.22);
            border-color: #f3cf6d;
        }

        #holidayOffer button.hol-next-link {
            background: transparent;
            border: none;
            padding: 8px 10px;
            color: #f7df9c;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        #holidayOffer button.hol-next-link:hover {
            color: #ffffff;
            opacity: 1;
        }

        /* Slide 2 Specials with Standing Christmas Tree PNG */
        .hol-specials-wrap {
            display: grid;
            grid-template-columns: 30% 70%;
            width: 100%;
            align-items: end;
            padding: 16px 44px 16px 26px;
            gap: 18px;
        }

        .hol-tree-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 3;
        }

        .hol-tree-png {
            max-width: 200%;
            filter: drop-shadow(0 14px 26px rgba(95, 7, 19, 0.24));
            height: auto;
        }

        .hol-specials-content {
            padding: 8px 14px 8px 4px;
        }

        .hol-gift-tiers {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 14px;
        }

        .hol-tier-card {
            background: #ffffff;
            border: 1.5px solid rgba(184, 137, 42, 0.45);
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 8px 20px rgba(95, 7, 19, 0.08);
        }

        .hol-tier-card.is-featured {
            background: linear-gradient(160deg, #6e0816 0%, #45040d 100%);
            border-color: #d4af37;
            color: #fff8ee;
        }

        .hol-tier-tag {
            display: inline-block;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #8b0c1e;
            background: rgba(212, 175, 55, 0.22);
            padding: 3px 9px;
            border-radius: 999px;
            margin-bottom: 8px;
        }

        .hol-tier-card.is-featured .hol-tier-tag {
            color: #45040d;
            background: #f3cf6d;
        }

        .hol-tier-amount {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 34px;
            font-weight: 700;
            line-height: 1;
            color: #5f0713;
        }

        .hol-tier-card.is-featured .hol-tier-amount {
            color: #ffffff;
        }

        .hol-tier-amount span {
            font-size: 20px;
            color: #b8892a;
        }

        .hol-tier-bonus {
            font-size: 14px;
            margin: 6px 0 6px;
            color: #7e0a19;
        }

        .hol-tier-card.is-featured .hol-tier-bonus {
            color: #f7e3a1;
        }

        .hol-tier-card p {
            font-size: 11.5px;
            line-height: 1.45;
            margin: 0;
            color: #5a3c40;
        }

        .hol-tier-card.is-featured p {
            color: rgba(255, 246, 232, 0.88);
        }

        .hol-sub-tight {
            margin-bottom: 0;
            font-size: 13px;
        }

        /* Slide 3 Experience Grid */
        .hol-exp-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 18px;
        }

        .hol-exp-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 12px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(240, 211, 122, 0.35);
            color: #fff8ee;
            font-size: 12.5px;
        }

        /* Slide 4 6-Location Directory */
        .hol-loc-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            width: 100%;
            max-width: 720px;
            margin-bottom: 18px;
        }

        .hol-loc-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 13px 12px;
            border-radius: 14px;
            background: #ffffff;
            border: 1.5px solid rgba(184, 137, 42, 0.42);
            text-decoration: none !important;
            box-shadow: 0 6px 16px rgba(95, 7, 19, 0.07);
            transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }

        .hol-loc-card:hover {
            transform: translateY(-2px);
            border-color: #8b0c1e;
            background: #fff9ef;
        }

        .hol-loc-card b {
            font-size: 14px;
            color: #5f0713;
            margin-bottom: 2px;
        }

        .hol-loc-card span {
            font-size: 13px;
            font-weight: 600;
            color: #8e6122;
        }

        .hol-row-center {
            justify-content: center;
        }

        /* =========================================================
                                                                                                                                           Season of Giving Crimson & Snowbank Theme (Slide 1)
                                                                                                                                           ========================================================= */
        .hol-s1-season {
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            overflow: hidden;
            padding: 20px 52px 0;
        }

        .hol-garland {
            position: absolute;
            top: 0px;
            width: 335px;
            height: auto;
            z-index: 2;
            pointer-events: none;
            filter: drop-shadow(0 8px 14px rgba(0, 0, 0, 0.35));
        }

        .hol-garland-left {
            left: 0px;
        }

        .hol-garland-right {
            right: 0px;
            transform: scaleX(-1);
        }

        .hol-season-body {
            position: relative;
            z-index: 5;
            max-width: 680px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hol-season-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 5px 18px;
            border-radius: 999px;
            border: 1.5px solid rgba(255, 255, 255, 0.72);
            color: #ffffff;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .hol-season-script {
            font-family: 'Brush Script MT', 'Segoe Script', Georgia, cursive;
            font-size: 38px;
            line-height: 1;
            color: #fff6e6;
            text-shadow: 0 3px 12px rgba(0, 0, 0, 0.35);
        }

        .hol-season-title {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 52px;
            line-height: 0.98;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 10px;
            text-shadow: 0 5px 18px rgba(0, 0, 0, 0.38);
        }

        .hol-gold-rule {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 260px;
            margin: 0 auto 14px;
        }

        .hol-gold-rule span {
            flex: 1;
            height: 1.5px;
            background: linear-gradient(90deg, transparent, #f3cf6d, transparent);
        }

        .hol-gold-rule i {
            width: 8px;
            height: 8px;
            background: #f3cf6d;
            transform: rotate(45deg);
            margin: 0 8px;
        }

        .hol-season-split {
            display: grid;
            grid-template-columns: 1fr 1.5px 1fr;
            align-items: center;
            gap: 20px;
            width: 100%;
            max-width: 580px;
            margin-bottom: 12px;
        }

        .hol-season-divider {
            height: 76px;
            width: 1.5px;
            background: linear-gradient(180deg, transparent, #f3cf6d, transparent);
        }

        .hol-season-kicker {
            display: block;
            font-size: 11px;
            letter-spacing: 2px;
            color: #f7df9c;
            font-weight: 600;
        }

        .hol-season-bonus {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 32px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.15;
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
        }

        .hol-season-col p {
            margin: 2px 0 0;
            font-size: 12px;
            line-height: 1.4;
            color: rgba(255, 245, 232, 0.92);
        }

        .hol-season-sub {
            font-size: 12.5px;
            line-height: 1.5;
            color: rgba(255, 245, 232, 0.9);
            max-width: 540px;
            margin: 0 0 12px;
        }

        .hol-snowbank {
            position: relative;
            width: calc(100% + 104px);
            margin: -100px -52px 0;
            height: fit-content;
            z-index: 3;
            pointer-events: none;
        }

        .hol-snowbank-svg {
            /* position: absolute; */
            /* inset: 0; */
            width: 100%;
            height: 100%;
        }

        .hol-bank-tree {
            position: absolute;
            bottom: 8px;
            height: 82px;
            width: auto;
            z-index: 2;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.25));
        }

        .hol-bank-tree-l {
            left: 26px;
        }

        .hol-bank-tree-r {
            right: 26px;
        }

        .hol-bank-box {
            position: absolute;
            bottom: 6px;
            height: 46px;
            width: auto;
            z-index: 3;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.22));
        }

        .hol-bank-box-l {
            left: 112px;
            transform: rotate(-7deg);
        }

        .hol-bank-box-r {
            right: 112px;
            transform: rotate(8deg);
        }

        .hol-tree-gift-png {
            position: relative;
            z-index: 3;
            width: 96px;
            margin-top: -16px;
            align-self: flex-end;
            filter: drop-shadow(0 8px 16px rgba(95, 7, 19, 0.28));
        }

        #holidayOffer button.hol-tier-card {
            text-align: left;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        #holidayOffer button.hol-tier-card:hover {
            transform: translateY(-3px);
            opacity: 1;
        }

        /* Slide 2 Experience Cards (Ivory Theme) */
        .hol-s2-exp-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .hol-s2-exp-card {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #ffffff;
            border: 1.5px solid rgba(184, 137, 42, 0.42);
            border-radius: 14px;
            padding: 12px 13px;
            box-shadow: 0 6px 16px rgba(95, 7, 19, 0.06);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .hol-s2-exp-card:hover {
            transform: translateY(-2px);
            border-color: #8b0c1e;
        }

        .hol-s2-exp-ico {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            border-radius: 50%;
            background: linear-gradient(135deg, #f5e1b0, #d4af37);
            color: #5f0713;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .hol-s2-exp-card b {
            display: block;
            font-size: 13px;
            color: #5f0713;
            margin-bottom: 2px;
        }

        .hol-s2-exp-card p {
            margin: 0;
            font-size: 11.5px;
            line-height: 1.35;
            color: #5a3c40;
        }

        .hol-s2-tagline {
            font-size: 12.5px;
            font-weight: 600;
            font-style: italic;
            color: #7e0a19;
        }

        @media (max-width: 768px) {
            .hol-s2-exp-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Competition-grade interactive 3D Gift Card, Shimmer & Experience Switcher */
        .hol-counter {
            font-size: 11px;
            letter-spacing: 1.5px;
            color: rgba(247, 223, 156, 0.78);
            padding: 5px 20px;
            border-radius: 999px;
            border: 1px solid rgba(226, 187, 108, 0.25);
            background: rgba(0, 0, 0, 0.25);
        }

        .hol-counter b {
            color: #ffffff;
        }

        .hol-media-card-stage {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .hol-stage-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.46) saturate(1.15);
        }

        .hol-3d-wrap {
            position: relative;
            z-index: 3;
            perspective: 900px;
            width: 100%;
            max-width: 290px;
        }

        .hol-3d-card {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            padding: 18px 20px;
            background: linear-gradient(135deg, #5c0713 0%, #2d0208 55%, #7a0c1c 100%);
            border: 1.5px solid rgba(245, 215, 140, 0.75);
            box-shadow: 0 22px 45px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(255, 245, 220, 0.16) inset;
            color: #fff8ee;
            transform-style: preserve-3d;
            transition: transform 0.18s ease-out;
        }

        .hol-3d-glare {
            position: absolute;
            inset: -40%;
            background: radial-gradient(circle at 50% 50%, rgba(255, 236, 179, 0.34), transparent 55%);
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .hol-3d-card:hover .hol-3d-glare {
            opacity: 1;
        }

        .hol-3d-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9.5px;
            letter-spacing: 1.3px;
            color: #f3cf6d;
            border-bottom: 1px solid rgba(243, 207, 109, 0.25);
            padding-bottom: 8px;
            margin-bottom: 14px;
        }

        .hol-3d-head i {
            font-style: normal;
            padding: 2px 7px;
            border-radius: 999px;
            background: rgba(243, 207, 109, 0.18);
        }

        .hol-3d-mid small {
            display: block;
            font-size: 10px;
            letter-spacing: 1.4px;
            color: rgba(255, 245, 232, 0.72);
        }

        .hol-3d-val {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 42px;
            font-weight: 700;
            line-height: 1.05;
            color: #ffffff;
            margin: 4px 0;
        }

        .hol-3d-val span {
            color: #f3cf6d;
            font-size: 26px;
        }

        .hol-3d-bonus {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            background: linear-gradient(90deg, #f5e1b0, #d4af37);
            color: #45040d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
        }

        .hol-3d-foot {
            display: flex;
            justify-content: space-between;
            font-size: 9.5px;
            letter-spacing: 0.9px;
            color: rgba(255, 245, 232, 0.72);
            margin-top: 16px;
            padding-top: 8px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }

        #holidayOffer button.hol-bonus-pill {
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        #holidayOffer button.hol-bonus-pill:hover {
            transform: translateY(-1px);
            opacity: 1;
        }

        #holidayOffer button.hol-bonus-pill.is-highlight {
            background: linear-gradient(135deg, rgba(243, 207, 109, 0.3), rgba(212, 175, 55, 0.16));
            border-color: #f3cf6d;
            box-shadow: 0 4px 14px rgba(212, 175, 55, 0.25);
        }

        .hol-cta-shimmer {
            position: relative;
            overflow: hidden;
        }

        .hol-cta-shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.45), transparent);
            animation: holShimmer 3.2s infinite;
        }

        @keyframes holShimmer {
            0% {
                left: -120%;
            }

            45%,
            100% {
                left: 140%;
            }
        }

        .hol-tree-halo {
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(243, 207, 109, 0.42) 0%, transparent 70%);
            z-index: 1;
            pointer-events: none;
        }

        .hol-tree-png {
            position: absolute;
            z-index: 0;
            bottom: -15px;
            left: 0;
            width: 290px;
        }

        .hol-tier-card {
            position: relative;
        }

        .hol-media-caption {
            position: absolute;
            left: 16px;
            bottom: 14px;
            z-index: 3;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(25, 3, 7, 0.72);
            border: 1px solid rgba(243, 207, 109, 0.45);
            color: #f7e3a1;
            font-size: 11.5px;
            font-weight: 600;
            backdrop-filter: blur(4px);
        }

        #holidayOffer button.hol-exp-item {
            width: 100%;
            text-align: left;
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }

        #holidayOffer button.hol-exp-item:hover,
        #holidayOffer button.hol-exp-item.is-selected {
            background: rgba(212, 175, 55, 0.22);
            border-color: #f3cf6d;
            transform: translateY(-2px);
            opacity: 1;
        }

        /* Arrows */
        #holidayOffer button.hol-arrow {
            position: absolute;
            top: 50% !important;
            transform: translateY(-50%);
            z-index: 15;
            width: 42px;
            height: 42px;
            min-width: 0;
            min-height: 0;
            padding: 0;
            margin: 0;
            line-height: 1;
            border-radius: 50%;
            background: linear-gradient(145deg, #fffaf0 0%, #f3e2c3 100%);
            border: 1.5px solid #d4af37;
            color: #5f0713;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.32), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
            cursor: pointer;
            pointer-events: auto;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), background 0.22s ease, box-shadow 0.22s ease, color 0.22s ease;
        }

        .hol-cta svg,
        #holidayOffer button.hol-arrow svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.3;
            stroke-linecap: round;
            stroke-linejoin: round;
            pointer-events: none;
            display: block;
        }

        .hol-cta span {
            text-wrap: nowrap;
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 10px;
        }

        /* #holidayOffer button.hol-arrow:hover {
                                                                                                                background: linear-gradient(145deg, #f7df9c 0%, #d4af37 100%);
                                                                                                                color: #3a030a;
                                                                                                                opacity: 1;
                                                                                                                transform: translateY(-50%) scale(1.08);
                                                                                                                box-shadow: 0 10px 26px rgba(0, 0, 0, 0.42), 0 0 14px rgba(243, 207, 109, 0.45);
                                                                                                            }

                                                                                                            #holidayOffer button.hol-arrow:active {
                                                                                                                transform: translateY(-50%) scale(0.96);
                                                                                                            }

                                                                                                            #holidayOffer button.hol-arrow:focus-visible {
                                                                                                                outline: 2px solid #f7df9c;
                                                                                                                outline-offset: 3px;
                                                                                                            } */

        #holidayOffer button.hol-prev {
            left: 14px;
        }

        #holidayOffer button.hol-next {
            right: 14px;
        }

        /* Dots */
        .hol-dots {
            position: absolute;
            z-index: 9999;
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 14px 20px;
            background: rgba(25, 3, 7, 0.45);
            bottom: 50px;
            left: 50%;
            transform: translateX(-50%);
            width: fit-content;
            border-radius: 20px;
        }

        #holidayOffer .hol-dots button {
            width: 10px;
            height: 10px;
            padding: 0;
            border-radius: 999px;
            background: rgba(255, 240, 215, 0.35);
            border: 1px solid rgba(240, 211, 122, 0.5);
            transition: width 0.25s ease, background 0.25s ease;
        }

        #holidayOffer .hol-dots button.is-active {
            width: 26px;
            background: linear-gradient(90deg, #f5e1b0, #d4af37);
        }

        /* Bottom Strip */
        .hol-strip {
            position: relative;
            z-index: 6;
            padding: 8px 18px;
            background: #230206;
            border-top: 1px solid rgba(226, 187, 108, 0.25);
            text-align: center;
            font-size: 11px;
            color: rgba(255, 241, 220, 0.78);
        }

        @media (max-width: 992px) {
            .hol-box {
                max-width: 94vw;
            }

            .hol-content {
                padding: 22px 42px 22px 26px;
            }

            .hol-specials-wrap {
                padding: 16px 40px 16px 20px;
            }
        }

        @media (max-width: 768px) {
            .hol-pop {
                padding: 10px;
            }

            .hol-box {
                max-height: 92vh;
                min-height: 0;
                border-radius: 18px;
                overflow: hidden;
            }

            .hol-top {
                padding: 10px 14px;
                flex-shrink: 0;
            }

            .hol-logo img {
                height: 30px;
            }

            .hol-logo .logo-hat {
                width: 22px;
                height: 22px;
                top: -9px;
                left: -7px;
            }

            .hol-counter {
                font-size: 10px;
                padding: 4px 8px;
            }

            .hol-top-cta {
                padding: 6px 12px;
                font-size: 11.5px;
            }

            #holidayOffer button.hol-close {
                width: 32px;
                height: 32px;
            }

            .hol-slides {
                flex: 1 1 auto;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }

            .hol-slide {
                min-height: auto;
            }

            .hol-split {
                grid-template-columns: 1fr;
            }

            .hol-media {
                height: 180px;
                border-top-right-radius: 0;
                border-bottom-right-radius: 55% 22px;
                border-bottom-left-radius: 55% 22px;
                border-right: none;
                border-bottom: 3px solid #d4af37;
            }

            .hol-media.hol-media-card-stage {
                height: auto;
                min-height: 215px;
                padding: 18px 16px;
            }

            .hol-3d-wrap {
                max-width: 260px;
            }

            .hol-3d-val {
                font-size: 34px;
            }

            .hol-content,
            .hol-content-full {
                padding: 18px 44px 22px;
            }

            .hol-h1 {
                font-size: 24px;
            }

            .hol-h2,
            .hol-h2-big {
                font-size: 20px;
            }

            .hol-grid,
            .hol-gift-tiers {
                grid-template-columns: 1fr;
            }

            .hol-exp-grid,
            .hol-loc-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }

            .hol-specials-wrap {
                grid-template-columns: 1fr;
                padding: 18px 18px 22px;
                gap: 12px;
            }

            .hol-specials-content {
                padding: 0;
            }

            .hol-tree-png {
                max-height: 155px;
            }

            .hol-tree-halo {
                width: 140px;
                height: 140px;
            }

            .hol-corner-ornament {
                width: 82px;
            }

            .hol-garland {
                width: 96px;
            }

            .hol-s1-season {
                padding: 16px 18px 0;
            }

            .hol-season-script {
                font-size: 28px;
            }

            .hol-season-title {
                font-size: 36px;
            }

            .hol-season-split {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .hol-season-divider {
                width: 120px;
                height: 1.5px;
                margin: 0 auto;
            }

            .hol-season-bonus {
                font-size: 26px;
            }

            .hol-snowbank {
                width: calc(100% + 36px);
                margin: 10px -18px 0;
            }

            .hol-bank-tree {
                height: 58px;
            }

            .hol-bank-box {
                height: 34px;
            }

            .hol-bank-box-l {
                left: 74px;
            }

            .hol-bank-box-r {
                right: 74px;
            }

            .hol-float-tree {
                width: 70px !important;
                right: 4px;
                bottom: 0;
            }

            .hol-dots {
                flex-shrink: 0;
                padding: 10px 56px;
            }

            .hol-strip {
                flex-shrink: 0;
                font-size: 10px;
                padding: 7px 12px;
            }

            #holidayOffer button.hol-arrow {
                top: 50%;
                bottom: auto;
                width: 34px;
                height: 34px;
                transform: translateY(-50%);
                background: rgba(253, 246, 233, 0.94);
                backdrop-filter: blur(4px);
            }

            #holidayOffer button.hol-arrow svg {
                width: 17px;
                height: 17px;
            }

            #holidayOffer button.hol-prev {
                left: 8px;
            }

            #holidayOffer button.hol-next {
                right: 8px;
            }

            /* #holidayOffer button.hol-arrow:hover {
                                                                                                                transform: translateY(-50%) scale(1.06);
                                                                                                            } */
        }

        @media (max-width: 420px) {
            .hol-counter {
                display: none;
            }

            .hol-exp-grid,
            .hol-loc-grid {
                grid-template-columns: 1fr;
            }

            .hol-row {
                flex-direction: column;
                align-items: stretch;
            }

            .hol-cta,
            .hol-cta-big {
                width: 100%;
                text-align: center;
            }
        }
    </style>
@endsection
@section('scriptcontent')
    <!-- current page only scripts -->
    <script src="{{ asset('website/js/typed.js') }}" defer></script>
    <script src="{{ asset('website/js/typed-custom.js') }}" defer></script>
    <!-- File Upload -->
    <script src="{{ asset('website/js/validator.min.js') }}" defer></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.13.18/jquery.timepicker.min.css"
        media="print" onload="this.media='all'" crossorigin="anonymous" />
    <noscript>
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.13.18/jquery.timepicker.min.css"
            crossorigin="anonymous" />
    </noscript>
    <script type="text/javascript" src="{{ asset('website/js/clockpicker/jquery.timepicker.js') }}" defer></script>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            if (window.jQuery && $.fn.timepicker) {
                $('.timepicker').timepicker({
                    'minTime': '10:00',
                    'maxTime': '18:00',
                    'timeFormat': 'H:i'
                });
            }
            var dtToday = new Date();
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();
            var minDate = year + '-' + month + '-' + day;
            ['#startdate1', '.startdate2', '.startdate3', '.startdate4'].forEach(function(sel) {
                document.querySelectorAll(sel).forEach(function(el) {
                    el.setAttribute('min', minDate);
                });
            });
        });

        /* Christmas Holiday Offer Popup */
        (function() {
            var pop = document.getElementById('holidayOffer');
            if (!pop) return;

            var slides = pop.querySelectorAll('.hol-slide');
            var dots = pop.querySelectorAll('.hol-dots button');
            var prevBtn = pop.querySelector('.hol-prev');
            var nextBtn = pop.querySelector('.hol-next');
            var closeBtn = pop.querySelector('.hol-close');
            var progressBar = pop.querySelector('.hol-progress-bar');
            var canvas = pop.querySelector('.hol-snow');
            var current = 0;
            var SLIDE_DURATION = 6500;
            var elapsed = 0;
            var lastTick = 0;
            var progressRaf = null;
            var isPaused = false;
            var snowRaf = null;

            function tickProgress(now) {
                if (!pop.classList.contains('is-open')) {
                    progressRaf = null;
                    return;
                }
                if (!isPaused) {
                    if (!lastTick) lastTick = now;
                    elapsed += (now - lastTick);
                    lastTick = now;
                    var pct = Math.min(100, (elapsed / SLIDE_DURATION) * 100);
                    if (progressBar) {
                        progressBar.style.width = pct + '%';
                    }
                    if (elapsed >= SLIDE_DURATION) {
                        elapsed = 0;
                        goTo(current + 1);
                    }
                } else {
                    lastTick = now;
                }
                progressRaf = requestAnimationFrame(tickProgress);
            }

            function goTo(index) {
                current = (index + slides.length) % slides.length;
                for (var i = 0; i < slides.length; i++) {
                    slides[i].classList.toggle('is-active', i === current);
                    if (dots[i]) dots[i].classList.toggle('is-active', i === current);
                }
                elapsed = 0;
                lastTick = performance.now();
                if (progressBar) {
                    progressBar.style.width = '0%';
                }
                var numEl = document.getElementById('holSlideNum');
                if (numEl) {
                    numEl.textContent = '0' + (current + 1);
                }
                var slidesWrap = pop.querySelector('.hol-slides');
                if (slidesWrap) {
                    slidesWrap.scrollTop = 0;
                }
            }

            function startAuto() {
                isPaused = false;
                lastTick = performance.now();
                if (!progressRaf) {
                    progressRaf = requestAnimationFrame(tickProgress);
                }
            }

            function stopAuto() {
                isPaused = true;
            }

            function openPopup() {
                pop.classList.add('is-open');
                pop.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                goTo(0);
                startAuto();
                startSnow();
            }
            window.openHolidayOffer = openPopup;

            function closePopup() {
                pop.classList.remove('is-open');
                pop.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                stopAuto();
                if (progressRaf) {
                    cancelAnimationFrame(progressRaf);
                    progressRaf = null;
                }
                if (snowRaf) {
                    cancelAnimationFrame(snowRaf);
                    snowRaf = null;
                }
            }

            if (prevBtn) prevBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                goTo(current - 1);
                startAuto();
            });
            if (nextBtn) nextBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                goTo(current + 1);
                startAuto();
            });
            if (closeBtn) closeBtn.addEventListener('click', closePopup);

            dots.forEach(function(dot, idx) {
                dot.addEventListener('click', function() {
                    goTo(idx);
                    startAuto();
                });
            });

            pop.querySelectorAll('[data-go-slide]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var target = parseInt(btn.getAttribute('data-go-slide'), 10);
                    if (!isNaN(target)) {
                        goTo(target);
                        startAuto();
                    }
                });
            });

            /* Interactive 3D Gift Card Tilt + Tier Switcher */
            var giftCard = document.getElementById('holGiftCard');
            var glare = giftCard ? giftCard.querySelector('.hol-3d-glare') : null;
            if (giftCard) {
                giftCard.addEventListener('mousemove', function(e) {
                    var rect = giftCard.getBoundingClientRect();
                    var x = (e.clientX - rect.left) / rect.width;
                    var y = (e.clientY - rect.top) / rect.height;
                    var rotY = (x - 0.5) * 18;
                    var rotX = (0.5 - y) * 16;
                    giftCard.style.transform = 'rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg)';
                    if (glare) {
                        glare.style.background = 'radial-gradient(circle at ' + (x * 100) + '% ' + (y * 100) +
                            '%, rgba(255, 236, 179, 0.42), transparent 55%)';
                    }
                });
                giftCard.addEventListener('mouseleave', function() {
                    giftCard.style.transform = 'rotateX(0deg) rotateY(0deg)';
                });
            }

            pop.querySelectorAll('[data-card-tier]').forEach(function(pill) {
                pill.addEventListener('click', function() {
                    var tier = pill.getAttribute('data-card-tier');
                    pop.querySelectorAll('[data-card-tier]').forEach(function(p) {
                        var isMatch = p.getAttribute('data-card-tier') === tier;
                        p.classList.toggle('is-highlight', isMatch);
                        p.classList.toggle('is-featured', isMatch);
                    });
                    var valEl = document.getElementById('holCardVal');
                    var bonusEl = document.getElementById('holCardBonus');
                    if (valEl && bonusEl) {
                        valEl.innerHTML = '$' + tier + '<span>+</span>';
                        bonusEl.textContent = tier === '100' ? 'INCLUDES $20 BONUS!' :
                            'INCLUDES $10 BONUS!';
                    }
                });
            });

            /* Interactive Beauty Experience Preview Switcher */
            var expPreview = document.getElementById('holExpPreview');
            var expCaption = document.getElementById('holExpCaption');
            pop.querySelectorAll('.hol-exp-item').forEach(function(item) {
                var activateExp = function() {
                    pop.querySelectorAll('.hol-exp-item').forEach(function(el) {
                        el.classList.toggle('is-selected', el === item);
                    });
                    if (expPreview) expPreview.src = item.getAttribute('data-exp-img');
                    if (expCaption) expCaption.textContent = item.getAttribute('data-exp-cap');
                };
                item.addEventListener('mouseenter', activateExp);
                item.addEventListener('click', activateExp);
            });

            pop.addEventListener('click', function(e) {
                if (e.target === pop) closePopup();
            });

            var box = pop.querySelector('.hol-box');
            if (box) {
                box.addEventListener('mouseenter', stopAuto);
                box.addEventListener('mouseleave', startAuto);
            }

            document.addEventListener('keydown', function(e) {
                if (!pop.classList.contains('is-open')) return;
                if (e.key === 'Escape') closePopup();
                if (e.key === 'ArrowLeft') {
                    goTo(current - 1);
                    startAuto();
                }
                if (e.key === 'ArrowRight') {
                    goTo(current + 1);
                    startAuto();
                }
            });

            function startSnow() {
                if (!canvas || !canvas.getContext) return;
                var ctx = canvas.getContext('2d');
                var w = canvas.width = canvas.offsetWidth || 960;
                var h = canvas.height = canvas.offsetHeight || 540;
                var flakes = [];
                for (var i = 0; i < 42; i++) {
                    flakes.push({
                        x: Math.random() * w,
                        y: Math.random() * h,
                        r: Math.random() * 2.2 + 0.8,
                        s: Math.random() * 0.7 + 0.35,
                        d: Math.random() * 0.5 - 0.25,
                        o: Math.random() * 0.55 + 0.25
                    });
                }

                function draw() {
                    if (!pop.classList.contains('is-open')) return;
                    if (canvas.width !== canvas.offsetWidth || canvas.height !== canvas.offsetHeight) {
                        w = canvas.width = canvas.offsetWidth || 960;
                        h = canvas.height = canvas.offsetHeight || 540;
                    }
                    ctx.clearRect(0, 0, w, h);
                    for (var i = 0; i < flakes.length; i++) {
                        var f = flakes[i];
                        ctx.beginPath();
                        ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
                        ctx.fillStyle = 'rgba(255, 245, 224, ' + f.o + ')';
                        ctx.fill();
                        f.y += f.s;
                        f.x += f.d;
                        if (f.y > h) {
                            f.y = -4;
                            f.x = Math.random() * w;
                        }
                        if (f.x > w) f.x = 0;
                        if (f.x < 0) f.x = w;
                    }
                    snowRaf = requestAnimationFrame(draw);
                }
                if (snowRaf) cancelAnimationFrame(snowRaf);
                snowRaf = requestAnimationFrame(draw);
            }

            /* Touch Swipe Navigation for Mobile */
            var slidesContainer = pop.querySelector('.hol-slides');
            var touchStartX = 0;
            var touchStartY = 0;
            if (slidesContainer) {
                slidesContainer.addEventListener('touchstart', function(e) {
                    if (e.touches && e.touches.length === 1) {
                        touchStartX = e.touches[0].clientX;
                        touchStartY = e.touches[0].clientY;
                    }
                }, {
                    passive: true
                });
                slidesContainer.addEventListener('touchend', function(e) {
                    if (!e.changedTouches || e.changedTouches.length === 0) return;
                    var dx = e.changedTouches[0].clientX - touchStartX;
                    var dy = e.changedTouches[0].clientY - touchStartY;
                    if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.2) {
                        goTo(dx < 0 ? current + 1 : current - 1);
                        startAuto();
                    }
                }, {
                    passive: true
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(openPopup, 180);
                });
            } else {
                setTimeout(openPopup, 180);
            }
        })();
    </script>
@endsection
