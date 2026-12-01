<?php

use App\Http\Controllers\ConferencePageController;
use App\Http\Controllers\DelegateAccessController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConferencePageController::class, 'home'])->name('home');
Route::get('/media/home-banner/{slide}.jpg', function (string $slide) {
    return response()->file(storage_path("app/public/slider_home/{$slide}.jpg"), ['Content-Type' => 'image/jpeg']);
})->where('slide', '[1-9]')->name('home.banner');
Route::get('/registration', [ConferencePageController::class, 'fees']);
Route::get('/registration/fees', [ConferencePageController::class, 'fees'])->name('registration.fees');

Route::get('/information/{topic}/{section?}', [ConferencePageController::class, 'guide'])->whereIn('topic', array_keys(config('conference_guide')))->name('conference.guide');

Route::get('/my-registration', [DelegateAccessController::class, 'account'])->name('delegate.account');
Route::get('/information/payments', fn () => redirect()->route('conference.guide', [
    'topic' => 'help', 'section' => 'methods',
] + request()->only('lang')));

Route::prefix('registration/profile')->name('delegate.')->controller(DelegateAccessController::class)->group(function () {
    Route::get('/', 'show')->name('show');
    Route::post('/code', 'send')->middleware('throttle:3,10,delegate-send')->name('send');
    Route::post('/verify', 'verify')->middleware('throttle:5,10,delegate-verify')->name('verify');
    Route::post('/', 'save')->name('save');
    Route::post('/logout', 'logout')->name('logout');
});
