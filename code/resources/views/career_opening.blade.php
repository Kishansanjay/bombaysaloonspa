@extends('layouts.app')
@section('title')
    Join Our Team - Openings at Bombay Salon & Spa
@endsection
@section('metatag')
    <!-- Meta Name & Property Starts Here  -->

    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Bombay Salon & Spa" />
    <meta name="robots" content="index, follow">
    <link rel='canonical' href="http://bombaysalonspa.test/career_opening" />
    <meta property="og:url" content="http://bombaysalonspa.test/career_opening" />
    <meta name="title" content="Join Our Team - Openings at Bombay Salon & Spa">
    <meta property="og:title" content="Join Our Team - Openings at Bombay Salon & Spa" />
    <meta name="description"
        content="Explore career opportunities at Bombay Salon & Spa in Memphis, Southaven and Cordova. Join us.">
    <meta property="og:description"
        content="Explore career opportunities at Bombay Salon & Spa in Memphis, Southaven and Cordova. Join us." />

    <!-- Meta Name & Property Ends Here -->
@endsection
@section('content')
    <section class="page_title s-parallax1 s-overlay ls title-overlay s-py-25"
        style="background-image: url(https://www.jpravi.in/bombay/web_site/images/parallax/bottom_2.webp);">
        <div class="container">
            <div class="row">
                <div class="fw-divider-space hidden-below-lg mt-130"></div>
                <div class="fw-divider-space hidden-above-lg mt-60"></div>
                <div class="col-md-12 text-center">
                    <h1>Current Opening</h1>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Career
                        </li>
                    </ol>
                </div>
                <div class="fw-divider-space hidden-below-lg mt-130"></div>
                <div class="fw-divider-space hidden-above-lg mt-60"></div>
            </div>
        </div>
    </section>
    <section class="ls s-py-60 s-py-md-70 s-py-lg-100 s-py-xl-160">
        <div class="container">
            <div class="bss-vacancy-header">
                <span class="bss-vacancy-eyebrow">Careers at Bombay Salon &amp; Spa</span>
                <h2 class="career3 mb-2">Post Available</h2>
                <p class="bss-vacancy-sub mb-0">Join Us For A Career Where Success Meets Style</p>
            </div>

            <div class="bss-vacancy-wrap">
                <div class="table-responsive">
                    <table class="table bss-vacancy-table mb-0" id="tblvacancy">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 70px;">#</th>
                                <th>Role</th>
                                <th>Function</th>
                                <th class="text-center">Job Type</th>
                                <th class="text-center" style="width: 170px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center font-weight-semibold text-muted">01</td>
                                <td class="bss-role-title">Threader</td>
                                <td>Threader</td>
                                <td class="text-center"><span class="bss-job-badge">Full Time</span></td>
                                <td class="text-center">
                                    <a class="bss-apply-btn" href="{{ route('career.view') }}">
                                        Apply Here <i class="fa fa-angle-right ml-1" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center font-weight-semibold text-muted">02</td>
                                <td class="bss-role-title">Cosmetologist / Esthetician</td>
                                <td>Cosmetologist / Esthetician</td>
                                <td class="text-center"><span class="bss-job-badge">Full Time</span></td>
                                <td class="text-center">
                                    <a class="bss-apply-btn" href="{{ route('career.view') }}">
                                        Apply Here <i class="fa fa-angle-right ml-1" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <section class="ls footer-gallery c-gutter-0 container-px-0">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12 text-center">
                    <div class="owl-carousel small-gallery-carousel" data-margin="0" data-responsive-lg="8"
                        data-responsive-md="4" data-responsive-sm="3" data-responsive-xs="2" data-nav="true"
                        data-loop="true">
                        <a href="{{ asset('web_site/images/square/01.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/01.webp') }}" alt="Waxing" loading="lazy">
                        </a>
                        <a href="{{ asset('web_site/images/square/02.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/02.webp') }}" alt="Threading" loading="lazy">
                        </a>
                        <a href="{{ asset('web_site/images/square/03.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/03.webp') }}" alt="Facial" loading="lazy">
                        </a>
                        <a href="{{ asset('web_site/images/square/04.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/04.webp') }}" alt="Hairstyle" loading="lazy">
                        </a>
                        <a href="{{ asset('web_site/images/square/05.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/05.webp') }}" alt="skin care" loading="lazy">
                        </a>
                        <a href="{{ asset('web_site/images/square/06.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/06.webp') }}" alt="Facial" loading="lazy">
                        </a>
                        <a href="{{ asset('web_site/images/square/07.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/07.webp') }}" alt="heena" loading="lazy">
                        </a>
                        <a href="{{ asset('web_site/images/square/08.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/08.webp') }}" alt="Eyebrow" loading="lazy">
                        </a>
                        <a href="{{ asset('web_site/images/square/09.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/09.webp') }}" alt="eyelashes" loading="lazy">
                        </a>
                        <a href="{{ asset('web_site/images/square/10.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/10.webp') }}" alt="Waxing" loading="lazy">
                        </a>
                        <a href="{{ asset('web_site/images/square/11.webp') }}" class="photoswipe-link" data-width="800"
                            data-height="800">
                            <img src="{{ asset('web_site/images/square/11.webp') }}" alt="Threading" loading="lazy">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
