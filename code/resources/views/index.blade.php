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
                    <img src="{{ asset('web_site/images/banner/eyebrow.webp') }}" loading="eager" fetchpriority="high"
                        decoding="sync" alt="eyebrow">
                </li>
                <li class="ls cover-image">
                    <img src="{{ asset('web_site/images/banner/eyelashes.webp') }}" loading="lazy" decoding="async"
                        alt="eyelashes">
                </li>
                <li class="ls cover-image">
                    <img src="{{ asset('web_site/images/banner/hair.webp') }}" loading="lazy" decoding="async"
                        alt="hair">
                </li>
                <li class="ls cover-image">
                    <img src="{{ asset('web_site/images/banner/facial.webp') }}" loading="lazy" decoding="async"
                        alt="facial">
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
                                            width="200" height="200" alt="Threading salon in atlanta"
                                            loading="lazy">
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
                                                width="200" height="200" alt="Waxing service in atlanta"
                                                loading="lazy">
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
                                                width="200" height="200" alt="Skin Care service in atlanta"
                                                loading="lazy">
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
                                                width="200" height="200" alt="Hairstyle service in atlanta"
                                                loading="lazy">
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
                                                width="200" height="200" alt="Heena & Piercing service in atlanta"
                                                loading="lazy">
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

    
@endsection
@section('stylesheetsection')
    
@endsection
@section('scriptcontent')
    
@endsection
