@extends('layouts.app')
@section('title') Blog - Bombay Salon & Spa @endsection
@section('metatag')
<!-- Meta Name & Property Starts Here  -->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="Bombay Salon & Spa" />
<meta name="robots" content="index, follow">
<link rel='canonical' href="http://bombaysalonspa.test/blog" />
<meta property="og:url" content="http://bombaysalonspa.test/blog" />
<meta name="title" content="Blog - Bombay Salon & Spa">
<meta property="og:title" content="Blog - Bombay Salon & Spa" />

<!-- Meta Name & Property Ends Here -->

@endsection
@section('content')
<section class="page_title bg-blogs s-overlay ls title-overlay s-py-25" >
   <div class="container">
   <div class="row">
      <div class="fw-divider-space hidden-below-lg mt-130"></div>
      <div class="fw-divider-space hidden-above-lg mt-60"></div>
      <div class="col-md-12 text-center">
         @if(isset($name))
         <h1>{{$name}}</h1>
         @else
         <h1>Blogs</h1>
         @endif
         <ol class="breadcrumb">
            <li class="breadcrumb-item">
               <a href="{{url('/')}}">Home</a>
            </li>
            <li class="breadcrumb-item active">
               Latest From Us
            </li>
         </ol>
      </div>
      <div class="fw-divider-space hidden-below-lg mt-130"></div>
      <div class="fw-divider-space hidden-above-lg mt-60"></div>
   </div>
   </div>
</section>
<section class=" s-pt-70 s-pb-20 s-pb-sm-70 s-py-lg-100 s-pt-xl-160 s-pb-xl-70 c-gutter-5">
   <div class="container">
      <div class="row c-mb-40">
         <main class="col-12">
            <div class="row isotope-wrapper masonry-layout">
               @if(isset($data))
               @foreach($data as $dt)
               <div class="col-md-6">
                  <article class="text-center text-md-left vertical-item post type-post status-publish format-standard">
                     <div class="item-media post-thumbnail">
                        <a href="{{route('blog.detail',['name'=>str_replace(" ","-",$dt->blog_title)])}}">
                        <img src="{{asset('uploads/blog/'.$dt->blog_photo)}}" alt="img" loading="lazy">
                        </a>
                     </div>
                     <div class="item-content">
                        <div class="entry-content">
                           <h3 class="entry-title">
                              <a  rel="bookmark" class="blogtitle" href="{{route('blog.detail',['name'=>str_replace(" ","-",$dt->blog_title)])}}">{{$dt->blog_title}} </a>
                           </h3>
                           <p class="blogdesc">{{substr(strip_tags ($dt->blog_text),0,150)."...."}}</p>
                        </div>
                        <div class="entry-meta">
                           <span>{{date("d",strtotime($dt->blog_date))}}{{date("F",strtotime($dt->blog_date))}}</span>
                           <a  href="{{route('blog.detail',['name'=>str_replace(" ","-",$dt->blog_title)])}}">read more</a>
                        </div>
                     </div>
                  </article>
               </div>
               @endforeach
            </div>
            <div class="row mt-0">
               <div class="fw-divider-space hidden-below-lg mt-60"></div>
               <div class="col-sm-12 d-flex justify-content-center">
                  <nav class="navigation pagination mt-0" role="navigation">
                     <h2 class="screen-reader-text">Posts navigation</h2>
                     <div class="nav-links">
                        {{$data->links()}}
                     </div>
                     @endif
                  </nav>
               </div>
            </div>
         </main>
      </div>
   </div>
</section>
@endsection