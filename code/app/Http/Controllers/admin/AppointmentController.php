<?php

namespace App\Http\Controllers\admin;

use App\admin\Appointment;
use App\ConsentModel;
use App\Http\Controllers\Controller;
use App\UserLogin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //        $data = DB::table('reservation')->orderBy('res_date','desc')->get();
        $data = DB::table('reservation')->orderBy('res_date', 'desc')->paginate('15');
        $cdata = db::table('reservation')->orderBy('name', 'asc')->distinct()->get(["name", "l_name"]);
        $mdata = db::table('reservation')->select('name', 'l_name', 'phone_number')->distinct()->get(["phone_number"]);
        return view('admin.appointmentList', compact('data', 'cdata', 'mdata'));
    }
    public function filter()
    {   
        $from = date('2023-01-01', strtotime(date('Y-m-d')));
$to = date('2023-12-31', strtotime(date('Y-m-d')));

$data = DB::table('reservation')
            ->orderBy('res_date', 'desc')
            ->whereBetween('res_date', [$from, $to])
            ->where('res_from', '=', 'Website')->whereNull('deleted_at')
            ->get();

$yearlyTotal = [];

foreach ($data as $dt) {
    $resDate = date('Y-m', strtotime($dt->res_date));
    $total = 0;

    if ($dt->new_services != null && $dt->new_services != '') {
        foreach (json_decode($dt->new_services, true) as $st) {
            $stname = \App\Helper\Helper::getServicesName($st);
            if (count($stname) > 0 && is_numeric($stname[0]->rate)) {
                $total += $stname[0]->rate;
            }
        }
    }

    list($year, $month) = explode('-', $resDate);

    if (!isset($yearlyTotal[$year])) {
        $yearlyTotal[$year] = [];
    }

    if (!isset($yearlyTotal[$year][$month])) {
        $yearlyTotal[$year][$month] = $total;
    } else {
        $yearlyTotal[$year][$month] += $total;
    }
}

return view('admin.appointmentfilter', compact('data', 'yearlyTotal'));

    }
    public function consern_forms(Request $request, $uid, $res_date, $id)
    {

        dd('hnhj');
    }

    // public function clist($userId = null, $res_date = null, $reservationId = null)    
    /**
     * clist
     *
     * @param  mixed $userId
     * @param  mixed $res_date
     * @return View
     */
    public function clist($user = null, $res_date = null)
    {

        $consentFormData = [];
        $appUserData = [];
        $reservationData = [];
        $mobileNo = '';

        // check if user or mobile no.
        $userRegistered = is_numeric($user) ? true : false;
        if (!$userRegistered) {
            $mobileNo = explode('M', $user);
            $mobileNo = end($mobileNo);
            $consentFormData = ConsentModel::where([
                'created_at' => $res_date,
                'phone' => $mobileNo
            ])->get();
        }
        // if registered user then get user info
        else {
            $consentFormData = ConsentModel::where([
                'u_id' => $user,
                'created_at' => $res_date
            ])->get();
            $appUserData = UserLogin::find($user);
        }
        // dd($userRegistered, $consentFormData, $appUserData);

        $reservationData = DB::table('reservation')
            ->where(["userID" => $user, "res_date" => $res_date])->paginate(15);

        //dd($consentFormData, $appUserData, $reservationData);

        return view('admin.concernfromlist', [
            'data' => $consentFormData,
            'cdata' => $appUserData,
            'rdata' => $reservationData,
            'contactNo' => $mobileNo,
            'dataDate' => Carbon::parse($res_date)->format('d M, Y')
        ]);


        exit;
        // old codebase below
        //consern/559/2020-11-28/3251/clist
        $data_id = ($user);
        $res_date = ($res_date);

        $data = DB::table('concern_form')
            ->where(["concern_form.u_id" => $user])->where(["concern_form.created_at" => $res_date])->get();
        $cdata = db::table('app_users')->where(["id" => $user])->get();

        $rdata = DB::table('reservation')
            ->where(["userID" => $user])->where(["res_date" => $res_date])->paginate('15');

        return view('admin.concernfromlist', compact('data', 'cdata', 'rdata'));
    }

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
        return view('admin.forms.appointment', compact('data'));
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
        $token = md5(rand(1000, 9999) . "," . $id);
        $update = DB::table("reservation")->where(["id" => $id])->update(["edit_token" => $token]);
        if ($data) {

            Mail::send('admin/apprvMail', [
                'name' => $request->fname, 'email' => $request->email, 'type' => $request->type, 'msg' => $request->message, 'c_reason' => $request->c_reason,
                "restime" => date("l m/d/Y", strtotime($data->res_date1)) . " " . $data->res_time, "id" => $token, "store" => $data->store
            ], function ($message) {
                $message->subject('BombaySalon&Spa');
                $message->from('info@bombaysalonspa.com', 'Appointment status from BombaySalon&Spa. !!!');
                $message->to(Input::get('email'));
            });

            $que = DB::table('reservation')->whereNull('deleted_at')->where('id', '=', $id)
                ->update(['status' => 1, "change_reason" => $request->c_reason, "st_type" => $request->type]);

            return (array("status" => true, "statusCode" => '100', "data" => '', "message" => 'Your Message Send Successfully!'));
        } else {
            return (array("status" => false, "statusCode" => '104', "data" => '', 'message' => 'Something Wrong! Try Again'));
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
        $data = DB::table('reservation')->whereNull('deleted_at')->where(['id' => $id])->delete();
        if ($data) {
            return (array("status" => true, "statusCode" => '100', "data" => '', "message" => 'Successfully Deleted Reservation Details!'));
        } else {
            return (array("status" => false, "statusCode" => '1040', "data" => '', "message" => 'Something went wrong! Try Again!'));
        }
    }

    public function status(Request $request)
    {
        $data = Appointment::find($request->id);
        if ($data->status == 0) {
            $data->status = 1;
        } else {
            $data->status = 0;
        }
        $data->save();
    }

    public function ASearch(Request $request)
    {
        if ($request->ajax()) {
            if (isset($request->text)) {
                $text = $request->text;

                $arr1 = explode(",", $request->filter);
                $date1 = $arr1[0];
                $date2 = $arr1[1];
                $store = $request->storeid;
                $status = $request->status;
                $stype = $request->stype;
                if ($stype == "customer") {
                    $customer = explode(" ", $request->customer);
                } else {
                    $customer = $request->customer;
                }

                if ($store == "" || $store == null) {
                    if ($status == "" || $status == null) {
                        if ($stype == "customer") {
                            if (count($customer) > 1) {
                                $data = db::table("reservation")->whereBetween("res_date", [$date1, $date2])
                                    ->where(["name" => $customer[0], "l_name" => $customer[1]])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            } else {
                                $data = db::table("reservation")->whereBetween("res_date", [$date1, $date2])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            }
                            // dd($data);
                        } else {
                            if ($customer == "" || $customer == null || empty($customer)) {
                                $data = db::table("reservation")->whereBetween("res_date", [$date1, $date2])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            } else {
                                $data = db::table("reservation")->whereBetween("res_date", [$date1, $date2])
                                    ->where(["phone_number" => $customer])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            }
                        }
                    } else {
                        if ($status == "Pending") {
                            $status = NULL;
                        }

                        if ($stype == "customer") {
                            if (count($customer) > 1) {

                                $data = db::table("reservation")->whereBetween("res_date", [$date1, $date2])
                                    ->where(["st_type" => $status, "name" => $customer[0], "l_name" => $customer[1]])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            } else {
                                $data = db::table("reservation")->whereBetween("res_date", [$date1, $date2])
                                    ->where(["st_type" => $status])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            }
                        } else {
                            if ($customer == "" || $customer == null || empty($customer)) {
                                $data = db::table("reservation")->whereBetween("res_date", [$date1, $date2])
                                    ->where(["st_type" => $status])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            } else {
                                $data = db::table("reservation")->whereBetween("res_date", [$date1, $date2])
                                    ->where(["st_type" => $status, "phone_number" => $customer])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            }
                        }
                    }
                } else {
                    if ($status == "" || $status == null) {
                        if ($stype == "customer") {
                            if (count($customer) > 1) {
                                $data = db::table("reservation")->where(['store' => $store, "name" => $customer[0], "l_name" => $customer[1]])
                                    ->whereBetween("res_date", [$date1, $date2])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            } else {
                                $data = db::table("reservation")->where(['store' => $store])->whereBetween("res_date", [$date1, $date2])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            }
                        } else {
                            if ($customer == "" || $customer == null || empty($customer)) {
                                $data = db::table("reservation")->where(['store' => $store])->whereBetween("res_date", [$date1, $date2])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            } else {
                                $data = db::table("reservation")->where(['store' => $store, "phone_number" => $customer])
                                    ->whereBetween("res_date", [$date1, $date2])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            }
                        }
                    } else {
                        if ($status == "Pending") {
                            $status = NULL;
                        }

                        if ($stype == "customer") {
                            if (count($customer) > 1) {
                                $data = db::table("reservation")
                                    ->where(['store' => $store, "st_type" => $status, "name" => $customer[0], "l_name" => $customer[1]])
                                    ->whereBetween("res_date", [$date1, $date2])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            } else {
                                $data = db::table("reservation")->where(['store' => $store, "st_type" => $status])
                                    ->whereBetween("res_date", [$date1, $date2])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            }
                        } else {
                            if ($customer == "" || $customer == null || empty($customer)) {
                                $data = db::table("reservation")->where(['store' => $store, "st_type" => $status])
                                    ->whereBetween("res_date", [$date1, $date2])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            } else {
                                $data = db::table("reservation")->where(['store' => $store, "st_type" => $status, "phone_number" => $customer])
                                    ->whereBetween("res_date", [$date1, $date2])
                                    ->orderBy('res_date', 'asc')
                                    ->orderBy('res_time', 'asc')
                                    ->paginate('15');
                            }
                        }
                    }
                }
                // dd($data);
                // Log::info(json_encode($data));
                return view('admin.forms.AppList', compact('data'))->render();
            } else {
                $data = DB::table('reservation')->where("st_type", "!=", "Change")
                    ->orderBy('res_date', 'asc')
                    ->paginate('15');
                return view('admin.forms.AppList', compact('data'))->render();
            }
        }
    }
    
    
}
