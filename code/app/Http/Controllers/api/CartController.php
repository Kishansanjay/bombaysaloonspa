<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function SelectSubcateIOS(Request $request){
        $sub = DB::table('subservices')->where(["serviceID"=>$request->id, "status"=>"1"])->get();
        $arr = array();

        if(count($sub) > 0){
            foreach ($sub as $val){
                $st=0;
                $data = DB::table('cart')->where(["subcatid"=>$val->id, "status"=>"1", "uid"=>$request->uid])->get();
                if (count($data) > 0) {
                    $st = 1;
                }
                    $cdt = array('id'=>$val->id, "title"=>$val->title, "rate"=>$val->rate, "discount"=>$val->discount, "reward_point"=>$val->reward_point, "status"=>$st);
                    array_push($arr, $cdt);
            }
        }
        return(array("status" => true, "data" => $arr));
    }

    public function GetSubID(Request $request){
        $id = $request->id;
        $arr = array();

        $cart = DB::table('cart')->where(["uid"=>$request->id, "status"=>"1"])->get();
        foreach ($cart as $val){
            array_push($arr, $val->subcatid);
        }
        return(array("status" => true, "data" => $arr));
    }

    public function UserWallet(Request $request){
        $uid = $request->uid;
        $data=DB::table('tb_wallet')->whereNull('deleted_at')->where(['user_id'=>$uid])->get();
        if(count($data) > 0){
            $credit=0;$debit=0;
            foreach ($data as $dt){
                if($dt->cashtype == 'Credit'){
                    $credit += $dt->amount;
                }elseif($dt->cashtype == 'Debit'){
                    $debit += $dt->amount;
                }
            }
            $available = $credit - $debit;

            $arr = array();
            $reward=DB::table('tb_reward')->whereNull('deleted_at')->get();
            if(count($reward) > 0) {
                foreach ($reward as $rw) {
                    $arr1 = array('point' => $rw->point, 'service' => $rw->service, 'value' => $rw->value);
                    array_push($arr, $arr1);
                }
                $jd = json_encode($arr);
            }else{
                $jd = 0;
            }

            $admin = DB::table('users')->where('role','=','super admin')->get();

            return(array("status" => true, "wallet" => $available, "data" => $jd, "max" => $admin[0]->max_point, "per_redeem" => $admin[0]->per_redeem));
        } else{
            return(array("status" => false, "data" => 0));
        }
    }





}
