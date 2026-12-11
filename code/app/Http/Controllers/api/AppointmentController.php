<?php

namespace App\Http\Controllers\api;

use App\admin\Appointment;
use App\admin\WalkIn;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DateTime;
use App\Concernform;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller
{

    public function Appointment(Request $request)
    {
        $uid = $request->uid;
        $arr = array();
        $data = DB::table('cart as t1')
            ->join('subservices as t2', "t1.subcatid", '=', 't2.id')
            ->where('t1.uid', '=', $request->uid)
            ->where('t1.status', '=', '1')
            ->get();
        $tot = 0;
        $tdis = 0;
        $reward_point = 0;

        foreach ($data as $val) {
            $dt['cartID'] = $val->cartid;
            $dt['title'] = $val->title;
            $discount = (($val->discount * $val->rate) / 100);
            $dt['rate'] = number_format($val->rate - $discount, 2);
            $dt['reward'] = $val->reward_point;
            $dt['discount'] = $val->discount;
            $tot += $dt['rate'];
            $tdis += $discount;
            $reward_point += $dt['reward'];
            array_push($arr, $dt);
        }
        $wallet = \App\Helper\Helper::getUserAvlPoint($uid);
        $admin = DB::table('users')->where('role', '=', 'super admin')->get();
        return (array("status" => true, "data" => $arr, 'total_price' => number_format($tot, 2), 'total_discount' => number_format($tdis, 2), 'reward_point' => $reward_point, 'wallet' => $wallet, "minuse" => 100, "maxuse" => (int)$admin[0]->max_point,
            "per_redeem" => (int)$admin[0]->per_redeem));
    }

    public function AppointmentDelete(Request $request)
    {
        $id = $request->id;
        $data = DB::table('cart')->where(["cartid" => $id])->delete();

        if ($data) {
            return (array("status" => true, "data" => ''));
        } else {
            return (array("status" => false, "data" => ''));
        }
    }

    public function BookAppointment(Request $request)
    {
        $u_id = $request->u_id;
        $book_date = $request->book_date;
        $book_time = $request->book_time;
        $store_id = $request->store_id;
        $DTstatus = false;

        $dt1 = new DateTime($book_date . " " . "10:00:00"); // 10 AM
        $tenAMtime = $dt1->format("Y-m-d H:i s");
        $dt2 = new DateTime($book_date . " " . "18:00:00"); // 6 PM
        $sixPMtime = $dt2->format("Y-m-d H:i s");
        $dt3 = new DateTime($book_date . " " . "12:00:00"); // 12 PM
        $twelePMtime = $dt3->format("Y-m-d H:i s");
        $dt4 = new DateTime($book_date . " " . "19:00:00"); // 7 PM
        $sevenPMtime = $dt4->format("Y-m-d H:i s");
        $dt5 = new DateTime($book_date . " " . "10:30:00"); // 10:30 AM
        $tenhalfAMtime = $dt5->format("Y-m-d H:i s");

        $dt = new DateTime($book_date . " " . $book_time); // convert from string to PHP DateTime
        $date_time = $dt->format("Y-m-d H:i s");
        $data = array("status" => "Nothing", "msg" => "Blank");
        $curt_date_time = date('Y-m-d H:i s');
        $one_hour_plus = date('Y-m-d H:i s', strtotime('+1 hours'));
        $selDay = date('l', strtotime($book_date));

        if ($date_time >= $curt_date_time) {
            if ($store_id == 1 || $store_id == 4) {
                if ($selDay == "Monday") {
                    if ($date_time >= $tenAMtime && $date_time <= $sixPMtime) {
                        //return(array("status" => true, "data"=>'STORE 1 AND 4 : MONDAY'));
                        $DTstatus = true;
                    } else {
                        return (array("status" => false, "data" => 'STORE CLOSED'));
                    }
                } elseif ($selDay == "Sunday") {
                    if ($date_time >= $twelePMtime && $date_time <= $sixPMtime) {
                        //$data= array("status"=>"Succefully","msg"=>"STORE 1 AND 4 : SUNDAY");
                        $DTstatus = true;
                    } else {
                        return (array("status" => false, "data" => 'STORE CLOSED'));
                    }
                } else {
                    if ($date_time >= $tenAMtime && $date_time <= $sevenPMtime) {
                        //$data= array("status"=>"Succefully","msg"=>"STORE 1 AND 4 : TUE-SAT");
                        $DTstatus = true;
                    } else {
                        return (array("status" => false, "data" => 'STORE CLOSED'));
                    }
                }
            } elseif ($store_id == 2) {
                if ($selDay == "Monday") {
                    if ($date_time >= $tenhalfAMtime && $date_time <= $sixPMtime) {
                        //$data= array("status"=>"Succefully","msg"=>"STORE 2 : MONDAY");
                        $DTstatus = true;
                    } else {
                        return (array("status" => false, "data" => 'STORE CLOSED'));
                    }
                } elseif ($selDay == "Sunday") {
                    if ($date_time >= $twelePMtime && $date_time <= $sixPMtime) {
                        //$data= array("status"=>"Succefully","msg"=>"STORE 2 : SUNDAY");
                        $DTstatus = true;
                    } else {
                        return (array("status" => false, "data" => 'STORE CLOSED'));
                    }
                } else {
                    if ($date_time >= $tenhalfAMtime && $date_time <= $sevenPMtime) {
                        //$data= array("status"=>"Succefully","msg"=>"STORE 2 : TUE-SAT");
                        $DTstatus = true;
                    } else {
                        return (array("status" => false, "data" => 'STORE CLOSED'));
                    }
                }
            } elseif ($store_id == 3 || $store_id == 5) {
                if ($selDay == "Monday") {
                    $data = array("status" => "Fail", "msg" => "Store 3 & 5 closed: MONDAY HOLIDAY");
                } elseif ($selDay == "Sunday") {
                    if ($date_time >= $twelePMtime && $date_time <= $sixPMtime) {
                        //$data= array("status"=>"Succefully","msg"=>"STORE 3 : SUNDAY");
                        $DTstatus = true;
                    } else {
                        return (array("status" => false, "data" => 'STORE CLOSED'));
                    }
                } else {
                    if ($date_time >= $tenAMtime && $date_time <= $sevenPMtime) {
                        //$data= array("status"=>"Succefully","msg"=>"STORE 3 & 5 : TUE-SAT");
                        $DTstatus = true;
                    } else {
                        return (array("status" => false, "data" => 'STORE CLOSED'));
                    }
                }
            }
        } else {
            return (array("status" => false, "data" => 'DayTime Is Over'));
            $DTstatus = false;
        }

        if ($DTstatus) {
            if ($book_date == date('Y-m-d')) {
                if ($one_hour_plus < $date_time) {
                    $DTstatus = true;
                } else {
                    $DTstatus = false;
                    return (array("status" => false, "data" => 'Under 1 Hour'));
                }
            }
        }

        if ($DTstatus) {

            $udt = DB::table('app_users')->where(['id' => $u_id])->get();
            $cart = DB::table('cart')->where(['status' => 1, 'uid' => $u_id, 'revid' => 0])->get();
            $adt = array();
            foreach ($cart as $vl) {
                //$cid = $vl->subcatid;
                array_push($adt, $vl->subcatid);
            }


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

    public function WalkIn(Request $request)
    {
        $u_id = $request->user_id;
        $book_date = date('Y-m-d');
        $book_time = date('h:i:s');
        $store_id = $request->store_id;
        $DTstatus = false;

        $dt1 = new DateTime($book_date . " " . "10:00:00"); // 10 AM
        $tenAMtime = $dt1->format("Y-m-d H:i s");
        $dt2 = new DateTime($book_date . " " . "18:00:00"); // 6 PM
        $sixPMtime = $dt2->format("Y-m-d H:i s");
        $dt3 = new DateTime($book_date . " " . "12:00:00"); // 12 PM
        $twelePMtime = $dt3->format("Y-m-d H:i s");
        $dt4 = new DateTime($book_date . " " . "19:00:00"); // 7 PM
        $sevenPMtime = $dt4->format("Y-m-d H:i s");
        $dt5 = new DateTime($book_date . " " . "10:30:00"); // 10:30 AM
        $tenhalfAMtime = $dt5->format("Y-m-d H:i s");

        $dt = new DateTime($book_date . " " . $book_time); // convert from string to PHP DateTime
        $date_time = $dt->format("Y-m-d H:i s");
        $data = array("status" => "Nothing", "msg" => "Blank");
        $curt_date_time = date('Y-m-d H:i s');
        $one_hour_plus = date('Y-m-d H:i s', strtotime('+1 hours'));
        $selDay = date('l', strtotime($book_date));

        // if($date_time >= $curt_date_time){
        //     if($store_id == 1 || $store_id == 4){
        //         if($selDay == "Monday" ){
        //             if($date_time >= $tenAMtime && $date_time <= $sixPMtime){
        //                 //return(array("status" => true, "data"=>'STORE 1 AND 4 : MONDAY'));
        //                 $DTstatus = true;
        //             }else{
        //                 return(array("status" => false, "data"=>'STORE CLOSED'));
        //             }
        //         }elseif($selDay == "Sunday"){
        //             if($date_time >= $twelePMtime && $date_time <= $sixPMtime){
        //                 //$data= array("status"=>"Succefully","msg"=>"STORE 1 AND 4 : SUNDAY");
        //                 $DTstatus = true;
        //             }else{
        //                 return(array("status" => false, "data"=>'STORE CLOSED'));
        //             }
        //         }else{
        //             if($date_time >= $tenAMtime && $date_time <= $sevenPMtime){
        //                 //$data= array("status"=>"Succefully","msg"=>"STORE 1 AND 4 : TUE-SAT");
        //                 $DTstatus = true;
        //             }else{
        //                 return(array("status" => false, "data"=>'STORE CLOSED'));
        //             }
        //         }
        //     }elseif($store_id == 2){
        //         if($selDay == "Monday" ){
        //             if($date_time >= $tenhalfAMtime && $date_time <= $sixPMtime){
        //                 //$data= array("status"=>"Succefully","msg"=>"STORE 2 : MONDAY");
        //                 $DTstatus = true;
        //             }else{
        //                 return(array("status" => false, "data"=>'STORE CLOSED'));
        //             }
        //         }elseif($selDay == "Sunday"){
        //             if($date_time >= $twelePMtime && $date_time <= $sixPMtime){
        //                 //$data= array("status"=>"Succefully","msg"=>"STORE 2 : SUNDAY");
        //                 $DTstatus = true;
        //             }else{
        //                 return(array("status" => false, "data"=>'STORE CLOSED'));
        //             }
        //         }else{
        //             if($date_time >= $tenhalfAMtime && $date_time <= $sevenPMtime){
        //                 //$data= array("status"=>"Succefully","msg"=>"STORE 2 : TUE-SAT");
        //                 $DTstatus = true;
        //             }else{
        //                 return(array("status" => false, "data"=>'STORE CLOSED'));
        //             }
        //         }
        //     }elseif($store_id == 3 || $store_id == 5){
        //         if($selDay == "Monday" ){
        //             $data= array("status"=>"Fail","msg"=>"Store 3 & 5 closed: MONDAY HOLIDAY");
        //         }elseif($selDay == "Sunday"){
        //             if($date_time >= $twelePMtime && $date_time <= $sixPMtime){
        //                 //$data= array("status"=>"Succefully","msg"=>"STORE 3 : SUNDAY");
        //                 $DTstatus = true;
        //             }else{
        //                 return(array("status" => false, "data"=>'STORE CLOSED'));
        //             }
        //         }else{
        //             if($date_time >= $tenAMtime && $date_time <= $sevenPMtime){
        //                 //$data= array("status"=>"Succefully","msg"=>"STORE 3 & 5 : TUE-SAT");
        //                 $DTstatus = true;
        //             }else{
        //                 return(array("status" => false, "data"=>'STORE CLOSED'));
        //             }
        //         }
        //     }
        // }else {
        //     return(array("status" => false, "data"=>'DayTime Is Over'));
        //     $DTstatus=false;
        // }

//        if($DTstatus){
//            if($book_date==date('Y-m-d')){
//                if($one_hour_plus < $date_time ){
//                    $DTstatus = true;
//                }else{
//                    $DTstatus  = false;
//                    return(array("status" => false, "data"=>'Under 1 Hour'));
//                }
//            }
//        }

        //    if($DTstatus){

        if (1 == 1) {


            $udt = DB::table('app_users')->where(['id' => $u_id])->get();
            $cart = DB::table('cart')->where(['status' => 1, 'uid' => $u_id, 'revid' => 0])->get();
            $adt = array();
            foreach ($cart as $vl) {
                //$cid = $vl->subcatid;
                array_push($adt, $vl->subcatid);
            }

            $data = new Appointment();
            $data['name'] = $udt[0]->firstname;
            $data['l_name'] = $udt[0]->lastname;
            $data['phone_number'] = $udt[0]->mobile;
            $data['email'] = $udt[0]->email;
            $data['new_services'] = json_encode($adt);
            $data['res_date'] = $book_date;
            $data['res_date1'] = $book_date;
            $data['res_time'] = $book_time;
            $data['userID'] = $u_id;
            $data['store'] = $store_id;
            $data['favourite'] = 0;
            $data['user_type'] = 'Walk_in';
            $data['res_from'] = "Mobile App";

            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
            $data->save();


            // if($DTstatus){
            if (1 == 1) {
                $up = DB::table('cart')->where(['status' => 1, 'uid' => $u_id])->update(['revid' => $data->id, 'status' => 2]);
                return (array("status" => true, "data" => $data->id, 'date' => $book_date, 'time' => $book_time));
            } else {
                return (array("status" => false));
            }
        }

    }


//    public function ReservationDeatils(Request $request){
//
//        $adta = array();
//        foreach($request->services as $vl){
//            array_push($adta, $vl);
//        }
//
//        $data = new Appointment();
//        $data['name'] = strtoupper($request->fname);
//        $data['l_name'] = strtoupper($request->lname);
//        $data['phone_number'] = $request->mobile;
//        $data['email'] = $request->email;
//        $data['new_services'] = json_encode($adta);
//        $data['res_date1'] = $request->res_date;
//        $data['res_time'] = $request->res_time;
//        $data['stylist'] = $request->stylist;
//        $data['store'] = $request->store;
//        $data['res_date'] = date('Y-m-d',strtotime($request->res_date));
//
//        $data['created_at'] = date('Y-m-d H:i:s');
//        $data['updated_at'] = date('Y-m-d H:i:s');
//
//        if ($data->save()) {
//            return (array("status" => true, "data" => '', "message" => 'Successfully Added!'));
//        } else {
//            return (array("status" => false, "data" => '', 'message' => 'Something Wrong! Try Again'));
//        }
//    }


    public function Get_service(Request $request)
    {
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $tot = 0;
        $tdis = 0;
        $reward_point = 0;
        $arr = array();
        $data = DB::table('cart as t1')
            ->join('subservices as t2', "t1.subcatid", '=', 't2.id')
            ->where('t1.uid', '=', $request->uid)
            ->where('t1.cdate', '=', $c_date)
            ->where('t1.status', '=', '2')
            ->get();

        foreach ($data as $val) {
            $dt['cartID'] = $val->cartid;
            $dt['title'] = $val->title;
            $discount = (($val->discount * $val->rate) / 100);
            $dt['rate'] = number_format($val->rate - $discount, 2);
            $dt['reward'] = $val->reward_point;
            $dt['discount'] = $val->discount;
            $tot += $dt['rate'];
            $tdis += $discount;
            $reward_point += $dt['reward'];
            array_push($arr, $dt);
        }

        $arr2 = array();
        $data1 = DB::table('app_users')
            ->where('id', '=', $uid)
            ->get();

        foreach ($data1 as $val) {
            $dt1['firstname'] = $val->firstname;
            $dt1['lastname'] = $val->lastname;
            $dt1['email'] = $val->email;
            $dt1['mobile'] = $val->mobile;
            array_push($arr2, $dt1);
        }

        $wallet = \App\Helper\Helper::getUserAvlPoint($uid);
        $admin = DB::table('users')->where('role', '=', 'super admin')->get();
        return (array("status" => true, "data" => $arr, "data1" => $arr2));

        //return(array("status" => true, "data" => $arr, 'total_price'=>number_format($tot,2), 'total_discount'=>number_format($tdis,2), 'reward_point'=>$reward_point, 'wallet'=>$wallet, "minuse" => 100, "maxuse" => (int)$admin[0]->max_point,
        //"per_redeem" => (int)$admin[0]->per_redeem));
    }

    public function add_concern_form(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {
            if (isset ($id['consents']) && count($id['consents'])) {
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['agreements']) && count($id['agreements'])) {
                foreach ($id['agreements'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }

        }
        //  return response(['status'=> true,'id'=>$id]);
        return response(['status' => true]);

    }

    public function add_concern_form_covid(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $sid = $request->sid;
        $res_date = $request->res_date;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        Storage::put('covid.txt', $json_dta);

        if (sizeof($id) > 0) {
            if (isset ($id['agreements']) && count($id['agreements'])) {
                foreach ($id['agreements'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            return response(['status' => true]);
        } //return response(['status'=> true,'id'=>$id]);
        else {
            return response(['status' => false]);
        }
    }


    public function add_concern_form_eyelash(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $sid = $request->sid;
        $res_date = $request->res_date;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);

        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }

        }
        //return response(['status'=> true,'id'=>$id]);
        return response(['status' => true]);
    }


    public function add_concern_form_facial(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $sid = $request->sid;
        $res_date = $request->res_date;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        if (sizeof($id) > 0) {
            if (isset ($id['agreements']) && count($id['agreements'])) {
                foreach ($id['agreements'] as $key => $value) {

                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            Storage::put('consent_data.txt', $json_dta);

            return response(['status' => true]);
        } else {
            return response(['status' => false]);
        }
        //return response(['status'=> true,'id'=>$id]);
    }


    public function add_concern_form_lashbro(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $sid = $request->sid;
        $res_date = $request->res_date;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);

        if (sizeof($id) > 0) {

            if (isset ($id['agreements']) && count($id['agreements'])) {
                foreach ($id['agreements'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['consents']) && count($id['consents'])) {
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }

        }
        //return response(['status'=> true,'id'=>$id]);
        return response(['status' => true]);
    }

    public function add_concern_form_skincare(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $sid = $request->sid;
        $res_date = $request->res_date;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        Storage::put('dd.txt', $json_dta);
        // dd($id);
        if (sizeof($id) > 0) {


            if (isset ($id['skintypes']) && count($id['skintypes'])) {
                foreach ($id['skintypes'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['skincares']) && count($id['skincares'])) {
                foreach ($id['skincares'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['reactions']) && count($id['reactions'])) {
                foreach ($id['reactions'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['ladies']) && count($id['ladies'])) {
                foreach ($id['ladies'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['agreements']) && count($id['agreements'])) {
                foreach ($id['agreements'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
        }
        //return response(['status'=> true,'id'=>$id]);
        return response(['status' => true]);
    }

    public function add_concern_form_threading(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $sid = $request->sid;
        $res_date = $request->res_date;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        Storage::put('ddt.txt', $json_dta);
        if (sizeof($id) > 0) {
            if (isset ($id['consents']) && count($id['consents'])) {
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['agreements']) && count($id['agreements'])) {
                foreach ($id['agreements'] as $key => $value) {
                    foreach ($value as $k => $v) {
                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }

        }
        return response(['status' => true]);
    }
    //update service
    //public function updateBookAppointment(Request $request){

    /*$u_id = $request->u_id;
    $wallet_amt=$request->wallet_amt;
    $id = $request->id;
    $book_date = $request->book_date;
    $book_time = $request->book_time;
    //$reservation_id = $request->reservation_id;

     // reservation
         $up = DB::table('reservation')
         ->where(['userID'=>$u_id,'res_date1'=>$book_date,'res_time'=>$book_time])
        ->update(['new_services'=>$id]);

        $dataw = new Wallet();
        $dataw['user_id'] = $u_id;
        $dataw['service'] = $id;
        $data['date'] = $request->book_date;
        $data['time'] = $request->book_time;
       // $data['res_id'] =$reservation_id;
        $dataw['amount'] = $wallet_amt;
        $dataw['cashtype'] = "Credit";
        $dataw['name'] = "Reward";
        $dataw['created_at'] = date('Y-m-d H:i:s');
        $dataw['updated_at'] = date('Y-m-d H:i:s');
        $dataw->save();

        /* $up1 = DB::table('tb_wallet')
           ->where(['user_id'=>$u_id,'res_date'=>$book_date])
           ->update(['service'=>$id,'amount'=>$wallet_amt]);
        */

    /*if($dataw) {
          return response(['status'=> true,'rid'=>$reservation_id]);
    }
    else {
         return response(['status'=> false]);
    } */

    /* $u_id = $request->u_id;
     $wallet_amt=$request->wallet_amt;
     $id = $request->id;
     $book_date = $request->book_date;
     $book_time = $request->book_time;
     //$id=json_decode($id, true);

    // reservation
      $up = DB::table('reservation')
      ->where(['userID'=>$u_id,'res_date1'=>$book_date,'res_time'=>$book_time])
      ->update(['new_services'=>$id]);


        $dataw = new Wallet();
         $dataw['user_id'] = $u_id;
         $dataw['service'] = $id;
         $dataw['amount'] = $wallet_amt;
         $dataw['cashtype'] = "Credit";
         $dataw['name'] = "Reward";
          $data['res_date'] = $book_date;
         $data['res_time'] = $book_time;
         $dataw['created_at'] = date('Y-m-d H:i:s');
         $dataw['updated_at'] = date('Y-m-d H:i:s');
         $dataw->save();

     /* $up1 = DB::table('tb_wallet')
             ->where(['user_id'=>$u_id,'res_date'=>$book_date])
             ->update(['service'=>$id,'amount'=>$wallet_amt]);*/

    /*  if($up) {
            return response(['status'=> true]);
      }
      else {
           return response(['status'=> false]);
      }
}*/

    public function updateBookAppointment(Request $request)
    {

        $res_id = $request->res_id;
        $u_id = $request->u_id;
        $wallet_amt = $request->wallet_amt;
        $id = $request->id;
        $book_date = $request->book_date;
        $book_time = $request->book_time;
        //$id=json_decode($id, true);

        // reservation
        $up = DB::table('reservation')
            ->where(['userID' => $u_id, 'res_date1' => $book_date, 'res_time' => $book_time])
            ->update(['new_services' => $id]);


        $dataw = new Wallet();
        $dataw['user_id'] = $u_id;
        $dataw['sign_in'] = $res_id;
        $dataw['service'] = $id;
        $dataw['amount'] = $wallet_amt;
        $dataw['cashtype'] = "Credit";
        $dataw['name'] = "Reward";
        $dataw['res_date'] = $book_date;
        $dataw['res_time'] = $book_time;

        //$dataw['created_at'] = date('Y-m-d H:i:s');
        //$dataw['updated_at'] = date('Y-m-d H:i:s');

        $dataw->save();
        if ($dataw) {
            return response(['status' => true]);
        } else {
            return response(['status' => false]);
        }

    }

    public function Finalsignin(Request $request)
    {
        $u_id = $request->u_id;
        $final_status = 'Done';
        $book_date = $request->book_date;

        $up = DB::table('reservation')
            ->where(['userID' => $u_id, 'res_date1' => $book_date])
            ->update(['final_status' => $final_status]);

        if ($up) {
            return response(['status' => true]);
        } else {
            return response(['status' => false]);
        }
    }

    //concent form list
    public function add_concern_form_waxing(Request $request)
    {
        Log::info("form: {$request->form_name} | request: " . json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $phone = $request->phone;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                //  dd('hoi');
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data->phone = $phone;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->phone = $phone;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);


    }

    //bridal
    public function add_concern_form_bridal(Request $request)
    {
        Log::info("form: {$request->form_name} | request: " . json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {


            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);
    }

    //concent form list

    public function add_concern_form_color_collection(Request $request)
    {
        Log::info("form: {$request->form_name} | request: " . json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {
            if (isset ($id['consents']) && count($id['consents'])) {
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);
    }

    public function add_concern_form_heenatatoo(Request $request)
    {
        Log::info("form: {$request->form_name} | request: " . json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                //  dd('hoi');
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);

    }

    public function add_concern_form_tatoo(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                //  dd('hoi');
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);

    }

    public function add_concern_form_chemical_service(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                //  dd('hoi');
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);

    }

    public function add_concern_form_mirror(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                //  dd('hoi');
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);

    }

    public function add_concern_form_adult(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                //  dd('hoi');
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);

    }

    public function add_concern_form_micro_blanding(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                //  dd('hoi');
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['dropdown']) && count($id['dropdown'])) {
                //  dd('hoi');
                foreach ($id['dropdown'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['radioButtons']) && count($id['radioButtons'])) {
                //  dd('hoi');
                foreach ($id['radioButtons'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);

    }

    public function add_concern_form_micro_blanding_inform(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                //  dd('hoi');
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
        }
        return response(['status' => true]);

    }

    public function add_concern_form_micro_blanding_decloser(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['consents']) && count($id['consents'])) {
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
        }
        return response(['status' => true]);

    }

    public function add_concern_form_micro_blanding_fees(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
        }
        return response(['status' => true]);

    }

    public function add_concern_form_patient(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['patientName']) && count($id['patientName'])) {
                foreach ($id['patientName'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['date']) && count($id['date'])) {
                foreach ($id['date'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['clientSign']) && count($id['clientSign'])) {
                foreach ($id['clientSign'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
        }
        if (isset ($id['date2']) && count($id['date2'])) {
            foreach ($id['date2'] as $key => $value) {
                foreach ($value as $k => $v) {

                    $data1 = new Concernform();
                    $data1->u_id = $uid;
                    $data1->service_id = $sid;
                    $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                    $data1['check_label'] = $k;
                    $data1['check_value'] = $v;
                    $data1['created_at'] = $res_date;
                    $data1['updated_at'] = date('Y-m-d H:i:s');
                    $data1->save();
                    if (!$data1->id) {
                        $sts = false;
                        return response(['status' => true]);
                    }
                }
                $ins++;
            }
        }
        if (isset ($id['techSign']) && count($id['techSign'])) {
            foreach ($id['techSign'] as $key => $value) {
                foreach ($value as $k => $v) {

                    $data1 = new Concernform();
                    $data1->u_id = $uid;
                    $data1->service_id = $sid;
                    $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                    $data1['check_label'] = $k;
                    $data1['check_value'] = $v;
                    $data1['created_at'] = $res_date;
                    $data1['updated_at'] = date('Y-m-d H:i:s');
                    $data1->save();
                    if (!$data1->id) {
                        $sts = false;
                        return response(['status' => true]);
                    }
                }
                $ins++;
            }
        }

        return response(['status' => true]);

    }

    public function add_concern_form_pre(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['clientName']) && count($id['clientName'])) {
                foreach ($id['clientName'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['sign']) && count($id['sign'])) {
                foreach ($id['sign'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['date']) && count($id['date'])) {
                foreach ($id['date'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }
        }
        if (isset ($id['therapistName']) && count($id['therapistName'])) {
            foreach ($id['therapistName'] as $key => $value) {
                foreach ($value as $k => $v) {

                    $data1 = new Concernform();
                    $data1->u_id = $uid;
                    $data1->service_id = $sid;
                    $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                    $data1['check_label'] = $k;
                    $data1['check_value'] = $v;
                    $data1['created_at'] = $res_date;
                    $data1['updated_at'] = date('Y-m-d H:i:s');
                    $data1->save();
                    if (!$data1->id) {
                        $sts = false;
                        return response(['status' => true]);
                    }
                }
                $ins++;
            }
        }
        if (isset ($id['sign2']) && count($id['sign2'])) {
            foreach ($id['sign2'] as $key => $value) {
                foreach ($value as $k => $v) {

                    $data1 = new Concernform();
                    $data1->u_id = $uid;
                    $data1->service_id = $sid;
                    $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                    $data1['check_label'] = $k;
                    $data1['check_value'] = $v;
                    $data1['created_at'] = $res_date;
                    $data1['updated_at'] = date('Y-m-d H:i:s');
                    $data1->save();
                    if (!$data1->id) {
                        $sts = false;
                        return response(['status' => true]);
                    }
                }
                $ins++;
            }
        }
        if (isset ($id['date2']) && count($id['date2'])) {
            foreach ($id['date2'] as $key => $value) {
                foreach ($value as $k => $v) {

                    $data1 = new Concernform();
                    $data1->u_id = $uid;
                    $data1->service_id = $sid;
                    $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                    $data1['check_label'] = $k;
                    $data1['check_value'] = $v;
                    $data1['created_at'] = $res_date;
                    $data1['updated_at'] = date('Y-m-d H:i:s');
                    $data1->save();
                    if (!$data1->id) {
                        $sts = false;
                        return response(['status' => true]);
                    }
                }
                $ins++;
            }
        }

        return response(['status' => true]);

    }

    public function add_concern_form_child(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                //  dd('hoi');
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);

    }

    public function add_concern_form_priceing_concent(Request $request)
    {
        Log::info("form: {$request->form_name} | request: ".json_encode($request->all()));
        $c_date = date("yy-m-d");
        $uid = $request->uid;
        $res_date = $request->res_date;
        $sid = $request->sid;
        $json_dta = $request->json_dta;
        $ins = 0;
        $id = json_decode($json_dta, true);
        // Storage::put('wax.txt', $json_dta);
        if (sizeof($id) > 0) {

            if (isset ($id['consents']) && count($id['consents'])) {
                //  dd('hoi');
                foreach ($id['consents'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data = new Concernform();
                        $data->u_id = $uid;
                        $data->service_id = $sid;
                        $data->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data['check_label'] = $k;
                        $data['check_value'] = $v;
                        $data['created_at'] = $res_date;
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        if (!$data->id) {
                            $sts = false;
                        }
                    }
                    $ins++;
                }
            }
            if (isset ($id['textfields']) && count($id['textfields'])) {
                foreach ($id['textfields'] as $key => $value) {
                    foreach ($value as $k => $v) {

                        $data1 = new Concernform();
                        $data1->u_id = $uid;
                        $data1->service_id = $sid;
                        $data1->form_name = $request->exists('form_name') ? $request->form_name : null;
                        $data1['check_label'] = $k;
                        $data1['check_value'] = $v;
                        $data1['created_at'] = $res_date;
                        $data1['updated_at'] = date('Y-m-d H:i:s');
                        $data1->save();
                        if (!$data1->id) {
                            $sts = false;
                            return response(['status' => true]);
                        }
                    }
                    $ins++;
                }
            }


        }
        return response(['status' => true]);

    }
}
