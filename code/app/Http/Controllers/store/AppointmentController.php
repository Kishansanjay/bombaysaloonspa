<?php

namespace App\Http\Controllers\store;

use App\admin\Appointment;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Mail;
use App\admin\user_acc;
use Illuminate\Support\Facades\Cookie;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $store = Session::get('StoreLogin')['role'];
        if($store == 'Stylist'){
            $stylist = Session::get('StoreLogin')['id'];
            $data = DB::table('reservation')->where('stylist','=',$stylist)->orderBy('res_date','desc')->get();
            $cdata = DB::table('reservation')->where(["stylist"=>$stylist])
                    ->orderBy('name','asc')->distinct()->get(["name","l_name"]);
            $mdata = db::table('reservation')->select('name','l_name','phone_number')
                    ->where(["stylist"=>$stylist])->distinct()->get(["phone_number"]);        
        }elseif($store == 'StoreAdmin'){
            $res = Session::get('StoreLogin')['store_id'];
            $data = DB::table('reservation')->where('store','=',$res)->orderBy('res_date','desc')->get();
            $cdata = DB::table('reservation')->where(["store"=>$res])
                    ->orderBy('name','asc')->distinct()->get(["name","l_name"]);
            $mdata = db::table('reservation')->select('name','l_name','phone_number')
                    ->where(["store"=>$res])->distinct()->get(["phone_number"]);        
        }

        return view('store.appointmentList',compact('data','cdata','mdata'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Appointment::find($id);
        return view('store.load.appointment',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = Appointment::find($id);

        $dt['email'] = $data->email;
        $token = md5(rand(1000,9999).",".$id);
        $update = DB::table("reservation")->where(["id"=>$id])->update(["edit_token"=>$token]);
        if($data){

            Mail::send('store/apprvMail', ['name' => $request->fname, 'email' => $request->email, 'type' => $request->type, 'msg' => $request->message,'c_reason'=>$request->c_reason,
                "restime"=>$data->res_date1."".$data->res_time,"id"=>$token] , function($message)  {
                $message->subject('BombaySalon&Spa');
                $message->from('info@xirainfotech.com','Appointment status from BombaySalon&Spa. !!!');
                $message->to(Input::get('email'));
            });

            $que = DB::table('reservation')->whereNull('deleted_at')->where('id','=',$id)
                ->update(['status'=>1,"change_reason"=>$request->c_reason,"st_type"=>$request->type]);

            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Mail Send Successfully!'));
        }else{
            return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function status(Request $request){
        $data = Appointment::find($request->id);
        if($data->status == 0){
            $data->status = 1;
        }else{
            $data->status = 0;
        }
        $data->save();
    }

    public function ASearch(Request $request){
        if($request->ajax())
        {
            if(isset($request->text)){
                $text = $request->text;

                $arr1 = explode(",", $request->filter);
                $date1 = $arr1[0];
                $date2 = $arr1[1];
                $store = $request->storeid;
                $status = $request->status;
                $customer = explode(" ", $request->customer);

                $data = db::table("reservation");
                if($status==""||$status==null||empty($status)){
                    if(count($customer)>1){
                        $data = $data->where(["name"=>$customer[0],"l_name"=>$customer[1]]);
                    }else{
                        $data = $data;
                    }
                }else{
                    if($status=="Pending"){
                        $status = NULL;
                    }
                    if(count($customer)>1){
                        $data = $data->where(["name"=>$customer[0],"l_name"=>$customer[1],"st_type"=>$status]);
                    }else{
                        $data = $data->where(["st_type"=>$status]);
                    }
                }
                $data = $data->where(['store'=>$store])->whereBetween("res_date", [$date1, $date2]);
                $data = $data->orderBy('res_date','asc')->orderBy('res_time','asc')->paginate('15');
                return view('store.load.AppList', compact('data'))->render();
            }else{
                $data = DB::table('reservation')->orderBy('res_date','asc')->orderBy('res_time','asc')->paginate('15');
                return view('store.load.AppList', compact('data'))->render();
            }
        }
    }
    
    public function GetPass($id){
        $data = db::table("user_access")->where(["cust_id"=>$id])->get();
        return view('store.load.userRight',compact('data'));
    }

    public function GrandPass(Request $request){
        $password = $request->password;
        $userid = $request->userid;
        if(empty($password)>0){
            return response()->json(["status"=>false,"data"=>"","message"=>"Please Enter Password"]);
        }else{
            $check = db::table("user_access")->whereNull('deleted_at')->where(["pwd"=>$password])->get();
            if(count($check)>0){
                if(isset($_COOKIE['bombayuserright'])){
                    unset($_COOKIE['bombayuserright']);
                }
                $sessionKey = $password.",".$userid;
                setcookie('bombayuserright',$sessionKey,time() + (86400 * 1),"/");
//                print_r($_COOKIE);
                return response()->json(["status"=>true,"data"=>$sessionKey,"message"=>"SuccessFully Authenticated"]);
            }else{
                return response()->json(["status"=>false,"data"=>"","message"=>"Password Is Invalid! Please Try Again"]);
            }
        }
    }
    
}
