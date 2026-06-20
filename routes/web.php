<?php

use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\HomeController;
use App\Http\Controllers\Front\HomeController;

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

/*Route::get('/', function () {
    return view('welcome');
});*/

Auth::routes();


Route::group([
    'namespace' => 'Front',
	'prefix' => '{locale}',
	'where' => ['locale' => '[a-zA-Z]{2}'],
	'middleware' => ['setlocale']
	], function(){



        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('capital-governorate-details/{id}/{slug}', [HomeController::class, 'capital_governorate_details'])->name('capital-governorate-details');
        Route::get('capital-governorate-news/{id}/{slug}', [HomeController::class, 'capital_governorate_news'])->name('capital-governorate-news');
        Route::get('capital-governorate-videos/{id}/{slug}', [HomeController::class, 'capital_governorate_videos'])->name('capital-governorate-videos');


        Route::get('photo-contest', [HomeController::class, 'photo_contest'])->name('photo-contest');
        Route::post('add_vote', [HomeController::class, 'add_vote'])->name('add_vote');
        Route::post('add-photo-contest', [HomeController::class, 'add_photo_contest'])->name('add-photo-contest');

        Route::get('news', [HomeController::class, 'news'])->name('news');
        Route::get('news-details/{id}/{slug}', [HomeController::class, 'news_details'])->name('news-details');
        Route::get('videos', [HomeController::class, 'videos'])->name('videos');
        Route::get('video-details/{id}/{slug}', [HomeController::class, 'video_details'])->name('video-details');

        // Quran recitation competition
        Route::get('quran-contest', [HomeController::class, 'quran_contest'])->name('quran-contest');
        Route::post('add-quran-recitation', [HomeController::class, 'add_quran_recitation'])->name('add-quran-recitation');
        Route::post('add-quran-vote', [HomeController::class, 'add_quran_vote'])->name('add-quran-vote');

        // New sections (static design pages)
        Route::get('competitions', [HomeController::class, 'competitions'])->name('competitions');
        Route::get('calendar', [HomeController::class, 'calendar'])->name('calendar');
        Route::get('events', [HomeController::class, 'events'])->name('events');
        Route::get('projects', [HomeController::class, 'projects'])->name('projects');
        Route::get('services', [HomeController::class, 'services'])->name('services');

        Route::post('add-message', [HomeController::class, 'add_message'])->name('add-message');


    // IF THE USER  LOGGEDIN CAN ABLE TO SEE THIS ROUTES
    Route::middleware(['auth:web'])->group(function () {
        Route::get('dashboard', [HomeController::class, 'index'])->name('dashboard');
        //Route::post('logout',      [HomeController::class, 'AdminLogout'])->name('logout');
    });


});


//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/',function(){
    return redirect(app()->getLocale());
});


Route::get('clear-cache', function() {
    $exitCode = Artisan::call('cache:clear');
    // return what you want
});

Route::get('clear-config', function() {
    $exitCode = Artisan::call('config:clear');
    // return what you want
});

Route::get('clear-view', function() {
    $exitCode = Artisan::call('view:clear');
    // return what you want
});

Route::get('clear-route', function() {
    $exitCode = Artisan::call('route:clear');
    // return what you want
});
