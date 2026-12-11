<?php

namespace App\Http\Controllers\admin;

use App\admin\Gallery;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('tb_gallery')->orderBy('id','desc')->get();
        return view('admin.galleryList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.forms.gallery');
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
            'main_category' => 'required',
        ],[
            //'title.required' => 'Enter Blog Title !!!<br>',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = new Gallery();

            //print_r($request->hasFile('blogFile'));

            $img_array = array();
            $filename = "";
            $destinationPath = 'uploads/gallery';
            $status = true;
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $k => $v) {
                    if ($v->getMimeType() == "image/png" || $v->getMimeType() == "image/jpeg") {
                        $filename = time() . '_' . rand(1000, 9999) . "." . $v->getClientOriginalExtension();
                        $v->move($destinationPath, $filename);
                        array_push($img_array, $filename);
                    } else {
                        $status = false;
                    }
                }
            }

            if($status){

                $data->category = $request->main_category;
                $data->image = json_encode($img_array);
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
        $data = Gallery::find($id);
        return view('admin.forms.gallery',compact('data'));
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
            'main_category' => 'required',
        ],[
            //'title.required' => 'Enter Blog Title !!!<br>',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{

            $data = Gallery::find($id);

            $store_img = array();
            if(!empty($data->image)){
                $store_img = json_decode($data->image,true) ;
            }

            $filename = "";
            $destinationPath = 'uploads/gallery';
            $status = true;
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach($files as $k=>$v) {
                    if ($v->getMimeType() == "image/png" || $v->getMimeType() == "image/jpeg") {
                        $filename= time() . '_' . rand(1000,9999).".".$v->getClientOriginalExtension();
                        $v->move($destinationPath, $filename);
                        array_push($store_img, $filename);
                    } else {
                        $status = false;
                    }
                }
            }

            if($status){

                $data->category = $request->main_category;
                $data->image = json_encode($store_img);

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
        $data = DB::table('tb_gallery')->whereNull('deleted_at')->where(['id'=>$id])->delete();
        if($data){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Deleted Details!'));
        }else{
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Something went wrong! Try Again!'));
        }
    }

    public function imageEdit(Request $request){

        $data = Gallery::find($request->product_id);
        $image = json_decode($data->image, true);

        $store_original = 'uploads/gallery/';

        if(in_array($request->image, $image)){
            unset($image[array_search($request->image,$image)]);
            unlink($store_original.'/'.$request->image);
        }
        $tarr = array();
        foreach ($image as $img){
            array_push($tarr,$img);
        }
        $data->image = json_encode($tarr);
        $data->save();

        if($data){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Removed Image!'));
        }else{
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Something went wrong! Try Again!'));
        }
    }
}
