<?php

namespace App\Http\Controllers\admin;

use App\admin\ReviewModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('tb_review')->whereNull('deleted_at')->orderBy('id','desc')->get();
        return view('admin.reviewList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.forms.review');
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
            'rlink' => 'required',
            //'name' => 'required',
        ],[
            'rlink.required' => 'Please enter video Link !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = new ReviewModel();

            $data->name = $request->name;
            $data->designation = $request->designation;
            $data->descp = $request->descp;
            $data->rlink = $request->rlink;

            $data->created_at = date('Y-m-d H:i:s');
            $data->created_by = Auth::user()->id;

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
        $data = ReviewModel::find($id);
        return view('admin.forms.review',compact('data'));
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
            'rlink' => 'required',
            //'name' => 'required',
        ],[
            'rlink.required' => 'Please enter video Link !!!',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = ReviewModel::find($id);

            $data->name = $request->name;
            $data->designation = $request->designation;
            $data->descp = $request->descp;
            $data->rlink = $request->rlink;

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
        $data = DB::table('tb_review')->whereNull('deleted_at')->where(['id'=>$id])->delete();
        if($data){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Deleted Details!'));
        }else{
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Something went wrong! Try Again!'));
        }
    }
}
