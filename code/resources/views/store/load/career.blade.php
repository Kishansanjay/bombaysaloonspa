<style>
    body{
        margin:auto 0;
        text-align:center;
    }
</style>

<div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="myLargeModalLabel">CAREER FORM DETAILS</h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    </div>
    <div class="modal-body">


        <p class="sub-header" style="float: left;">
            @if(isset($data))
                {{$data->fname.' '.$data->lname}}<br>
                {{$data->address}}<br>
                {{$data->city.' '.$data->state}}<br>
                {{$data->zipcode}}
            @endif
        </p>
        <a href="{{ route('careerStrPrint',[$data->id]) }}" target="_blank" style="float: right;" class="btn btn-info waves-effect waves-light"><i class="mdi mdi-printer"></i>Print</a>

            <div class="card-box">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>Applied Position</td>
                            <td>{{$data->position}}</td>
                        </tr>
                        <tr>
                            <td>Applied Date</td>
                            <td><?php echo date('Y-m-d',strtotime($data->currentdate));?></td>
                        </tr>
                        <tr>
                            <td>Reason To choose Salon</td>
                            <td>{{$data->feelasset}}</td>
                        </tr>
                        <tr>
                            <td>Contact Information</td>
                            <td>{{$data->homephone.'-'.$data->otherphone}}<br> {{$data->contactinfo}}</td>
                        </tr>
                        <tr>
                            <td>@if($data->barber != "") Licensed Cosmetologist / Barber : @endif</td>
                            <td>@if($data->barber != "") {{$data->barber}}<br> {{$data->barber2}} {{'-'.$data->barberstate}} @endif</td>
                        </tr>
                        <tr>
                            <td>@if($data->advancetraining != "") Advance Training : @endif</td>
                            <td>@if($data->advancetraining != "") {{$data->advancetraining}}<br> {{$data->listadvancetrain}} @endif</td>
                        </tr>
                        <tr>
                            <td>Leadership</td>
                            <td>{{$data->leaderposition}}</td>
                        </tr>
                        <tr>
                            <td>Goals</td>
                            <td>{{$data->goal}}</td>
                        </tr>
                        <tr>
                            <td><b>Scheduled Problems And Reasons</b></td>
                            <td></td>
                        </tr><tr>
                            <td>Working weekends</td>
                            <td>{{$data->weekend}} @if($data->weekendwhy!= "") {{" - ".$data->weekendwhy}} @endif</td>
                        </tr>
                        <tr>
                            <td>Working evenings</td>
                            <td>{{$data->evening}} @if($data->eveningwhy!= "") {{" - ".$data->eveningwhy}} @endif</td>
                        </tr>
                        <tr>
                            <td>Show up to work on time ?</td>
                            <td>{{$data->workontime}} @if($data->workontimewhy!= "") {{" - ".$data->workontimewhy}} @endif</td>
                        </tr>
                        <tr>
                            <td>Training classes outside of working hours?</td>
                            <td>{{$data->classesoutside}} @if($data->classesoutsidewhy!= "") {{" - ".$data->classesoutsidewhy}} @endif</td>
                        </tr>
                        <tr>
                            <td>Providing own model for classes?</td>
                            <td>{{$data->ownmodel}} @if($data->ownmodelwhy!= "") {{" - ".$data->ownmodelwhy}} @endif</td>
                        </tr>
                        <tr>
                            <td>Standing on feet?</td>
                            <td>{{$data->Standing}} @if($data->Standingwhy!= "") {{" - ".$data->Standingwhy}} @endif</td>
                        </tr>
                        <tr>
                            <td><b>If Licensed, Not feel qualified to perform</b></td>
                            <td>{{$data->qualifiedperform}}</td>
                        </tr>
                        <tr>
                            <td>Storngest Point</td>
                            <td>{{$data->strongestpoint}}</td>
                        </tr>
                        <tr>
                            <td>Weakest Point</td>
                            <td>{{$data->weakestpoint}}</td>
                        </tr>
                        <tr>
                            <td>Transportation Method</td>
                            <td>{{$data->transportation}}</td>
                        </tr>
                        <tr>
                            <td>Education</td>
                            <td>{{$data->Education}}</td>
                        </tr>
                        <tr>
                            <td>High School</td>
                            <td>{{$data->highschool." - ".$data->highschoolyear}}</td>
                        </tr>
                        <tr>
                            <td>Graduate</td>
                            <td>{{$data->passgraduate." - ".$data->passgraduatemyear.''.$data->passgraduateifnot}}</td>
                        </tr>
                        <tr>
                            <td>College/trade/other</td>
                            <td>{{$data->Collegetradeother}}</td>
                        </tr>
                        <tr>
                            <td><b>Emploment Details</b></td>
                            <td>{{$data->Business}}<br>{{$data->BAddress}}<br>{{$data->startemployed." - ".$data->endemployed}}<br>Supervisor - {{$data->Supervisorsname}}<br>Job Title - {{$data->jobtitle}}
                                <br>Final Rate to Pay - {{$data->finalrate}}<br>Responsibilities - {{$data->Responsibilitie}}<br>Reason for leaving - {{$data->reasonforleaving}}<br>
                                Employed Now - {{$data->employednow}}<br>contact employer - {{$data->contactemployer}}</td>
                        </tr>
                        <tr>
                            <td>References</td>
                            <td>{{$data->References1}}<br>{{$data->References2}}<br>{{$data->References3}}</td>
                        </tr>
                        <tr>
                            <td>Signature</td>
                            <td>@if($data->signature != "") <img src="{{asset('uploads/career')}}/{{$data->signature}}" width="90" height="60" loading="lazy" /> @endif</td>
                        </tr>

                        </tbody>
                    </table>
                </div>
            </div> <!-- end card-box -->




    </div>
</div><!-- /.modal-content -->
