<?php

namespace App\Http\Controllers\admin;

use App\admin\UserDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Hash;
use File;
use Illuminate\Support\Facades\Input;
use Mail;
use Session;

class HomeController extends Controller
{
   /* public function __construct()
    {
        if(!Session::has("adminuser")){
            return redirect(URL('/admin/erplogin'));
        }
    }*/

    /*public function index(){
        $sign = DB::table('sign_in')->whereNull('deleted_at')->where(['date'=>date('Y-m-d'), 'status'=>0])->orderBy('date','desc')->get();
        $appt = DB::table('reservation')->whereNull('deleted_at')->where(['res_date'=>date('Y-m-d'), 'status'=>0])->orderBy('res_date','desc')->get();
        return view('admin.index',compact('sign','appt'));
    }*/
    
    /* ravi correction start here */
    public function index()
    {
          $sign = DB::table('sign_in')->whereNull('deleted_at')->where(['date'=>date('Y-m-d'), 'status'=>0])->orderBy('date','desc')->get();
          $appt = DB::table('reservation')->whereNull('deleted_at')->where(['res_date'=>date('Y-m-d'), 'res_from'=>"website", 'status'=>0])->orderBy('res_date','desc')->get();
          $appt1 = DB::table('reservation')->whereNull('deleted_at')->where(['res_date'=>date('Y-m-d'),'res_from'=>"Mobile App",'user_type'=>'Appt', 'status'=>0])->orderBy('res_date','desc')->get();
          return view('admin.index',compact('sign','appt','appt1')); 
    }
      /* ravi correction end here */
      
      
      function GetStoreData(){
          $appt = DB::table('reservation')->whereNull('deleted_at')->where(['res_date'=>date('Y-m-d'), 'res_from'=>"website", 'status'=>0])->orderBy('res_date','desc')->get();
          return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => json_encode($appt)));
      }

    public function Settings(){
        $id = Auth::user()->id;
        $data = db::table("users")->where(["id"=>$id])->get();
        return view("admin.settings",compact('data'));
    }

    public function update_Upass(Request $request){
        $id = $request->login_id;
        $username = $request->username;
        if(empty($username)){
            return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => 'Please Enter Username'));
        }else{
            $old_pass = $request->old_pass;
            $new_pass = $request->new_pass;
            $cnew_pass = $request->cnew_pass;
            $ck_data = db::table("users")->where(["id"=>$id])->get();
            if(!Hash::check($old_pass,$ck_data[0]->password)){
                return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => 'Old Password Not Matched'));
            }else if($new_pass != $cnew_pass){
                return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => 'Password Not Matched With Confirm Password'));;
            }else {
                $data = UserDetail::find($id);
                $data->password = Hash::make($request->new_pass);
                $data->username = $request->username;
                $data->updated_at = date("Y-m-d h:i:s");
                $data->updated_by = Auth::user()->id;
                $data->save();
                if(($data->id)>0){
                    return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Updated Password!'));
                }else{
                    return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
                }
            }    
        }
    }

    public function ProfileView(){
        $id = Auth::user()->id;
        $data = db::table("users")->where(["id"=>$id])->get();
        return view("admin.myAccount",compact('data'));
    }

    public function ProfileUpload(Request $request){
        $id = $request->login_id;
        $validator = \Validator::make($request->all(), [
            //'title' => 'required',
        ],[
            //'title.required' => 'Enter Blog Title !!!<br>',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{

            $data = UserDetail::find($id);

            $filename = "";
            $destinationPath = 'uploads/user';
            $status = true;
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                if($files->getMimeType()=="image/png" || $files->getMimeType()=="image/jpeg"){
                    $filename=strtotime(date('d-m-Y h:i:s')).".".$files->getClientOriginalExtension();
                    if(!empty($data->image)){
                        unlink($destinationPath.'/'.$data->image);
                    }
                    $data->image = $filename;
                    $files->move($destinationPath,$filename);
                }else{
                    $status=false;
                }
            }

            if($status){

                $data->name = $request->name;
                // $data->username = $request->username;
                $data->email = $request->email;
                $data->mobile = $request->mobile;
                $data->address = $request->address;
                $data->per_redeem = $request->per_redeem;
                $data->max_point = $request->max_point;

                $data->updated_by = Auth::user()->id;

                if($data->save()){
                    return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Edited Details!'));
                }else{
                    return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
                }
            }else {
                return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => 'Upload jpeg or Png Image!'));
            }
        }

    }

}
