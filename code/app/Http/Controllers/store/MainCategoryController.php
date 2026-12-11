<?php

namespace App\Http\Controllers\store;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\admin\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class MainCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('services')->whereNull('deleted_at')->orderBy('id','asc')->get();
        return view('store.mainCategory',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('store.load.MainCategory');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $store = Session::get('StoreLogin')['id'];
        $validator = \Validator::make($request->all(), [
            'title' => 'required',
        ],[
            'title.required' => 'Please enter category name !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = new Category();

            $filename = "";
            $destinationPath = 'uploads/category';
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

                $data->title = ucfirst($request->title);
                $data->description = $request->description;
                $data->status = 1;

                $data->created_by = $store;
                $data->updated_by = $store;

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
        $data = Category::find($id);

        return view('store.load.MainCategory',compact('data'));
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
            'title' => 'required',
        ],[
            'title.required' => 'Please enter category name !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = Category::find($id);
            $filename = "";
            $destinationPath = 'uploads/category';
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
                $data->title = ucfirst($request->title);
                $data->description = $request->description;
                $data->status = 1;

                $data->created_by = $store;
                $data->updated_by = $store;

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
        $store = Session::get('StoreLogin')['id'];
        $data = Category::find($id);
        $data->deleted_at = date('Y-m-d h:i:s');
        $data->deleted_by = $store;
        $data->save();
        if($data){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Deleted Details!'));
        }else{
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Something went wrong! Try Again!'));
        }
    }

    public function status(Request $request){
        $data = Category::find($request->id);
        if($data->status==0){
            $data->status=1;
        }else{
            $data->status=0;
        }
        $data->save();
    }

}
