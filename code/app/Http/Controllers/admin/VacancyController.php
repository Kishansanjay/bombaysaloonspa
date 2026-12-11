<?php
namespace App\Http\Controllers\admin;

use App\admin\Vacancy;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class VacancyController extends Controller
{

public function Index(){
         $data = DB::table('Vacancy')->get();
         return view('admin.forms.createvacancy',compact('data'));
    }



public function CreateVancancy(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'Role' => 'required',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = new Vacancy();
                $data->Role = $request->Role;
                $data->Function =$request->Function;

                $data->JobType = $request->JobType;
                $data->Location = $request->Location;

                if($data->save()){
                    return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Added!'));
                }else{
                    return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
                }
            }
    } 
    
     public function DeleteVacancy($id)
    {
         $data = DB::table('Vacancy')->where(['id'=>$id])->delete();
        if($data){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Deleted Reservation Details!'));
        }else{
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Something went wrong! Try Again!'));
        }
    }
}