<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
// ========== FRONTEND ROUTES ==========
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\EventController as FrontendEventController;
use App\Http\Controllers\Frontend\GalleryController as FrontendGalleryController;
use App\Http\Controllers\Frontend\ContactController;


// Home
Route::get('/', [HomeController::class, 'index'])->name('home');


// About
Route::get('/tentang-hobi', [AboutController::class, 'index'])->name('about');
Route::get('/sejarah', [AboutController::class, 'history'])->name('history');
Route::get('/timeline', [AboutController::class, 'timeline'])->name('timeline');
Route::get('/struktur-organisasi', [AboutController::class, 'structure'])->name('structure');
Route::get('/bidang-program', [AboutController::class, 'program'])->name('program');

// Events
Route::get('/event-lomba', [FrontendEventController::class, 'index'])->name('events');
Route::get('/event-lomba/{slug}', [FrontendEventController::class, 'show'])->name('frontend.events.show');

// Gallery
Route::prefix('galeri')->name('gallery.')->group(function () {
    Route::get('/', [FrontendGalleryController::class, 'index'])->name('index');
    Route::get('/search', [FrontendGalleryController::class, 'search'])->name('search');
    Route::get('/foto', [FrontendGalleryController::class, 'photos'])->name('photos');
    Route::get('/video', [FrontendGalleryController::class, 'videos'])->name('videos');
    Route::get('/{category}', [FrontendGalleryController::class, 'category'])->name('category');
    Route::get('/detail/{slug}', [FrontendGalleryController::class, 'show'])->name('show');
});
// Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');

// Partnerships
Route::get('/kemitraan', [AboutController::class, 'partnership'])->name('partnership');

// Contact
Route::prefix('kontak')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('contact.index');
    Route::post('/kirim', [ContactController::class, 'store'])->name('contact.store');
    Route::get('/faq', [ContactController::class, 'faq'])->name('contact.faq');
    Route::get('/lokasi', [ContactController::class, 'location'])->name('contact.location');
});

// Untuk backward compatibility (jika ada yang pakai route('contact') saja)
Route::get('/hubungi-kami', [ContactController::class, 'index'])->name('contact');

// // ========== PUBLIC ROUTES ==========
// Route::get('/', function () {
//     return "HOBI Website - <a href='/login'>Login</a> | <a href='/admin/dashboard'>Dashboard</a>";
// })->name('home');

// ========== AUTH ROUTES ==========
Route::get('/login', function() {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    $captchaToken = \Illuminate\Support\Str::random(32);
    session(['login_captcha_token' => $captchaToken]);
    return view('admin.auth.login', compact('captchaToken'));
})->name('login');

Route::post('/login', function(Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'not_robot' => 'accepted',
        'captcha_token' => 'required|string',
    ], [
        'not_robot.accepted' => 'Silakan centang verifikasi "I\'m not a robot" terlebih dahulu.',
        'captcha_token.required' => 'Verifikasi "I\'m not a robot" tidak valid.',
    ]);

    if (!hash_equals((string) session('login_captcha_token'), (string) $request->input('captcha_token'))) {
        return back()
            ->withErrors(['not_robot' => 'Sesi verifikasi "I\'m not a robot" kedaluwarsa. Silakan coba lagi.'])
            ->onlyInput('email');
    }

    session()->forget('login_captcha_token');
    
    if (auth()->attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
        $request->session()->regenerate();
        
        // Check if user is admin
        if (auth()->user()->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        } else {
            auth()->logout();
            return back()->withErrors(['email' => 'Hanya admin yang dapat login']);
        }
    }
    
    return back()->withErrors(['email' => 'Email atau password salah'])->onlyInput('email');
});

Route::post('/logout', function(Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

// ========== ADMIN ROUTES ==========
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->group(function () {
    Route::redirect('/', '/admin/dashboard');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Profil & Pengaturan Admin
    Route::get('/profil', [AccountController::class, 'profile'])->name('admin.profile');
    Route::put('/profil', [AccountController::class, 'updateProfile'])->name('admin.profile.update');
    Route::get('/pengaturan', [AccountController::class, 'settings'])->name('admin.settings');
    Route::put('/pengaturan/password', [AccountController::class, 'updatePassword'])->name('admin.settings.password');
    
    // Events - dengan nama route
    Route::resource('events', EventController::class)->names([
        'index' => 'events.index',
        'create' => 'events.create',
        'store' => 'events.store',
        'show' => 'events.show',
        'edit' => 'events.edit',
        'update' => 'events.update',
        'destroy' => 'events.destroy'
    ]);

    // Galleries - dengan nama route
    Route::resource('galleries', GalleryController::class)->names([
        'index' => 'galleries.index',
        'create' => 'galleries.create',
        'store' => 'galleries.store',
        'show' => 'galleries.show',
        'edit' => 'galleries.edit',
        'update' => 'galleries.update',
        'destroy' => 'galleries.destroy'
    ]);
});