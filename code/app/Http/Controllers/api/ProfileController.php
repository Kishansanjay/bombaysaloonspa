<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DateTime;
use App\admin\Cart;
use App\admin\Appointment;

class ProfileController extends Controller
{

    function ProfileSelect(Request $request){
        $uid = $request->uid;

        /*$data = DB::table('reservation as t1')
            ->join('cart as t2', "t1.id", '=', 't2.revid')
            ->join('subservices as t3', "t2.subcatid", '=', 't3.id')
            ->where('t1.userID','=',$request->uid)
            ->where('t2.status','=','3')
            ->orderBy('t1.id','desc')
            ->get();*/
        $data = DB::table("reservation as t1")->distinct('t1.id')->select('t1.*')
                ->join('cart as t2',"t1.id","=","t2.revid")
                ->where(["t2.status"=>3])
                ->where(["t1.userId"=>$request->uid])->orderBy('t1.id','desc')->get();
        foreach ($data as $key => $val){
            $cartData = db::table("cart")->select('cartid','revid','uid','subcatid','cdate','ctime','status')->where(["status"=>3,"revid"=>$data[$key]->id])->get();
            if(count($cartData)>0){
                $subser = json_decode($data[$key]->new_services);
                $subarr = array(); $rate1=0;
                foreach ($subser as $sub){
                    $subId = db::table("subservices")->select('title','rate')->where(["id"=>$sub])->get();
                    $subarr1 = array("id"=>$sub,"title"=>$subId[0]->title,"rate"=>$subId[0]->rate);
                    array_push($subarr,$subarr1);
                    $rate1+=(float)$subId[0]->rate;
                }
                $data[$key]->total_amount = number_format($rate1,2);
                $data[$key]->new_services = $subarr;
            }
        }

        return(array("status" => true, "data"=>$data));
    }

    function ProfileImageChange(Request $request){
        $uid = $request->uid;
        $target_dir="uploads/user";
        $image=$request->imgg;

        $filename = "P".rand()."_".time().".jpeg";
        $target_dir=$target_dir."/".$filename;
        if(file_put_contents($target_dir,base64_decode($image)))
        {
            $fn= "https://www.bombaysalonspa.com/uploads/user/".$filename;
            //$fn= "http://192.168.0.106/sweta/bombaysalon/uploads/user/".$filename;

            $data = DB::table('app_users')->where(["id"=>$uid])->update(['profilephoto'=>$fn]);
            if ($data) {
                return(array("status" => true, "data"=>$fn));
            } else {
                return(array("status" => false, "data"=>''));
            }
        }else{
            return(array("msg"=>"Error"));
        }
    }

    function ProfileImageRemove(Request $request){
        $uid = $request->uid;

        $fn= "https://www.bombaysalonspa.com/uploads/permanent_app_icon.png";
        //$fn= "http://192.168.0.106/sweta/bombaysalon/uploads/user/".$filename;

        $data = DB::table('app_users')->where(["id"=>$uid])->update(['profilephoto'=>$fn]);
        if ($data) {
            return(array("status" => true, "data"=>$fn));
        } else {
            return(array("status" => false, "data"=>''));
        }
    }





    function CoverImageChange(Request $request){
        $uid = $request->uid;
        $target_dir="uploads/user";
        $image=$request->imgg;

        $filename = "C".rand()."_".time().".jpeg";
        $target_dir=$target_dir."/".$filename;
        if(file_put_contents($target_dir,base64_decode($image)))
        {
            $fn= "https://www.bombaysalonspa.com/uploads/user/".$filename;
            $data = DB::table('app_users')->where(["id"=>$uid])->update(['coverphoto'=>$fn]);
            if ($data) {
                return(array("status" => true, "data"=>$fn));
            } else {
                return(array("status" => false, "data"=>''));
            }
        }else{
            return(array("msg"=>"Error"));
        }
    }

