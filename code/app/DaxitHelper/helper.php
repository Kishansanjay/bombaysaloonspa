<?php
namespace App\DaxitHelper;

use App\OrderModel;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use phpDocumentor\Reflection\Types\Self_;
use Cart;
use App\UserLogin;

class helper
{

    public static function getData($id,$table){
        $data = db::table($table)->where(["id"=>$id])->get();
        return $data;
    }

    public static function GrnProducts($invid){
        $data = db::table("tb_purchase_grn")->whereNull('deleted_at')->where(["invoice_no"=>$invid])->get();
        $prod = array();
        if(count($data)>0){
            $pdetail = json_decode($data[0]->pdetail);
            foreach ($pdetail->data as $dt) {
                array_push($prod, $dt->product);
            }
            return $prod;
        }else{
            return $prod;
        }
    }







//    -----------------------------------------------Daxit --------------------------

    public static function submenuList($id){
        $data = db::table("tb_module")->where(["ref_id"=>$id])->get();
        return $data;
    }

    public static function cust_modules($id){
        $api = DB::table('user_access')->select('id','modules','sub_modules','permissions')->where('cust_id','=',$id)->get();
        return $api;
    }

    public static function menuData($id){
        $data = DB::table("tb_module")->select('id','mname','web_url')->where(["id"=>$id])->get();
        return $data;
    }

    public static function head_menu($id){
        $api = db::table("tb_module")->where("id","=",$id)->get();
        return $api;
    }

    public static function sub_menus($id){
        $api =DB::table('tb_module')->whereNull('deleted_at')->where('ref_id','=',$id)->get();
        return $api;
    }

    public static function checkPr($id,$type,$menu){
        //DB::enableQueryLog();
        $data = db::table("user_access")->where(["cust_id"=>$id])->where($type,"LIKE",'%"'.$menu.'"%')->count();
        //return dd(DB::getQueryLog());
        if($data>0){
            return $data;
        }else{
            return 0;
        }
    }

    public static function searchData($value,$search,$table){
        $data = db::table($table)->where([$search=>$value])->get();
        return $data;
    }


}
