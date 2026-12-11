<?php

namespace App\Http\Controllers;

use App\admin\Appointment;
use App\admin\Career;
use App\admin\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;


class PriceController extends Controller
{
    public function indexHome(){
        $blog = DB::table('blog')->whereNull('deleted_at')->where(['status'=>1])->orderBy('blog_date','desc')->limit('3')->get();
        $service = DB::table('services')->whereNull('deleted_at')->where(['status'=>1])->orderBy('id','asc')->limit('6')->get();
        $gallery = DB::table('tb_gallery')->whereNull('deleted_at')->get();
        $vlink = DB::table('tb_video')->whereNull('deleted_at')->orderBy('id','desc')->limit('1')->get();
        $review = DB::table('tb_review')->whereNull('deleted_at')->orderBy('id','desc')->limit('1')->get();

        return view('pricelist',compact('blog','service','gallery','vlink','review'));
    }

    public function StoreWiseStylist(Request $request){
        $data = DB::table('users')->where(['store_id'=>$request->sid,'role'=>'Stylist'])->get();
        return view('load.stylistLoad',compact('data'));
    }


    public function serviceShow(){
        return view('services');
    }

}
