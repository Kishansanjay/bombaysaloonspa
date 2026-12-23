@extends('layouts.app')
@section('title') Reward & Coupons | Bombay Salon & Spa  @endsection
@section('metatag')
<!-- Meta Name & Property Starts Here  -->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="Bombay Salon & Spa" />
<meta name="robots" content="index, follow">
<link rel='canonical' href="http://bombaysalonspa.test/reward" />
<meta property="og:url" content="http://bombaysalonspa.test/reward" />
<meta name="title" content="Reward & Coupons | Bombay Salon & Spa">
<meta property="og:title" content="Reward & Coupons | Bombay Salon & Spa" />
<meta name="description" content="Earn points on every visit! You are rewarded for every services, products, and gift card/ certificate purchase.">
<meta property="og:description" content="Earn points on every visit! You are rewarded for every services, products, and gift card/ certificate purchase." />

<!-- Meta Name & Property Ends Here -->

@endsection
@section('content')
<section class="page_title bg-reward s-overlay ls title-overlay s-py-25">
   <div class="container">
      <div class="row">
         <div class="fw-divider-space hidden-below-lg mt-130"></div>
         <div class="fw-divider-space hidden-above-lg mt-60"></div>
         <div class="col-md-12 text-center">
            <h1>Rewards & Coupons</h1>
            <ol class="breadcrumb">
               <li class="breadcrumb-item">
                  <a href="{{url('/')}}">Home</a>
               </li>
               <li class="breadcrumb-item active">
                  Rewards & Coupons
               </li>
            </ol>
         </div>
         <div class="fw-divider-space hidden-below-lg mt-130"></div>
         <div class="fw-divider-space hidden-above-lg mt-60"></div>
      </div>
   </div>
</section>
<section class="ls ms quote-section s-py-60 s-pt-lg-110 s-pb-lg-90 s-pt-xl-130 s-pb-xl-110">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="owl-carousel" data-loop="true" data-margin="30" data-nav="true" data-dots="true" data-center="false" data-items="1" data-autoplay="true" data-responsive-xs="1" data-responsive-sm="1" data-responsive-md="1" data-responsive-lg="1">
               <div class="quote-item">
                  <div class="quote__image">
                     <img src="{{asset('web_site/images/square/cash_back_1.webp')}}" alt="" loading="lazy">
                  </div>
                  <blockquote>
                     <footer>
                        <cite>Bombay Salon Reward</cite>
                     </footer>
                     <p>
                        Earning points is easy, and redeeming them for rewards is even easier! Each time you make a purchase or get service, your current points balance will appear on your receipt.
                     </p>
                  </blockquote>
               </div>
               <div class="quote-item">
                  <div class="quote__image">
                     <img src="{{asset('web_site/images/square/cash_back_2.webp')}}" alt="" loading="lazy">
                  </div>
                  <blockquote>
                     <footer>
                        <cite>Bombay Salon Reward<span>Makeup Client</span></cite>
                     </footer>
                     <p>
                        Track the points you’ve earned. You can check your balance by asking a salon member at the front desk, looking at your receipt during checkout.
                     </p>
                  </blockquote>
               </div>
               <div class="quote-item">
                  <div class="quote__image">
                     <img src="{{asset('web_site/images/square/cash_back_3.webp')}}" alt="" loading="lazy">
                  </div>
                  <blockquote>
                     <footer>
                        <cite>Bombay Salon Reward<span>Makeup Client</span></cite>
                     </footer>
                     <p>
                        Collect points for every dollar spent on professional services at our multiple salon location. As a SALON REWARD Member, you’ll get exclusive access to exciting offers, contests and discounts.
                     </p>
                  </blockquote>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<section class="ls s-py-70 s-py-lg-100 s-py-xl-150">
   <div class="container">
      <div class="row">
         <main class="col-lg-12">
            <article>
               <header class="entry-header">
                  <h1 class="entry-title reward">Choose How We Can Thankyou <span class="Business">for your Business</span></h1>
               </header>
               <div class="entry-content">
                  <div class="woocommerce">
                     <div class="woocommerce-MyAccount-content">
                        <table class="woocommerce-MyAccount-downloads shop_table shop_table_responsive">
                           <thead>
                              <tr>
                                 <th class="download-product">
                                    <span class="nobr">Points</span>
                                 </th>
                                 <th class="download-remaining">
                                    <span class="nobr">Services</span>
                                 </th>
                                 <th class="download-expires">
                                    <span class="nobr">Values</span>
                                 </th>
                              </tr>
                           </thead>
                           <tbody>
                              @if(isset($data))
                              @foreach($data as $dt)
                              <tr>
                                 <td>{{$dt->point." Point"}}</td>
                                 <td>
                                    <?php
                                       $stitle = \App\Helper\Helper::getServicesName($dt->service);
                                       if(count($stitle)>0){
                                           echo $stitle[0]->title;
                                       }
                                       ?>
                                 </td>
                                 <td>{{"$".$dt->value}}</td>
                              </tr>
                              @endforeach
                              @endif
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </article>
            <article class="vertical-item  post type-event status-publish format-standard has-post-thumbnail">
               <div class="text-md-left  border-0">
                  <div class="entry-content">
                     <p>
                        Earn points on every visit! You are rewarded for every services, products, and gift card/ certificate purchase. Our New Bombay Reward Program starts from January 1st, 2020. Start accumulating points and redeem it with the given services.
                     </p>
                     <ul class="list1">
                        <li>Every Dollar Spent 100 points.</li>
                        <li>Points may not be redeemed for cash and are non-transferable.</li>
                        <li>May not be valid on other services.</li>
                     </ul>
                  </div>
               </div>
            </article>
         </main>
      </div>
   </div>
   <div class="fw-divider-space hidden-below-lg mt-50"></div>
</section>
@endsection
@section('stylecontent')
@endsection
@section('scriptcontent')
@endsection