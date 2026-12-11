<?php

namespace App\Http\Controllers\api;
use App\admin\Appointment;
use App\admin\WalkIn;
use App\admin\Wallet;
use App\app_users;
use App\Concernform;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DateTime;
use App\Qrcode;
use App\UserLogin;
use App\admin\Cart;
use Storage;

class IosController extends Controller
{
    public function UserData(Request $request){
        $mb_no = $request->mb_no;
        $arr = array();
        $data = DB::table('app_users')
                ->where('mobile', $mb_no)
                ->get();
       if (count($data) > 0) {
            return(array("status" => true, "data" => $data));
        }else{
            return(array("status" => false));
        }
    }
    public function UserRegistration(Request $request)
    {
        $fname = $request->fname;
        $lname = $request->lname;
        $mb_no = $request->mb_no;
        $email=$request->email;
        $book_date = date("Y-m-d");
        $book_time = $request->book_time;
        $howknow = $request->howknow;
        $stylist = $request->stylist;
        $zipcode = $request->zipcode;
        
       // $total_amt = $request->total_amt;
        $id = $request->id;
        $s_id = $request->sid;
        $store=$request->store;
        
        $data1 = DB::table('app_users')
                ->where('mobile', $mb_no)
                ->get();
                 foreach ($data1 as $val){
                     $dt1['id'] = $val->id;
                }
       if (count($data1) > 0) {
                        $data = new Appointment();
                        $data['name'] = $fname;
                        $data['l_name'] = $lname;
                        $data['userID'] = $dt1['id'];
                        //$data['total_amt'] =$request->total_amt;
                        $data['phone_number'] = $mb_no;
                        $data['email'] = $email;
                        $data['new_services'] = $id;
                        $data['res_date'] = date('Y-m-d',strtotime($book_date));
                        $data['res_date1'] = date('Y-m-d',strtotime($book_date));
                        $data['res_time'] = date("h:i:sa");;
                        $data['store'] =  $store;
                        $data['howknow'] =  $howknow;
                        $data['stylist'] =  $stylist;
                        $data['zipcode'] =  $zipcode;
                        $data['favourite'] = 0;
                        $data['user_type'] = 'Appt';
                        $data['res_from'] = "Mobile App";
                        $data['created_at'] = date('Y-m-d H:i:s');
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        return(array("status" => true, "data" => $data, "uid" =>$dt1['id'] ));
        }else{
           
            $datauid = new UserLogin();
            $datauid['firstname'] = $request->fname;
            $datauid['lastname'] = $request->lname;
            $datauid['mobile'] = $request->mb_no;
            $datauid['email'] = $request->email;
            $datauid['password'] = '123';
            $datauid->save();
            $datauid->id;    
            
                        $data = new Appointment();
                        $data['name'] = $datauid['firstname'];
                        $data['l_name'] = $datauid['lastname'];
                        $data['userID'] = $datauid->id;  
                       // $data['total_amt'] =$request->total_amt;
                        $data['phone_number'] = $mb_no;
                        $data['email'] = $datauid['email'];
                        $data['new_services'] = $id;
                        $data['res_date'] = date('Y-m-d',strtotime($book_date));
                        $data['res_date1'] = date('Y-m-d',strtotime($book_date));
                        $data['res_time'] = date("h:i:sa");;
                        $data['store'] =  $store;
                        $data['howknow'] =  $howknow;
                        $data['stylist'] =  $stylist;
                        $data['zipcode'] =  $zipcode;
                        $data['favourite'] = 0;
                        $data['user_type'] = 'Appt';
                        $data['res_from'] = "Mobile App";
                        $data['created_at'] = date('Y-m-d H:i:s');
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data->save();
                        return(array("status" => true, "data" => $data, "uid" =>$datauid->id));
           // return(array("status" => false));
        }
    }
}
