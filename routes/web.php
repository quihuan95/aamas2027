<?php


use App\Http\Controllers\OnepayCallbackController;
use App\Http\Controllers\ConferenceProgramController;
use App\Http\Controllers\RegistrationFeedbackPreviewController;
use App\Http\Controllers\RegistrationPaymentController;
use App\Http\Controllers\VnpayCallbackController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// About Routes
Route::prefix('about')->name('about.')->group(function () {
    Route::get('/conference', function () {
        return view('about.conference');
    })->name('conference');
    
    Route::get('/eaut', function () {
        return view('about.eaut');
    })->name('eaut');
    
    Route::get('/salford', function () {
        return view('about.salford');
    })->name('salford');
    
    Route::get('/acknowledgement', function () {
        return view('about.acknowledgement');
    })->name('acknowledgement');
});

// Conference Info Routes
Route::prefix('conference')->name('conference.')->group(function () {
    Route::get('/program', ConferenceProgramController::class)->name('program');

    Route::get('/program/download', function () {
        return response()->download(base_path('Conference Programe_V5.xlsx'), 'ICDSAIA-2026-Conference-Program.xlsx');
    })->name('program.download');

    Route::get('/committee', function () {
        return view('conference.committee');
    })->name('committee');
    
    Route::get('/speaker', function () {
        return view('conference.speaker');
    })->name('speaker');
    
    Route::get('/venue', function () {
        return view('conference.venue');
    })->name('venue');
});

// For Authors Routes
Route::prefix('authors')->name('authors.')->group(function () {
    Route::get('/call-for-paper', function () {
        return view('authors.call-for-paper');
    })->name('call-for-paper');
    
    Route::get('/important-dates', function () {
        return view('authors.important-dates');
    })->name('important-dates');
    
    Route::get('/paper-submission', function () {
        return view('authors.paper-submission');
    })->name('paper-submission');
    
    Route::get('/guidelines', function () {
        return view('authors.guidelines');
    })->name('guidelines');

    Route::get('/presentation-guideline', function () {
        return view('authors.presentation-guideline');
    })->name('presentation-guideline');
});

// Program Routes
Route::prefix('program')->name('program.')->group(function () {
    Route::get('/schedule', function () {
        return view('program.schedule');
    })->name('schedule');
    
    Route::get('/technical-session', function () {
        return view('program.technical-session');
    })->name('technical-session');
});

// Travel Info Routes
Route::prefix('travel')->name('travel.')->group(function () {
    Route::get('/about-hanoi', function () {
        return view('travel.about-hanoi');
    })->name('about-hanoi');
    
    Route::get('/visa', function () {
        return view('travel.visa');
    })->name('visa');
    
    Route::get('/transportation', function () {
        return view('travel.transportation');
    })->name('transportation');
    
    Route::get('/accommodation', function () {
        return view('travel.accommodation');
    })->name('accommodation');
});

// Registration Routes
Route::prefix('registration')->name('registration.')->group(function () {
    Route::get('/fees', function () {
        return view('registration.fees');
    })->name('fees');

    Route::get('/register', fn () => redirect()->route('registration.payment.create'))->name('register');

    Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('/', [RegistrationPaymentController::class, 'create'])->name('create');
        Route::post('/', [RegistrationPaymentController::class, 'store'])->name('store');
        Route::post('/verify-staff-code', [RegistrationPaymentController::class, 'verifyStaffCode'])
            ->middleware('throttle:10,1')
            ->name('verify-staff-code');
        Route::post('/verify-promo-code', [RegistrationPaymentController::class, 'verifyPromoCode'])
            ->middleware('throttle:10,1')
            ->name('verify-promo-code');
        Route::get('/check', [RegistrationPaymentController::class, 'check'])->name('check');
        Route::post('/check', [RegistrationPaymentController::class, 'check'])->name('check.submit');
        Route::get('/bank-transfer/{registration}', [RegistrationPaymentController::class, 'bankTransfer'])->name('bank-transfer');
        Route::get('/status/{registration}', [RegistrationPaymentController::class, 'status'])->name('status');
        Route::get('/upload-proof', [RegistrationPaymentController::class, 'proofFind'])->name('proof.find');
        Route::post('/upload-proof', [RegistrationPaymentController::class, 'proofLookup'])
            ->middleware('throttle:10,1')
            ->name('proof.lookup');
        Route::middleware('signed')->group(function () {
            Route::get('/proof/{registration}', [RegistrationPaymentController::class, 'proofForm'])->name('proof');
            Route::post('/proof/{registration}', [RegistrationPaymentController::class, 'proofStore'])->name('proof.store');
        });

        if (app()->environment('local')) {
            Route::get('/preview', [RegistrationFeedbackPreviewController::class, 'index'])->name('preview');
            Route::get('/preview/ui/{scenario}', [RegistrationFeedbackPreviewController::class, 'ui'])->name('preview.ui');
            Route::get('/preview/email/{scenario}', [RegistrationFeedbackPreviewController::class, 'email'])->name('preview.email');
        }
    });
});



// OnePay callbacks
Route::prefix('payment/onepay')->name('payment.onepay.')->group(function () {
    Route::get('/return', [OnepayCallbackController::class, 'return'])->name('return');
});

// Legacy VNPAY callbacks (kept for existing sandbox orders)
Route::prefix('payment/vnpay')->name('payment.vnpay.')->group(function () {
    Route::get('/return', [VnpayCallbackController::class, 'return'])->name('return');
    Route::get('/ipn', [VnpayCallbackController::class, 'ipn'])->name('ipn');
});

// Gallery Routes
Route::prefix('gallery')->name('gallery.')->group(function () {
    Route::get('/photos', function () {
        return view('gallery.photos');
    })->name('photos');
    
    Route::get('/videos', function () {
        return view('gallery.videos');
    })->name('videos');
    
    Route::get('/download', function () {
        return view('gallery.download');
    })->name('download');
});

// News
Route::get('/news', function () {
    return view('news.index');
})->name('news');

// Contact
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
