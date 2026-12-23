@extends('layouts.app')
@section('title') Hair Cut & Color in Memphis, Southaven, Cordova @endsection
@section('metatag')
<!-- Meta Name & Property Starts Here  -->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="Bombay Salon & Spa" />
<meta name="robots" content="index, follow">
<link rel='canonical' href="http://bombaysalonspa.test/services/hair-service" />
<meta property="og:url" content="http://bombaysalonspa.test/services/hair-service" />
<meta name="title" content="Hair Cut & Color in Memphis, Southaven, Cordova">
<meta property="og:title" content="Hair Cut & Color in Memphis, Southaven, Cordova" />
<meta name="description" content="Need a new look? Get your hair styled at our salon located across Memphis, Southaven, and Cordova. Choose from hair cuts, hair color, and hair treatments.">
<meta property="og:description" content="Need a new look? Get your hair styled at our salon located across Memphis, Southaven, and Cordova. Choose from hair cuts, hair color, and hair treatments." />
<meta name="keywords" content="hair color, hair cut, hair treatment, hair highlights, hair lowlights, keratine treatment, protien treatment">
<meta property="og:image" content="http://bombaysalonspa.test/web_site/images/home/hair_thumb.webp" />
<meta property="og:image:secure_url" content="http://bombaysalonspa.test/web_site/images/home/hair_thumb.webp" />
<meta property="og:image:width" content="600">
<meta property="og:image:height" content="400">

<!-- Meta Name & Property Ends Here -->

@endsection
@section('schema')
   <script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "BeautySalon",
  "name": "Bombay Salon & Spa",
  "image": "http://bombaysalonspa.test/web_site/images/home/hair_thumb.webp",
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
  ],
  "serviceType": "Hair",
  "url": "http://bombaysalonspa.test/services/hair-service",
  "priceRange": "$15 - $300+"
}
</script>


