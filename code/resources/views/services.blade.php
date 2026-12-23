@extends('layouts.app')
@section('title') Salon Services in Memphis, Southaven, Cordova @endsection
@section('metatag')
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Meta Name & Property Starts Here  -->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="Bombay Salon & Spa" />
<meta name="robots" content="index, follow">
<link rel='canonical' href="http://bombaysalonspa.test/services" />
<meta property="og:url" content="http://bombaysalonspa.test/services" />
<meta name="title" content="Salon Services in Memphis, Southaven, Cordova">
<meta property="og:title" content="Salon Services in Memphis, Southaven, Cordova" />
<meta name="description" content="Bombay Salon & Spa offer the best beauty salon services in Memphis, Cordova and Southaven. Visit our salon and experience it for yourself.">
<meta property="og:description" content="Bombay Salon & Spa offer the best beauty salon services in Memphis, Cordova and Southaven. Visit our salon and experience it for yourself." />
<meta name="keywords" content="beauty salon services, salon services, beauty salon services in memphis, beauty salon services in cordova, beauty salon services in southaven">
<meta property="og:image" content="http://bombaysalonspa.test/web_site/images/services/threading.webp" />
<meta property="og:image:secure_url" content="http://bombaysalonspa.test/web_site/images/services/threading.webp" />
<meta property="og:image:width" content="600">
<meta property="og:image:height" content="400">

<!-- Meta Name & Property Ends Here -->

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Beauty Salon",
    "name": "Our Beauty Services",
    "provider": {
      "@type": "BeautySalon",
      "name": "Bombay Salon & Spa",
      "areaServed": "Memphis, Cordova, Southaven",
      "address": [
        {
            "@type": "PostalAddress",
            "name": "Bombay Salon & Spa",
            "streetAddress": "1347 N Germantown Pkwy",
            "addressLocality": "Cordova",
            "postalCode": "38016",
            "addressRegion": "Tennessee",
            "addressCountry": "United States",
            "telephone": "+19017567078",
            "sameAs": "https://maps.app.goo.gl/J6yqSKc8qRPD6J6k9"
          },
          {
            "@type": "PostalAddress",
            "name": "Bombay Salon & Spa",
            "streetAddress": "2711 S Perkins Rd",
            "addressLocality": "Memphis",
            "postalCode": "38118",
            "addressRegion": "Tennessee",
            "addressCountry": "United States",
            "telephone": "+19013635577",
            "sameAs": "https://maps.app.goo.gl/hGowPYB5K53D2QGD7"
          },
          {
              "@type": "PostalAddress",
              "name": "Bombay Salon & Spa",
              "streetAddress": "7075 Malco Blvd #111",
              "addressLocality": "Southaven",
              "postalCode": "38671",
              "addressRegion": "Mississippi",
              "addressCountry": "United States",
              "telephone": "+16625105360",
              "sameAs": "https://maps.app.goo.gl/BiQB4quag4sfffZcA"
            },
            {
              "@type": "PostalAddress",
              "name": "Bombay Salon & Spa",
              "streetAddress": "3810 Hacks Cross Rd",
              "addressLocality": "Memphis",
              "postalCode": "38125",
              "addressRegion": "Tennessee",
              "addressCountry": "United States",
              "telephone": "+19017372123",
              "sameAs": "https://maps.app.goo.gl/Lj2Gudfy4pTnhaXRA"
            }
      ]
    },
    "offers": [
      {
        "@type": "Offer",
        "serviceType": "Threading"
      },
      {
        "@type": "Offer",
        "serviceType": "Waxing"
      },
      {
        "@type": "Offer",
        "serviceType": "Facial"
      },
      {
        "@type": "Offer",
        "serviceType": "Hair"
      },
      {
        "@type": "Offer",
        "serviceType": "Henna Tatto & Piercing"
      },
      {
        "@type": "Offer",
        "serviceType": "Lashes and Brows"
      }
    ]
  }
  </script>
  

