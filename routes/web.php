<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\CertificateController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/media', [MediaController::class, 'index'])->name('media');
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/about', function () {
    return view('about');
})->name('about');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::get('/faq', function () {
    return view('faq');
})->name('faq');
Route::get('/certificate', [CertificateController::class, 'index'])->name('certificate');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/student', [DashboardController::class, 'student'])->name('dashboard.student');
    Route::get('/dashboard/organizer', [DashboardController::class, 'organizer'])->name('dashboard.organizer');
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    
    // Event Management Routes (for organizers and admins)
    Route::middleware(['role:organizer,admin'])->group(function () {
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');
    });
    
    // Event Registration Routes
    Route::post('/events/{id}/register', [EventController::class, 'register'])->name('events.register');
    Route::delete('/events/{id}/unregister', [EventController::class, 'unregister'])->name('events.unregister');
    
    // Media Routes
    Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');
    Route::delete('/media/{id}', [MediaController::class, 'destroy'])->name('media.destroy');
    
    // Certificate Routes
    Route::get('/certificate/{id}/download', [CertificateController::class, 'download'])->name('certificate.download');
});

// Admin Only Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/users', function () {
        return view('admin.users');
    })->name('admin.users');
    Route::get('/admin/events', function () {
        return view('admin.events');
    })->name('admin.events');
    Route::get('/admin/analytics', function () {
        return view('admin.analytics');
    })->name('admin.analytics');
});

// API Routes for AJAX requests
Route::prefix('api')->group(function () {
    Route::get('/events/search', [EventController::class, 'search'])->name('api.events.search');
    Route::get('/events/filter', [EventController::class, 'filter'])->name('api.events.filter');
    Route::get('/media/search', [MediaController::class, 'search'])->name('api.media.search');
    Route::post('/feedback/like', [FeedbackController::class, 'like'])->name('api.feedback.like');
    Route::post('/feedback/report', [FeedbackController::class, 'report'])->name('api.feedback.report');
});

// Fallback route for 404 pages
Route::fallback(function () {
    return view('errors.404');
});
