<?php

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
    
    Route::get('/register', function () {
        return view('registration.register');
    })->name('register');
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
