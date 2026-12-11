<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title>Customer Agreement</title>
    <style type="text/css">
        <!--
        .style1 {
            font-size: 28px;
            font-weight: bold;
        }
        .style2{
            font-size:18px;
            font-weight: bold;
        }
        .cusDtl td{
            padding:10px;
        }
        .style3 {
            font-size: 18;
            font-weight: bold;
        }
        .style4 {font-size: 18}
        -->
        @media print {
            .pagebreak {display: block;page-break-after: always;}
        }
    </style>
</head>

<body>
<div align="center">
    <div class="mainDiv">
        <table width="100%" border="0" cellspacing="0">
            <tr>
                <td height="185" valign="top"><div align="center"><img src="{{ asset('web_site/images/bombaysalon.png') }}" height="150"/></div></td>
            </tr>
            <tr>
                <td height="69" valign="top"><div align="center" class="style1 style1">AGREEMENT</div></td>
            </tr>
            <tr>
                <td height="37" valign="top"><span class="style2">Customer Sign In Details: </span></td>
            </tr>
            <tr>
                <td height="82" valign="top"><table width="100%" border="1" cellpadding="0" cellspacing="0" class="cusDtl">
                        <tr>
                            <td width="26%"><strong>Name</strong></td>
                            <td width="18%"><strong>Mobile No.</strong> </td>
                            <td width="15%"><strong>Stylist</strong></td>
                            <td width="23%"><strong>Store</strong></td>
                            <td width="18%"><strong>Date</strong></td>
                        </tr>
                        <tr>
                            @if(isset($data))
                            <td>{{$data->name.' '.$data->lname}}</td>
                            <td>{{$data->phone_number}}</td>
                            <td>{{$data->stylist}}</td>
                            <td>{{$data->store}}</td>
                            <td>{{$data->res_date}}</td>
                            @endif
                        </tr>
                    </table></td>
            </tr>
            <tr>
                <td>
                    &nbsp;<table width="100%" border="1" cellspacing="0" class="cusDtl">
                        <tr>
                            <td width="12%"><span class="style4"><strong>Services</strong></span></td>
                            <td width="15%" class="text-center">
                              @if(isset($data))
 @foreach(json_decode($data->new_services, true) as $st)
                                                      <?php
                            $stname = \App\Helper\Helper::getServicesName($st);
                            if(count($stname)>0){
                                echo $stname[0]->title." ,";        
                            } 
                        ?>
                                                    @endforeach
                                                    @endif
                            </td>
                        </tr>
                    </table>

                </td>
            </tr>
            <tr>
                <td height="77" valign="middle"><div align="center"><strong>Service Terms &amp; Conditions </strong></div></td>
            </tr>
            <tr>
                <td height="2348">&nbsp;
                    <h2>Bombay Salon and Spa</h2>
                    <p>Thank you for using our products and services.</p>
                    <p>Our services are very diverse, so additional terms or product requirements (such as age requirements) may apply. Additional terms will be available with the relevant services, and those additional terms become part of your agreement with us if you use those services by us. </p>
                    <p>You must follow any policies made available to you with our services. We may suspend or stop providing our services to you if you do not comply with our terms or policies. </p>
                    <p>In connection with your use of our services, we may send you service announcements, messages, and other information. You may opt out of some of those communications. </p>
                    <p>When you upload, store, send or receive content to or through our services, such as pictures, you give the salon complete access of these pictures to be able to use them for promotion, and publicly display them. </p>
                    <p>We are constantly changing and improving our services. We may add or remove services or features, and we may suspend or stop a service all together. </p>
                    <p>To the extent permitted by law, the total liability of Bombay Salon and Spa, and its distributors, and employees, for any claims under these terms, including implied warranties, is limited to the amount you paid us to use get/use said service(s). In all cases, Bombay Salon and Spa, and its suppliers and distributors, and employees, will not be liable for any loss or damage that is not reasonably foreseeable. </p>
                    <span class="pagebreak"></span>
                    <h2>Henna Terms & Conditions: </h2>
                    <p>Henna is a natural dye made from a plant, mixed with water, tea, coffee, or lemon juice, and is applied directly to the skin. It will stain the skin for a number of days, but is not permanent. It will, however, permanently stain clothing, if it comes into contact before dying.</p>
                    <p>An allergic reaction is possible, but is not common. We do NOT use black henna without permission of the customer. </p>

                    <h2>Waxing/Threading Terms and conditions: </h2>
                    <p>Waxing certain areas can be uncomfortable. We attempt to minimize the discomfort by waxing with a professional technique.</p>

                    <p>You HAVE to let the employee who will be preforming said waxing/threading know ahead of the procedure if you are taking or have taken the following: Accutane, Retin-A, Tretinoin, Renova, Acne Medication, or any medication.</p>

                    <p>You HAVE to let the employee who will be preforming said waxing/threading know ahead of the procedure if you are allergic to certain things. </p>
                    <p>Possible complications of waxing that you are agreeing to: sensitive skin can burn from waxing procedures. Accutane or Retin-A or Tretinoin are drying to the skin, therefore, waxing may lead to removal of the skin, and cause scarring. Waxing over sunburned skin or very tanned skin may lead to the removal of skin, which may lead to scarring. Diabetics have a very hard time healing when a wound or lesion occurs to the skin, as the immune system is unable to function fully to fighting bacteria. Allergies to any of the product and ingredients used in waxing may cause severe allergic reaction(s). I, as the client, am agreeing to the possible risks, but not limited to: allergic reaction, irritation, burning, redness, scarring, soreness, etc. </p>

                    <h2>Eyelash Extension Terms and Conditions: </h2>
                    <p>I, as the client, am agreeing to the possible risks/terms, but not limited to: an allergic reaction caused by the adhesive tapes, glue, and gel pads.</p>

                    <p>I, as the client, am agreeing to the possible risks/terms, but not limited to: a reaction to the materials due to chemotherapy medication.</p>

                    <p>I, as the client, am agreeing to the possible risks/terms, but not limited to: the eyelash extensions not lasting due to thyroid medication.</p>

                    <p>I, as the client, am agreeing to the possible risks/terms, but not limited to: my eyes becoming sensitive due to the eyelash extensions and materials.</p>

                    <p>I, as the client, am agreeing to the possible risks/terms, but not limited to: that if I wear contact lens, the contact lens may cause corneal abrasion or scratching due to the eyelash extension glue.</p>

                    <p>I, as the client, am agreeing to the possible risks/terms, but not limited to: contact lens MUST be taken out prior to eyelash extension procedures.</p>

                    <p>I, as the client, am agreeing to the possible risks/terms, but not limited to: Natural oils can break down the adhesives used to bond the eyelash extensions causing them to fall out early.</p>

                    <p>I, as the client, am agreeing to notify the employee who will be doing said service if I have had chemotherapy in the last 6 months, Lasik surgery, or blepharoplasty, on thyroid medication, or chemotherapy medication.</p>

                    <p>I, as the client, am agreeing to not getting eyelash extensions if I have gotten Lasik surgery within 4 months {must wait 4 weeks post-op exam for medical consent}.</p>

                    <p>I, as the client, am agreeing to not getting eyelash extensions if I have gotten blepharoplasty {must wait 6 months post-op for medical consent}.</p>
                    <span class="pagebreak"></span>
                    <h2 style="margin-top:5px;margin-bottom:5px;">I agree to the following: </h2>
                    <p>I understand there are many risks associated with having artificial eyelashes applied to and/or removed from my natural eyelashes.</p>

                    <p>I understand that the eyelash extensions will be applied to the natural lash as determined by the technician so as not create excessive weight on the natural eyelash thereby preserving the health, growth, and natural look of the client's natural eyelashes.</p>

                    <p>I understand as part of the procedure eye irritation, pain, itching, discomfort, and in rare cases, eye infection may occur.</p>

                    <p>I understand and agree that if I experience any of these issued with my lashes, that I will contact my technician, and have the lashes removed immediately and consult a physician at my own expensive.</p>

                    <p>I understand that even though the technician may apply and remove the eyelashes properly, those adhesive materials may become dislodged during or after the procedure, which may irritate my eyes or require further follow up care.</p>

                    <p>I understand and agree to the following after care instructions provided by my technician. Failure to follow the aftercare instructions can cause the eyelash extensions to fall out.</p>

                    <p>I understand that in order to get eyelash extensions, I must keep my eyes closed for duration of 60-100 minutes during the procedure. I also understand that I will be in a reclined position for that duration as well. Any medical conditions that might be aggravated by lying still for a prolonged period of time may mean I will not be able to have the procedure preformed on my eyes.</p>

                    <p>If I am under the age of 18, then I cannot get this service done without parent(s) or guardian consent. </p>

                    <h2 style="margin-top:5px;margin-bottom:5px;">Eyebrow/Eyelash Tinting Terms and Conditions: </h2>
                    <p>I will notify my technician if I have ever had an allergic reaction to hair color. </p>
                    <h2 style="margin-top:5px;margin-bottom:5px;">I agree and understand to the following: </h2>

                    <p>I understand that tinting lashes or brows has risk of irritation to the orbital eye, including the eye itself, and could result in stinging, burning, blurry vision, and potentially blindness should the tint enter my eye.</p>

                    <p>I understand that if the tinting agent, developer, or mixture of both accidentally come in contact with my eye, my eye will be flushed out with water and medical attention may be required at my own cost.</p>

                    <p>I understand that there may be some residual dark staining left on the skin following the tinting process of my lashes, brows, or both. This will fade and go away in a short time.</p>

                    <p>I understand that, while every attempt will be made to provide me with my chosen color, and everyone's hair absorbs color differently and my final results may not be the color I initially wanted.</p>

                    <p>I understand that over the course of days/weeks, the tint will gradually lighten and fade. Re-tinting will be required to keep the new color fresh. Most clients need to re-tint every 1-2 week(s). </p>

                    <p>I understand the procedure and its possible risks, and will not hold the technician, or Bombay Salon and Spa responsible for any conditions that were present after getting a tint done. </p>
                    <p>I understand to let the employee who will be preforming said tinting know ahead of the procedure if you are taking or have taken the following: Accutane, Retin-A, Tretinoin, Renova, Acne Medication, or any medication. </p>
                    <p>By agreeing to this, I will not hold Bombay Salon and Spa, or their employees responsible for any conditions/risks/outcomes due to any of their services. I further agree to hold Bombay Salon and Spa harmless from all or any claims which are brought by me or minor. </p>
                    <p>&nbsp;</p>
                    <p>&nbsp;</p></td>
            </tr>
            <tr>
                <td><table width="100%" border="0" cellspacing="0">
                        <tr>
                            <td width="50%">&nbsp;</td>
                            <td width="50%">&nbsp;<div class="sign">&nbsp; <img src="@if(isset($data)){{$data->signature}}@endif" height="75"></div></td>
                        </tr>
                    </table></td>
            </tr>
            <tr>
                <td><table width="99%" border="0" cellspacing="0">
                        <tr>
                            <td width="50%" valign="bottom"><div align="left">Thank you for choosing Bombay Salon and Spa.<br />
                                    <strong>We appreciate your business!</strong></div></td>
                            <td width="50%" valign="bottom"><span class="style4"></span>
                                <div align="right" class="style3">
                                      @if(isset($data))
                                    <p>{{$data->name.' '.$data->lname}}</p>
                                    <p>{{$data->phone_number}}</p>
                                     @endif
                                </div></td>
                        </tr>
                    </table></td>
            </tr>

            <tr>
                <td>&nbsp;</td>
            </tr>
        </table>

    </div>
</div>
</body>
</html>
<script>
     window.print();
    // setTimeout(function(){ window.close();}, 1000);
</script>
<style>

    p{
        margin-top:7px !important;
        margin-bottom:7px !important;
        text-align: justify;
        text-justify: inter-word;
    }
    .sign{
        border-bottom:2px solid #000000;
    }
    .mainDiv{
        border:0px solid #000000;
        width:760px;
        padding:25px 15px 0px 15px;
    }
</style>
