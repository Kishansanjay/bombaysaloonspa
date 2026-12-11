<?php

namespace App\Http\Controllers\admin;

use App\User;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

class LoginController extends Controller
{
//    public function index(){
//        return view('admin.index');
//    }

    public function login(){
        if(Auth::user()){
            return redirect(route('Dashboard'));
        }
        return view('admin.login');
    }

    public function check(Request $request){
        $validator = \Validator::make($request->all(), [
            'emailaddress' => 'required',
            'password' => 'required',
        ],[
            'emailaddress.required' => 'Enter valid email address !',
            'password.required' => 'Enter valid password',
        ]);


        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $userdata = array(
//                'name' => 'Gaurav',
                'email'     => $request->emailaddress,
                'password' => $request->password,
//                'mobile' => '9601064960',
//                'role' => 'super admin',

            );
//            $user = User::create($userdata);
            if(filter_var($request->emailaddress, FILTER_VALIDATE_EMAIL)) {
                //user sent their email
                $login = Auth::attempt(['email' => $request->emailaddress, 'password' => $request->password, 'role'=>'super admin']);
            } else {
                //they sent their username instead
                $login = Auth::attempt(['username' => $request->emailaddress, 'password' => $request->password, 'role'=>'super admin']);
            }
            if ($login) {
                return(array("status"=>true,"statusCode"=>'100',"data"=>'','message'=>'Successfully Login'));
            } else {
                return(array("status"=>false,"statusCode"=>'102',"data"=>'','message'=>'Wrong Login Details! Try Again'));
            }
        }
    }

    function logout(){
        Auth::logout();
        return redirect(route('Login'));
    }

    public function forget()
    {
        return view('admin.forget');
    }
    use SendsPasswordResetEmails;
    public function SendEmail(Request $request){
        dd($this->sendResetLinkEmail($request));
//        dd($request->all());
    }
}