    function CoverImageRemove(Request $request){
        $uid = $request->uid;

        $fn= "https://www.bombaysalonspa.com/uploads/permanent_cover_bg.png";
        $data = DB::table('app_users')->where(["id"=>$uid])->update(['coverphoto'=>$fn]);

        $sql= "UPDATE users SET coverphoto='$fn' WHERE id='$uid'";
        $qur = mysqli_query($con,$sql);
        if ($data) {
            return(array("status" => true, "data"=>$fn));
        } else {
            return(array("status" => false, "data"=>''));
        }
    }
    
    public function MakeFav(Request $request){
        $apptId = $request->aptid;
        $userid = $request->userid;
        $status = $request->status;
        if($status==1){
            $cData = db::table("reservation")->where(["userID"=>$userid])->update(["favourite"=>""]);
            if($cData){
                $update = db::table("reservation")->where(["userID"=>$userid,"id"=>$apptId])->update(["favourite"=>"1"]);
                if($update){
                    return array("status"=>true,"message"=>"SuccessFully Addedd");
                }else{
                    return array("status"=>false,"message"=>"Failed To Update0");
                }
            }else{
                return array("status"=>false,"message"=>"Failed To Update1");
            }
        }else if($status==0){
            
            $update = db::table("reservation")->where(["userID"=>$userid,"id"=>$apptId])->update(["favourite"=>"0"]);
            if($update){
                return array("status"=>true,"message"=>"SuccessFully Addedd");
            }else{
                return array("status"=>false,"message"=>"Failed To Update");
            }
        }else{
            return array("status"=>false,"message"=>"Please Provide Valid Status");
        }
    }

    public function FavList(Request $request){
        $userId = $request->userid;
        $data = db::table("reservation")->where(["userID"=>$userId,"favourite"=>1])->get();
        foreach ($data as $key => $val){

                $subser = json_decode($data[$key]->new_services);
                $subarr = array(); $rate1=0;
                foreach ($subser as $sub){
                    $subId = db::table("subservices")->select('title','rate')->where(["id"=>$sub])->get();
                    $subarr1 = array("id"=>$sub,"title"=>$subId[0]->title,"rate"=>$subId[0]->rate);
                    array_push($subarr,$subarr1);
                    $rate1+=(float)$subId[0]->rate;
                }
                $data[$key]->total_amount = number_format($rate1,2);
                $data[$key]->new_services = $subarr;

        }
        return array("status"=>true,"data"=>$data);
    }
    
