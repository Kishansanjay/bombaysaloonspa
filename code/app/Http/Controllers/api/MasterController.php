<?php

namespace App\Http\Controllers\api;

use App\admin\Reviews;
use App\admin\Blog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterController extends Controller
{
    public function StoreList(Request $request){
        $data = DB::table('stores')->where(["status"=>"1"])->get();

        if($data){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }
    
    public function StoreListName(Request $request){
        $data = DB::table('stores')->where(["status"=>"1"])->select('id','title')->get();

        if($data){
            return(array("data" => $data));
        } else {
            return(array("status" => false));
        }
    }
    
    public function StylistList(Request $request){
        $data = DB::table('users')->where(["role"=>'Stylist', "status"=>"1"])->get();

        if($data){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }

    public function StoreStylistList(Request $request){
        $data = DB::table('users')->where(["store_id"=>$request->store, "role"=>'Stylist', "status"=>"1"])->get();

        if($data){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }

    public function ServiceList(Request $request){
        $data = DB::table('services')->where(["status"=>"1"])->get();

        if($data){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }

    public function SubserviceList(Request $request){
        $data = DB::table('subservices')->where(["serviceID"=>$request->id, "status"=>"1"])->get();

        if($data){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }

    public function SelectList(Request $request){
        $data = DB::table('services')->where(["id"=>$request->id, "status"=>"1"])->get();

        if($data){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }

    public function QuizList(Request $request){

        $data = DB::table('quiz_questions')->get();
        if($data){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }

    public function ReviewList(Request $request){
        $uid = $request->uid;
        $review = $request->review;

        $data = new Reviews();
        $data['username'] = $request->uid;
        $data['review'] = $request->review;
        $data['rate'] = $request->rate;
        $data['designation'] = $request->designation;
        $data->save();

        if($data){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }

    public function QrCode(Request $request){

        $data = DB::table('qr_code')->get();
        if($data){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }
    public function Blogs(Request $request){

        return response()->json(Blog::all());
    }
    public function BlogsShow($id)
    {
        $blog = Blog::find($id);
        if ($blog) {
            return response()->json($blog);
        } else {
            return response()->json(['error' => 'Blog not found'], 404);
        }
    }

    public function UserCheck(Request $request){

        $mobile = $request->mobile;
        $user = DB::table('app_users')->where('mobile','=',$request->mobile)->get();
        if(count($user) > 0){
            return(array("status" => true, "data" => $user));
        }else{
            return(array("status" => false));
        }
    }


}
