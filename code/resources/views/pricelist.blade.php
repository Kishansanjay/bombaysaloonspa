@extends('layouts.app')
@section('title') Our Service Pricelist | Bombay Salon & Spa @endsection
@section('metatag')

<!-- Meta Name & Property Starts Here  -->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="Bombay Salon & Spa" />
<meta name="robots" content="index, follow">
<link rel='canonical' href="http://bombaysalonspa.test/pricelist" />
<meta property="og:url" content="http://bombaysalonspa.test/pricelist" />
<meta name="title" content="Our Service Pricelist | Bombay Salon & Spa">
<meta property="og:title" content="Our Service Pricelist | Bombay Salon & Spa" />
<meta name="description" content="Check out our prices for threading, waxing, henna tattoo, facial, piercing, lashes & brow services at Bombay Salon & Spa.">
<meta property="og:description" content="Check out our prices for threading, waxing, henna tattoo, facial, piercing, lashes & brow services at Bombay Salon & Spa.." />
<meta name="keywords" content="threading price, eyebrow threading price, waxing price, henna tattoo price, facial price, hair cut price, hair color price, piercing price, lash service price, brow service price">

<!-- Meta Name & Property Ends Here -->

@endsection
@section('content')
<section class="page_title s-parallax s-overlay ls title-overlay s-py-25">
   <div class="container">
      <div class="row">
         <div class="fw-divider-space hidden-below-lg mt-130"></div>
         <div class="fw-divider-space hidden-above-lg mt-60"></div>
         <div class="col-md-12 text-center">
            <h1>Pricing</h1>
            <ol class="breadcrumb">
               <li class="breadcrumb-item">
                  <a href="{{url('/')}}">Home</a>
               </li>
               <li class="breadcrumb-item active">
                  Pricing
               </li>
            </ol>
         </div>
         <div class="fw-divider-space hidden-below-lg mt-130"></div>
         <div class="fw-divider-space hidden-above-lg mt-60"></div>
      </div>
   </div>
</section>
<section id="section-services-tab" class="ls s-py-60 s-py-md-70 s-py-lg-100 s-py-xl-160">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="row">
               <div class="col-12">
                  <div class="fw-divider-space hidden-above-lg mt-60"></div>
                  <div class="fw-divider-space hidden-above-lg mt-60"></div>
                  <ul class="nav nav-tabs" role="tablist">
                     <?php $i=1; ?>
                     @if(isset($service))
                     @foreach($service as $sr)
                     @if($i == 1)
                     <li class="nav-item">
                        <a class="nav-link"  data-toggle="tab" href="#tab{{$sr->id}}" role="tab" aria-controls="tab04_pane" aria-expanded="true">{{$sr->title}}</a>
                     </li>
                     @else
                     <li class="nav-item">
                        <a class="nav-link"  data-toggle="tab" href="#tab{{$sr->id}}" role="tab" aria-controls="tab04_pane" aria-expanded="true">{{$sr->title}}</a>
                     </li>
                     @endif      
                     <?php $i++; ?>
                     @endforeach
                     @endif
                  </ul>
                  <div class="tab-content" >
                     @if(isset($service))
                     @foreach($service as $sr)
                     <div class="tab-pane fade show" id="tab{{$sr->id}}">
                        <div class="media">
                           <img src="{{asset('uploads/category/'.$sr->image)}}" alt="Threading" loading="lazy">
                           <div class="media-body">
                              <h5>{{$sr->title}}</h5>
                              <?php echo $sr->description; ?>
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-12">
                              <div class="row">
                                 <div class="col-sm-12">
                                    <hr>
                                 </div>
                                 <div class="row">
                                    @foreach(\App\Helper\Helper::getServicesList($sr->id) as $dt)
                                    <div class="col-md-6">
                                       <div class="sub-item-service">
                                          <div class="c1">{{$dt->title}}</div>
                                          <div class="c2"></div>
                                          <div class="c3">{{"$".$dt->rate.' '.$dt->suffix}}</div>
                                       </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    @endforeach
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="row mt-0">
                           <div class="fw-divider-space hidden-below-lg mt-60"></div>
                           <div class="col-sm-12 d-flex justify-content-center">
                              <div class="">
                                 <a type="button" class="btn btn-maincolor" id="appointment" href="{{url('/#appointment')}}">Make an Appointment</a>
                              </div>
                           </div>
                        </div>
                     </div>
                     @endforeach
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection