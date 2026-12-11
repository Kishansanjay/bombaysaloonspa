@extends('layouts.app')
@section('title') Career - Bombay Salon & Spa @endsection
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
                  <a href="{{url('/')}}">Home</a>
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
            <p class="text-center">Bombay Salon & Spa is an equal opportunity employer. We consider applicants for all positions without regard to race, color, religion, creed, gender, national origin, age, sexual orientation, marital or veteran status, disability, or any other protected basis under local, state or federal law.</p>
         </div>
      </div>
   </div>
</section>
<section class="top_mask_add background-contact s-py-70 s-py-lg-100 s-py-xl-160 c-gutter-30">
   <div class="container">
      <div class="row">
         <div class="col-12 animate" data-animation="scaleAppear">
            <h3 class="mt-0 mb-10 text-capitalize" style="color: #aa0315;">Personal Details</h3>
            <form class="contact-form c-mb-20 c-gutter-20" name="careerForm" id="careerForm" method="POST">
               @csrf
               <div class="row">
                  <div class="col-sm-6">
                     <p class="name career" >Vacancy</p>
                     <div class="form-group">
                        <input type="text" name="VacancyName" id="VacancyName" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career" >First Name :</p>
                     <div class="form-group">
                        <input type="text" name="fname" id="fname" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">Last Name :</p>
                     <div class="form-group">
                        <input type="text" name="lname" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">City :</p>
                     <div class="form-group">
                        <input type="tel" name="city" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">State :</p>
                     <div class="form-group">
                        <input type="tel" name="state" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">Zip :</p>
                     <div class="form-group">
                        <input type="tel" name="zipcode" class="form-control" placeholder="">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-4">
                     <p class="name career">Contact Person :</p>
                     <div class="form-group">
                        <input type="text" name="homephone" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">Email :</p>
                     <div class="form-group">
                        <input type="email" name="contactinfo" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">Contact No :</p>
                     <div class="form-group">
                        <input type="phone" name="email" class="form-control" placeholder="">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-12">
                     <p class="name career">Address :</p>
                     <div class="form-group">
                        <textarea rows="4" cols="45" name="address" class="form-control" placeholder=""></textarea>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-12">
                     <p class="name career">What position are you applying for :</p>
                     <div class="form-group">
                        <input type="text" name="position" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <p class="name career">Why have you chosen to apply at Bombay Salon & Spa?</p>
                     <div class="form-group">
                        <input type="text" name="whychoose" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <p class="name career">Why do you feel you would be an asset to?</p>
                     <div class="form-group">
                        <input type="text" name="feelasset" class="form-control" placeholder="">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-4">
                     <p class="name career">Are you a licensed cosmetologist/barber? : </p>
                     <div class="form-group">
                        <input type="text" name="barber" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career"> licensed no. : </p>
                     <div class="form-group">
                        <input type="text" name="barber2" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">State : </p>
                     <div class="form-group">
                        <input type="text" name="barberstate" class="form-control" placeholder="">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-4">
                     <p class="name career">If so have you attended advance training? : </p>
                     <div class="form-group">
                        <input type="text" name="advancetraining" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-8">
                     <p class="name career">Please list any advanced training  : </p>
                     <div class="form-group">
                        <input type="text" name="listadvancetrain" class="form-control" placeholder="">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-8">
                     <p class="name career">Have you held any leadership positions? I.e. school, employment, clubs etc. If yes, briefly describe : </p>
                     <div class="form-group">
                        <input type="text" name="leaderposition" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">What are some of your goals?</p>
                     <div class="form-group">
                        <input type="text" name="goal" class="form-control" placeholder="">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-12">
                     <p class="name career">If you were able to qualify for this opportunity, would any of the below be a problem and why? Scheduled hours once we have decided your schedule?</p>
                     <div class="form-group">
                        <input type="text" name="opportunity" class="form-control" placeholder="">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-4">
                     <p class="name career">Working weekends :</p>
                     <div class="form-group">
                        <input type="text" name="weekend" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">Working evenings :</p>
                     <div class="form-group">
                        <input type="text" name="evening" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">Show up to work on time?</p>
                     <div class="form-group">
                        <input type="text" name="workontime" class="form-control" placeholder="">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-4">
                     <p class="name career">Training classes outside of working hours? :</p>
                     <div class="form-group">
                        <input type="text" name="classesoutside" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">Providing own model for classes? :</p>
                     <div class="form-group">
                        <input type="text" name="ownmodel" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <p class="name career">Standing on feet?</p>
                     <div class="form-group">
                        <input type="text" name="Standing" class="form-control" placeholder="">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-12">
                     <p class="name career">If licensed, of the services we offer which do you not feel qualified to perform? :</p>
                     <div class="form-group">
                        <input type="text" name="qualifiedperform" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">What do you consider your strongest points? :</p>
                     <div class="form-group">
                        <input type="text" name="strongestpoint" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">What do you consider your weakest points?</p>
                     <div class="form-group">
                        <input type="text" name="weakestpoint" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">What method of transportation will you use to get to?</p>
                     <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <p class="name career">Education </p>
                     <div class="form-group">
                        <input type="text" name="transportation" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">High School : </p>
                     <div class="form-group">
                        <input type="text" name="Education" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career"># of years attended</p>
                     <div class="form-group">
                        <input type="text" name="highschoolyear" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">Graduate : </p>
                     <div class="form-group">
                        <input type="text" name="Graduate" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">What Year</p>
                     <div class="form-group">
                        <input type="text" name="Graduateyear" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <p class="name career">Name of Cosmetology/Barber School attended :</p>
                     <div class="form-group">
                        <input type="text" name="Barberschool" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">Graduate?</p>
                     <div class="form-group">
                        <input type="text" name="passgraduate" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">If Yes, Month/Year?</p>
                     <div class="form-group">
                        <input type="text" name="passgraduatemyear" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <p class="name career">If Not?</p>
                     <div class="form-group">
                        <input type="text" name="passgraduateifnot" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <p class="name career">College/trade/other :</p>
                     <div class="form-group">
                        <input type="text" name="Collegetradeother" class="form-control" placeholder="">
                     </div>
                  </div>
               </div>
               <h3 class="mt-0 mb-10 text-capitalize" style="color: #aa0315;">EMPLOYMENT HISTORY STARTING WITH THE LAST ONE FIRST</h3>
               <div class="row">
                  <div class="col-sm-6">
                     <p class="name career">Business Name</p>
                     <div class="form-group">
                        <input type="text" name="Business" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">Address</p>
                     <div class="form-group">
                        <input type="text" name="BAddress" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">Dates employed From</p>
                     <div class="form-group">
                        <input type="text" name="startemployed" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">Dates employed to</p>
                     <div class="form-group">
                        <input type="text" name="endemployed" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">Supervisors Name </p>
                     <div class="form-group">
                        <input type="text" name="Supervisorsname" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">Job Title</p>
                     <div class="form-group">
                        <input type="text" name="jobtitle" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <p class="name career">Final Rate to Pay </p>
                     <div class="form-group">
                        <input type="text" name="finalrate" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <p class="name career">Responsibilities </p>
                     <div class="form-group">
                        <input type="text" name="Responsibilitie" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <p class="name career">Reason for leaving </p>
                     <div class="form-group">
                        <input type="text" name="reasonforleaving" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">Are you employed now?</p>
                     <div class="form-group">
                        <input type="text" name="employednow" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <p class="name career">If yes can we contact your employer?</p>
                     <div class="form-group">
                        <input type="text" name="contactemployer" class="form-control" placeholder="">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <p class="name career">References not related to you that you have known for 1 year.(Name, Phone, Business Years known)</p>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group">
                        <input type="text" name="References1" class="form-control" placeholder="1">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group">
                        <input type="text" name="References2" class="form-control" placeholder="2">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <div class="form-group">
                        <input type="text" name="References3" class="form-control" placeholder="3">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-sm-12">
                     <p class="name career text-justify"><b>I certify that the facts contained in this application are true and complete to the best of my knowledge and understand that, if employed, falsified statements on this application could be grounds for dismissal. I authorize investigation of all statements and agree references listed above may give any information regarding my fitness for employment. I release all parties from all liability for any damage that may result from furnishing this information.</b></p>
                  </div>
                  <div class="col-sm-6">
                     <div class="form-group">
                        <input type="file" name="signature" class="form-control" placeholder="3">
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <div class="form-group">
                        <input type="date" id="startdate1" name="date" class="form-control" placeholder="3">
                     </div>
                  </div>
                  <div class="col-sm-12">
                     <div class="fw-divider-space hidden-below-lg mt-60"></div>
                     <div class="form-group">
                        <button type="submit" class="btn btn-outline-maincolor"  id="btn_sub1">Submit</button>
                        <button type="button" disabled="" style="display: none;" id="btn_sub2">
                        <i class="fa fa-spinner fa-spin"></i>
                        Sending....
                        </button>
                     </div>
                  </div>
               </div>
         </div>
         </form>
      </div>
   </div>
   </div>
