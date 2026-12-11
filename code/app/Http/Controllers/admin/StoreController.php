<?php

namespace App\Http\Controllers\admin;

use App\admin\Store;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('stores')->whereNull('deleted_at')->get();
        return view('admin.storeList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.forms.store');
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
            'title' => 'required',
            'address' => 'required',
        ],[
            'title.required' => 'Please enter store name !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = new Store();

            $data->store_no = $request->store_no;
            $data->title = $request->title;
            $data->address = $request->address;
            $data->description = $request->description;
            $data->status = 1;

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
        $data = Store::find($id);
        return view('admin.forms.store',compact('data'));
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
            'title' => 'required',
            'address' => 'required',
        ],[
            'title.required' => 'Please enter store name !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = Store::find($id);


            $data->store_no = $request->store_no;
            $data->title = $request->title;
            $data->address = $request->address;
            $data->description = $request->description;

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
        $d1 = DB::table('users')->where('store_id','=',$id)->get() ;
        $d2 = DB::table('reservation')->where('store','=',$id)->get() ;
        if(count($d1) > 0){
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Could not delete due to dependancy!'));
        }
        elseif(count($d2) > 0){
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Could not delete due to dependancy!'));
        }
        else
        {
            $data = DB::table('stores')->whereNull('deleted_at')->where(['id'=>$id])->delete();
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Deleted Details!'));
        }



    }

    public function status(Request $request){
        $data = Store::find($request->id);
        if($data->status == 0){
            $data->status = 1;
        }else{
            $data->status = 0;
        }
        $data->save();
    }
}
