<?php

namespace App\Http\Controllers\api;

use App\admin\AppUser;
use App\admin\Signin;
use App\admin\Wallet;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SigninController extends Controller
{
    public function SigninCart(Request $request){
        $uid = $request->uid;
        $resid = $request->resid;

        $arr = array();
        $data = DB::table('cart as t1')
            ->join('subservices as t2', "t1.subcatid", '=', 't2.id')
            ->where('t1.uid','=',$request->uid)
            ->where(['t1.status' => '2', 't1.revid' => $resid])
            ->get();

        $tot=0;$tdis=0;$reward_point=0;

        foreach ($data as $val){
            $dt['cartID'] = $val->cartid;
            $dt['title'] = $val->title;
            $discount=(($val->discount*$val->rate)/100);
            $dt['rate']=$val->rate - $discount;
            $dt['reward']=$val->reward_point;
            $dt['discount'] = $val->discount;
            $tot+=$dt['rate'];
            $tdis+=$discount;
            $reward_point+=$dt['reward'];
            array_push($arr, $dt);
        }

        $wallet = \App\Helper\Helper::getUserAvlPoint($uid);
        $admin = DB::table('users')->where('role','=','super admin')->get();
        return(array("status" => true, "data" => $arr, 'total_price'=>(float)$tot, 'total_discount'=>$tdis, 'reward_point'=>$reward_point, 'wallet'=>$wallet, "minuse" => 100, "maxuse" => (int)$admin[0]->max_point,
            "per_redeem" => (int)$admin[0]->per_redeem));
    }

    public function SigninApptDetail(Request $request){

        $uid = $request->uid;
        $store = $request->store;

        $data = DB::table('reservation as t1')
            //->select('t1.id as resid', 't2.*','t3.*')
            ->join('cart as t2', "t1.id", '=', 't2.revid')
            ->join('subservices as t3', "t2.subcatid", '=', 't3.id')
            ->where('t1.userID','=',$request->uid)
            ->where('t1.store','=',$request->store)
            ->where('t2.status','=','2')
            ->orderBy('t1.id','desc')
            ->get();

        $reward = 0;
        if(count($data) > 0) {
                foreach ($data as $dt){
                    $point=$dt->reward_point;
                    $reward += $point;
                }
        }

        if($data){
            return(array("status" => true, "data"=>$data ,"reward_point"=>$reward));
        }else{
            return(array("status" => false));
        }

//            $reward = 0;
//            $arr = array();
//            if(count($data) > 0){
//                foreach ($data as $dt){
//                    $data[] = $dt;
//                    $point=$dt->reward_point;
//                    $reward += $point;
//                }
//                return(array("status" => true, "data"=>$data ));
//
//            }else{
//                return(array("status" => false));
//            }
    }

    public function SigninDelete(Request $request){
        $id = $request->id;
        $data = DB::table('cart')->where(["cartid"=>$request->id])->delete();

        if($data){
            return(array("status" => true, "data"=>''));
        }else{
            return(array("status" => false, "data"=>''));
        }
    }

    public function Signin(Request $request){
        $uid = $request->uid;
        $resid = $request->resid;
        $store = $request->store;
        $reward = $request->reward;


        $data = DB::table('cart')->where(["status"=>2, "uid"=>$request->uid, "revid"=>$request->resid])->update(['status'=>3]);

        $sign = DB::table('reservation as t1')
            //->select('t1.id as resid', 't2.*','t3.*')
            ->join('cart as t2', "t1.id", '=', 't2.revid')
            ->join('subservices as t3', "t2.subcatid", '=', 't3.id')
            ->where('t1.userID','=',$uid)
            ->where('t1.store','=',$store)
            ->where('t2.status','=','3')
            ->orderBy('t1.id','desc')
            ->get();

        $arr = array();
        foreach ($sign as $vl){
            //$arr[] = $vl->id;
            array_push($arr, $vl->id);
        }
        $subID = json_encode($arr);

        $dcart = DB::table('cart')->where(["status"=>3, "uid"=>$request->uid, "revid"=>$request->resid])->get();

        if(count($dcart) > 0){

            $user = DB::table('app_users')->where(["id"=>$uid])->get();

            $data1 = new Signin();
            $data1['f_name'] = $user[0]->firstname;
            $data1['l_name'] = $user[0]->lastname;
            $data1['date'] = date('Y-m-d');
            $data1['time'] = date('H:i:s');
            //$data1['zip_code'] = $request->zipcode;
            $data1['mobile'] = $user[0]->mobile;
            $data1['email'] = $user[0]->email;
            $data1['new_services'] = $subID;
            $data1['stylist'] = $sign[0]->stylist;
            $data1['store'] = $sign[0]->store;
            //$data1['how_know'] = $request->how_know;
            if($sign[0]->user_type == 'Appt') {
                $data1['appointment'] = 'Yes';
            }else{
                $data1['appointment'] = 'No';
            }
            $data1['terms'] = 'Yes';
            $data1['status'] = 0;
            $data1['user_id'] = $uid;
            $data1['created_at'] = date('Y-m-d H:i:s');
            $data1['updated_at'] = date('Y-m-d H:i:s');
            $data1->save();

            if($data1->id > 0){

                $pt = \App\Helper\Helper::GetSigninRewardPoint($data1->id);

                $point = new Wallet();
                $point['sign_id'] = $data1->id;
                $point['user_id'] = $uid;
                $point['service'] = $subID;
                $point['amount'] = $pt;
                $point['name'] = 'Reward';
                $point['cashtype'] = 'Credit';
                //print_r($point);
                $point->save();


                if($reward != 0){
                    $wall = new Wallet();
                    $wall['sign_id'] = $data1->id;
                    $wall['user_id'] = $uid;
                    //$wall['service'] = $subID;
                    $wall['amount'] = $reward;
                    $wall['name'] = 'Reward';
                    $wall['cashtype'] = 'Debit';
                    $wall->save();
                }
            }

            $wallet = \App\Helper\Helper::getUserAvlPoint($uid);

            return(array("status" => true, "data"=>$wallet));
        }else{
            return(array("status" => false, "data"=>''));
        }
    }

    public function SigninLogin(Request $request){
        $u_emailid = $request->u_emailid;

        $data = DB::table('app_users')->where(["email"=>$u_emailid])->orWhere('mobile','=',$u_emailid)->get();

        if($data){
            return(array("status" => true, "data"=>$data));
        }else{
            return(array("status" => false, "data"=>''));
        }

    }


    public function SigninIpad(Request $request){

        $mobile = $request->mobile;

        $user = DB::table('app_users')->where('mobile','=',$request->mobile)->get();
        if(count($user) > 0){

            $data = new Signin();
            $data['f_name'] = $request->fname;
            $data['l_name'] = $request->lname;
            $data['date'] = date('Y-m-d');
            $data['time'] = date('H:i:s');
            $data['zip_code'] = $request->zipcode;
            $data['mobile'] = $request->mobile;
            $data['email'] = $request->email;
            $data['new_services'] = $request->services;
            $data['stylist'] = $request->stylist;
            $data['store'] = $request->store;
            $data['how_know'] = $request->how_know;
            $data['appointment'] = $request->appointment;
            $data['terms'] = $request->terms;
            $data['status'] = 0;
            $data['user_id'] = $user[0]->id;
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');

            if ($data->save()) {
                return (array("status" => true, "data" => ''));
            } else {
                return (array("status" => false, "data" => ''));
            }

        }else{

            $udt = new AppUser();
            $udt['firstname'] = $request->fname;
            $udt['lastname'] = $request->lname;
            $udt['mobile'] = $request->mobile;
            $udt['email'] = $request->email;
            $udt['password'] = $request->mobile;
            $udt->save();

            if($udt->id > 0){

                $data = new Signin();
                $data['f_name'] = $request->fname;
                $data['l_name'] = $request->lname;
                $data['date'] = date('Y-m-d');
                $data['time'] = date('H:i:s');
                $data['zip_code'] = $request->zipcode;
                $data['mobile'] = $request->mobile;
                $data['email'] = $request->email;
                $data['new_services'] = $request->services;
                $data['stylist'] = $request->stylist;
                $data['store'] = $request->store;
                $data['how_know'] = $request->how_know;
                $data['appointment'] = $request->appointment;
                $data['terms'] = $request->terms;
                $data['status'] = 0;
                $data['user_id'] = $udt->id;
                $data['created_at'] = date('Y-m-d H:i:s');
                $data['updated_at'] = date('Y-m-d H:i:s');

                if ($data->save()) {
                    return (array("status" => true, "data" => ''));
                } else {
                    return (array("status" => false, "data" => ''));
                }
            }
        }

    }

    public function SubServiceSelected(Request $request){
        $id = json_decode($request->services,true);
        return DB::table('subservices')->select('id','title','rate','reward_point')->whereNull('deleted_at')->whereIn('id',$id)->get();
    }

//    public function SigninSelect(Request $request){
//        $i=0;$tot=0;$tdis=0;
//        $arr=array();
//        $data = DB::table('cart as t1')
//            ->join('subservices as t2', "t1.subcatid", '=', 't2.id')
//            ->where('t1.uid','=',$request->uid)
//            ->where('t1.status','=','2')
//            ->get();
//
//        foreach ($data as $val){
//            $dt['cartID']=$val->cartid;
//            $dt['title']=$val->title;
//            $discount=(($val->discount*$val->rate)/100);
//            $dt['rate']=$val->rate - $discount;
//            $dt['discount']=$val->discount;
//            $tot+=$dt['rate'];
//            $tdis+=$discount;
//            array_push($arr, $dt);
//        }
//
//        $sub = DB::table('services')->where(["id"=>$request->id])->get();
//
//        if($data){
//            $data = array("data" => $arr,"total_price" => $tot,"total_discount"=>$tdis);
//        } else {
//            return(array("status" => false));
//        }
//    }


}
