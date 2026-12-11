<?php

namespace App\Http\Controllers\store;

use App\admin\Blog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Session;


class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('blog')->orderBy('id','desc')->get();
        return view('store.blogList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('store.blog');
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
            'title.required' => 'Enter Blog Title !!!<br>',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = new Blog();

            //print_r($request->hasFile('blogFile'));

            $filename = "";
            $destinationPath = 'uploads/blog';
            $status = true;
            if ($request->hasFile('blogFile')) {
                $files = $request->file('blogFile');
                if($files->getMimeType()=="image/png" || $files->getMimeType()=="image/jpeg"){
                    $filename=strtotime(date('d-m-Y h:i:s')).".".$files->getClientOriginalExtension();
                    $data->blog_photo = $filename;
                    $files->move($destinationPath,$filename);
                }else{
                    $status=false;
                }
            }

            if($status){

                $data->blog_cat = $request->main_id;
                $data->blog_date = $request->date;
                $data->blog_title = $request->title;
                $data->blog_text = $request->description;
                $data->status = 1;

                $data->created_by = $store;
                $data->updated_by = $store;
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
        $data = Blog::find($id);
        return view('store.blog',compact('data'));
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
            'title.required' => 'Enter Blog Title !!!<br>',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{

            $data = Blog::find($id);

            $filename = "";
            $destinationPath = 'uploads/blog';
            $status = true;
            if ($request->hasFile('blogFile')) {
                $files = $request->file('blogFile');
                if($files->getMimeType()=="image/png" || $files->getMimeType()=="image/jpeg"){
                    $filename=strtotime(date('d-m-Y h:i:s')).".".$files->getClientOriginalExtension();
                    if(!empty($data->blog_photo)){
                        unlink($destinationPath.'/'.$data->blog_photo);
                    }
                    $data->blog_photo = $filename;
                    $files->move($destinationPath,$filename);
                }else{
                    $status=false;
                }
            }

            if($status){

                $data->blog_cat = $request->main_id;
                $data->blog_date = $request->date;
                $data->blog_title = $request->title;
                $data->blog_text = $request->description;

                $data->created_by = $store;
                $data->updated_by = $store;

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
        $data = DB::table('blog')->whereNull('deleted_at')->where(['id'=>$id])->delete();
        if($data){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Deleted Details!'));
        }else{
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Something went wrong! Try Again!'));
        }
    }

    public function status(Request $request){
        $data = Blog::find($request->id);
        if($data->status == 0){
            $data->status = 1;
        }else{
            $data->status = 0;
        }
        $data->save();
    }
}
