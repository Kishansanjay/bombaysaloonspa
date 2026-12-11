<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

//Route::middleware('auth:api')->get('/user', function (Request $request) {
//    return $request->user();
//});

//Login Apis

//Route::group(['middleware' => \Spatie\HttpLogger\Middlewares\HttpLogger::class], function(){

    Route::post('/test', function(){
        return response()->json(['success']);
    });

    Route::post("/appointment","api\AppointmentController@Appointment");
    Route::post("/appt/delete","api\AppointmentController@AppointmentDelete");
    Route::post("/appBook","api\AppointmentController@BookAppointment");
    Route::post("/walkin","api\AppointmentController@WalkIn");
    Route::post('/admin', 'HomeController@subscribeCareer')->name('subscribetest.storetest');
//Route::post("/signin","api\AppointmentController@StoreSignin");

    Route::post("/signup","api\LoginController@Registration");
    Route::post("/login","api\LoginController@Login");
    Route::post("/change/pwd","api\LoginController@ChangePassword");
    Route::post("/forget/pwd","api\LoginController@ForgetPassword");
//Master
    Route::post("/services","api\MasterController@ServiceList");
    Route::post("/subservices","api\MasterController@SubserviceList");
    Route::post("/store","api\MasterController@StoreList");
    Route::post("/storename","api\MasterController@StoreListName");
    Route::post("/stylist","api\MasterController@StylistList");
    Route::post("/store/stylist","api\MasterController@StoreStylistList");
    Route::post("/quiz","api\MasterController@QuizList");
    Route::post("/reviews","api\MasterController@ReviewList");
    Route::post("/qrcode","api\MasterController@QrCode");
    Route::post("/usercheck","api\MasterController@UserCheck");
//Select subcategory
    Route::post("/select","api\MasterController@SelectList");
    Route::get("/blogs","api\MasterController@Blogs");
    Route::get("/blogs/{id}","api\MasterController@BlogsShow");

//Cart
    Route::post("/select/subcat","api\CartController@SelectSubcateIOS");
    Route::post("/getsubid","api\CartController@GetSubID");
    Route::post("/wallet","api\CartController@UserWallet");

//Signin

    Route::post("/signin/cart","api\SigninController@SigninCart");
    Route::post("/signin","api\SigninController@Signin");
    Route::post("/signin/login","api\SigninController@SigninLogin");
    Route::post("/signin/appt/detail","api\SigninController@SigninApptDetail");
    Route::post("/signin/delete","api\SigninController@SigninDelete");
    Route::post("/signin/ipad","api\SigninController@SigninIpad");
    Route::post("/signin/subservice/selected/list","api\SigninController@SubServiceSelected");
//1
//Route::post("/insert/services","api\ServiceController@InsertServices");
    Route::post("/insert/services","api\ServiceController@InsertServicesIOS");
//Offer
    Route::post("/offer/select","api\OfferController@OfferSelect");
    Route::post("/offer/subselect/IOS","api\OfferController@OfferSubselectIOS");

//Feedback
    Route::post("/usercheck","api\FeedbackController@UserCheck");
    Route::post("/today/feedback","api\FeedbackController@TodaySigninUserList");
    Route::post("/feedback/store","api\FeedbackController@UserFeedbackStore");

//Profile
//Route::post("/pro/pic","api\ProfileController@Propic");
    Route::post("/profile/select","api\ProfileController@ProfileSelect");
    Route::post("/profile/img/change","api\ProfileController@ProfileImageChange");
    Route::post("/profile/img/remove","api\ProfileController@ProfileImageRemove");
    Route::post("/profile/makefav","api\ProfileController@MakeFav");
    Route::post("/profile/favlist","api\ProfileController@FavList");
    Route::post("/reorder","api\ProfileController@BookAgain");
    Route::post("/reorder/walkin","api\ProfileController@BookAgainWalkin");

//IOS
    Route::post("/get_user_data","api\IosController@UserData");
    Route::post("/register_user_data","api\IosController@UserRegistration");
    Route::post("/appointment","api\AppointmentController@Appointment");
    Route::post("/get_service","api\AppointmentController@Get_service");
    Route::post("/finalsignin","api\AppointmentController@Finalsignin");



//concern form
    Route::post("/concern_form_waxing","api\AppointmentController@add_concern_form_waxing");
    Route::post("/concern_form_covid","api\AppointmentController@add_concern_form_covid");
    Route::post("/concern_form_eyelash","api\AppointmentController@add_concern_form_eyelash");
    Route::post("/concern_form_facial","api\AppointmentController@add_concern_form_facial");
    Route::post("/concern_form_heenatatoo","api\AppointmentController@add_concern_form_heenatatoo");
    Route::post("/concern_form_lashbro","api\AppointmentController@add_concern_form_lashbro");
    Route::post("/concern_form_skincare","api\AppointmentController@add_concern_form_skincare");
    Route::post("/concern_form_threading","api\AppointmentController@add_concern_form_threading");
    Route::post("/concern_form_color_collection","api\AppointmentController@add_concern_form_color_collection");
    Route::post("/concern_form_chemical_service","api\AppointmentController@add_concern_form_chemical_service");
    Route::post("/concern_form_adult","api\AppointmentController@add_concern_form_adult");
    Route::post("/concern_form_micro_blanding","api\AppointmentController@add_concern_form_micro_blanding");
    Route::post("/concern_form_micro_blanding_inform","api\AppointmentController@add_concern_form_micro_blanding_inform");
    Route::post("/concern_form_micro_blanding_decloser","api\AppointmentController@add_concern_form_micro_blanding_decloser");
    Route::post("/concern_form_micro_blanding_fees","api\AppointmentController@add_concern_form_micro_blanding_fees");
    Route::post("/concern_form_bridal","api\AppointmentController@add_concern_form_bridal");
    Route::post("/concern_form_mirror","api\AppointmentController@add_concern_form_mirror");
    Route::post("/concern_form_tatoo","api\AppointmentController@add_concern_form_tatoo");
    Route::post("/concern_form_patient","api\AppointmentController@add_concern_form_patient");
    Route::post("/concern_form_pre","api\AppointmentController@add_concern_form_pre");
    Route::post("/concern_form_child","api\AppointmentController@add_concern_form_child");
    Route::post("/concern_form_priceing_concent","api\AppointmentController@add_concern_form_priceing_concent");

//});