@endsection
@section('content')
<section class="page_title bg-service s-overlay ls title-overlay s-py-25" >
   <div class="container">
      <div class="row">
         <div class="fw-divider-space hidden-below-lg mt-130"></div>
         <div class="fw-divider-space hidden-above-lg mt-60"></div>
         <div class="col-md-12 text-center">
            <h1>Our Services</h1>
            <ol class="breadcrumb">
               <li class="breadcrumb-item">
                  <a href="{{url('/')}}">Home</a>
               </li>
               <li class="breadcrumb-item active">
                  Our Services
               </li>
            </ol>
         </div>
         <div class="fw-divider-space hidden-below-lg mt-130"></div>
         <div class="fw-divider-space hidden-above-lg mt-60"></div>
      </div>
   </div>
</section>
<section class="ls service s-pt-70 s-pb-20 s-pb-sm-60 s-py-lg-100 s-pt-xl-160 s-pb-xl-100 c-mb-60">
   <div class="container">
      <div class="row">
         <div class="col-lg-12" id="threading">
            <div class="vertical-item">
               <div class="item-media">
                  <div class="media-image">
                     <img src="{{asset('web_site/images/services/threading.webp')}}" width="500" height="600" alt="threading" loading="lazy">
                  </div>
                  <div class="media-links">
                     <a class="abs-link" title="" href="#"></a>
                  </div>
               </div>
               <div class="item-content">
                  <h3>
                     <a href="#"><span>Threading</span></a>
                  </h3>
                  <p class="text-justify services">Threading is an ancient technique of hair removal, believed to originate in India or in Middle East. The history of this technique is hard to trace; many people have also found its origin in China. Eyebrow Threading method is widespread, and is now gaining its popularity is the Western countries. It is the most precise form of hair removal, which is common in both women and men.<br>Without using and applying any chemicals to the skin, a simple cotton thread is used to remove unwanted hair. A thread is twisted in a loop few times, and rolled over the surface of the skin, resulting in the removal of hair at the follicle level. Since there is no chemical involved, most dermatologists recommend threading for Retin-A and Accutane users; it is also beneficial for people with sensitive skin. The procedure for threading eyebrows takes approximately 5 to 10 minutes.</p>
                  <a class="btn btn-maincolor" href="{{URL::route('threading.view')}}">Read More</a>
               </div>
            </div>
         </div>
         <div class="col-lg-12" id="waxing">
            <div class="vertical-item">
               <div class="item-media">
                  <div class="media-image">
                     <img src="{{asset('web_site/images/services/waxing.webp')}}" width="500" height="600" alt="waxing" loading="lazy">
                  </div>
                  <div class="media-links">
                     <a class="abs-link" title="" href="#"></a>
                  </div>
               </div>
               <div class="item-content">
                  <h3>
                     <a href="#"><span>Waxing</span></a>
                  </h3>
                  <p class="text-justify services">
                     Bombay Salon, offer clients organic waxing solutions. We provide waxing for all of your hair removal needs!It is the longest-lasting temporary hair removal technique available. Hair to be removed must be at least ¼ inch in length. When the wax is applied on the skin, it enters the follicle allowing the hair to be pulled out from the roots. Hair normally grows back in 3 to 6 weeks, although some people will start to see regrowth in only a week due to some of their hair being on a different human hair growth cycle.We take pride in being the area store to offer an authentic Brazilian waxing experience.<br>Strip-less wax (as opposed to strip wax), also referred to as hard wax, is applied somewhat thickly and with no cloth or paper strips. The wax then hardens when it cools, thus allowing the easy removal by a therapist without the aid of cloths. This waxing method is very beneficial to people who have Sensitive skin. Strip-less wax does not adhere to the skin as much as strip wax does, thus making it a good option for sensitive skin as finer hairs are more easily removed because the hard wax encapsulates the hair as it hardens. The strip-less waxing method can also be less painful.
                  </p>
                  <a class="btn btn-maincolor" href="{{URL::route('waxing.view')}}">Read More</a>
               </div>
            </div>
         </div>
         <div class="col-lg-12" id="skincare">
            <div class="vertical-item">
               <div class="item-media">
                  <div class="media-image">
                     <img src="{{asset('web_site/images/services/skincare.webp')}}" width="500" height="600" alt="skincare" loading="lazy">
                  </div>
                  <div class="media-links">
                     <a class="abs-link" title="" href="#"></a>
                  </div>
               </div>
               <div class="item-content">
                  <h3>
                     <a href="#"><span>Skin Care</span></a>
                  </h3>
                  <p class="text-justify services">
                     Almost all facials consist of four basic steps: cleansing, exfoliating, extractions, massaging the face and neck, and applying a mask for your specific skin type.
                     Express Facial:
                     (35 minutes) This is a mini facial, ideal for those on the go. Your skin is cleansed, lightly exfoliated and gently massaged. A pore-refining mask is then applied, followed by a veil of light moisturizer.
                     Men’s Skin Fitness (60 minutes):
                     Shaving can create unique problems for a man’s face that may include razor burn, chronic dryness, ingrown hairs, clogged pores, inflammation and occasional acne breakouts. That’s why this all-inclusive treatment is designed to immediately soothe irritated skin, deep clean clogged pores and gently remove dullness as it hydrates and reinforces skin’s natural protective barrier.
                  </p>
                  <a class="btn btn-maincolor" href="{{URL::route('skin-care.view')}}">Read More</a>
               </div>
            </div>
         </div>
         <div class="col-lg-12" id="haircuts">
            <div class="vertical-item">
               <div class="item-media">
                  <div class="media-image">
                     <img src="{{asset('web_site/images/services/hairstyle.webp')}}" width="500" height="600" alt="hairstyle" loading="lazy">
                  </div>
                  <div class="media-links">
                     <a class="abs-link" title="" href="#"></a>
                  </div>
               </div>
               <div class="item-content">
                  <h3>
                     <a href="#"><span>Hair Cuts</span></a>
                  </h3>
                  <p class="text-justify services">
                     Mens Haircut, Womens Haircut, Mens Hairstyle, Womens Hairstyle, Henna Hair Salon in MEMPHIS,TN This professional treatment delivers moisture and nourishes hair for a smooth and sleek deep treatment. Strengthens hair weakened by chemical services, heat styling and environmental effects. Repairs damage with natural plant extracts and oils.
                  </p>
                  <a class="btn btn-maincolor" href="{{URL::route('hair-cut.view')}}">Read More</a>
               </div>
            </div>
         </div>
         <div class="col-lg-12" id="heena">
            <div class="vertical-item">
               <div class="item-media">
                  <div class="media-image">
                     <img src="{{asset('web_site/images/services/heena.webp')}}" width="500" height="600" alt="heena" loading="lazy">
                  </div>
                  <div class="media-links">
                     <a class="abs-link" title="" href="#"></a>
                  </div>
               </div>
               <div class="item-content">
                  <h3>
                     <a href="#"><span>Heena & Piercing</span></a>
                  </h3>
                  <p class="text-justify services">
                     Henna tattoos are non-permanent dying or staining on the top layer of skin using a henna paste. The tattoos are generally an intricate design and brown in color. They will fade in time, about 2-4 weeks.We use completely natural henna which is completely safe for all type of skins.
                  </p>
                  <a class="btn btn-maincolor" href="{{URL::route('heena-and-piercing.view')}}">Read More</a>
               </div>
            </div>
         </div>
         <div class="col-lg-12" id="eyelash">
            <div class="vertical-item">
               <div class="item-media">
                  <div class="media-image">
                     <img src="{{asset('web_site/images/services/eyelash.webp')}}" width="500" height="600" alt="eyelash" loading="lazy">
                  </div>
                  <div class="media-links">
                     <a class="abs-link" title="" href="#"></a>
                  </div>
               </div>
               <div class="item-content">
                  <h3>
                     <a href="#"><span>Eye Lashes</span></a>
                  </h3>
                  <p class="text-justify services">
                     Fake eyelashes are becoming more popular day by day. They can give you an awesome glamorous look without too much effort. Individual eyelashes are guaranteed to last up to two weeks per application depending on how well you take care of them. Otherwise, they can shed off at any given time. You may not need to apply mascara as it may weigh down the lashes and impede eyelash adhesion.If you take proper care of them, they can last you for up to 4 weeks.
                     Strip eyelashes uses latex-based adhesive which allows the strip lashes to stay on for several hours up to a full day.
                     Helpful Hints for Individual/Flare Eyelashes
                     During the first 24 hours after application do not allow your eyes to come in direct contact with water, especially hot water.
                     Sleep on your back to keep your lashes from touching the pillow. The less contact with objects the better.
                  </p>
                  <a class="btn btn-maincolor" href="{{URL::route('eyelashes.view')}}">Read More</a>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
@section('stylecontent')
@endsection
@section('scriptcontent')
@endsection