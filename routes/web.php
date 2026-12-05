<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Protected routes
Route::middleware('auth')->group(function () {
    // Interview routes - available route must come before resource route
    Route::get('/interviews/available', [InterviewController::class, 'available'])->name('interviews.available');
    Route::resource('interviews', InterviewController::class);
    Route::get('/interviews/{interview}/take', [InterviewController::class, 'take'])->name('interviews.take');
    
    // Submission routes
    Route::resource('submissions', SubmissionController::class);
    Route::get('/my-submissions', [SubmissionController::class, 'mySubmissions'])->name('submissions.my-submissions');
    Route::post('/submissions/{submission}/review', [SubmissionController::class, 'submitForReview'])->name('submissions.submit-review');
    
    // Review routes
    Route::get('/submissions/{submission}/review', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/submissions/{submission}/review', [ReviewController::class, 'store'])->name('reviews.store');
    
    // Invitation routes
    Route::resource('invitations', InvitationController::class)->except(['create', 'store']);
    Route::get('/interviews/{interview}/invite', [InvitationController::class, 'create'])->name('invitations.create');
    Route::post('/interviews/{interview}/invite', [InvitationController::class, 'store'])->name('invitations.store');
    Route::post('/invitations/{invitation}/resend', [InvitationController::class, 'resend'])->name('invitations.resend');
    Route::delete('/invitations/{invitation}/cancel', [InvitationController::class, 'cancel'])->name('invitations.cancel');
});

// Public invitation acceptance route
Route::get('/invitations/accept/{token}', [InvitationController::class, 'accept'])->name('invitations.accept');

// Public guest submission routes
Route::get('/interviews/{interview}/submit', [SubmissionController::class, 'createGuest'])->name('submissions.create-guest');
Route::post('/interviews/{interview}/submit', [SubmissionController::class, 'storeGuest'])->name('submissions.store-guest');
Route::get('/submissions/{submission}/success', [SubmissionController::class, 'guestSuccess'])->name('submissions.guest-success');
