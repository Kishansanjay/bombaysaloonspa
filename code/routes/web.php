<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Helper\Helper;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

Route::middleware(['AccessControl'])->group(function () {

    //Catch Clear Route
    Route::get('/clear-cache', function () {
        Artisan::call('cache:clear');
        Artisan::call('config:cache');
        Artisan::call('view:clear');
        Artisan::call('route:cache');
        Artisan::call('optimize');
    });

    Auth::routes();

    // Admin Panel
    Route::prefix('admin')->group(function () {
        Route::get('/login', 'admin\LoginController@login')->name('Login');
        Route::get('/logout', 'admin\LoginController@logout')->name('Logout');
        Route::get('/login/forget', 'admin\Logincontroller@forget')->name('Forget');
        Route::post('/login/forget/sendemail', 'admin\LoginController@SendEmail')->name('Forget.SendEmail');
        Route::post('/login/check', 'admin\LoginController@check')->name('Login.Check');

        Route::view("/forgotPassword", "admin.forgot_pass");
        Route::post("/reset_Pass", "admin\ForgotPassController@reset_pass")->name("reset_Pass");
        Route::get('/reset_password/{token}', 'admin\ForgotPassController@change_password')->name("reset_password");

        Route::get('send-mail', function () {
            $details = [
                'title' => 'Mail from ItSolutionStuff.com',
                'body' => 'This is for testing email using smtp'
            ];
            Mail::to('ptejas778@gmail.com')->send(new \App\Mail\admin\MyTestMail($details));
            dd("Email is Sent.");
        });

        Route::middleware(['userauth'])->group(function () {
            //Route::get('/', 'admin\LoginController@index')->name('Dashboard');
            Route::get('/', 'admin\HomeController@index')->name('Dashboard');

            Route::get('/admin1', 'admin\HomeController@GetStoreData')->name('view.store');

            Route::post('/approve/status', 'admin\HomeController@status')->name('approve.status');
            Route::post("/read/status", "admin\HomeController@read_status")->name('read.status');
            Route::post("/WebsiteOrderList", "admin\HomeController@Website_Orders")->name("WebsiteDashorder");
            Route::post("/newregusers", "admin\HomeController@Website_New_Users")->name("newRegUsers");
            /* Settings */
            Route::get("/admin/settings", "admin\HomeController@Settings")->name("settings");
            Route::post("/admin/change_pass", "admin\HomeController@update_Upass")->name("admin.changePass");
            //admin Profile
            Route::get("/admin/profile", "admin\HomeController@ProfileView")->name("admin.profile");
            Route::post("/admin/profile/update", "admin\HomeController@ProfileUpload")->name("admin.profileUp");
            //store admin
            Route::resource('/userlogin', 'admin\UsersLoginController');
            Route::post('/userlogin/status', 'admin\UsersLoginController@status')->name('userlogin.status');
            //Stylist
            Route::resource('/stylist', 'admin\StylistController');
            Route::post('/stylist/status', 'admin\StylistController@status')->name('stylist.status');
            //Store
            Route::resource('/stores', 'admin\StoreController');
            Route::post('/stores/status', 'admin\StoreController@status')->name('stores.status');
            //Services
            Route::resource('/service', 'admin\ServiceController');
            Route::post('/service/status', 'admin\ServiceController@status')->name('service.status');
            //Blog
            Route::resource('/blog', 'admin\BlogController');
            Route::get('/blog/pagination/fetch_data', 'admin\BlogController@blogSearch');
            Route::post('/blog/status', 'admin\BlogController@status')->name('blog.status');
            //appointment
            Route::resource('/appointment', 'admin\AppointmentController');
            Route::get('/appointmentfilter', 'admin\AppointmentController@filter');
            Route::get('/appointment/pagination/fetch_data', 'admin\AppointmentController@ASearch');

            //        Route::post("/appointment/search","admin\AppointmentController@ApptSearch")->name("admin.AppointmentSearch");
            //        Route::get("/appointment/session","admin\AppointmentController@DestroySession")->name("SessionOut");

            Route::post('/appointment/status', 'admin\AppointmentController@status')->name('appointment.status');
            //signin
            Route::resource('/signin', 'admin\SigninController');
            //search
            Route::get('/signin/pagination/fetch_data', 'admin\SigninController@signinSearch');
            Route::post('/signin/status', 'admin\SigninController@status')->name('signin.status');
            Route::get("/todayList", "admin\SigninController@TodaySigninlist")->name("today.signinlist");
            Route::get("/signinPrint/{id}", "admin\SigninController@SigninPrint")->name("signinPrint");

            // sub
            Route::get('admin/subscribe', 'admin\SubscribeController@view');
            Route::delete('admin/subscribe/{id}/destroy', function ($id) {
                return App::make('App\Http\Controllers\admin1\SubscribeController')->destroy($id);
            })->name('subscribe.destroy');
            //Career
            Route::resource('/career', 'admin\CareerController');
            Route::get("/careerPrint/{id}", "admin\CareerController@CareerPrint")->name("careerPrint");
            Route::get('/Vacancy', 'admin\VacancyController@Index')->name('appointment.Vacancy');
            Route::post('/VancacyRegsitration', 'admin\VacancyController@CreateVancancy')->name('Vacancy.CreateVacancy');
            Route::delete('/DeleteVancacy/{id}', 'admin\VacancyController@DeleteVacancy')->name('Vacancy.DeleteVacancy');
            Route::get('/GetVacancyforuser', 'HomeController@CareeropnViewData')->name('Vacancy.GetVacancyData');

            //Offer
            Route::resource('/offers', 'admin\OfferController');
            Route::post('/offers/status', 'admin\OfferController@status')->name('offers.status');
            //Offer
            Route::resource('/atlantaprice', 'admin\Atlanta_PricesController');
            Route::post('/atlantaprice/status', 'admin\Atlanta_PricesController@status')->name('atlanta.status');
            //
            Route::resource('/contact', 'admin\ContactController');
            Route::resource('/subscribe', 'admin\SubscribeController');
            //Add Main category
            Route::resource('/maincategory', 'admin\MainCategoryController');
            Route::post('/maincategory/status', 'admin\MainCategoryController@status')->name('maincategory.status');
            Route::post('/maincategory/delete', 'admin\MainCategoryController@mainDelete')->name('admin.mainDelete');
            //
            Route::resource('/wallet', 'admin\WalletController');
            Route::post("/wallet/search", "admin\WalletController@WSearch")->name("admin.walletSearch");

            Route::resource('/reward', 'admin\RewardController');
            Route::resource('/gallery', 'admin\GalleryController');
            Route::post('/product/images', 'admin\GalleryController@imageEdit')->name('product.image');
            Route::resource('/intro', 'admin\IntroController');
            Route::resource('/review', 'admin\ReviewController');
            Route::resource('/sub', 'admin\SubscribeController');


            Route::resource('/coupon', 'admin\CouponController');
            Route::post('/coupon/status', 'admin\CouponController@status')->name('admin.couponstatus');

            // Route::get('/consern_list/{uid}/{res_date}/{id}/clist',function ($uid,$res_date,$id){
            //     return App::make('App\Http\Controllers\admin\AppointmentController')->consern_forms($uid,$res_date,$id);
            // })->name('consern.edit');

            // Route::get('consern/{uid?}/{res_date?}/{id?}/clist',function ($uid,$res_date,$id){
            //     return App::make('App\Http\Controllers\admin\AppointmentController')->clist($uid,$res_date,$id);
            // })->name('consern.edit');
            Route::get('consern/{uid?}/{res_date?}/clist', 'admin\AppointmentController@clist')->name('consern.edit');

            // ck
            Route::get('consent/lists', 'admin\ConsentController@index')->name('admin.consentFormLists');
            Route::get('consent/print/{form?}/{reservationDate?}/{contactNo?}', 'admin\ConsentController@printForm')->name('admin.printConsentForm');

            //Banner
            Route::resource('/banner', 'admin\BannerController');
            Route::post('/banner/status', 'admin\BannerController@status')->name('banner.status');
            //Customers
            Route::get("/customerList", "admin\HomeController@Website_Customer_list")->name("cust_list");
            Route::get("/customerData/{id}", "admin\HomeController@showCdata")->name("showCustData");
            Route::resource('/testimonial', 'admin\TestimonialController');
            Route::post("/customer/Search", "admin\HomeController@CustomerSearch")->name("customerSearch");
            Route::post('/testimonial/status', 'admin\TestimonialController@status')->name('testimonial.status');
            //
            Route::resource('/subscribe', 'admin\SubscribeController');
            //-------------------------------------
            Route::resource("/useraccess", "admin\MenuController");
        });
    });

    // School Panel
    Route::prefix('store')->group(function () {
        Route::get('/login', 'store\LoginController@Login')->name('store.panel.login');
        Route::post('/login/check', 'store\LoginController@Check')->name('Store.Login.Check');
        Route::get('/logout', 'store\LoginController@Logout')->name('store.Logout');

        Route::middleware(['StoreMiddleware'])->group(function () {
            Route::get('/', 'store\LoginController@index')->name('Store.Dashboard');

            /* Settings */
            Route::get("/store/settings", "store\HomeController@Settings")->name("store.settings");
            Route::post("/store/change_pass", "store\HomeController@update_Upass")->name("store.changePass");
            //admin Profile
            Route::get("/store/profile", "store\HomeController@ProfileView")->name("store.profile");
            Route::get('/reservation/pagination/fetch_data', 'store\AppointmentController@ASearch');
            Route::post("/accessuserdata", "store\AppointmentController@GrandPass")->name("grantPerm");
            Route::get("/getUserPass/{id}", "store\AppointmentController@GetPass")->name("getuserpass");
            Route::post("/store/profile/update", "store\HomeController@ProfileUpload")->name("store.profileUp");
            //
            Route::resource('/reservation', 'store\AppointmentController');
            Route::post('/applist/status', 'store\AppointmentController@status')->name('reservation.status');
            //Route::get('/applist/pagination/fetch_data', 'store\AppointmentController@ASearch');

            //Stylist
            Route::resource('/storestyl', 'store\StylistController');
            Route::post('/storestyl/status', 'store\StylistController@status')->name('storestyl.status');
            //
            Route::resource('/signstore', 'store\SigninController');
            Route::post('/signstore/status', 'store\SigninController@status')->name('signstore.status');
            Route::get("/todaystoreList", "store\SigninController@TodaySigninlist")->name("todaystore.signlist");
            //Store
            Route::resource('/storeStr', 'store\StoreController');
            Route::post('/storeStr/status', 'store\StoreController@status')->name('storeStr.status');
            //Blog
            Route::resource('/blogStr', 'store\BlogController');
            Route::post('/blogStr/status', 'store\BlogController@status')->name('blogStr.status');
            //Career
            Route::resource('/careerStr', 'store\CareerController');
            Route::get("/careerStrPrint/{id}", "store\CareerController@CareerPrint")->name("careerStrPrint");
            //Offer
            Route::resource('/offerStr', 'store\OfferController');
            Route::post('/offerStr/status', 'store\OfferController@status')->name('offerStr.status');
            //Contact
            Route::resource('/contactStr', 'store\ContactController');
            //Main Category
            Route::resource('/maincat', 'store\MainCategoryController');
            Route::post('/maincat/status', 'store\MainCategoryController@status')->name('maincat.status');
            //Services
            Route::resource('/subcat', 'store\ServiceController');
            Route::post('/subcat/status', 'store\ServiceController@status')->name('subcat.status');
            //Wallet
            Route::resource('/walletStr', 'store\WalletController');
            Route::post("/walletStr/search", "store\WalletController@WSearch")->name("store.walletSearch");
        });
    });





    // Website Panel


    Route::get('/', 'HomeController@indexHome');
    // Route::get('/pricelist','PriceController@indexHome');

    Route::view('/login', 'login');
    Route::view('/register', 'register');
    Route::view('/aboutus', 'about-us');
    Route::view('/contact', 'contact')->name('contact.view');
    Route::view('/privacy-policy', 'privacy-policy');
    Route::view('/terms', 'terms');
    Route::view('/404', '404');
    Route::view('/pricelist', 'pricelist');
    Route::view('/career_opening', 'career_opening')->name('career_opening.view');
    Route::view('/thank-you', 'thank-you');
    Route::view('/atlanta_store', 'atlanta_store');

    Route::view('/location/bombay-salon-spa-memphis-hackcross', 'location-memphis-one')->name('location.memphis.one');
    Route::view('/location/bombay-salon-spa-memphis-s-perkins', 'location-memphis-two')->name('location.memphis.two');
    Route::view('/location/bombay-salon-spa-memphis-Spottswood', 'location-memphis-three')->name('location.memphis.three');
    Route::view('/location/bombay-salon-spa-cordova-tn', 'location-cordova')->name('location.cordova');
    Route::view('/location/bombay-salon-spa-memphis-southaven-ms', 'location-southaven')->name('location.southaven');
    Route::view('/location/bombay-salon-spa-memphis-collierville-tn', 'location-collierville')->name('location.collierville');

    Route::view('/services/threading', 'threading')->name('threading.view');
    Route::view('/services/waxing', 'waxing')->name('waxing.view');
    Route::view('/services/skin-care', 'skin-care')->name('skin-care.view');
    Route::view('/services/hair-service', 'hair-cut')->name('hair-cut.view');
    Route::view('/services/henna-and-piercing', 'heena-and-piercing')->name('heena-and-piercing.view');
    Route::view('/services/lashes-brows', 'eyelashes')->name('eyelashes.view');

    Route::post('/send-email', 'HomeController@sendEmail');


    Route::post('/user/logout', function () {
        Session::forget('WebUserLogin');
        unset($_COOKIE['msqrCart']);
        \App\Helper\Helper::StartCartSession();
        return array('status' => true);
    })->name('webuser.logout');

    Route::view('/qrcode1', 'qrcode/code1');
    Route::view('/qrcode2', 'qrcode/code2');
    Route::view('/qrcode3', 'qrcode/code3');
    Route::view('/qrcode4', 'qrcode/code4');
    Route::view('/qrcode5', 'qrcode/code5');
    Route::view('/qrcode6', 'qrcode/code6');
    Route::post('/qrcode', 'HomeController@QrCodeUpdate')->name('Qr.code');


    Route::get('/career', 'HomeController@careerDetails')->name('career.view');
    Route::post('/store/career', 'HomeController@storeCareer')->name('career.store');

    Route::post('/store/stylist', 'HomeController@StoreWiseStylist')->name('change.stylist');


    Route::get('/reward', 'HomeController@rewardShow')->name('reward.view');

    Route::get('/services', 'HomeController@serviceShow')->name('services.view');

    Route::get('/contact', 'HomeController@ContactShow')->name('contact.view');
    Route::post('/store/contact', 'HomeController@ContactStore')->name('contact.store');
    Route::post('/admin/sub', 'HomeController@ContactStore')->name('sub.store');

    Route::get('/blog', 'BlogController@showBlog')->name('blog.show');
    Route::get('/pricelist', 'PriceController@indexHome');
    Route::get('blog/{name}', function ($id) {
        return App::make('App\Http\Controllers\BlogController')->DetailView($id);
    })->name('blog.detail');
    Route::get('blog/category/{id}/{name}', function ($id, $name) {
        return App::make('App\Http\Controllers\BlogController')->CategoryView($id, $name);
    })->name('blog.category');

    //my product
    Route::post('/reservation', 'HomeController@reservationDetails')->name('reservation.store');
    Route::get("/reservation/edit/{token}", "HomeController@EditReserv");
    Route::post("/reservation/update", "HomeController@StoreEditReserv")->name('UpdateBooking');
    Route::post("/sendmail", "HomeController@sendmail");

    Route::get("/forgotpassword", "ForgotpassController@index")->name("forgotpass");
    Route::post("/reset_pass", "ForgotpassController@reset_pass")->name("reset_pass");
    Route::view("landing", "landing");
    Route::view("lback", "lback");

    Route::middleware(['WebsiteLoginMiddleware'])->group(function () {});
});
