<?php

namespace App\Http\Controllers\admin;

use App\admin\Blog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;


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
        return view('admin.blogList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.blog');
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
            'blogFile' => 'required|file|max:1024',
            'description' => 'required',
        ],[
            'title.required' => 'Enter Blog Title !!!<br>',
            'blogFile.required' => 'Enter Blog Image !!!<br>',
            'blogFile.max' => 'Blog Image must not be greater than 1 MB !!!<br>',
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
                $data->author = $request->author;
                $data->img_alt = $request->img_alt;
                $data->img_title = $request->img_title;
                $data->meta_title = $request->meta_title;
                $data->meta_desc = $request->meta_desc;
                $data->meta_keyword = $request->meta_keyword;
                $data->schema_script = $request->schema_script;
                $data->blog_date = $request->date;
                $data->blog_title = $request->title;
                $data->blog_text = $request->description;
                $data->status = 1;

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
        $data = Blog::find($id);
        return view('admin.blog',compact('data'));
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
            'blogFile' => 'nullable|file|max:1024',
            'description' => 'required',
        ],[
            'title.required' => 'Enter Blog Title !!!<br>',
            'blogFile.max' => 'Blog Image must not be greater than 1 MB !!!<br>',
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
                $data->author = $request->author;
                $data->img_alt = $request->img_alt;
                $data->img_title = $request->img_title;
                $data->meta_title = $request->meta_title;
                $data->meta_desc = $request->meta_desc;
                $data->meta_keyword = $request->meta_keyword;
                $data->schema_script = $request->schema_script;
                $data->blog_date = $request->date;
                $data->blog_title = $request->title;
                $data->blog_text = $request->description;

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

    public function blogSearch(Request $request){
        if($request->ajax())
        {
            if(isset($request->text)){
                $text = $request->text;

                $arr1 = explode(",", $request->filter);
                $date1 = $arr1[0];
                $date2 = $arr1[1];
                $category = $request->category;

                if ($category == "" || $category == null) {
                    $data = db::table("blog")->whereBetween("blog_date", [$date1, $date2])->paginate('15');
                }else{
                    $data = db::table("blog")->where(['blog_cat'=>$category])->whereBetween("blog_date", [$date1, $date2])->paginate('15');
                }

                return view('admin.forms.BlogSearch', compact('data'))->render();
            }else{
                $data = DB::table('blog')->orderBy('blog_date','desc')->paginate('15');
                return view('admin.forms.BlogSearch', compact('data'))->render();
            }
        }
    }
}
