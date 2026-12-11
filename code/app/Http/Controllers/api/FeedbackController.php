<?php

namespace App\Http\Controllers\api;
ini_set('max_execution_time',0);
use App\admin\Feedback;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    public function UserCheck(Request $request){
        $mobile = $request->mobile;

        $data = DB::table('app_users')->where(["mobile" => $request->mobile])->get();

        if(count($data) > 0){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }

    public function TodaySigninUserList(Request $request){

        $mobile = $request->mobile;

        $data = DB::table('sign_in')->select('user_id')->where(["date" => date('Y-m-d'), "mobile" => $request->mobile])->get();

        if(count($data) > 0){
            return(array("status" => true, "data" => $data));
        } else {
            return(array("status" => false));
        }
    }

    public function UserFeedbackStore(Request $request){
        $user = DB::table('app_users')->where(["mobile" => $request->mobile])->get();
        if(count($user) > 0) {
            $signin = DB::table('sign_in')->where(["date" => date('Y-m-d'), "user_id" => $user[0]->id])->get();
            if(count($signin) > 0) {
                $data = new Feedback();
                $filename = "";

                if ($request->video_status == 'true'){
                    $path = 'uploads/feedback/';
                    $filename = $user[0]->id . "_" . strtotime(date('d-m-Y h:i:s')) . ".mp4";
                    if (!move_uploaded_file($_FILES["video"]["tmp_name"], $path.$filename)) {
                    return (array("status" => false, "statusCode" => '111', "data" => '', "message" => 'Video not Upload!'));
                    }
                }

                $data['uid'] = $user[0]->id;
//                $data['sign_id'] = $signin[0]->id;
                $data['video'] = $filename;
                $data['rating'] = $request->rating;
                $data['comment'] = $request->comment;
                $data['date'] = date('Y-m-d');

                if ($data->save()) {
                    return (array("status" => true, "statusCode" => '200', "data" => '', "message" => 'Video Uploaded!'));
                } else {
                    return (array("status" => false, "statusCode" => '103', "data" => '', "message" => 'Video not Upload!'));
                }
            }else{
                return (array("status" => false, "statusCode" => '103', "data" => '', "message" => 'Signin not available!'));
            }
        }else{
            return (array("status" => false, "statusCode" => '103', "data" => '', "message" => 'User not available!'));
        }

    }
}