</section>
</section>
<section class="ls footer-gallery c-gutter-0 container-px-0">
   <div class="container-fluid">
      <div class="row">
         <div class="col-sm-12 text-center">
            <div class="owl-carousel small-gallery-carousel" data-margin="0" data-responsive-lg="8" data-responsive-md="4" data-responsive-sm="3" data-responsive-xs="2" data-nav="true" data-loop="true">
               <a href="{{asset('web_site/images/square/01.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/01.webp')}}" alt="Waxing">
               </a>
               <a href="{{asset('web_site/images/square/02.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/02.webp')}}" alt="Threading">
               </a>
               <a href="{{asset('web_site/images/square/03.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/03.webp')}}" alt="Facial">
               </a>
               <a href="{{asset('web_site/images/square/04.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/04.webp')}}" alt="Hairstyle">
               </a>
               <a href="{{asset('web_site/images/square/05.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/05.webp')}}" alt="skin care">
               </a>
               <a href="{{asset('web_site/images/square/06.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/06.webp')}}" alt="Facial">
               </a>
               <a href="{{asset('web_site/images/square/07.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/07.webp')}}" alt="heena">
               </a>
               <a href="{{asset('web_site/images/square/08.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/08.webp')}}" alt="Eyebrow">
               </a>
               <a href="{{asset('web_site/images/square/09.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/09.webp')}}" alt="eyelashes">
               </a>
               <a href="{{asset('web_site/images/square/10.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/10.webp')}}" alt="Waxing">
               </a>
               <a href="{{asset('web_site/images/square/11.webp')}}" class="photoswipe-link" data-width="800" data-height="800">
               <img src="{{asset('web_site/images/square/11.webp')}}" alt="Threading">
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
   $("#careerForm").on('submit',(function(e) { //alert();
       if(e.isDefaultPrevented()){
       }else{
           $("#btn_sub1").hide();
           $("#btn_sub2").show();
           e.preventDefault();
           $.ajax({
               url:'{{URL::route('career.store')}}', // Url to which the request is send
               type: "POST",             // Type of request to be send, called as method
               data:new FormData(this), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
               contentType: false,       // The content type used when sending data to the server.
               cache:false,             // To unable request pages to be cached
               processData:false,        // To send DOMDocument or non processed data file it is set to false
               success: function(data)   // A function to be called if request succeeds
               {
                   if(data['status']){
                       //$.NotificationApp.send("Congratulation !", data.message, "top-right", "#937d69", "success");
                       alert('Your Form is Submitted!')
                       setTimeout(function () {
                           location.reload();
                       },1000);
                   }else{
                       if(data['statusCode']=='101'){
                           $.NotificationApp.send("Warning !", data.message, "top-right", "#937d69", "warning");
                       }else if(data['statusCode']=='102'){
                           $.NotificationApp.send("Error !", data.message, "top-right", "#937d69", "error");
                       }else{
                           $.NotificationApp.send("Warning !", data.message, "top-right", "#937d69", "warning");
                       }
                   }
                   $("#btn_sub1").show();
                   $("#btn_sub2").hide();
               }
           });
       }
   }));
</script>
<script type="text/javascript">
   $(function(){
     var dtToday = new Date();
     
     var month = dtToday.getMonth() + 1;
     var day = dtToday.getDate();
     var year = dtToday.getFullYear();
     if(month < 10)
         month = '0' + month.toString();
     if(day < 10)
         day = '0' + day.toString();
     
     var minDate= year + '-' + month + '-' + day;
     
     $('#startdate1').attr('min', minDate);
     $('.startdate2').attr('min', minDate);
     $('.startdate3').attr('min', minDate);
     $('.startdate4').attr('min', minDate);
   });
   
</script>
@endsection