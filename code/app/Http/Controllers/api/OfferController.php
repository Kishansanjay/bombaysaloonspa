<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OfferController extends Controller
{
    public function OfferSelect(Request $request){
        $arr = array();

        $data = DB::table('services as t1')
            ->join('subservices as t2', "t1.id", '=', 't2.serviceID')
            ->where('t2.discount','>',0)
            //->groupBy('t1.title')
            ->orderBy('t1.id','asc')
            ->get();

        foreach ($data as $val){
            $dt['serviceID'] = $val->id;
            $dt['title'] = $val->title;
            $dt['offer_image'] = $val->offer_image;

            $max = DB::table('subservices')->where(['serviceID' => $val->id])->max('discount');
            $dt['discount'] = $val->discount;

            array_push($arr, $dt);
        }

        return(array("status" => true, "data" => $arr));

    }

    public function OfferSubselectIOS(Request $request){
        $id = $request->id;
        $uid = $request->uid;
        $arr = array();

        $sub = DB::table('subservices')->where('discount','>',0 )->where(['serviceID'=>$id])->get();
        //print_r($sub);
        foreach ($sub as $val){
            $st=0;
            $cart = DB::table('cart')->where(['subcatid'=>$val->id, 'status'=>1, 'uid'=>$uid])->get();
            if(count($cart) > 0){
                $st=1;
            }
            $dt['serviceID'] = $val->id;
            $dt['title'] = $val->title;
            $dt['rate'] = $val->rate;
            $dt['discount'] = $val->discount;
            $dt['status'] = $st;

            array_push($arr,$dt);
        }

        $ser = DB::table('services')->where(['id'=>$id])->get();
        return(array("status" => true, "data" => $arr, 'offer_image'=>$ser[0]->offer_image));

    }

}
