<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\admin\UserDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\admin\user_acc;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $ck = db::table("user_access")->select('cust_id','id')->where(["cust_id"=>$request->cid])->get();
        if(count($ck)>0){
            $acc = user_acc::find($ck[0]->id);
            $acc->cust_id = $request->cid;
            $menus = "";
            $submenus = "";
            foreach ($request->hmenu as $key => $value){
                if($value==""||$value==null||empty($value)){
                }else{
                    $menus.=$value.",";
                }
            }

            foreach ($request->submenu as $key => $value){
                if($value==""||$value==null||empty($value)){
                }else{
                    $submenus.=$value.",";
                }
            }
            $marr = explode(",",rtrim($menus,","));
            $smarr = explode(",",rtrim($submenus,","));
            $acc->modules = json_encode($marr);
            $acc->sub_modules = json_encode($smarr);
            $acc->password = Hash::make($request->password);
            $acc->pwd = $request->password;
            $acc->created_at = date("Y-m-d h:i:s");
            $acc->created_by = Auth::user()->id;

            $perm = array(); $add = ""; $update = ""; $remove = "";

            if(isset($request->addm)) {
                foreach ($request->addm as $key => $value) {
                    if ($value == "" || $value == null || empty($value)) {
                    } else {
                        $add .= $value . ",";
                    }
                }
                $addarr = explode(",",rtrim($add,","));
                $acc->p_read = json_encode($addarr);
            }
            if(isset($request->updatem)) {
                foreach ($request->updatem as $key => $value) {
                    if ($value == "" || $value == null || empty($value)) {
                    } else {
                        $update .= $value . ",";
                    }
                }
                $updatearr = explode(",",rtrim($update,","));
                $acc->p_write = json_encode($updatearr);
            }
            if(isset($request->removem)){
                foreach ($request->removem as $key => $value){
                    if($value==""||$value==null||empty($value)){
                    }else{
                        $remove .=$value.",";
                    }
                }
                $removearr = explode(",",rtrim($remove,","));
                $acc->p_remove = json_encode($removearr);
            }

            //print_r($perm);
            if($acc->save()){
                return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Added!'));
            }else{
                return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
            }
        }else{
            $acc = new user_acc();
            $acc->cust_id = $request->cid;
            $menus = "";
            $submenus = "";
            foreach ($request->hmenu as $key => $value){
                if($value==""||$value==null||empty($value)){
                }else{
                    $menus.=$value.",";
                }
            }

            foreach ($request->submenu as $key => $value){
                if($value==""||$value==null||empty($value)){
                }else{
                    $submenus.=$value.",";
                }
            }
            $marr = explode(",",rtrim($menus,","));
            $smarr = explode(",",rtrim($submenus,","));
            $acc->modules = json_encode($marr);
            $acc->sub_modules = json_encode($smarr);
            $acc->password = Hash::make($request->password);
            $acc->pwd = $request->password;
            $acc->created_at = date("Y-m-d h:i:s");
            $acc->created_by = Auth::user()->id;
            $perm = array(); $add = ""; $update = ""; $remove = "";

            if(isset($request->addm)) {
                foreach ($request->addm as $key => $value) {
                    if ($value == "" || $value == null || empty($value)) {
                    } else {
                        $add .= $value . ",";
                    }
                }
                $addarr = explode(",",rtrim($add,","));
                $acc->p_read = json_encode($addarr);
            }
            if(isset($request->updatem)) {
                foreach ($request->updatem as $key => $value) {
                    if ($value == "" || $value == null || empty($value)) {
                    } else {
                        $update .= $value . ",";
                    }
                }
                $updatearr = explode(",",rtrim($update,","));
                $acc->p_write = json_encode($updatearr);
            }
            if(isset($request->removem)){
                foreach ($request->removem as $key => $value){
                    if($value==""||$value==null||empty($value)){
                    }else{
                        $remove .=$value.",";
                    }
                }
                $removearr = explode(",",rtrim($remove,","));
                $acc->p_remove = json_encode($removearr);
            }

            if($acc->save()){
                return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Added!'));
            }else{
                return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
            }
        }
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
        $cdata = db::table("user_access")->where(["cust_id"=>$id])->get();
        $menu = db::table("tb_module")->whereNull('deleted_at')->where(["ref_id"=>"-1"])->get();
        return view("admin.forms.useraccess",compact('menu','id','cdata'));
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
        //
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
}
