<?php

namespace App\Http\Controllers\admin;

use App\admin\Signin;
use App\admin\Appointment;
use App\admin\Wallet;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SigninController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('sign_in')->orderBy('date','desc')->paginate('15');
        return view('admin.signinList',compact('data'));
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
        $data = Appointment::find($id);
        return view('admin.forms.signin',compact('data'));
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
            //'title' => 'required',
        ],[
            //'title.required' => 'Enter Blog Title !!!<br>',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{

            $data = Signin::find($id);

            $adta = array();
            foreach($request->services as $vl){
                array_push($adta, $vl);
            }

            $data->new_services = json_encode($adta);
            $data->stylist = $request->stylist;
            $data->done_by = $request->done_by;

            $data->created_by = Auth::user()->id;
            $data->updated_by = Auth::user()->id;

            if($data->save()){

                $pt = \App\Helper\Helper::GetSigninRewardPoint($id);

                $point = DB::table('tb_wallet')->where(['sign_id' => $id])->update(['service'=>json_encode($adta), 'amount'=>$pt]);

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
        $data = DB::table('reservation')->whereNull('deleted_at')->where(['id'=>$id])->delete();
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
        $data1 = DB::table('reservation')->where('res_date','=',date('Y-m-d'))->orderBy('res_date','desc')->paginate('15');
        $data = DB::table('sign_in')->where('date','=',date('Y-m-d'))->orderBy('date','desc')->paginate('15');
        return view('admin.todaySignin',compact('data','data1'));
    }

    public function SigninPrint($id){
        $data = Appointment::find($id);
        return view('admin.SigninPrint',compact('data'));
    }

    public function signinSearch(Request $request){
        if($request->ajax())
        {
            if(isset($request->text)){
                $text = $request->text;

                $arr1 = explode(",", $request->filter);
                $date1 = $arr1[0];
                $date2 = $arr1[1];
                $store = $request->storeid;

                if ($store == "" || $store == null) {
                    $data = db::table("reservation")->whereBetween("res_date1", [$date1, $date2])->orderBy('id','desc')->paginate('15');
                }else{
                    $data = db::table("reservation")->where(['storeID'=>$store])->whereBetween("res_date1", [$date1, $date2])->orderBy('id','desc')->paginate('15');
                }
                return view('admin.forms.SignSearch', compact('data'))->render();
            }else{
                $data = DB::table('reservation')->orderBy('res_date1','desc')->orderBy('id','desc')->paginate('15');
                return view('admin.forms.SignSearch', compact('data'))->render();
            }
        }
    }
}