    public function BookAgain(Request $request){
        $u_id = $request->u_id;
        $book_date = $request->book_date;
        $book_time = $request->book_time;
        $store_id = $request->store_id;
        $DTstatus =false;

        $dt1= new DateTime( $book_date." ". "10:00:00" ); // 10 AM
        $tenAMtime = $dt1->format( "Y-m-d H:i s" );
        $dt2= new DateTime( $book_date." ". "18:00:00" ); // 6 PM
        $sixPMtime = $dt2->format( "Y-m-d H:i s" );
        $dt3= new DateTime( $book_date." ". "12:00:00" ); // 12 PM
        $twelePMtime = $dt3->format( "Y-m-d H:i s" );
        $dt4= new DateTime( $book_date." ". "19:00:00" ); // 7 PM
        $sevenPMtime = $dt4->format( "Y-m-d H:i s" );
        $dt5= new DateTime( $book_date." ". "10:30:00" ); // 10:30 AM
        $tenhalfAMtime = $dt5->format( "Y-m-d H:i s" );

        $dt= new DateTime( $book_date." ". $book_time ); // convert from string to PHP DateTime
        $date_time = $dt->format( "Y-m-d H:i s" );
        $data= array("status"=>"Nothing","msg"=>"Blank");
        $curt_date_time =date ('Y-m-d H:i s');
        $one_hour_plus = date ('Y-m-d H:i s',strtotime('+1 hours'));
        $selDay = date('l',strtotime($book_date));

        if($date_time >= $curt_date_time){
            if($store_id == 1 || $store_id == 4){
                if($selDay == "Monday" ){
                    if($date_time >= $tenAMtime && $date_time <= $sixPMtime){
                        //return(array("status" => true, "data"=>'STORE 1 AND 4 : MONDAY'));
                        $DTstatus = true;
                    }else{
                        return(array("status" => false, "data"=>'STORE CLOSED'));
                    }
                }elseif($selDay == "Sunday"){
                    if($date_time >= $twelePMtime && $date_time <= $sixPMtime){
                        //$data= array("status"=>"Succefully","msg"=>"STORE 1 AND 4 : SUNDAY");
                        $DTstatus = true;
                    }else{
                        return(array("status" => false, "data"=>'STORE CLOSED'));
                    }
                }else{
                    if($date_time >= $tenAMtime && $date_time <= $sevenPMtime){
                        //$data= array("status"=>"Succefully","msg"=>"STORE 1 AND 4 : TUE-SAT");
                        $DTstatus = true;
                    }else{
                        return(array("status" => false, "data"=>'STORE CLOSED'));
                    }
                }
            }elseif($store_id == 2){
                if($selDay == "Monday" ){
                    if($date_time >= $tenhalfAMtime && $date_time <= $sixPMtime){
                        //$data= array("status"=>"Succefully","msg"=>"STORE 2 : MONDAY");
                        $DTstatus = true;
                    }else{
                        return(array("status" => false, "data"=>'STORE CLOSED'));
                    }
                }elseif($selDay == "Sunday"){
                    if($date_time >= $twelePMtime && $date_time <= $sixPMtime){
                        //$data= array("status"=>"Succefully","msg"=>"STORE 2 : SUNDAY");
                        $DTstatus = true;
                    }else{
                        return(array("status" => false, "data"=>'STORE CLOSED'));
                    }
                }else{
                    if($date_time >= $tenhalfAMtime && $date_time <= $sevenPMtime){
                        //$data= array("status"=>"Succefully","msg"=>"STORE 2 : TUE-SAT");
                        $DTstatus = true;
                    }else{
                        return(array("status" => false, "data"=>'STORE CLOSED'));
                    }
                }
            }elseif($store_id == 3 || $store_id == 5){
                if($selDay == "Monday" ){
                    $data= array("status"=>"Fail","msg"=>"Store 3 & 5 closed: MONDAY HOLIDAY");
                }elseif($selDay == "Sunday"){
                    if($date_time >= $twelePMtime && $date_time <= $sixPMtime){
                        //$data= array("status"=>"Succefully","msg"=>"STORE 3 : SUNDAY");
                        $DTstatus = true;
                    }else{
                        return(array("status" => false, "data"=>'STORE CLOSED'));
                    }
                }else{
                    if($date_time >= $tenAMtime && $date_time <= $sevenPMtime){
                        //$data= array("status"=>"Succefully","msg"=>"STORE 3 & 5 : TUE-SAT");
                        $DTstatus = true;
                    }else{
                        return(array("status" => false, "data"=>'STORE CLOSED'));
                    }
                }
            }
        }else {
            return(array("status" => false, "data"=>'DayTime Is Over'));
            $DTstatus=false;
        }

        if($DTstatus){

            if($book_date==date('Y-m-d')){
                if($one_hour_plus < $date_time ){
                    $DTstatus = true;
                }else{
                    $DTstatus  = false;
                    return(array("status" => false, "data"=>'Under 1 Hour'));
                }
            }
        }



        if($DTstatus){

            $udt = DB::table('app_users')->where(['id'=>$u_id])->get();
            $cart = json_decode($request->services);
            $adt = array();
            $sts=true;$i=0;$ins=0;
            foreach ($cart as $vl){
                //$cid = $vl->subcatid;
                array_push($adt, $vl);
                $query = DB::table('cart')->where(['subcatid' => $vl, 'uid' => $u_id, 'status' => 1])
                
                    ->get();
                //echo count($query);
                $date = date('Y/m/d');
                $time = date('H:i:s');
                if (count($query) > 0) {

                } else {
                    $cdata = new Cart();
                    $cdata['revid'] = 0;
                    $cdata['uid'] = $u_id;
                    $cdata['subcatid'] = $vl;
                    $cdata['cdate'] = $date;
                    $cdata['ctime'] = $time;
                    $cdata['status'] = 1;
                    $cdata->save();
                    $ins++;
                }
            }

            if($ins>0) {
//            print_r($adt);
                $data = new Appointment();
                $data['name'] = $udt[0]->firstname;
                $data['l_name'] = $udt[0]->lastname;
                $data['phone_number'] = $udt[0]->mobile;
                $data['email'] = $udt[0]->email;
                $data['new_services'] = json_encode($adt);
                $data['res_date'] = date('Y-m-d', strtotime($book_date));
                $data['res_date1'] = $book_date;
                $data['res_time'] = $book_time;
                $data['userID'] = $u_id;
                $data['store'] = $store_id;
                $data['favourite'] = 0;
                $data['user_type'] = 'Appt';
                $data['res_from'] = "Mobile App";

                $data['created_at'] = date('Y-m-d H:i:s');
                $data['updated_at'] = date('Y-m-d H:i:s');
                
                $data->save();

                if ($DTstatus) {
                    $up = DB::table('cart')->where(['status' => 1, 'uid' => $u_id])->update(['revid' => $data->id, 'status' => 2]);
                    return (array("status" => true, "data" => $data->id));
                } else {
                    return (array("status" => false));
                }

            }
        }
    }

