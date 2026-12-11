<?php

namespace App\Http\Controllers\api;

use App\admin\Cart;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function InsertServicesIOS(Request $request){
        $id = $request->id;
        $u_id = $request->u_id;
        $s_id = $request->sid;
        $j=0;
        $arr = array();

        $sql = DB::table('subservices')->where(['serviceID'=>$s_id])->get();
        foreach ($sql as $val){
//            if($j==0){
//                $ser.=$val->id.",";
//            }else{
//                $ser=$val->id;
//            }
            array_push($arr, $val->id);
        }

        //print_r($arr);
//        $com = substr($ser, -1);
//        if($com == ','){
//            $ser_s = rtrim($ser,',');
//        }
        //return(array("status" => true, "data"=>$ser));

        $id=json_decode($id, true);
        $sts=true;$i=0;$ins=0;
        if(sizeof($id) > 0){
            foreach ($id as $key => $value) {
                $query = DB::table('cart')->where(['subcatid' => $value, 'uid' => $u_id, 'status' => 1])->get();

                if (count($query) > 0) {

                } else {
                    $date = date('Y/m/d');
                    $time = date('H:i:s');

                    $data = new Cart();
                    $data['revid'] = 0;
                    $data['uid'] = $u_id;
                    $data['subcatid'] = $value;
                    $data['cdate'] = $date;
                    $data['ctime'] = $time;
                    $data['status'] = 1;
                    $data->save();

                    if (!$data->id) {
                        $sts = false;
                    }
                    $ins++;
                }
            }
            if ($sts) {
                $sql2 = DB::table('cart')->whereIn('subcatid',$arr)->whereNotIn('subcatid',$id)->where(['uid'=>$u_id, 'status'=>1 ])->delete();
//                if(count($sql2) != 0){
//                    $ins++;
//                }
                //return(array("status" => true, "ser_tot"=>'', "INS"=>count($sql2)));
                return(array("status" => true, "data"=>'ok'));
            } else {
                return(array("status" => false));
            }

        }else{

            $sql2 = DB::table('cart')->where(['uid'=>$u_id, 'status'=>1 ])->delete();
//            if(count($sql2) != 0){
//                $ins++;
//            }
//            return(array("status" => true, "ser_tot"=>0, "INS"=>count($sql2)));
            return(array("status" => true, "data"=>'okok'));


        }
    }



    public function InsertServices(Request $request){
        $id = $request->id;
        $u_id = $request->u_id;

        $id=json_decode($id, true);

        $sts=true;$i=0;$ins=0;

        if(sizeof($id) > 0){
            foreach ($id as $key => $value){

                $query = DB::table('cart')->where(['subcatid'=>$value, 'uid'=>$u_id, 'status'=>1 ])->get();

                if(count($query) > 0){

                }else{
                    $date=date('Y/m/d');
                    $time=date('H:i:s');

                    $data = new Cart();
                    $data['revid'] = 0;
                    $data['uid'] = $u_id;
                    $data['subcatid'] = $value;
                    $data['cdate'] = $date;
                    $data['ctime'] = $time;
                    $data['status'] = 1;
                    $data->save();

                    if (!$data){$sts=false;}
                    $ins++;
                }
            }

            if ($sts)
            {
                $sql2 = DB::table('cart')->whereNotIn('subcatid',$id)->where(['uid'=>$u_id, 'status'=>1 ])->delete();
                if(count($sql2) != 0){
                    $ins++;
                }
                return(array("status" => true, "ser_tot"=>intVal($i), "INS"=>$ins));
            }
            else
            {
                return(array("status" => false));
            }

        }else{
            $sql2 = DB::table('cart')->where(['uid'=>$u_id, 'status'=>1 ])->delete();
            if(count($sql2) != 0){
                $ins++;
            }
            return(array("status" => true, "ser_tot"=>0, "INS"=>$ins));
        }
    }


}
