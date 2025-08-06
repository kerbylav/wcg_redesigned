<?php

use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('home');
})->name('home');

// Contests
Route::prefix('contests')->name('contests.')->group(function () {
    Route::get('/', function () {
        return view('contests.index');
    })->name('index');

    Route::get('/{contest}', function ($contest) {
        return view('contests.show', compact('contest'));
    })->name('show');
});

// Posts/Works
Route::prefix('posts')->name('posts.')->group(function () {
    Route::get('/', function () {
        return view('posts.index');
    })->name('index');

    Route::get('/{post}', function ($post) {
        return view('posts.show', compact('post'));
    })->name('show');
});

// Community
Route::get('/community', function () {
    return view('community.index');
})->name('community');

// Static Pages
Route::get('/help', function () {
    return view('pages.help');
})->name('help');

Route::get('/rules', function () {
    return view('pages.rules');
})->name('rules');

Route::get('/privacy', function () {
    return view('pages.privacy');
})->name('privacy');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

// Components Demo (for development)
Route::get('/components-demo', function () {
    return view('components-demo');
})->name('components-demo');

// Responsive Test (for development)
Route::get('/responsive-test', function () {
    return view('responsive-test');
})->name('responsive-test');

// Accessibility Test (for development)
Route::get('/accessibility-test', function () {
    return view('accessibility-test');
})->name('accessibility-test');

// Authentication Routes (placeholders for now)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/logout', function () {
    // logout logic here
    return redirect()->route('home');
})->name('logout');

// User Routes (protected)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('profile.show');
    })->name('profile.show');

    Route::get('/my-posts', function () {
        return view('profile.posts');
    })->name('my-posts');

    Route::get('/settings', function () {
        return view('profile.settings');
    })->name('settings');
});

// PWA Route
Route::get('/offline.html', function () {
    return response()->file(public_path('offline.html'));
});

Route::get('/responsive-page.html', function () {
    return response()->file(public_path('responsive-page.html'));
});
