@extends('layouts.app')
@section('title')
    Career - Bombay Salon & Spa
@endsection
@section('metatag')
    <!-- Meta Name & Property Starts Here  -->

    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Bombay Salon & Spa" />
    <meta name="robots" content="index, follow">
    <link rel='canonical' href="http://bombaysalonspa.test/career" />
    <meta property="og:url" content="http://bombaysalonspa.test/career" />
    <meta name="title" content="Career - Bombay Salon & Spa">
    <meta property="og:title" content="Career - Bombay Salon & Spa" />

    <!-- Meta Name & Property Ends Here -->
@endsection
@section('content')
    <section class="page_title s-parallax s-overlay ls title-overlay s-py-25">
        <div class="container">
            <div class="row">
                <div class="fw-divider-space hidden-below-lg mt-130"></div>
                <div class="fw-divider-space hidden-above-lg mt-60"></div>
                <div class="col-md-12 text-center">
                    <h1>Career</h1>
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
            <div class="row">
                <div class="col-md-12">
                    <h3 class="text-center" style="color: #aa0315;">Opportunities for All</h3>
                    <p class="text-center">Bombay Salon & Spa is an equal opportunity employer. We consider applicants for
                        all positions without regard to race, color, religion, creed, gender, national origin, age, sexual
                        orientation, marital or veteran status, disability, or any other protected basis under local, state
                        or federal law.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="top_mask_add background-contact s-py-70 s-py-lg-100 s-py-xl-160 c-gutter-30">
        <div class="container">
            <div class="row">
                <div class="col-12 animate" data-animation="scaleAppear">
                    {{-- <div class="bss-vacancy-header mb-4">
                        <span class="bss-vacancy-eyebrow">Employment Application</span>
                        <h2 class="career3 mb-2">Join Bombay Salon &amp; Spa</h2>
                        <p class="bss-vacancy-sub mb-0">Complete the application below and our hiring team will review your details.</p>
                    </div> --}}

                    <form class="contact-form bss-career-form c-mb-20 c-gutter-20" name="careerForm" id="careerForm"
                        method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Section 1: Personal Details -->
                        <div class="bss-career-card">
                            <h3 class="bss-career-section-title">01. Personal Details</h3>
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="VacancyName" class="name career">Vacancy</label>
                                    <div class="form-group">
                                        <input type="text" name="VacancyName" id="VacancyName" list="vacancyOptions"
                                            class="form-control" placeholder="Select or type vacancy">
                                        <datalist id="vacancyOptions">
                                            <option value="Threader">
                                            <option value="Cosmetologist / Esthetician">
                                            <option value="Hair Stylist">
                                            <option value="Front Desk / Receptionist">
                                        </datalist>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="fname" class="name career">First Name</label>
                                    <div class="form-group">
                                        <input type="text" name="fname" id="fname" class="form-control"
                                            placeholder="First name">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="lname" class="name career">Last Name</label>
                                    <div class="form-group">
                                        <input type="text" name="lname" id="lname" class="form-control"
                                            placeholder="Last name">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label for="homephone" class="name career">Contact Person</label>
                                    <div class="form-group">
                                        <input type="text" name="homephone" id="homephone" class="form-control"
                                            placeholder="Contact person">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="contactinfo" class="name career">Email</label>
                                    <div class="form-group">
                                        <input type="email" name="contactinfo" id="contactinfo" class="form-control"
                                            placeholder="you@example.com">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="career_phone" class="name career">Contact No</label>
                                    <div class="form-group">
                                        <input type="tel" name="email" id="career_phone" class="form-control"
                                            placeholder="(555) 123-4567">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label for="city" class="name career">City</label>
                                    <div class="form-group">
                                        <input type="text" name="city" id="city" class="form-control"
                                            placeholder="City">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="state" class="name career">State</label>
                                    <div class="form-group">
                                        <input type="text" name="state" id="state" class="form-control"
                                            placeholder="State">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="zipcode" class="name career">Zip</label>
                                    <div class="form-group">
                                        <input type="text" name="zipcode" id="zipcode" class="form-control"
                                            placeholder="Zip code">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="address" class="name career">Address</label>
                                    <div class="form-group mb-0">
                                        <textarea rows="3" cols="45" name="address" id="address" class="form-control"
                                            placeholder="Street address, apartment, etc."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Position, Licensing & Availability -->
                        <div class="bss-career-card">
                            <h3 class="bss-career-section-title">02. Position, Licensing &amp; Availability</h3>
                            <div class="row">
                                <div class="col-md-12">
                                    <label class="name career">What position are you applying for?</label>
                                    <div class="form-group">
                                        <input type="text" name="position" class="form-control"
                                            placeholder="Position title">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Why have you chosen to apply at Bombay Salon &amp;
                                        Spa?</label>
                                    <div class="form-group">
                                        <textarea rows="2" name="whychoose" class="form-control"
                                            placeholder="Share your reason"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Why do you feel you would be an asset to us?</label>
                                    <div class="form-group">
                                        <textarea rows="2" name="feelasset" class="form-control"
                                            placeholder="Your strengths & value"></textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="name career">Licensed cosmetologist/barber?</label>
                                    <div class="form-group">
                                        <select name="barber" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">License No.</label>
                                    <div class="form-group">
                                        <input type="text" name="barber2" class="form-control"
                                            placeholder="License number">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">State</label>
                                    <div class="form-group">
                                        <input type="text" name="barberstate" class="form-control"
                                            placeholder="Issuing state">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="name career">Attended advanced training?</label>
                                    <div class="form-group">
                                        <select name="advancetraining" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label class="name career">Please list any advanced training</label>
                                    <div class="form-group">
                                        <input type="text" name="listadvancetrain" class="form-control"
                                            placeholder="Certifications, workshops, courses">
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <label class="name career">Leadership positions (school, employment, clubs). If yes,
                                        briefly describe</label>
                                    <div class="form-group">
                                        <input type="text" name="leaderposition" class="form-control"
                                            placeholder="Leadership experience">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">What are some of your goals?</label>
                                    <div class="form-group">
                                        <input type="text" name="goal" class="form-control"
                                            placeholder="Career goals">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="name career">Would any of the following schedule requirements be a
                                        problem and why? (Scheduled hours once decided)</label>
                                    <div class="form-group">
                                        <input type="text" name="opportunity" class="form-control"
                                            placeholder="Explain if applicable">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="name career">Working weekends</label>
                                    <div class="form-group">
                                        <select name="weekend" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">Working evenings</label>
                                    <div class="form-group">
                                        <select name="evening" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">Show up to work on time?</label>
                                    <div class="form-group">
                                        <select name="workontime" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="name career">Training classes outside working hours?</label>
                                    <div class="form-group">
                                        <select name="classesoutside" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">Providing own model for classes?</label>
                                    <div class="form-group">
                                        <select name="ownmodel" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">Standing on feet?</label>
                                    <div class="form-group">
                                        <select name="Standing" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="name career">If licensed, which services we offer do you not feel
                                        qualified to perform?</label>
                                    <div class="form-group">
                                        <input type="text" name="qualifiedperform" class="form-control"
                                            placeholder="List any services or write None">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">What do you consider your strongest points?</label>
                                    <div class="form-group">
                                        <input type="text" name="strongestpoint" class="form-control"
                                            placeholder="Strongest points">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">What do you consider your weakest points?</label>
                                    <div class="form-group">
                                        <input type="text" name="weakestpoint" class="form-control"
                                            placeholder="Areas for growth">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Method of transportation to work</label>
                                    <div class="form-group mb-0">
                                        <select name="name" class="form-control">
                                            <option value="">Select transportation...</option>
                                            <option value="Own Vehicle / Car">Own Vehicle / Car</option>
                                            <option value="Public Transit">Public Transit</option>
                                            <option value="Ride Share / Drop-off">Ride Share / Drop-off</option>
                                            <option value="Walk / Bicycle">Walk / Bicycle</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Education -->
                        <div class="bss-career-card">
                            <h3 class="bss-career-section-title">03. Education</h3>
                            <div class="row">
                                <div class="col-md-12">
                                    <label class="name career">Education</label>
                                    <div class="form-group">
                                        <input type="text" name="transportation" class="form-control"
                                            placeholder="Highest level of education">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">High School</label>
                                    <div class="form-group">
                                        <input type="text" name="Education" class="form-control"
                                            placeholder="High school name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career"># of years attended</label>
                                    <div class="form-group">
                                        <input type="number" min="0" max="10" name="highschoolyear" class="form-control"
                                            placeholder="Years attended">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Graduate</label>
                                    <div class="form-group">
                                        <select name="Graduate" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">What Year</label>
                                    <div class="form-group">
                                        <input type="number" min="1960" max="{{ date('Y') }}" name="Graduateyear" class="form-control"
                                            placeholder="Graduation year">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="name career">Name of Cosmetology/Barber School attended</label>
                                    <div class="form-group">
                                        <input type="text" name="Barberschool" class="form-control"
                                            placeholder="School name">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">Graduate?</label>
                                    <div class="form-group">
                                        <select name="passgraduate" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">If Yes, Month/Year?</label>
                                    <div class="form-group">
                                        <input type="month" name="passgraduatemyear" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">If Not?</label>
                                    <div class="form-group">
                                        <input type="text" name="passgraduateifnot" class="form-control"
                                            placeholder="Expected date or status">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="name career">College / Trade / Other</label>
                                    <div class="form-group mb-0">
                                        <input type="text" name="Collegetradeother" class="form-control"
                                            placeholder="Additional education">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Employment History, References & Declaration -->
                        <div class="bss-career-card">
                            <h3 class="bss-career-section-title">04. Employment History (Last One First)</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="name career">Business Name</label>
                                    <div class="form-group">
                                        <input type="text" name="Business" class="form-control"
                                            placeholder="Employer name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Address</label>
                                    <div class="form-group">
                                        <input type="text" name="BAddress" class="form-control"
                                            placeholder="Employer address">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Dates Employed From</label>
                                    <div class="form-group">
                                        <input type="month" name="startemployed" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Dates Employed To</label>
                                    <div class="form-group">
                                        <input type="month" name="endemployed" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Supervisor's Name</label>
                                    <div class="form-group">
                                        <input type="text" name="Supervisorsname" class="form-control"
                                            placeholder="Supervisor name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Job Title</label>
                                    <div class="form-group">
                                        <input type="text" name="jobtitle" class="form-control"
                                            placeholder="Your job title">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">Final Rate of Pay</label>
                                    <div class="form-group">
                                        <input type="text" name="finalrate" class="form-control"
                                            placeholder="Pay rate">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">Are you employed now?</label>
                                    <div class="form-group">
                                        <select name="employednow" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="name career">If yes, may we contact employer?</label>
                                    <div class="form-group">
                                        <select name="contactemployer" class="form-control">
                                            <option value="">Select...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Responsibilities</label>
                                    <div class="form-group">
                                        <textarea rows="2" name="Responsibilitie" class="form-control"
                                            placeholder="Key responsibilities"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="name career">Reason for Leaving</label>
                                    <div class="form-group">
                                        <input type="text" name="reasonforleaving" class="form-control"
                                            placeholder="Reason for leaving">
                                    </div>
                                </div>

                                <div class="col-12 mt-2">
                                    <label class="name career">References not related to you known for at least 1 year
                                        (Name, Phone, Business, Years known)</label>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="text" name="References1" class="form-control"
                                            placeholder="Reference 1">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="text" name="References2" class="form-control"
                                            placeholder="Reference 2">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="text" name="References3" class="form-control"
                                            placeholder="Reference 3">
                                    </div>
                                </div>
                            </div>

                            <div class="bss-career-declaration mt-3">
                                <p class="mb-0">
                                    I certify that the facts contained in this application are true and complete to the best
                                    of my knowledge and understand that, if employed, falsified statements on this
                                    application could be grounds for dismissal. I authorize investigation of all statements
                                    and agree references listed above may give any information regarding my fitness for
                                    employment. I release all parties from all liability for any damage that may result from
                                    furnishing this information.
                                </p>
                            </div>

                            <div class="row mt-4 align-items-end">
                                <div class="col-md-6">
                                    <label for="signature" class="name career">Signature (Upload Image)</label>
                                    <div class="form-group mb-md-0">
                                        <input type="file" name="signature" id="signature" accept="image/png,image/jpeg,image/webp" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="startdate1" class="name career">Date</label>
                                    <div class="form-group mb-0">
                                        <input type="date" id="startdate1" name="date" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                                <button type="submit" class="bss-apply-btn" id="btn_sub1">
                                    Submit Application <i class="fa fa-angle-right ml-2" aria-hidden="true"></i>
                                </button>
                                <button type="button" disabled style="display: none;" id="btn_sub2"
                                    class="bss-apply-btn">
                                    <i class="fa fa-spinner fa-spin mr-1"></i> Sending...
                                </button>
                            </div>
                        </div>
                    </form>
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
@section('stylecontent')
@endsection
@section('scriptcontent')
    <script>
        $("#careerForm").on('submit', (function(e) { //alert();
            if (e.isDefaultPrevented()) {} else {
                $("#btn_sub1").hide();
                $("#btn_sub2").show();
                e.preventDefault();
                $.ajax({
                    url: '{{ URL::route('career.store') }}', // Url to which the request is send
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
                            //$.NotificationApp.send("Congratulation !", data.message, "top-right", "#937d69", "success");
                            alert('Your Form is Submitted!')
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
                    error: function() {
                        $("#btn_sub1").show();
                        $("#btn_sub2").hide();
                        $.NotificationApp.send("Error !",
                            "Unable to submit application. Please try again.", "top-right",
                            "#937d69", "error");
                    }
                });
            }
        }));
    </script>
    <script type="text/javascript">
        $(function() {
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var minDate = year + '-' + month + '-' + day;

            $('#startdate1').attr('min', minDate);
            $('.startdate2').attr('min', minDate);
            $('.startdate3').attr('min', minDate);
            $('.startdate4').attr('min', minDate);
        });
    </script>
@endsection
