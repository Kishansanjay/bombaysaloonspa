<?php

namespace App\Helper;

use App\OrderModel;
use DateTime;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use phpDocumentor\Reflection\Types\Self_;
use Cart;
use App\admin\Product;

class Helper {

    public static function getStoreList(){
        $data=DB::table('stores')->whereNull('deleted_at')->where(['status'=>1])->get();
        return($data);
    }

    public static function getStoreName($id){
        $data=DB::table('stores')->whereNull('deleted_at')->where(['id'=>$id, 'status'=>1])->get();
        return($data[0]);
    }

    public static function getMainCategoryList(){
        $data=DB::table('services')->whereNull('deleted_at')->where(['status'=>1])->get();
        return($data);
    }

    public static function getMainCategoryName($id){
        $data=DB::table('services')->whereNull('deleted_at')->where(['id'=>$id])->get();
        return($data[0]);
    }

    public static function getList(){
        $data=DB::table('subservices')->whereNull('deleted_at')->where(['status'=>1])->get();
        return($data);
    }

    public static function getServicesList($id){
        $data=DB::table('subservices')->whereNull('deleted_at')->where(['serviceID'=>$id, 'status'=>1])->get();
        return($data);
    }

    public static function getServicesName($id){
        $data=DB::table('subservices')->whereNull('deleted_at')->where(['id'=>$id, 'status'=>1])->get();
        return($data);
    }

    public static function getStylistList(){
        $data=DB::table('users')->where(['role'=>'Stylist', 'status'=>1])->get();
        return($data);
    }

    public static function getStylistName($id){
        $data=DB::table('users')->where(['id'=>$id, 'role'=>'Stylist', 'status'=>1])->get();
        if(count($data)>0){
            return($data[0]->name);
        }else{
            return('');
        }
    }

    public static function getLatestBlog(){
        $data = DB::table('blog')->whereNull('deleted_at')->where(['status'=>1])->orderBy('blog_date','desc')->limit('3')->get();
        return($data);
    }

    public static function getTodaySignin(){
        $data = DB::table('sign_in')->where('date','=',date('Y-m-d'))->count();
        return($data);
    }

    public static function getTotalSignin(){
        $data = DB::table('sign_in')->whereNull('deleted_at')->count();
        return($data);
    }

    public static function getTodayAppt(){
        $data = DB::table('reservation')->whereNull('deleted_at')->where('res_date','=',date('Y-m-d'))->count();
        return($data);
    }

    public static function getTotalStylist(){
        $data = DB::table('users')->where('role','=','Stylist')->count();
        return($data);
    }

    public static function getUserAppName(){
        $data = DB::table('app_users')->whereNull('deleted_at')->get();
        return($data);
    }

    public static function getUserData($id){
        $data=DB::table('app_users')->whereNull('deleted_at')->where(['id'=>$id])->get();
        return($data[0]);
    }

    public static function getAppointmentService($id){
        $data=DB::table('cart')->where(['revid'=>$id])->get();
        foreach ($data as $dt){
            $arr[] = $dt->subcatid;
         }
        //print_r($arr);
        return($arr);
    }

    public static function GetSigninRewardPoint($id){

        $data=DB::table('sign_in')->whereNull('deleted_at')->where(['id'=>$id])->get();
        if(count($data) > 0){
            $service = $data[0]->new_services;
            $ser = json_decode($service, true);

            $sub = DB::table('subservices')->whereIn('id',$ser)->get();
            $point=0;
            foreach ($sub as $val){
                $point += $val->reward_point;
            }
            //print_r($point);
            return $point;
        }
    }

    public static function getUserAvlPoint($id){
        $data=DB::table('tb_wallet')->whereNull('deleted_at')->where(['user_id'=>$id])->get();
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
            return($available);
        }else{
            return(0);
        }
    }

    public static function getHomeServices($id){
        $data=DB::table('')->whereNull('deleted_at')->where(['id'=>$id])->get();
    }



















    public static function getSubcategoryList($id){
        $data=DB::table('category')->whereNull('deleted_at')->where(['ref_id'=>$id])->get();
        return($data);
    }

    public static function getMainList($id){
        $data=DB::table('category')->whereNull('deleted_at')->where(['id'=>$id])->get();
        return($data);
    }

    public static function getCategoryName($id){
        $data=DB::table('category')->whereNull('deleted_at')->where(['id'=>$id])->get();
        if(count($data) > 0){
            return($data[0]->title);
        }else{
            return('Not Found');
        }
    }

    public static function getMainName($id){
        $data=DB::table('category')->whereNull('deleted_at')->where(['id'=>$id])->get();
        $main=DB::table('category')->whereNull('deleted_at')->where(['id'=>$data[0]->ref_id])->get();
        if(count($data) > 0){
            return($main[0]->title);
        }else{
            return('Not Found');
        }
    }

    public static function getRefIdName($id){
        $data=DB::table('category')->whereNull('deleted_at')->where(['ref_id'=>$id])->get();
        return($data[0]);
    }

    public static function getChildcategoryList($id){
        $data=DB::table('category')->whereNull('deleted_at')->where(['ref_id'=>$id])->get();
        return($data);
    }

    public static function getSubcategoryTotal($id){
        $data=DB::table('category')->whereNull('deleted_at')->where(['ref_id'=>$id])->count();
        return($data);
    }
    
    public static function GetServiceConcerns($id){
        $data=DB::table('concern_form')->where(['u_id'=>$id])->distinct()->get(['service_id','u_id']);
        return($data);
    }
    
    public static function getthreadingservice(){
        $data=DB::table('subservices')->where(['serviceID'=>'1'])->get();
        return($data);
    }
    public static function getthreadingserviceatl(){
        $data=DB::table('atlanta_prices')->where(['serviceID'=>'1'])->get();
        return($data);
    }
    public static function gettwaxingervice(){
        $data=DB::table('subservices')->where(['serviceID'=>'2'])->get();
        return($data);
    }
    public static function gettwaxingerviceatl(){
        $data=DB::table('atlanta_prices')->where(['serviceID'=>'2'])->get();
        return($data);
    }
    public static function getfacialservice(){
        $data=DB::table('subservices')->where(['serviceID'=>'3'])->get();
        return($data);
    }
    public static function getfacialserviceatl(){
        $data=DB::table('atlanta_prices')->where(['serviceID'=>'3'])->get();
        return($data);
    }
    public static function gethairservice(){
        $data=DB::table('subservices')->where(['serviceID'=>'4'])->get();
        return($data);
    }
    public static function gethairserviceatl(){
        $data=DB::table('atlanta_prices')->where(['serviceID'=>'4'])->get();
        return($data);
    }
    public static function getheenaservice(){
        $data=DB::table('subservices')->where(['serviceID'=>'5'])->get();
        return($data);
    }
    public static function getheenaserviceatl(){
        $data=DB::table('atlanta_prices')->where(['serviceID'=>'5'])->get();
        return($data);
    }
    public static function getheyelashservice(){
        $data=DB::table('subservices')->where(['serviceID'=>'6'])->get();
        return($data);
    }
    public static function getheyelashserviceatl(){
        $data=DB::table('atlanta_prices')->where(['serviceID'=>'6'])->get();
        return($data);
    }

}
?>
