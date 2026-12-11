<?php

namespace App\Http\Controllers\store;

use App\admin\Signin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;


class SigninController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $store = Session::get('StoreLogin')['role'];
        if($store == 'Stylist'){
            $stylist = Session::get('StoreLogin')['id'];
            $data = DB::table('sign_in')->where('stylist','=',$stylist)->orderBy('date','desc')->get();

        }elseif($store == 'StoreAdmin'){
            $res = Session::get('StoreLogin')['store_id'];
            $data = DB::table('sign_in')->where('store','=',$res)->orderBy('date','desc')->get();
        }
//        $data = DB::table('sign_in')->orderBy('date','desc')->paginate('15');
        return view('store.signinList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        $data = Signin::find($id);
        return view('store.load.signin',compact('data'));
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
        $store = Session::get('StoreLogin')['id'];
        $validator = \Validator::make($request->all(), [
            //'title' => 'required',
        ],[
            //'title.required' => 'Enter Blog Title !!!<br>',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{

            $data = Signin::find($id);

            $data->services = $request->services;
            $data->stylist = $request->stylist;
            $data->done_by = $request->done_by;

            $data->created_by = $store;
            $data->updated_by = $store;

            if($data->save()){
                return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Edited Details!'));
            }else{
                return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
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
        $data = DB::table('sign_in')->whereNull('deleted_at')->where(['id'=>$id])->delete();
        if($data){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Deleted Details!'));
        }else{
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Something went wrong! Try Again!'));
        }
    }

    public function status(Request $request){
        $data = Signin::find($request->id);
        if($data->done_by == 0){
            $data->done_by = 1;
        }else{
            $data->done_by = 0;
        }
        $data->save();
    }

    public function TodaySigninlist()
    {
        $data = DB::table('sign_in')->where('date','=',date('Y-m-d'))->orderBy('date','desc')->get();
        return view('store.signinList',compact('data'));
    }
}
