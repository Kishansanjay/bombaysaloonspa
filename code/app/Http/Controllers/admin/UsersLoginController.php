<?php

namespace App\Http\Controllers\admin;

use App\admin\UserDetail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsersLoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('users')->where(['role' =>'StoreAdmin'])->orderBy('id','desc')->get();
        return view('admin.userloginList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.forms.userlogin');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required',
            'mobile' => [Rule::unique('users')->where(function ($query) use ($request)  {
                $query->whereNotNull('mobile');
            })],
            'email' => [Rule::unique('users')->where(function ($query) use ($request)  {
                $query->whereNotNull('email');
            })],
            'username' => [Rule::unique('users')->where(function ($query) use ($request)  {
                $query->whereNotNull('username');
            })],
        ],[
            'name.required' => 'Please enter name !!!',
            'mobile.unique' => 'Mobile number already used. Enter other mobile number !!!',
            'email.unique' => 'Email Id already used. Enter other Email !!!',
            'username.unique' => 'Username already used. Enter other Username !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = new UserDetail();
            $filename = "";
            $destinationPath = 'uploads/user';
            $status = true;
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                if($files->getMimeType()=="image/png" || $files->getMimeType()=="image/jpeg"){
                    $filename=strtotime(date('d-m-Y h:i:s')).".".$files->getClientOriginalExtension();
                    $data->image = $filename;
                    $files->move($destinationPath,$filename);
                }else{
                    $status=false;
                }
            }

            if($status){
                $data->name = ucfirst($request->name);
                $data->mobile = $request->mobile;
                $data->role = 'StoreAdmin';
                $data->address = $request->address;
                $data->date = $request->date;
                $data->email = $request->email;
                $data->store_id = $request->store;
                $data->username = $request->username;
                $data->password = Hash::make($request->password);
                $data->pwd = $request->password;
                $data->status = 1;

                $data->created_at = date('Y-m-d H:i:s');
                $data->updated_at = date('Y-m-d H:i:s');

                if($data->save()){
                    return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Added!'));
                }else{
                    return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
                }
            }else {
                return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => 'Upload jpeg or Png Image!'));
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = UserDetail::find($id);
        return view('admin.forms.userlogin',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required',
            'mobile' => [Rule::unique('users')->where(function ($query) use ($request,$id)  {
                $query->whereNotNull('mobile')->where('id','!=',$id);
            })],
            'email' => [Rule::unique('users')->where(function ($query) use ($request,$id)  {
                $query->whereNotNull('email')->where('id','!=',$id);
            })],
            'username' => [Rule::unique('users')->where(function ($query) use ($request,$id)  {
                $query->whereNotNull('username')->where('id','!=',$id);
            })],
        ],[
            'name.required' => 'Please enter name !!!',
            'mobile.unique' => 'Mobile number already used. Enter other mobile number !!!',
            'email.unique' => 'Email Id already used. Enter other Email !!!',
            'username.unique' => 'Username already used. Enter other Username !!!',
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
                    if(!empty($data->image)) {
                        unlink($destinationPath . '/' . $data->image);
                    }
                    $data->image = $filename;
                    $files->move($destinationPath,$filename);
                }else{
                    $status=false;
                }
            }

            if($status){
                $data->name = ucfirst($request->name);
                $data->mobile = $request->mobile;
                //$data->role = $request->role;
                $data->address = $request->address;
                $data->date = $request->date;
                $data->email = $request->email;
                $data->store_id = $request->store;
                $data->username = $request->username;
                $data->password = Hash::make($request->password);
                $data->pwd = $request->password;
                $data->created_at = date('Y-m-d H:i:s');
                $data->updated_at = date('Y-m-d H:i:s');

                if($data->save()){
                    return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Added!'));
                }else{
                    return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
                }
            }else {
                return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => 'Upload jpeg or Png Image!'));
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function status(Request $request){
        $data = UserDetail::find($request->id);
        if($data->status == 0){
            $data->status = 1;
        }else{
            $data->status = 0;
        }
        $data->save();
    }
}