@endsection
@section('content')
<section class="page_title bg-service-haircut s-overlay ls title-overlay s-py-25">
   <div class="container">
      <div class="row">
         <div class="fw-divider-space hidden-below-lg mt-130"></div>
         <div class="fw-divider-space hidden-above-lg mt-60"></div>
         <div class="col-md-12 text-center">
            <h1>Hair Service Salon</h1>
            <ol class="breadcrumb">
               <li class="breadcrumb-item">
                  <a href="{{url('/')}}">Home</a>
               </li>
               <li class="breadcrumb-item ">
                  Services
               </li>
               <li class="breadcrumb-item active">
                 Hair Service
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
      <div class="col-md-12 text-center">
         <h3><b class="ls-5 ">Want to Make Every Day a Good Hair Day? </b> &nbsp;&nbsp;  <a href="{{url('/')}}#appointment" class="btn btn-outline-maincolor mt-5t css-btn"> Book Now</a></h3><br>
      </div>
      <div class="col-lg-12">
         <div class="vertical-item">
            <div class="item-media">
               <div class="media-image mt-4">
                  <img src="{{asset('web_site/images/home/hair_thumb.webp')}}" width="500" height="600" alt="waxing" loading="lazy">
               </div>
            </div>
            <div class="item-content">
               <h2 class="main-h-s" style="font-size:22px"><b>HAIRCUTS, HAIRSTYLES, AND HAIR CARE <br>ALL UNDER ONE UMBRELLA AT BOMBAY SALON & SPA</b></h2>
               <p class="text-justify services">Get ready to flaunt your best hair days with Bombay salon & spa. Our hairdressers believe that face cut decides everything. They will cut, style, color and nourish your hair based on your face cut and of course personal choices and recent hair cut and <a class="services-i" href="http://bombaysalonspa.test/blog/best-winter-hair-color-to-try-this-christmas">hair colors</a> trends too. Providing full hair care service that includes hair cut, hair styling,and hair care has been our priority since day one. Our experts will help you decide whether you should go with <b>classic layers cut, blow-dried, short hairstyles, bob cut, full highlights, straightening, protein treatment, keratin treatment</b>,and many more from a wide range of options.
               <br><br>Keep reading to learn more about our Hair Cut and Hair Service Services in Memphis and how they can make your good hair day an Instagram picture worthy </p>

            </div>
         </div>
      </div>
      <div class="col-lg-12 css-style">
         <div class="row mt-10">
            <div class="col-md-8">
               <h3>WHY DOES HAIR NEED PROTEIN?</h3>
               <ul class="list1">
                  <li>We all have many questions when it comes to our hair health we often abuse it by using harsh chemical products and not giving attention to hair care and <a href="http://bombaysalonspa.test/services/skin-care" class="services-i">skin care.</a> Does my hair need protein? Does it help in hair growth? Is a hair spa a repair solution for damaged hair? An interesting fact, your hair is made out of protein. Keratin is a type of protein that holds the most amount (well almost 85% ).keratin helps to lock in the moisture your hair needs.</li>
                  <li>Your hair needs to strike a balance between moisture and protein to maintain a good hair growth cycle</li>
                  <li>If you notice the structure and texture of your hair have changed, it has become thinner, oily ,or sticky it means your hair lacks protein. even in <a href="http://bombaysalonspa.test/services/threading" class="services-i">eyebrows</a> and <a href="{{URL::route('eyelashes.view')}}" class="services-i">eyelashes</a> too luckily there are treatments that can save your hair one such treatment is a protein treatment.at Bombay Salon & Spa, Memphis we use products that  are rich in proteins to give your hair bounce, smoothness, and manageability</li>
                  <li>Natural hair solutions and hair protein treatments, in general, will help to restore and strengthen natural hair strands by elevating the nutrients and proteins in the hair. Your hair will stay in its best condition. </li>
               </ul>
            </div>
            <div class="col-md-4">
               <img src="{{asset('web_site/images/services/hair-1.webp')}}" loading="lazy">
            </div>
         </div>
         <div class="row mt-60">
            <div class="col-md-4">
               <img src="{{asset('web_site/images/services/hair-2.webp')}}" loading="lazy">
            </div>
            <div class="col-md-8 mt-25">
               <h3>WHAT IS THE DIFFERENCE BETWEEN PROTEIN TREATMENT AND KERATIN TREATMENT?</h3>
               <ul class="list1">
                  <li> <a href="http://bombaysalonspa.test/blog/keratin-hair-treatment-at-memphis-exclusively-at-bombay-salon-&-spa" class="services-i">Keratin treatment</a> is part of protein treatment, while there are different types of protein treatment such as <b>Cysteine treatment,and Hair Botox, A Deep-Conditioning Protein Treatment. </b></li>
                  <li>In keratin treatment, a certified hair technician builds a level of keratin in your hair that makes your hair shiny, strong frizz-free, and manageable. Curly and wavy hair can become straight using this treatment. It basically reforms the keratin bond inside the hair fiber and keeps it protected from pollution and chemicals.</li>
                 
               </ul>
            </div>
         </div>

         <h3>BEST HAIR CUT SALON NEAR ME</h3>
         <p class="text-justify services"> Want to get rid of frizz, split ends, dandruff ,or need to style your hair? Get a stunning new look that you'll grow fond of with Bombay Salon & Spa. we are offering a vast array of services for all ages men, women ,and children for haircuts,<a href="{{URL::route('heena-and-piercing.view')}}" class="services-i">hair henna,</a> hair styling, <a href="http://bombaysalonspa.test/blog/7-jaw-dropping-full-balayage-highlights-to-try-in-memphis" class="services-i">balayage hair colouring</a> ,and an entire hair care package. book an appointment today and stop refraining from pampering yourself at our extravagant salon!</p>
          <a href="{{url('/')}}#appointment" class="btn btn-outline-maincolor mt-5t css-btn"> Book Now</a>
         
         <h3 class="text-t">Check out our Haircut and Haircare menu</h3>
         <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
               <a class="nav-link" id="tab01" data-toggle="tab" href="#tab01_pane" role="tab" aria-controls="tab01_pane" aria-expanded="true" aria-selected="false">MEMPHIS & SOUTHAVEN Price List</a>
            </li>
         </ul>
         <div class="tab-content">
            <div class="tab-pane fade in" id="tab01_pane" role="tabpanel" aria-labelledby="tab01">
               <p>
               <div class="col-md-12" style="columns: 2">
                  @foreach(\App\Helper\Helper::gethairservice() as $st)
                  <div class="sub-item-service">
                     <div class="c1">{{$st->title}}</div>
                     <div class="c2"></div>
                     <div class="c3">{{"$".$st->rate.' '.$st->suffix}}</div>
                  </div>
                  @endforeach
               </div>
               </p>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection