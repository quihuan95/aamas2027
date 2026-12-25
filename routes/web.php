<?php

use App\Http\Controllers\ConferencePageController;
use App\Http\Controllers\DelegateAccessController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConferencePageController::class, 'home'])->name('home');

Route::get('/information/{topic}/{section?}', [ConferencePageController::class, 'guide'])->whereIn('topic', array_keys(config('conference_guide')))->name('conference.guide');

Route::middleware(\App\Http\Middleware\RegistrationPortal::class)->group(function () {
    Route::get('/registration', [ConferencePageController::class, 'fees'])->name('registration.start');
    Route::get('/registration/fees', [ConferencePageController::class, 'fees'])->name('registration.fees');

    Route::get('/my-registration', [DelegateAccessController::class, 'account'])->name('delegate.account');
    Route::post('/my-registration/{charge}/resend-email', [DelegateAccessController::class, 'resendEmail'])
        ->whereNumber('charge')->middleware('throttle:3,10')->name('delegate.resend-email');
    Route::post('/my-registration/{charge}/changes', [\App\Http\Controllers\RegistrationChangeController::class, 'store'])
        ->whereNumber('charge')->middleware('throttle:10,1')->name('delegate.changes.store');
    Route::get('/information/payments', fn () => redirect()->route('conference.guide', [
        'topic' => 'help', 'section' => 'methods',
    ] + request()->only('lang')));

    Route::controller(\App\Http\Controllers\DelegateSocialController::class)->group(function () {
        Route::get('/registration/sign-in/{provider}', 'start')->whereIn('provider',['google','orcid'])->name('delegate.social');
        Route::get('/registration/sign-in/{provider}/return', 'complete')->whereIn('provider',['google','orcid'])->name('delegate.social.return');
    });

    Route::prefix('registration/profile')->name('delegate.')->controller(DelegateAccessController::class)->group(function () {
        Route::get('/', 'show')->name('show');
        Route::get('/affiliations','affiliations')->middleware('throttle:30,1')->name('affiliations');
        Route::post('/code', 'send')->middleware('throttle:delegate-send')->name('send');
        Route::post('/verify', 'verify')->middleware('throttle:delegate-verify')->name('verify');
        Route::post('/', 'save')->name('save');
        Route::post('/logout', 'logout')->name('logout');
    });
    Route::controller(\App\Http\Controllers\DelegateDraftController::class)->group(function () {
        Route::post('/registration/steps/{step}/preview','preview')->where('step','[3-6]')->name('draft.preview');
        Route::post('/registration/papers/lookup', 'lookup')->middleware('throttle:20,1')->name('papers.lookup');
        Route::get('/registration/steps/{step}', 'edit')->where('step','[3-8]')->name('draft.edit');
        Route::post('/registration/steps/{step}', 'save')->where('step','[3-8]')->name('draft.save');
    });
    Route::controller(\App\Http\Controllers\GroupRegistrationController::class)->group(function () {
        Route::get('/registration/group','show')->name('group.show');
        Route::post('/registration/group','save')->middleware('throttle:10,1')->name('group.save');
    });
    Route::controller(\App\Http\Controllers\OnepayController::class)->group(function () {
        Route::post('/my-registration/pay/{charge}', 'start')->whereNumber('charge')->name('onepay.start');
        Route::get('/payment/onepay/return', 'receive')->name('onepay.return');
        Route::get('/payment/onepay/ipn', 'receive')->name('onepay.ipn');
    });

    Route::get('/registration/submitted', [DelegateAccessController::class,'submitted'])->name('delegate.submitted');
    Route::get('/my-registration/visa-letter',[DelegateAccessController::class,'visaLetter'])->name('delegate.visa-letter');
    Route::get('/visa/verify/{token}',[DelegateAccessController::class,'verifyLetter'])->whereUuid('token')->name('visa.verify');
    Route::get('/my-registration/document/{charge}/{kind}', [DelegateAccessController::class,'document'])->whereNumber('charge')->whereIn('kind',['qr','calendar'])->name('delegate.document');
    Route::get('/my-registration/confirmation/{charge}', [DelegateAccessController::class,'confirmation'])->whereNumber('charge')->name('delegate.confirmation');
    Route::get('/my-registration/invoice/{charge}', [DelegateAccessController::class,'invoice'])->whereNumber('charge')->name('delegate.invoice');
    Route::get('/my-registration/receipt/{charge}', [DelegateAccessController::class,'receipt'])->whereNumber('charge')->name('delegate.receipt');
});
