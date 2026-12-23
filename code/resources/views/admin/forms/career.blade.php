<div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="myLargeModalLabel">Career Form Details</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body text-left">
        @if (isset($data))
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
                <div class="text-muted">
                    <h5 class="mb-1 text-dark">{{ $data->fname . ' ' . $data->lname }}</h5>
                    <div>{{ $data->address }}</div>
                    <div>{{ trim($data->city . ' ' . $data->state) }} {{ $data->zipcode }}</div>
                </div>
                <div class="mt-2 mt-sm-0">
                    <a href="{{ route('careerPrint', [$data->id]) }}" target="_blank"
                        class="btn btn-info waves-effect waves-light">
                        <i class="mdi mdi-printer mr-1"></i> Print
                    </a>
                </div>
            </div>

            <div class="card mb-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th width="35%">Field</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Applied Position</td>
                                    <td>{{ $data->position }}</td>
                                </tr>
                                <tr>
                                    <td>Applied Date</td>
                                    <td>{{ date('Y-m-d', strtotime($data->currentdate)) }}</td>
                                </tr>
                                <tr>
                                    <td>Reason To Choose Salon</td>
                                    <td>{{ $data->feelasset }}</td>
                                </tr>
                                <tr>
                                    <td>Contact Information</td>
                                    <td>
                                        {{ $data->homephone . '-' . $data->otherphone }}<br>
                                        {{ $data->contactinfo }}
                                    </td>
                                </tr>
                                @if ($data->barber != '')
                                    <tr>
                                        <td>Licensed Cosmetologist / Barber</td>
                                        <td>
                                            {{ $data->barber }}<br>
                                            {{ $data->barber2 }} {{ '-' . $data->barberstate }}
                                        </td>
                                    </tr>
                                @endif
                                @if ($data->advancetraining != '')
                                    <tr>
                                        <td>Advance Training</td>
                                        <td>
                                            {{ $data->advancetraining }}<br>
                                            {{ $data->listadvancetrain }}
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <td>Leadership</td>
                                    <td>{{ $data->leaderposition }}</td>
                                </tr>
                                <tr>
                                    <td>Goals</td>
                                    <td>{{ $data->goal }}</td>
                                </tr>
                                <tr class="bg-light">
                                    <td colspan="2"><strong>Schedule Problems and Reasons</strong></td>
                                </tr>
                                <tr>
                                    <td>Working weekends</td>
                                    <td>{{ $data->weekend }}@if ($data->weekendwhy != ''){{ ' - ' . $data->weekendwhy }}@endif</td>
                                </tr>
                                <tr>
                                    <td>Working evenings</td>
                                    <td>{{ $data->evening }}@if ($data->eveningwhy != ''){{ ' - ' . $data->eveningwhy }}@endif</td>
                                </tr>
                                <tr>
                                    <td>Show up to work on time?</td>
                                    <td>{{ $data->workontime }}@if ($data->workontimewhy != ''){{ ' - ' . $data->workontimewhy }}@endif</td>
                                </tr>
                                <tr>
                                    <td>Training classes outside of working hours?</td>
                                    <td>{{ $data->classesoutside }}@if ($data->classesoutsidewhy != ''){{ ' - ' . $data->classesoutsidewhy }}@endif</td>
                                </tr>
                                <tr>
                                    <td>Providing own model for classes?</td>
                                    <td>{{ $data->ownmodel }}@if ($data->ownmodelwhy != ''){{ ' - ' . $data->ownmodelwhy }}@endif</td>
                                </tr>
                                <tr>
                                    <td>Standing on feet?</td>
                                    <td>{{ $data->Standing }}@if ($data->Standingwhy != ''){{ ' - ' . $data->Standingwhy }}@endif</td>
                                </tr>
                                <tr>
                                    <td><strong>If Licensed, Not Feel Qualified to Perform</strong></td>
                                    <td>{{ $data->qualifiedperform }}</td>
                                </tr>
                                <tr>
                                    <td>Strongest Point</td>
                                    <td>{{ $data->strongestpoint }}</td>
                                </tr>
                                <tr>
                                    <td>Weakest Point</td>
                                    <td>{{ $data->weakestpoint }}</td>
                                </tr>
                                <tr>
                                    <td>Transportation Method</td>
                                    <td>{{ $data->transportation }}</td>
                                </tr>
                                <tr>
                                    <td>Education</td>
                                    <td>{{ $data->Education }}</td>
                                </tr>
                                <tr>
                                    <td>High School</td>
                                    <td>{{ $data->highschool . ' - ' . $data->highschoolyear }}</td>
                                </tr>
                                <tr>
                                    <td>Graduate</td>
                                    <td>{{ $data->passgraduate . ' - ' . $data->passgraduatemyear . '' . $data->passgraduateifnot }}</td>
                                </tr>
                                <tr>
                                    <td>College / Trade / Other</td>
                                    <td>{{ $data->Collegetradeother }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Employment Details</strong></td>
                                    <td>
                                        {{ $data->Business }}<br>
                                        {{ $data->BAddress }}<br>
                                        {{ $data->startemployed . ' - ' . $data->endemployed }}<br>
                                        Supervisor - {{ $data->Supervisorsname }}<br>
                                        Job Title - {{ $data->jobtitle }}<br>
                                        Final Rate to Pay - {{ $data->finalrate }}<br>
                                        Responsibilities - {{ $data->Responsibilitie }}<br>
                                        Reason for leaving - {{ $data->reasonforleaving }}<br>
                                        Employed Now - {{ $data->employednow }}<br>
                                        Contact employer - {{ $data->contactemployer }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>References</td>
                                    <td>
                                        {{ $data->References1 }}<br>
                                        {{ $data->References2 }}<br>
                                        {{ $data->References3 }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Signature</td>
                                    <td>
                                        @if ($data->signature != '')
                                            <img src="{{ asset('uploads/career') }}/{{ $data->signature }}"
                                                alt="Signature" width="90" height="60" class="img-thumbnail" loading="lazy" />
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-warning mb-0">Career details not found.</div>
        @endif
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
    </div>
</div><!-- /.modal-content -->
