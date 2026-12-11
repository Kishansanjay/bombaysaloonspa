<?php

namespace App\Http\Controllers;

use App\admin\Appointment;
use App\admin\Career;
use App\admin\Contact;
use App\admin\subscribe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;


class HomeController extends Controller
{
    public function indexHome(){
        $blog = DB::table('blog')->whereNull('deleted_at')->where(['status'=>1])->orderBy('blog_date','desc')->limit('3')->get();
        $service = DB::table('services')->whereNull('deleted_at')->where(['status'=>1])->orderBy('id','asc')->limit('6')->get();
        $gallery = DB::table('tb_gallery')->whereNull('deleted_at')->get();
        $vlink = DB::table('tb_video')->whereNull('deleted_at')->orderBy('id','desc')->limit('1')->get();
        $review = DB::table('tb_review')->whereNull('deleted_at')->orderBy('id','desc')->get();

        return view('index',compact('blog','service','gallery','vlink','review'));
    }

    public function StoreWiseStylist(Request $request){
        $data = DB::table('users')->where(['store_id'=>$request->sid,'role'=>'Stylist'])->get();
        return view('load.stylistLoad',compact('data'));
    }

    public function reservationDetails(Request $request){

        $validatedData = \Validator::make($request->all(), [
            'services' => 'required',
            'fname' => 'required',
            'lname' => 'required',
            'email' => 'required',
            'mobile' => 'required',
            'res_date' => 'required',
            'res_time' => 'required',
            'store' => 'required',
        ],[
            'services.required' => 'Please Select Services!! <br>',
        ]);

        if ($validatedData->fails()){
            return array("status"=>false,"data"=>'','message'=>$validatedData->errors()->all());
        }

        $adta = array();
        foreach($request->services as $vl){
            array_push($adta, $vl);
        }

//        $service = $request->input('services');
//        $service = implode(',', $service);

        $data = new Appointment();
        $data['name'] = strtoupper($request->fname);
        $data['l_name'] = strtoupper($request->lname);
        $data['phone_number'] = $request->mobile;
        $data['email'] = $request->email;
        //$data['services'] = $service;
        $data['new_services'] = json_encode($adta);
        $data['res_date1'] = $request->res_date;
        $data['res_time'] = $request->res_time;
        $data['stylist'] = $request->stylist;
        $data['store'] = $request->store;
        $data['res_date'] = date('Y-m-d h:i:s a');
        $data['user_type'] = 'Appt';
        $data['c_comment'] = $request->comment;
        $data['res_from'] = "Website";

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data->save();

        if($data->id > 0){


            Mail::send('resmail', ['name' => $request->fname." ".$request->lname
                                , 'email' => $request->email
                                , 'phone' => $request->mobile
                                , 'service' => $request->services
                                , 'datetime' => $request->res_date." ".$request->res_time
                                , 'store' => $request->store
                            ] , function($message)  {
                        $message->subject('BombaySalon&Spa');
                        $message->from('info@xirainfotech.com','Reservation From BombaySalon&Spa !!!');
                        $message->to('info@bombaysalonspa.com');
            });


            return array('status' => true, 'data' => '', 'message' => 'Your Appointment request sent Successfully !!');
        }else{
            return array('status' => false, 'data' => '', 'message' => 'Something went wrong pls try again latter');
        }

    }
    
    
    public function EditReserv($token){
        $id = $token;
//        echo $id;
        $error = array();
        $data = db::table("reservation")->where(["edit_token"=>$id])->get();
//        echo count($data);
        if(count($data)>0){
            if($data[0]->st_type=="Confirm"){
                array_push($error,"Your Booking Is SuccessFully Confirmed ! Cannot Be Edit.");
            }else if($data[0]->st_type=="Cancel"){
                array_push($error,"Your Booking Is SuccessFully Cancelled ! Cannot Be Edit.");
            }else if($data[0]->user_edit==1){
                array_push($error,"You Already Edited This Reservation! Cannot Be Edit.");
            }
        }else{
            $data = array();
            array_push($error,"No Reservation Found.");
        }
        return view('editbook',compact('data','error'));
    }

