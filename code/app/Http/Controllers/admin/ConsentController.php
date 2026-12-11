<?php

namespace App\Http\Controllers\admin;

use App\ConsentModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use phpDocumentor\Reflection\Types\Boolean;

class ConsentController extends Controller
{    
    /**
     * index
     *
     * @return void
     */
    function index(){
        //$consentData = DB::table('concern_form')->leftJoin('app_users', 'id', '=', 'u_id')->orderByDesc('concern_form_id')->paginate(50);
        $consentData = DB::table('concern_form')->leftJoinSub(DB::table('app_users'), 'user', function($join){
            $join->on('concern_form.u_id', '=', 'user.id')->select([
                'id', 'firstname', 'lastname', 'email', 'mobile'
            ]);
        })->select([
            'id', 'firstname', 'lastname', 'email', 'mobile', 'concern_form.*'
        ])->orderByDesc('concern_form_id')->groupBy(['phone', 'concern_form.created_at'])->paginate(50);
        // $consentData = ConsentModel::with('user')->where([
        //     // 'phone' => '7497966410',
        //     // 'created_at' => '2021-03-13'
        // ])->groupBy(['phone', 'created_at'])->orderByDesc('concern_form_id')->paginate(50);
        // $consentData = $consentData->unique(['phone', 'created_at']);
        return view('admin.consentFormLists', compact('consentData'));
    }

        
    /**
     * printForm
     *
     * @param  mixed $formName
     * @param  mixed $reservationDate
     * @param  mixed $contactNo
     * @return View
     */
    function printForm($formName = null, $reservationDate = null, $contactNo = null){
        $consentData = ConsentModel::where([
            'created_at' => $reservationDate,
            'phone' => $contactNo
        ])->get();

        //iterate to all values and load in a single variable
        $data = [];
        if($consentData->count()){
            foreach($consentData as $index => $row){
                $checkValues = [];
                // get check values considering that the first record has that value
                if($index == 0){
                    $checkValues = trim($row->check_value, '(');
                    $checkValues = trim($checkValues, ')');
                    $checkValues = explode(',', $checkValues);
                    foreach($checkValues as $key => $value){
                        $checkValues[$key] = trim($value) == "true" ? true : false;  
                    }
                    $data['consentChecks'] = $checkValues;
                    continue;
                }
                $data[$row->check_label] = $row->check_value;
                // if($row->check_label == 'name'){
                //     $data['name'] = $row->check_value;
                // }
                // if($row->check_label == 'date'){
                //     $data['formDate'] = $row->check_value;
                // }
                // if($row->check_label == 'address')
                // $data['contactNo'] = $row->phone;
                // $data['createdAt'] = $row->created_at;
                
            }
           //dd($consentData, $data);
        }
        return view('consent-forms.waxing', ['consentData' => $data]);
    }
}
