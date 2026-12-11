<?php
namespace App\WalletHelper;

use App\OrderModel;
use DateTime;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use phpDocumentor\Reflection\Types\Self_;
use Cart;
use App\UserLogin;
use App\admin\tb_wallet;
use App\admin\tb_wallet_transaction;

class helper
{
    public static function Add(array $warg){
        $type = $warg['type'];
        $payable_id = $warg['payable_id'];
        $amount = $warg['amount'];
        $ref_id = $warg['ref_id'];
        $holder_type = $warg['holder_type'];
        $holder_id = $warg['holder_id'];
        $wtype = $warg['wtype'];

        $ckWallet = db::table("tb_wallet")->where(["holder_type"=>$holder_type,"holder_id"=>$holder_id,"wtype"=>$wtype])->get();
        if(count($ckWallet)>0){
            $getBalance = $ckWallet[0]->balance;
            if($type=="cancel"){
                $newBalance = (float)$getBalance + (float)$amount;
            }else if($type=="order_comm_cancel"){
                $newBalance = (float)$getBalance - (float)$amount;
            }else{
                $newBalance = (float)$getBalance - (float)$amount;
            }


            $data = tb_wallet::find($ckWallet[0]->id);
            $data->holder_type = $holder_type;
            $data->holder_id = $holder_id;
            $data->balance = $newBalance;
            $data->wtype = $wtype;
            $data->created_at = date("Y-m-d h:i:s");
            $data->updated_at = date("Y-m-d h:i:s");
            $data->save();

            if(($data->id)>0){
                $data2 = new tb_wallet_transaction();
                $data2->type = $type;
                $data2->payable_id = $payable_id;
                $data2->wallet_id = $data->id;
                $data2->amount = $amount;
                $data2->ref_id = $ref_id;
                $data2->created_at = date("Y-m-d h:i:s");
                $data2->updated_at = date("Y-m-d h:i:s");
                $data2->save();
            }

        }else{
            $data = new tb_wallet();
            $data->holder_type = $holder_type;
            $data->holder_id = $holder_id;
            $data->balance = $amount;
            $data->wtype = $wtype;
            $data->created_at = date("Y-m-d h:i:s");
            $data->updated_at = date("Y-m-d h:i:s");
            $data->save();

            if(($data->id)>0){
                $data2 = new tb_wallet_transaction();
                $data2->type = $type;
                $data2->payable_id = $payable_id;
                $data2->wallet_id = $data->id;
                $data2->amount = $amount;
                $data2->ref_id = $ref_id;
                $data2->created_at = date("Y-m-d h:i:s");
                $data2->updated_at = date("Y-m-d h:i:s");
                $data2->save();
            }
        }
    }

    public static function Update(array $warg){
        $type = $warg['type'];
        $payable_id = $warg['payable_id'];
        $amount = $warg['amount'];
        $ref_id = $warg['ref_id'];
        $holder_type = $warg['holder_type'];
        $holder_id = $warg['holder_id'];
        $wtype = $warg['wtype'];
        $ckWallet = db::table("tb_wallet")->where(["holder_type"=>$holder_type,"holder_id"=>$holder_id,"wtype"=>$wtype])->get();
//        if(count($ckWallet)>0){
            $trans = db::table("tb_wallet_transaction")->select('amount','id')->where(["type"=>$type,"payable_id"=>$payable_id,"wallet_id"=>$ckWallet[0]->id,"ref_id"=>$ref_id])->get();
            if(count($trans)>0){
                $getBal = $trans[0]->amount;
                if($type=="cancel"){
                    $Pen1 = abs((float)$getBal - (float)$ckWallet[0]->balance);
                    $Pen2 = (float)$Pen1 + $amount;
                }else if($type=="order_comm_cancel"){
                    $Pen1 = abs((float)$getBal - (float)$ckWallet[0]->balance);
                    $Pen2 = (float)$Pen1 + $amount;
                }else{
                    $Pen1 = abs((float)$getBal - (float)$ckWallet[0]->balance);
                    $Pen2 = (float)$Pen1 + $amount;
                }
                $data = tb_wallet::find($ckWallet[0]->id);
                $data->holder_type = $holder_type;
                $data->holder_id = $holder_id;
                $data->balance = $Pen2;
                $data->wtype = $wtype;
                //$data->created_at = date("Y-m-d h:i:s");
                $data->updated_at = date("Y-m-d h:i:s");
                $data->save();

                if(($data->id)>0){
                    $data2 = tb_wallet_transaction::find($trans[0]->id);
                    $data2->type = $type;
                    $data2->payable_id = $payable_id;
                    $data2->wallet_id = $data->id;
                    $data2->amount = $amount;
                    $data2->ref_id = $ref_id;
                   // $data2->created_at = date("Y-m-d h:i:s");
                    $data2->updated_at = date("Y-m-d h:i:s");
                    $data2->save();
                }
            }else{
                $getBalance = $ckWallet[0]->balance;
                $newBalance = (float)$getBalance + (float)$amount;

                $data = tb_wallet::find($ckWallet[0]->id);
                $data->holder_type = $holder_type;
                $data->holder_id = $holder_id;
                $data->balance = $newBalance;
                $data->wtype = $wtype;
                //$data->created_at = date("Y-m-d h:i:s");
                $data->updated_at = date("Y-m-d h:i:s");
                $data->save();

                if(($data->id)>0){
                    $data2 = new tb_wallet_transaction();
                    $data2->type = $type;
                    $data2->payable_id = $payable_id;
                    $data2->wallet_id = $data->id;
                    $data2->amount = $amount;
                    $data2->ref_id = $ref_id;
                   // $data2->created_at = date("Y-m-d h:i:s");
                    $data2->updated_at = date("Y-m-d h:i:s");
                    $data2->save();
                }
            }
//        }else{
//
//        }
    }

    public static function delete(array $warg){

    }

    public static function balance($holder_id){
        $balance = db::table("tb_wallet")->select('balance')->where(["holder_type"=>"customer","holder_id"=>$holder_id,"wtype"=>"cash"])->get();
        if(count($balance)>0){
            return $balance[0]->balance;
        }else{
            return "0";
        }

    }

    public static function getWalletData($id){
        $data=DB::table('tb_wallet')->where(['id'=>$id])->get();
        if(count($data) > 0){
            return $data;
        }else{
            return('Not Found');
        }
    }


}
?>