    public function StoreEditReserv(Request $request){

        $validatedData = \Validator::make($request->all(), [
            'services' => 'required',
            'fname' => 'required',
            'lname' => 'required',
            'email' => 'required',
            'mobile' => 'required',
            'res_date' => 'required',
            'res_time' => 'required',
            'store' => 'required',
        ],[
            'services.required' => 'Please Select Services!! <br>',
        ]);

        if ($validatedData->fails()){
            return array("status"=>false,"data"=>'','message'=>$validatedData->errors()->all());
        }

        $adta = array();
        foreach($request->services as $vl){
            array_push($adta, $vl);
        }

//        $service = $request->input('services');
//        $service = implode(',', $service);

        $updateR = Appointment::find($request->reservid);
        $updateR->user_edit = "1";
        $updateR->save();

        $data = new Appointment();
        $data['name'] = strtoupper($request->fname);
        $data['l_name'] = strtoupper($request->lname);
        $data['phone_number'] = $request->mobile;
        $data['email'] = $request->email;
        //$data['services'] = $service;
        $data['new_services'] = json_encode($adta);
        $data['res_date1'] = $request->res_date;
        $data['res_time'] = $request->res_time;
        $data['stylist'] = $request->stylist;
        $data['store'] = $request->store;
        $data['favourite'] = "0";
        $data['res_date'] = date('Y-m-d',strtotime($request->res_date));
        $data['user_type'] = 'Appt';
        $data['c_comment'] = $request->comment;
        $data['res_from'] = "Website";

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data->save();

        if($data->id > 0){
            return array('status' => true, 'data' => '', 'message' => 'Your Appointment Save Successfully !!');
        }else{
            return array('status' => false, 'data' => '', 'message' => 'Something went wrong pls try again latter');
        }
    }

    public function rewardShow(){
        $data = DB::table('tb_reward')->whereNull('deleted_at')->get();
        return view('reward-coupons',compact('data'));
    }

    public function serviceShow(){
        return view('services');
    }

    public function careerDetails(){
        return view('career');
    }
    public function threading(){
        return view('threading');
    }

