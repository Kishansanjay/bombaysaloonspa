@extends('layouts.app')
@section('title') 404 Error-BombaySalonSpa-Memphis TN @endsection
@section('metatag')
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="keywords" content="">
<meta name="description" content="">
<meta name="author" content="">
@endsection
@section('content')
<section class="ls s-py-60 s-py-lg-100 s-py-xl-200 mobile-over error-404 not-found page_404 container-px-lg-90">
   <div class="container-fluid">
      <div class="row text-center">
         <div class="col-12 ">
            <div class="content_404">
               <header class="page-header">
                  <h3>404</h3>
                  <p>
                     Oops, page not found!
                  </p>
               </header>
               <div class="page-content">
                  <p>
                     <a href="{{url('/')}}" class="btn btn-outline-maincolor">back to Homepage</a>
                  </p>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="fw-divider-space hidden-below-lg mt-30"></div>
</section>
@endsection