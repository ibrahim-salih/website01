<?php

use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\UserAuthController;
use App\Http\Controllers\Front\UserDashboardController;
use App\Http\Middleware\UserActivity;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use \Mcamara\LaravelLocalization\Facades\LaravelLocalization;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
|
*/

Route::get('/cache-clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    return 'Cache Cleared Successfuly';
});

// Route::get('/', function () {
//     return view('welcome');
// });
Route::group(
    [
        // 'as' => 'admin.',
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () { //...
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/aboutUS', [HomeController::class, 'aboutUS'])->name('about-us');
        Route::get('/contactUS', [HomeController::class, 'contactUs'])->name('contactUS');
        Route::post('/contact/send', [HomeController::class, 'contactSend']);
        Route::get('/team', [HomeController::class, 'team'])->name('team');
        Route::get('/testimonials', [HomeController::class, 'testimonials'])->name('testimonials');
        Route::get('/videos', [HomeController::class, 'videos'])->name('videos');
        // 
        Route::get('/sections', [HomeController::class, 'sections'])->name('sections');
        Route::get('/section/{slug}', [HomeController::class, 'section'])->name('section');
        Route::get('/service-detail/{slug}', [HomeController::class, 'serviceDetails'])->name('service');
        // 
        Route::get('/projects', [HomeController::class, 'projects'])->name('projects');
        Route::get('/project-detail/{slug}', [HomeController::class, 'projectDetails'])->name('projectDetails');
        // 
        Route::get('/blogs', [HomeController::class, 'blogs'])->name('blogs');
        Route::get('/blog-detail/{slug}', [HomeController::class, 'blogDetails'])->name('blogDetails');
        ////// Start user /////////////////////////////////////////////////////////////////////////////////////////////////////////////
        Route::get('login', [UserAuthController::class, 'login_view'])->name('user.login');
        Route::post('login', [UserAuthController::class, 'login'])->name('login');
        Route::get('forget-password', [UserAuthController::class, 'forgetPassword'])->name('user.forget.password')->middleware('guest:web');
        Route::post('forget-password-post', [UserAuthController::class, 'resetPassword'])->name('user.forget.passwordPost')->middleware('guest:web');
        Route::get('check-email', [UserAuthController::class, 'checkEmail'])->name('user.check.email')->middleware('guest:web');
        Route::post('reset-password', [UserAuthController::class, 'resetPassword'])->name('user.reset.password')->middleware('guest:web');
        /* After Auth Login - For users only - only users can show */
        ////// login & register /////////////////////////////////////////////////////////////////////////////////////////////
        ////// End login & register /////////////////////////////////////////////////////////////////////////////////////////
        Route::group(['middleware' => 'auth:web'], function () {
            Route::get('/account', [UserDashboardController::class, 'index'])->name('user.welcome')->middleware(UserActivity::class);
            // Check Admin Password
            Route::post('/check/user/password', [UserDashboardController::class, 'checUserPassword']);
            Route::get('/user-password', [UserDashboardController::class, 'userPassword'])->name('user.userPassword')->middleware(UserActivity::class);
            Route::get('/user-details', [UserDashboardController::class, 'userDetails'])->name('user.userDetails')->middleware(UserActivity::class);
            Route::post('/update-user-details', [UserDashboardController::class, 'updateUserDetails'])->name('updateUserDetails');
            Route::post('/update-user-password', [UserDashboardController::class, 'updateUserPassword'])->name('updateUserPassword');

            Route::get('/campaigns', [UserDashboardController::class, 'campaigns'])->name('user.campaigns')->middleware(UserActivity::class);
            Route::get('/campaign/{campaign}', [UserDashboardController::class, 'campaign'])->name('user.campaign')->middleware(UserActivity::class);
            Route::get('/reports', [UserDashboardController::class, 'reports'])->name('user.reports')->middleware(UserActivity::class);
            Route::get('/report/{report}', [UserDashboardController::class, 'report'])->name('user.report')->middleware(UserActivity::class);
            Route::get('/calenders', [UserDashboardController::class, 'calenders'])->name('user.calenders')->middleware(UserActivity::class);
            Route::get('/calender/{calender}', [UserDashboardController::class, 'calender'])->name('user.calender')->middleware(UserActivity::class);
            Route::get('/post/{post}', [UserDashboardController::class, 'post'])->name('user.post')->middleware(UserActivity::class);
            Route::get('/user/logout', [UserAuthController::class, 'logout'])->name('user.logout');
        });

        ////// End user //////////////////////////////////////////////////////////////////////////////////////////////////////////////
    }
);
