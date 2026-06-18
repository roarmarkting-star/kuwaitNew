<?php

use Illuminate\Support\Facades\Route;

Route::group([
	'prefix' => '{locale}',
	'where' => ['locale' => '[a-zA-Z]{2}'],
	'middleware' => ['setlocaleadmin']
	], function(){


        // IF THE ADMIN USER  LOGGEDIN CAN ABLE TO SEE THIS ROUTES
        Route::middleware(['auth:admin'])->group(function () {
            Route::get('dashboard', [\App\Http\Controllers\Admin\Auth\AdminController::class, 'Dashboard'])->name('dashboard');
            Route::post('logout', [\App\Http\Controllers\Admin\Auth\AdminController::class, 'AdminLogout'])->name('logout');

            //categories
            Route::resource('capital_governorates', \App\Http\Controllers\Admin\CapitalGovernoratesController::class);
            Route::resource('cities', \App\Http\Controllers\Admin\CitiesController::class);
            Route::resource('areas', \App\Http\Controllers\Admin\AreasController::class);
            Route::resource('sectors', \App\Http\Controllers\Admin\SectorsController::class);
            Route::get('offer-news/{id?}', [\App\Http\Controllers\Admin\NewsController::class, 'offer_index'])->name('offer-news.index'); // list by type
            Route::get('offer-news/create/{id?}', [\App\Http\Controllers\Admin\NewsController::class, 'offer_create'])->name('offer-news.create'); // list by type
            Route::resource('news', \App\Http\Controllers\Admin\NewsController::class);
            Route::resource('videos', \App\Http\Controllers\Admin\VideosController::class);
            Route::resource('offers', \App\Http\Controllers\Admin\OffersController::class);
            Route::resource('offer_sub_departments', \App\Http\Controllers\Admin\OfferSubDepartmentsController::class);
            Route::resource('occasion_departments', \App\Http\Controllers\Admin\OccasionDepartmentsController::class);
            Route::resource('occasions', \App\Http\Controllers\Admin\OccasionsController::class);
            Route::resource('diwan_departments', \App\Http\Controllers\Admin\DiwanDepartmentsController::class);
            Route::resource('diwans', \App\Http\Controllers\Admin\DiwansController::class);
            Route::resource('photo_contests', \App\Http\Controllers\Admin\PhotoContestsController::class);
            Route::resource('quran_recitations', \App\Http\Controllers\Admin\QuranRecitationsController::class)->only(['index','update','destroy']);




            Route::resource('sliders', \App\Http\Controllers\Admin\SlidersController::class);


            Route::resource('page', \App\Http\Controllers\Admin\PageController::class);
            Route::resource('socials', \App\Http\Controllers\Admin\SocialsController::class);
            Route::resource('settings', \App\Http\Controllers\Admin\SettingsController::class);
            Route::post('send-message', [\App\Http\Controllers\Admin\MessagesController::class, 'send_message'])->name('send-message');
            Route::resource('messages', \App\Http\Controllers\Admin\MessagesController::class);
        });


});



// IF THE ADMIN USER DON NOT LOGIN CAN ABLE TO SEE THIS ROUTES
Route::middleware(['guest:admin'])->group(function () {
    Route::post('register',    [\App\Http\Controllers\Admin\Auth\AdminController::class, 'AdminRegisteration'])->name('register');
    Route::get('/',            [\App\Http\Controllers\Admin\Auth\AdminController::class, 'AdminLoginForm'])->name('login.form');
    Route::post('postlogin',   [\App\Http\Controllers\Admin\Auth\AdminController::class, 'AdminLogin'])->name('login');
});
