@extends('layouts.app')

@section('title') Contact Us -Bombay Salon | Beauty Salon & Spa in Memphis, TN, GA.  @endsection

@section('metatag')

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content=" Eyebrow Threading, Thread, Wax, Waxing, Bikini Wax, Facial, Henna Tattoo, Hair Henna, Men's Haircut, Men's Hairstyle, Women's Haircut, Women's Hairstyle, Massage, a service provider in following location like Cordova, Southaven, Memphis, Atlanta, Tennesse">
    <meta name="description" content="To Book an Appointment please fill the "Make Reservation now" form or Can directly contact through mail. We offer best service to our customers.">
    <meta name="author" content="">
@endsection

@section('content')

<!-- header close -->

    <!-- subheader -->
    <section id="subheader" class="subh-center" data-stellar-background-ratio=".2">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Concent Form</h1>
                    <h4>ADULT PIERCING CONSENT</h4>
                </div>
            </div>
        </div>
    </section>
    <!-- subheader close -->

    <!-- content begin -->
    <div id="content" class="no-top">



        

    <section class="bg-grey"><div class="container">
            <div class="row">
                <div class="col-md-6 col-md-offset-3 text-center">
                    <h2>Send Us Message</h2>
                    <div class="small-border"></div>
                </div>

                <div class="col-md-8 col-md-offset-2">
                    <form name="contactForm" id='contactForm' class="deform-1" method="post" >
                        @csrf
                         <label for="fname" style="font-weight: 400; text-align: justify;">I acknowledge by signing this Release I have been given the full opportunity to ask any and all
                questions which I might have about obtaining a piercing from <input type="text" id="fname" name="fname">
                (hereinafter known as the “Piercer”) and all my questions have been answered to my full and
                total satisfaction. I acknowledge I have been advised of the matters set forth below and I agree
                as follows: 
                </label><br><br>

                <p style="font-weight: bold;">Please Initial</p>

                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 panel panel-default">
                                        
                    <fieldset class="form-group">
                        <input type="checkbox" class="filled-in" id="" name="" value="">
                        <label for="fname" style="font-weight: 400; text-align: justify;">I am not pregnant or nursing. If I have any condition that might affect the healing of this piercing, I will inform my Piercer.
                        </label>
                    </fieldset>

                    <fieldset class="form-group">
                        <input type="checkbox" class="filled-in" id="" name="" value="">
                        <label for="" style="font-weight: 400;">I do not suffer from medical or skin conditions such as, but not limited to: keloid or
                        hypertrophic scarring, psoriasis at the site of the piercing or any open wounds or lesions at the
                        site of the piercing.
                    </label>
                    </fieldset>

                    <fieldset class="form-group">
                        <input type="checkbox" class="filled-in" id="" name="" value="">
                        <label for="" style="font-weight: 400;">I have advised the Piercer of any allergies to metals, latex gloves, soaps and
                        medications. I acknowledge it is not reasonably possible for the Piercer to determine whether I
                        might have an allergic reaction to the piercing or processes involved in the piercing and further
                        acknowledge that such a reaction is possible.
                        </label>
                    </fieldset>

                    <fieldset class="form-group">
                        <input type="checkbox" class="filled-in" id="" name="" value="">
                        <label for="" style="font-weight: 400;">I have trustfully represented to the Piercer I am over the age of 18 years. I am not
                        under the influence of drugs or alcohol. To my knowledge, I do not have any physical, mental or
                        medical impairment or disability which might affect my well-being as a direct or indirect result of
                        my decision to have a piercing done at this time.
                        </label>
                    </fieldset>

                    <fieldset class="form-group">
                        <input type="checkbox" class="filled-in" id="" name="" value="">
                        <label for="" style="font-weight: 400;">I acknowledge that obtaining this piercing is my choice alone and will result in a
                        permanent change to my appearance, and that no representation has been made to me as to
                        the ability to later restore the skin involved in this piercing to its pre-piercing condition.
                         </label>
                    </fieldset>

                    <fieldset class="form-group">
                        <input type="checkbox" class="filled-in" id="" name="" value="">
                        <label for="" style="font-weight: 400;">I acknowledge infection is always possible as a result of obtaining a piercing. I have
                        aftercare instructions and I agree to follow all of them while my piercing is healing.</label>
                    </fieldset>

                    <fieldset class="form-group">
                        <input type="checkbox" class="filled-in" id="" name="" value="">
                        <label for="" style="font-weight: 400;">I understand I will be pierced using appropriate instruments and sterilization. </label>
                    </fieldset>
                    <br>

                        <p style="font-size: 15px;">Therefore, I request the Piercer to pierce my <input type="text" id="fname" name="fname"> I understand this type
                        of piercing usually takes <input type="text" id="fname" name="fname"> or longer to heal. I agree to release and
                        forever discharge and hold harmless the Piercer and all employees from any and all claims,
                        damages or legal actions arising from or connected in any way with my piercing, or the
                        procedure and conduct used in my piercing.</p>

                    </form>

                </div>


            </div>
        </div>
    </section>
    <!-- section begin -->
    <section id="section-map" aria-label="section-map" class="no-top no-bottom" style="margin:-9px">
        <iframe src="https://www.google.com/maps/d/embed?mid=1qZUpPmkabhZ1fP5gjQB4sHczQOMtJvRE" width="100%" height="380"></iframe>
    </section>


@endsection

@section('stylecontent')

@endsection

@section('scriptcontent')

    <script>
        $("#contactForm").on('submit',(function(e) { //alert();
            if(e.isDefaultPrevented()){
            }else{
                $("#btn_sub1").hide();
                $("#btn_sub2").show();
                e.preventDefault();
                $.ajax({
                    url:'{{URL::route('contact.store')}}', // Url to which the request is send
                    type: "POST",             // Type of request to be send, called as method
                    data:new FormData(this), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                    contentType: false,       // The content type used when sending data to the server.
                    cache:false,             // To unable request pages to be cached
                    processData:false,        // To send DOMDocument or non processed data file it is set to false
                    success: function(data)   // A function to be called if request succeeds
                    {
                        if(data['status']){
                            $.NotificationApp.send("Congratulation !", data.message, "top-right", "#937d69", "success");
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

@endsection
