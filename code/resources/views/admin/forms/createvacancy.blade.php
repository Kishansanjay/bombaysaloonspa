@extends('admin.layout.app')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}" />
    <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Bootstrap Validation (Tooltips)</h4>
                                <p class="sub-header">If your form layout allows it, you can swap the <code>.{valid|invalid}-feedback</code>
                                    classes for <code>.{valid|invalid}-tooltip</code> classes to display validation feedback
                                    in a styled tooltip.</p>

                                 <form name="CreateVacancyfdfd" id="CreateVacancyForm" method="post">
                                     @csrf
                                     <div class="row">
                                    <div class="col-md-4">
                                        <label for="validationTooltip01">Role</label>
                                        <input type="text" class="form-control" id="txtRole" placeholder="Role" name="Role" >
                                        <div class="invalid-tooltip">
                                            Please enter Role.
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="validationTooltip02">Function</label>
                                        <input type="text" class="form-control" id="txtFunction" placeholder="Function" name="Function"  >
                                        <div class="invalid-tooltip">
                                            Please enter Function.
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="validationTooltip03">Job Type</label>
                                        <input type="text" class="form-control" id="txtJobType" placeholder="JobType" name="JobType" >
                                        <div class="invalid-tooltip">
                                            Please provide Job Type.
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="validationTooltip04">Location</label>
                                        <input type="text" class="form-control" id="txtLocation" placeholder="Location"  name="Location" >
                                        <div class="invalid-tooltip">
                                            Please provide Location.
                                        </div>
                                    </div>
                                    <input type="submit" class="btn btn-primary" id="btnSaveVacancy" value="Submit" /> 
                                    </div>
                                </form>
                                <br/>
                                <br/>
                                 <div class="table-responsive">
                                {{--                                <table class="table table-centered table-bordered mb-0" >--}}
                                <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="50">
                                    <thead class="thead">
                                    <tr>
                                        <th>#</th>
                                        <th>Role</th>
                                        <th>Function</th>
                                        <th>Job Type </th>
                                        <th>Location</th>
                                        <th>ACTION</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $i=1;?>
                                    @if(isset($data))
                                        @foreach($data as $dt)
                                            <tr>
                                                <td width="2%" class="text-center">{{$dt->Id}}</td>
                                                <td width="10%" class="text-center">{{$dt->Role}}</td>
                                                <td width="5%" class="text-center">{{$dt->Function}}</td>
                                                <td width="5%" class="text-center">{{$dt->JobType}}</td>
                                                <td width="5%" class="text-center">{{$dt->Location}}</td>

                                                <td width="5%" class="text-center">
                                                    <form class="DELETEFORM" style="display:inline-block;">
                                                        @method('DELETE')
                                                        @csrf
                                                        <input type="hidden" name="url" value="{{URL::route('Vacancy.DeleteVacancy',$dt->Id)}}">
                                                        <button type="submit" class="action-icon btn btn-icons"><i class="mdi mdi-delete mr-0"></i></button>
                                                    </form>
                                                    
                                                </td>

                                            </tr>
                                            <?php $i++;?>
                                        @endforeach
                                    @endif
                                    </tbody>
                                    <tfoot>
                                    <tr class="active">
                                        <td colspan="13">
                                            <div class="text-right">
                                                <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                                            </div>
                                        </td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                            </div> <!-- end card-body-->
                        </div>
                        
        
@endsection
@section('stylesheetsection')
    <link href="{{ asset('panel/assets/libs/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{asset('/panel/assets/libs/dropzone/dropzone.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/panel/assets/libs/dropify/dropify.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('panel/assets/libs/custombox/custombox.min.css')}}" rel="stylesheet">
@endsection
@section('scriptsection')
    <script src="{{ asset('panel/assets/libs/select2-4.0.3/dist/js/select2.min.js') }}"></script>
    <!-- Plugins js -->
    <script src="{{asset('/panel/assets/libs/dropzone/dropzone.min.js')}}"></script>
    <script src="{{asset('/panel/assets/libs/dropify/dropify.min.js')}}"></script>
    <!-- Init js-->
    <script src="{{asset('/panel/assets/js/pages/form-fileuploads.init.js')}}"></script>
    <!-- Plugin js-->
    <script src="{{asset('/panel/assets/libs/parsleyjs/parsley.min.js')}}"></script>
    <!-- Validation init js-->
    <script src="{{asset('/panel/assets/js/pages/form-validation.init.js')}}"></script>
    <script src="{{asset('panel/assets/libs/custombox/custombox.min.js')}}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script>
       
            
             $("#CreateVacancyForm").on('submit',function(e){
        if(e.isDefaultPrevented()){
        }else{
            e.preventDefault();
            $.ajax({
                url : '{{route('Vacancy.CreateVacancy')}}',
                type : 'post',
                data : new FormData(this),
                contentType : false,
                cache : false,
                processData : false,
                success : function (data) {
                    if(data['status']){
                        alert("Congratulation !");
                        setTimeout(function(e){
                            window.location.href = '{{route('appointment.Vacancy')}}';
                        },1000);
                    }else{
                        if(data['statusCode']=='101'){
                            alert("Warning !");
                        }else if(data['statusCode']=='102'){
                            alert("Error !");
                        }
                    }
                },
                error: function(xhr){
                    if(xhr.status == 500){
                        alert("Error !");
                    }
                }
            });
        }
    });
         $(".DELETEFORM").on('submit',(function(e) {
            //console.log(e);
            if(e.isDefaultPrevented())
            {}
            else
            {
                if(!confirm('Are sure you want to delete ?')){
                    return false;
                }
                var url = $(this).find("input[name=url]").val();
                e.preventDefault();
                $.ajax({
                    url:url, // Url to which the request is send
                    type: "POST",             // Type of request to be send, called as method
                    data:new FormData(this), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
                    contentType: false,       // The content type used when sending data to the server.
                    cache:false,             // To unable request pages to be cached
                    processData:false,        // To send DOMDocument or non processed data file it is set to false
                    success: function(data)   // A function to be called if request succeeds
                    {
                        if(data['status']){
                           alert("Congratulation ! Record Deleted Successfully");
                            setTimeout(function(e){
                                window.location.href = '{{route('appointment.Vacancy')}}';
                            },1000);
                        }else{
                            if(data['statusCode']=='101'){
                                alert("Warning !"+data.message);
                            }else if(data['statusCode']=='102'){
                                alert("Error !"+data.message);
                            }else{
                                alert("Warning ! "+data.message);
                            }
                        }
                    }
                });
            }
        }));
    </script>
@endsection  