    public function BookAgainWalkin(Request $request){
        $u_id = $request->u_id;
        $book_date = date('Y-m-d');
        $book_time = date('h:i:s');
        $store_id = $request->store_id;
        $DTstatus =false;

        $udt = DB::table('app_users')->where(['id'=>$u_id])->get();
        $cart = json_decode($request->services);
        $adt = array();
        $sts=true;$i=0;$ins=0;
        foreach ($cart as $vl){
            //$cid = $vl->subcatid;
            array_push($adt, $vl);
            $query = DB::table('cart')->where(['subcatid' => $vl, 'uid' => $u_id, 'status' => 1])
                
                ->get();
            //echo count($query);

            if (count($query) > 0) {
            } else {
                $date = date('Y/m/d');
                $time = date('H:i:s');
                $cdata = new Cart();
                $cdata['revid'] = 0;
                $cdata['uid'] = $u_id;
                $cdata['subcatid'] = $vl;
                $cdata['cdate'] = $date;
                $cdata['ctime'] = $time;
                $cdata['status'] = 1;
                $cdata->save();
                $ins++;
            }
        }

        if($ins>0) {
//            print_r($adt);
            $data = new Appointment();
            $data['name'] = $udt[0]->firstname;
            $data['l_name'] = $udt[0]->lastname;
            $data['phone_number'] = $udt[0]->mobile;
            $data['email'] = $udt[0]->email;
            $data['new_services'] = json_encode($adt);
            $data['res_date'] = date('Y-m-d', strtotime($book_date));
            $data['res_date1'] = $book_date;
            $data['res_time'] = $book_time;
            $data['userID'] = $u_id;
            $data['store'] = $store_id;
            $data['favourite'] = 0;
            $data['user_type'] = 'Appt';
            $data['res_from'] = "Mobile App";

            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
            $data->save();

            if (($data->id)>0) {
                $up = DB::table('cart')->where(['status' => 1, 'uid' => $u_id])->update(['revid' => $data->id, 'status' => 2]);
                return (array("status" => true, "data" => $data->id,"date"=>$book_date,"time"=>date("h:i a",strtotime($book_time))));
            } else {
                return (array("status" => false));
            }

        }
    }

}