    public function storeCareer(Request $request){

        $validatedData = \Validator::make($request->all(), [
            //'services' => 'required',
        ],[
            //'services.required' => 'Please Select Services!! <br>',
        ]);

        if ($validatedData->fails()){
            return array("status"=>false,"data"=>'','message'=>$validatedData->errors()->all());
        }

        $data = new Career();

        $filename = "";
        $destinationPath = 'uploads/career';
        $status = true;
        if ($request->hasFile('signature')) {
            $files = $request->file('signature');
            if($files->getMimeType()=="image/png" || $files->getMimeType()=="image/jpeg"){
                $filename=strtotime(date('d-m-Y h:i:s')).".".$files->getClientOriginalExtension();
                $data->signature = $filename;
                $files->move($destinationPath,$filename);
            }else{
                $status=false;
            }
        }

        if($status){

        $data->fname = $request->fname;
        $data->VacancyId=$request->VacancyId;
        $data->VacancyName=$request->VacancyName;
        $data->lname = $request->lname;
        $data->city = $request->city;
        $data->state = $request->state;
        $data->address = $request->address;
        $data->zipcode = $request->zipcode;
        $data->homephone = $request->homephone;
        $data->otherphone = $request->otherphone;
        $data->contactinfo = $request->contactinfo;
        $data->position = $request->position;
        $data->whychoose = $request->whychoose;
        $data->feelasset = $request->feelasset;
        $data->barber = $request->barber;
        $data->barber2 = $request->barber2;
        $data->barberstate = $request->barberstate;
        $data->advancetraining = $request->advancetraining;
        $data->listadvancetrain = $request->listadvancetrain;
        $data->leaderposition = $request->leaderposition;
        $data->goal = $request->goal;
        $data->opportunity = $request->opportunity;
        $data->weekend = $request->weekend;
        $data->weekendwhy = $request->weekendwhy;
        $data->evening = $request->evening;
        $data->eveningwhy = $request->eveningwhy;
        $data->workontime = $request->workontime;
        $data->workontimewhy = $request->workontimewhy;
        $data->classesoutside = $request->classesoutside;
        $data->classesoutsidewhy = $request->classesoutsidewhy;
        $data->ownmodel = $request->ownmodel;
        $data->ownmodelwhy = $request->ownmodelwhy;
        $data->Standing = $request->Standing;
        $data->Standingwhy = $request->Standingwhy;
        $data->qualifiedperform = $request->qualifiedperform;
        $data->strongestpoint = $request->strongestpoint;
        $data->weakestpoint = $request->weakestpoint;
        $data->transportation = $request->transportation;
        $data->Education = $request->Education;
        $data->highschool = $request->highschool;
        $data->highschoolyear = $request->highschoolyear;
        $data->Graduate = $request->Graduate;
        $data->Graduateyear = $request->Graduateyear;
        $data->Barberschool = $request->Barberschool;
        $data->passgraduate = $request->passgraduate;
        $data->passgraduatemyear = $request->passgraduatemyear;
        $data->passgraduateifnot = $request->passgraduateifnot;
        $data->Collegetradeother = $request->Collegetradeother;
        $data->Business = $request->Business;
        $data->BAddress = $request->BAddress;
        $data->startemployed = $request->startemployed;
        $data->endemployed = $request->endemployed;
        $data->Supervisorsname = $request->Supervisorsname;
        $data->jobtitle = $request->jobtitle;
        $data->finalrate = $request->finalrate;
        $data->Responsibilitie = $request->Responsibilitie;
        $data->reasonforleaving = $request->reasonforleaving;
        $data->employednow = $request->employednow;
        $data->contactemployer = $request->contactemployer;
        $data->References1 = $request->References1;
        $data->References2 = $request->References2;
        $data->References3 = $request->References3;
        //$data->signature = $request->signature;
        $data->date = $request->date;
        $data->currentdate = date('Y-m-d H:i:s');

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        //print_r($data);
        $data->save();

        if($data->id > 0){
            return array('status' => true, 'data' => '', 'message' => 'Your Details Save Successfully !!');
        }else{
            return array('status' => false, 'data' => '', 'message' => 'Something went wrong pls try again latter');
        }
        }else {
            return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => 'Upload jpeg or Png Image!'));
        }

    }

    public function ContactShow(){
        $store = DB::table('stores')->where(['status'=>1])->get();
        return view('contact',compact('store'));
    }

    public function ContactStore(Request $request){

        $validator = \Validator::make($request->all(), [
            'name' => 'required',
        ],[
            'name.required' => 'Please enter Banner name !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
                $data = new Contact();

                $data->name = $request->name;
                $data->email =$request->email;
                $data->phone =$request->phone;
                $data->message =$request->message;

                if($data->save()){

                    Mail::send('contactMail', ['name' => $request->name, 'email' => $request->email, 'phone' => $request->phone, 'msg' => $request->message] , function($message)  {
                        $message->subject('BombaySalon&Spa');
                        $message->from('info@xirainfotech.com','Contact Us from BombaySalon&Spa !!!');
                        $message->to(Input::get('email'));
                    });

                    return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Your Message Sent Successfully!!'));
                }else{
                    return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
                }

        }

    }

    public function subscribeCareer(Request $request){


        $validator = \Validator::make($request->all(), [
            'email' => 'required',
        ],[
            'email.required' => 'Please enter Banner name !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
                $data = new Subscribe();

                 $data->email =$request->email;

                if($data->save()){

                    return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Your Message Sent Successfully!!'));
                }else{
                    return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
                }

        }

    }

    public function QrCodeUpdate(Request $request){
        $qrcode = $request->qrcode;
        $store = $request->store;

        $code = DB::table('qr_code')->update([$store=>$qrcode]);
        if ($code){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Change Successfully!!'));
        }else{
            return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
        }

    }
    
    public function CareeropnViewData(){
         $data = DB::table('Vacancy')->get();
         if($data){

                    return(array("status"=>true,"statusCode"=>'100',"data"=>'',$data));
                }else{
                    return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
                }
    }
    public function sendmail(Request $request)
    {
        $name = $request->name;
        $messageContent = 'Hello ' . $name . ', Your message content goes here...';
    
        Mail::raw($messageContent, function ($message) {
            $message->subject('Testing');
            $message->from('info@xirainfotech.com', 'CONGRATULATIONS !!!');
            $message->to('sunnyxira@gmail.com');
        });
    
        return response()->json([
            'status' => true,
            'statusCode' => 100,
            'message' => 'Your Message Sent Successfully!'
        ]);
    }
    public function sendEmail(Request $request)
    {
        
        // Send the email
        $name = $request->name;
        $messageContent = 'Hello ' . $name . ', Your message content goes here...';
    
        Mail::raw($messageContent, function ($message) {
            $message->subject('Testing');
            $message->from('info@xirainfotech.com', 'CONGRATULATIONS !!!');
            $message->to('sunnyxira@gmail.com');
        });

        // You can return a response or redirect the user
        return response()->json(['message' => 'Email sent successfully']);
    }

}
