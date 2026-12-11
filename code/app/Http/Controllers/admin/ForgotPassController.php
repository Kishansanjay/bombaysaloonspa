<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\User;
use Illuminate\Support\Facades\Auth;
use Hash;
use Mail;
use App\admin\tb_password_reset;
use App\DaxitHelper\helper;
use Illuminate\Support\Facades\DB;

class ForgotPassController extends Controller
{
    public function reset_pass(Request $request){
        $email = $request->email;
        if($email==""||$email==null||empty($email)){
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>"Please Enter Email Address 1"));
        }else{
            $check = db::table("users")->where(["email"=>$email])->get();
            if(count($check)>0){
                $rand = rand(100000,999999);
                $rand1 = rand(100000,999999);
                $token = base64_encode($rand1.date("s:i:h Y-m-d").$rand);
                $expiry = date('Y-m-d H:i:s', strtotime("+1 day"));
                $login_id = $check[0]->id;
                $data = new tb_password_reset();
                $data->email = $request->email_address;
                $data->token = $token;
                $data->expiry_date = $expiry;
                $data->login_id = $login_id;
                $data->created_at = date("Y-m-d H:i:s");
                $data->save();
                if(($data->id)>0){
                    $maild = array("token"=>$data->token);
                    Mail::send('admin.forgotpass_Mail', $maild, function($message) use($email){
                        $message->to($email, 'Merchant-Square Password Recovery')->subject('Merchant-Square Password Recovery');
                        $message->from('xirainfotechindia@gmail.com','Merchant-Square Password Recovery');
                    });
                    return array("status"=>true,"data"=>'',"message"=>"Thank You !<br>The Password Reset link sent your email address, please check your inbox.");
                }else{
                    return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>"Something Went Wrong! Please try Again"));
                }
            }else{
                return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>"Your Email Address is not Registered"));
            }
        }
    }


    public function change_password($token){
        $decode = $token;
        $today = date("Y-m-d H:i:s");
        $errors1 = array();
        $data = db::table("tb_password_reset")->where("token","=",$decode)->get();
        if(count($data)>0){
            if($data[0]->status == "expired"){
                $expired = "Your Reset Password Link Is Expired";
                array_push($errors1,$expired);
                return view("admin.reset_pass",compact('errors1'));
            }else{
                $today = date("Y-m-d H:i:s");
                $expiry = date("Y-m-d H:i:s",strtotime($data[0]->expiry_date));
                if($expiry>=$today){
                    return view("admin.reset_pass",compact('data'));
                }else{
                    $expired = "Your Reset Password Link Is Expired";
                    array_push($errors1,$expired);
                    return view("admin.reset_pass",compact('errors1'));
                }
            }
        }else{
            $notexist = "You Are Trying To Access Invalid Request";
            array_push($errors1,$notexist);
            return view("admin.reset_pass",compact('errors1'));
        }
    }

}
