<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\UserLogin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Helper\helper;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    public function Registration(Request $request){


        $user = DB::table('app_users')->where('mobile','=',$request->mobile)->orWhere('email','=',$request->email)->get();

        if(count($user) > 0){
            return(array("status" => false, "data" => 'All Ready Exit'));
        }else{

            $data = new UserLogin();
            $data['firstname'] = $request->firstname;
            $data['lastname'] = $request->lastname;
            $data['mobile'] = $request->mobile;
            $data['email'] = $request->email;
            $data['password'] = $request->password;

            if ($data->save()) {
                return (array("status" => true, "data" => ''));
            } else {
                return (array("status" => false, "data" => ''));
            }

        }
    }

    public function Login(Request $request){
        $email = $request->u_emailid;
        $password = $request->u_password;

        $edata = db::table("app_users")->where(["email"=>$request->u_emailid])->count();
        if($edata == 0){
            return(array("status" => false, "data" => 'Invalid Email'));
        }
        
        $pdata = db::table("app_users")->where(["password"=>$request->u_password])->count();
        if($pdata == 0){
            return(array("status" => false, "data" => 'Invalid Password'));
        }

        $data = db::table("app_users")->where(["email"=>$email, "password"=>$password])->get();
        if(count($data) > 0){
            return (array("status" => true, "data" => $data));
        }
        else
        {
            return(array("status" => false, "data" => 'Invalid Email or Password'));
        }
    }

    public function ChangePassword(Request $request){
        $cid = $request->cid;
        $old_pass = $request->old_pass;
        $new_pass = $request->new_pass;

        $udata = DB::table('app_users')->where('id','=',$cid)->get();
        if(count($udata) > 0){
            $pwd = $udata[0]->password;
            if($old_pass == $pwd){
                $up = DB::table('app_users')->where('id','=',$cid)->update(['password'=>$new_pass]);
                if($up){
                    return (array("status" => true, "data" => 'Password updated successfully'));
                }else{
                    return(array("status" => false, "data" => 'Something Went Wrong! Please Try Again'));
                }
            }else{
                return(array("status" => false, "data" => 'Old Password is not matched'));
            }
        }

    }

    public function ForgetPassword(Request $request){
        $email = $request->email;
        $udata = DB::table('app_users')->where('email','=',$email)->get();
        if(count($udata) > 0){

            Mail::send('forgetMail', ['name' => $udata[0]->firstname, 'email' => $udata[0]->email, 'password' => $udata[0]->password] , function($message)  {
                $message->subject('BombaySalon&Spa');
                $message->from('info@xirainfotech.com','BombaySalon&Spa !!!');
                $message->to(Input::get('email'));
            });

            if($udata){
                return (array("status" => true));
            }else{
                return(array("status" => false));
            }

        }else{
            return(array("status" => false, "data" => 'Not Found'));
        }

    }


}
