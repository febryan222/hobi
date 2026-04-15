<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PartnershipController;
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
Route::get('/event-lomba/{slug}', [FrontendEventController::class, 'show'])->name('events.show');
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/upcoming', [EventController::class, 'upcoming'])->name('upcoming');
    Route::get('/past', [EventController::class, 'past'])->name('past');
    Route::get('/category/{category}', [EventController::class, 'category'])->name('category');
    Route::get('/detail/{id}', [EventController::class, 'show'])->name('event.detail');
    Route::get('/{slug}', [EventController::class, 'show'])->name('show');
});

Route::get('/event', [EventController::class, 'index'])->name('event.index');
Route::get('/event/{id}', [EventController::class, 'show'])->name('event.detail');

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
Route::get('/hubungan-kemitraan', [PageController::class, 'partnership'])->name('partnership');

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
    return view('admin.auth.login');
})->name('login');

Route::post('/login', function(Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    
    if (auth()->attempt($credentials)) {
        $request->session()->regenerate();
        
        // Check if user is admin
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            auth()->logout();
            return back()->withErrors(['email' => 'Hanya admin yang dapat login']);
        }
    }
    
    return back()->withErrors(['email' => 'Email atau password salah']);
});

Route::post('/logout', function(Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// ========== ADMIN ROUTES ==========
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Dashboard - manual check admin
    Route::get('/dashboard', function() {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengakses.');
        }
        return app(DashboardController::class)->index();
    })->name('admin.dashboard');
    
    // Pages - dengan nama route
    Route::resource('pages', PageController::class)->names([
        'index' => 'pages.index',
        'create' => 'pages.create',
        'store' => 'pages.store',
        'show' => 'pages.show',
        'edit' => 'pages.edit',
        'update' => 'pages.update',
        'destroy' => 'pages.destroy'
    ]);
    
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
    
    // Partnerships - dengan nama route
    Route::resource('partnerships', PartnershipController::class)->names([
        'index' => 'partnerships.index',
        'create' => 'partnerships.create',
        'store' => 'partnerships.store',
        'show' => 'partnerships.show',
        'edit' => 'partnerships.edit',
        'update' => 'partnerships.update',
        'destroy' => 'partnerships.destroy'
    ]);
});

// ========== TEST ROUTES ==========
Route::get('/test-routes', function() {
    echo "<h3>Testing Routes</h3>";
    
    // Test masing-masing route
    $routes = [
        'home' => 'home',
        'login' => 'login',
        'logout' => 'logout',
        'admin.dashboard' => 'admin.dashboard',
        'pages.index' => 'pages.index',
        'events.index' => 'events.index',
        'galleries.index' => 'galleries.index',
        'partnerships.index' => 'partnerships.index',
    ];
    
    foreach ($routes as $name => $routeName) {
        try {
            $url = route($routeName);
            echo "<p><strong>{$name}:</strong> <a href='{$url}'>{$url}</a> ✓</p>";
        } catch (\Exception $e) {
            echo "<p><strong>{$name}:</strong> ERROR - " . $e->getMessage() . " ✗</p>";
        }
    }
    
    echo "<hr><h3>Route List:</h3>";
    echo "<pre>";
    \Illuminate\Support\Facades\Artisan::call('route:list');
    echo \Illuminate\Support\Facades\Artisan::output();
    echo "</pre>";
});

Route::get('/create-admin', function() {
    // Buat user admin
    $user = \App\Models\User::firstOrCreate(
        ['email' => 'admin@hobi.or.id'],
        [
            'name' => 'Admin HOBI',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]
    );
    
    return "Admin user created/updated:<br>
            Email: {$user->email}<br>
            Password: password123<br>
            Role: {$user->role}";
});

Route::get('/check-db', function() {
    // Check database connection
    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
        $users = \App\Models\User::count();
        $pages = \App\Models\Page::count();
        
        return "Database OK<br>
                Users: {$users}<br>
                Pages: {$pages}";
    } catch (\Exception $e) {
        return "Database error: " . $e->getMessage();
    }
});