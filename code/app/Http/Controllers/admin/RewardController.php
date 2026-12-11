<?php

namespace App\Http\Controllers\admin;

use App\admin\RewardModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RewardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('tb_reward')->whereNull('deleted_at')->get();
        return view('admin.rewardList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.forms.reward');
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
            'subservice' => 'required',
            'point' => 'required',
            'value' => 'required',
            'ValidFrom' => 'required',
            'ValidTo' => 'required',
            'OfferCode' => 'required',
        ],[
            //'title.required' => 'Please enter store name !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = new RewardModel();

            //$data->store_no = $request->store_no;
            $data->point = $request->point;
            $data->service = $request->subservice;
            $data->value = $request->value;
            $data->ValidFrom = $request->ValidFrom;
            $data->ValidTo = $request->ValidTo;
            $data->OfferCode = $request->OfferCode;
            $data->created_at = date('Y-m-d H:i:s');
            $data->created_by = Auth::user()->id;
            $data->updated_by = Auth::user()->id;

            if($data->save()){
                return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Added!'));
            }else{
                return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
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
        $data = RewardModel::find($id);
        return view('admin.forms.reward',compact('data'));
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
            'subservice' => 'required',
            'point' => 'required',
            'value' => 'required',
        ],[
            //'title.required' => 'Please enter store name !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = RewardModel::find($id);

            $data->point = $request->point;
            $data->service = $request->subservice;
            $data->value = $request->value;

            $data->created_at = date('Y-m-d H:i:s');
            $data->created_by = Auth::user()->id;
            $data->updated_by = Auth::user()->id;
            $data->updated_at = date('Y-m-d H:i:s');

            if($data->save()){
                return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Added!'));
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
        $data = DB::table('tb_reward')->whereNull('deleted_at')->where(['id'=>$id])->delete();
        if($data){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Deleted Details!'));
        }else{
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Something went wrong! Try Again!'));
        }
    }
}
