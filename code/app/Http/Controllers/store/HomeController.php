<?php

namespace App\Http\Controllers\store;

use App\Http\Middleware\WebsiteLoginMiddleware;
use App\admin\UserDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Input;
use Hash;


class HomeController extends Controller
{
    public function Settings(){
        $id = Session::get('StoreLogin')['id'];
        $data = db::table("users")->where(["id"=>$id])->get();
        return view("store.settings",compact('data'));
    }

    public function update_Upass(Request $request){
        $id = $request->login_id;
        $username = $request->username;
        
        if(empty($username)){
            return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => 'Please Enter Your Username'));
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
                $data->updated_by = $id;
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
        $id = Session::get('StoreLogin')['id'];
        $data = db::table("users")->where(["id"=>$id])->get();
        return view("store.myAccount",compact('data'));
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

                $data->updated_by = $id;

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

