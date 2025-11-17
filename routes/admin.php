<?php

use App\Http\Controllers\Admin\AboutController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminActivity;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\SubscribersController;
use App\Http\Controllers\Admin\UserContactController;
use App\Http\Controllers\Admin\VideoController;
use \Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|-mcamara -spatie -intervention image -pagination -error page -api scantum
|-permissions -softDelete -lazyLoad
|-notefication
*/

/* Before Auth Login - Guest for admin - any user can show */

Route::group(
    [
        // 'as' => 'admin.',
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () { //...
        Route::group(['namespace' => 'Admin', 'prefix' => 'dashboard', 'middleware' => 'guest:admin'], function () {
            Route::get('/', [AuthController::class, 'login_view'])->name('admin.showLogin');
            Route::get('showLogin', [AuthController::class, 'login_view'])->name('admin.showLogin');
                Route::get('login', [AuthController::class, 'login_view'])->name('admin.showLogin');
            Route::post('login', [AuthController::class, 'login'])->name('admin.login');
            // Route::get('add', [AuthController::class, 'save_admin'])->name('admin.save_admin');
        });
        /* After Auth Login - For admins only - only admin can show */
        Route::group(['namespace' => 'Admin', 'prefix' => 'dashboard', 'middleware' => 'auth:admin'], function () {
            // Route::group(['prefix' => 'laravel-filemanager'], function (){
            //     \UniSharp\LaravelFilemanager\Lfm::routes();
            // });
            Route::get('/', [DashboardController::class, 'index'])->name('admin.welcome')->middleware(AdminActivity::class);
            // Check Admin Password
            Route::post('check-admin-password', [AdminController::class, 'checkAdminPassword']);
            Route::get('/admin-password', [AdminController::class, 'adminPassword'])->name('admin.adminPassword')->middleware(AdminActivity::class);
            Route::get('/admin-details', [AdminController::class, 'adminDetails'])->name('admin.adminDetails')->middleware(AdminActivity::class);
            Route::post('/update-admin-details', [AdminController::class, 'updateAdminDetails'])->name('updateAdminDetails');
            Route::post('/update-admin-password', [AdminController::class, 'updateAdminPassword'])->name('updateAdminPassword');
           
            ########################### Services ##############################################
            Route::group(['prefix' => 'services'], function () {
                Route::get('/', [ServiceController::class, 'index'])->name('services.index');
                Route::get('/create', [ServiceController::class, 'create'])->name('services.create');
                Route::get('/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
                Route::post('/store', [ServiceController::class, 'store'])->name('services.store');
                Route::post('/update', [ServiceController::class, 'update'])->name('services.update');
                Route::post('/status', [ServiceController::class, 'serviceStatus'])->name('services.status');
                Route::get('/softDelete/{id}', [ServiceController::class, 'softDelete']);
                Route::get('/delete/{id}', [ServiceController::class, 'destroy']);
                Route::get('/trashed', [ServiceController::class, 'trashed'])->name('services.trashed');
                Route::get('/restore/{id}', [ServiceController::class, 'restore'])->name('services.restore');
            });
            
            ########################### Banners  ##############################################
            Route::group(['prefix' => 'banners'], function () {
                Route::get('/', [BannerController::class, 'index'])->name('banners.index');
                Route::get('/create', [BannerController::class, 'create'])->name('banners.create');
                Route::get('/{banner}/edit', [BannerController::class, 'edit'])->name('banners.edit');
                Route::post('/store', [BannerController::class, 'store'])->name('banners.store');
                Route::post('/update', [BannerController::class, 'update'])->name('banners.update');
                Route::post('/status', [BannerController::class, 'bannerStatus'])->name('banners.status');
                Route::get('/softDelete/{id}', [BannerController::class, 'softDelete']);
                Route::get('/delete/{id}', [BannerController::class, 'destroy']);
                Route::get('/trashed', [BannerController::class, 'trashed'])->name('banners.trashed');
                Route::get('/restore/{id}', [BannerController::class, 'restore'])->name('banners.restore');
            });
            ########################### partners ##############################################
            Route::group(['prefix' => 'partners'], function () {
                Route::get('/', [PartnerController::class, 'index'])->name('partners.index');
                Route::get('/create', [PartnerController::class, 'create'])->name('partners.create');
                Route::get('/{partner}/edit', [PartnerController::class, 'edit'])->name('partners.edit');
                Route::post('/store', [PartnerController::class, 'store'])->name('partners.store');
                Route::post('/update', [PartnerController::class, 'update'])->name('partners.update');
                Route::post('/status', [PartnerController::class, 'partnerStatus'])->name('partners.status');
                Route::get('/softDelete/{id}', [PartnerController::class, 'softDelete']);
                Route::get('/delete/{id}', [PartnerController::class, 'destroy']);
                Route::get('/trashed', [PartnerController::class, 'trashed'])->name('partners.trashed');
                Route::get('/restore/{id}', [PartnerController::class, 'restore'])->name('partners.restore');
            });
            ########################### Teams    ##############################################
            Route::group(['prefix' => 'teams'], function () {
                Route::get('/', [TeamController::class, 'index'])->name('teams.index');
                Route::get('/create', [TeamController::class, 'create'])->name('teams.create');
                Route::get('/{team}/edit', [TeamController::class, 'edit'])->name('teams.edit');
                Route::post('/store', [TeamController::class, 'store'])->name('teams.store');
                Route::post('/update', [TeamController::class, 'update'])->name('teams.update');
                Route::post('/status', [TeamController::class, 'teamStatus'])->name('teams.status');
                Route::get('/softDelete/{id}', [TeamController::class, 'softDelete']);
                Route::get('/delete/{id}', [TeamController::class, 'destroy']);
                Route::get('/trashed', [TeamController::class, 'trashed'])->name('teams.trashed');
                Route::get('/restore/{id}', [TeamController::class, 'restore'])->name('teams.restore');
            });
            ########################### Testimonials    ##############################################
            Route::group(['prefix' => 'testimonials'], function () {
                Route::get('/', [TestimonialController::class, 'index'])->name('testimonials.index');
                Route::get('/create', [TestimonialController::class, 'create'])->name('testimonials.create');
                Route::get('/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
                Route::post('/store', [TestimonialController::class, 'store'])->name('testimonials.store');
                Route::post('/update', [TestimonialController::class, 'update'])->name('testimonials.update');
                Route::post('/status', [TestimonialController::class, 'testimonialStatus'])->name('testimonials.status');
                Route::get('/softDelete/{id}', [TestimonialController::class, 'softDelete']);
                Route::get('/delete/{id}', [TestimonialController::class, 'destroy']);
                Route::get('/trashed', [TestimonialController::class, 'trashed'])->name('testimonials.trashed');
                Route::get('/restore/{id}', [TestimonialController::class, 'restore'])->name('testimonials.restore');
            });
            ########################### WebSettings ##############################################
            Route::group(['prefix' => 'settings'], function () {
                Route::get('/', [SettingsController::class, 'index'])->name('settings.index');
                Route::get('/create', [SettingsController::class, 'create'])->name('settings.create');
                Route::get('/edit', [SettingsController::class, 'edit'])->name('settings.edit');
                Route::post('/store', [SettingsController::class, 'store'])->name('settings.store');
                Route::post('/update', [SettingsController::class, 'update'])->name('settings.update');
                Route::post('/status', [SettingsController::class, 'settingStatus'])->name('settings.status');

                Route::get('/contacts', [SettingsController::class, 'contacts'])->name('settings.contacts');
                Route::get('delete-contacts/{id}', [SettingsController::class, 'destroyContacts']);
                Route::get('/subscribers', [SettingsController::class, 'subscribers'])->name('settings.subscribers');
                Route::get('delete-subscribers/{id}', [SettingsController::class, 'destroySubscribers']);
            });
            ########################### About Web ##############################################
            Route::group(['prefix' => 'aboutus'], function () {
                Route::get('/', [AboutController::class, 'index'])->name('aboutus.index');
                Route::get('/create', [AboutController::class, 'create'])->name('aboutus.create');
                Route::get('/edit', [AboutController::class, 'edit'])->name('aboutus.edit');
                Route::post('/store', [AboutController::class, 'store'])->name('aboutus.store');
                Route::post('/update', [AboutController::class, 'update'])->name('aboutus.update');
            });
            ########################### Contact Web ###########################################
            Route::group(['prefix' => 'contacts'], function () {
                Route::get('/', [ContactController::class, 'index'])->name('contacts.index');
                Route::get('/create', [ContactController::class, 'create'])->name('contacts.create');
                Route::get('/edit', [ContactController::class, 'edit'])->name('contacts.edit');
                Route::post('/store', [ContactController::class, 'store'])->name('contacts.store');
                Route::post('/update', [ContactController::class, 'update'])->name('contacts.update');
            });
            ########################### Admins   ##############################################
            Route::group(['prefix' => 'admins'], function () {
                Route::get('/', [AdminController::class, 'index'])->name('admins.index');
                Route::get('/create', [AdminController::class, 'create'])->name('admins.create');
                Route::get('/{admin}/edit', [AdminController::class, 'edit'])->name('admins.edit');
                Route::post('/store', [AdminController::class, 'store'])->name('admins.store');
                Route::post('/update', [AdminController::class, 'update'])->name('admins.update');
                Route::post('/status', [AdminController::class, 'adminStatus'])->name('admins.status');
                Route::get('/delete/{id}', [AdminController::class, 'destroy']);
            });
            ########################### Users    ##############################################
            // Route::group(['prefix' => 'users'], function () {});
            ########################### Reposrts ##############################################
            // Route::group(['prefix' => 'reports'], function () {});
            ###################################################################################
            //////////////////////////////////////////////
        });

        Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    }
);
