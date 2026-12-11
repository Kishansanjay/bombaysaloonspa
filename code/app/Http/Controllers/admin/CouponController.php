<?php

namespace App\Http\Controllers\admin;

use App\admin\Coupon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('tb_coupon')->orderBy('id','desc')->paginate(10);
        return view('admin.couponList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.coupon');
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
            'coupon_on' => 'required',
            'coupon_code' => [
                'required',
                Rule::unique('tb_coupon')->where(function($query) use ($request) {
                    $query->whereNull('deleted_at');
                })
            ],
        ],[
            'coupon_on.required' => 'Please select Offer Type !!!<br>',
            'coupon_code.unique' => 'Coupon Code All Ready Exist <br>'
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = new Coupon();

            $filename = "";
            $destinationPath = 'uploads/offer';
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

                $data->coupon_name = $request->coupon_name;
                $data->coupon_code = $request->coupon_code;
                $data->use_code = $request->use_code;
                $data->coupon_on = $request->coupon_on;
                if($request->coupon_on == 'Per'){
                    $data->discount = $request->per_amt;
                }else{
                    $data->discount = $request->fix_amt;
                }
                $data->sdate = $request->sdate;
                $data->edate = $request->edate;
                $data->description = $request->description;
                $data->status = $request->status;

                $data->created_by = Auth::user()->id;
                $data->updated_by = Auth::user()->id;
                //print_r($data);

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
        $data = Coupon::find($id);
        return view('admin.coupon',compact('data'));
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
            'coupon_on' => 'required',
            'coupon_code' => [
                'required',
                Rule::unique('tb_coupon')->where(function($query) use ($request,$id) {
                    $query
                        ->whereNull('deleted_at')
                        ->where('id', '!=', $id);
                })
            ]
        ],[
            'coupon_on.required' => 'Please select Offer Type !!!<br>',
            'coupon_code.unique' => 'Coupon Code All Ready Exist <br>'
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{

            $data = Coupon::find($id);

            $filename = "";
            $destinationPath = 'uploads/offer';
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

                $data->coupon_name = $request->coupon_name;
                $data->coupon_code = $request->coupon_code;
                $data->use_code = $request->use_code;
                $data->coupon_on = $request->coupon_on;
                if($request->coupon_on == 'Per'){
                    $data->discount = $request->per_amt;
                }else{
                    $data->discount = $request->fix_amt;
                }
                $data->sdate = $request->sdate;
                $data->edate = $request->edate;
                $data->description = $request->description;
                $data->status = $request->status;

                $data->created_by = Auth::user()->id;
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = DB::table('tb_coupon')->whereNull('deleted_at')->where(['id'=>$id])->delete();
        if($data){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Deleted Details!'));
        }else{
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Something went wrong! Try Again!'));
        }
    }

    public function status(Request $request){
        $data = Coupon::find($request->id);
        if($data->status == 0){
            $data->status = 1;
        }else{
            $data->status = 0;
        }
        $data->save();
    }
}
