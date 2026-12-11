<?php

namespace App\Http\Controllers\store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function Login(){
        return view('store.login');
    }

    public function index(){
        $store = Session::get('StoreLogin')['store_id'];
        $today_signin = DB::table('sign_in')->where(['date' =>date('Y-m-d')])->count();
        $total_signin = DB::table('sign_in')->whereNull('deleted_at')->count();
        $today_appt = DB::table('reservation')->whereNull('deleted_at')->where(['res_date' =>date('Y-m-d'),'store'=>$store])->count();
        $stylist = DB::table('users')->where(['role' =>'Stylist', 'store_id'=>$store])->count();

        $sign = DB::table('sign_in')->whereNull('deleted_at')->where(['date'=>date('Y-m-d'), 'status'=>0])->orderBy('date','desc')->get();
        $appt = DB::table('reservation')->whereNull('deleted_at')->where(['res_date'=>date('Y-m-d'), 'status'=>0, 'store'=>$store])->orderBy('res_date','desc')->get();

        return view('store.index', compact('today_signin','total_signin', 'today_appt','stylist','sign','appt'));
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
            $status = false;
            $data = DB::table('users')
                ->where(['username'=>$request->emailaddress,'status'=>1])
                ->get();
//            print_r($data);
            if(count($data)>0){
                $hashPassword = $data[0]->password;
                if (Hash::check($request->password, $hashPassword)) {
                    $status = true;
                    unset($data[0]->password);
                    $data = (json_decode(json_encode($data[0]),true));
                    Session::put('StoreLogin',$data);
                }
            }
            if ($status) {
                return(array("status"=>true,"statusCode"=>'100',"data"=>'','message'=>'Successfully Login'));
            } else {
                return(array("status"=>false,"statusCode"=>'102',"data"=>'','message'=>'Wrong Login Details! Try Again'));
            }
        }
    }

    public function Logout(){
        Session::forget('StoreLogin');
        return redirect(route('store.panel.login'));
    }

}
