<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// Auth routes
Route::get('/login', [HomeController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [HomeController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [HomeController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/all-forms', [HomeController::class, 'allForms'])->name('dashboard.all-forms');
    Route::get('/dashboard/topbar', [HomeController::class, 'showTopbarSettings'])->name('dashboard.topbar');
    Route::post('/dashboard/topbar/update', [HomeController::class, 'updateTopbarSettings'])->name('dashboard.topbar.update');
    Route::get('/dashboard/hero', [HomeController::class, 'showHeroSettings'])->name('dashboard.hero');
    Route::post('/dashboard/hero/update', [HomeController::class, 'updateHeroSettings'])->name('dashboard.hero.update');
    Route::get('/dashboard/about-us', [HomeController::class, 'showAboutUsSettings'])->name('dashboard.about-us');
    Route::post('/dashboard/about-us/update', [HomeController::class, 'updateAboutUsSettings'])->name('dashboard.about-us.update');
    Route::get('/dashboard/pricing', [HomeController::class, 'showPricingSettings'])->name('dashboard.pricing');
    Route::post('/dashboard/pricing/update', [HomeController::class, 'updatePricingSettings'])->name('dashboard.pricing.update');
    Route::get('/dashboard/contact', [HomeController::class, 'showContactSettings'])->name('dashboard.contact');
    Route::post('/dashboard/contact/update', [HomeController::class, 'updateContactSettings'])->name('dashboard.contact.update');
    Route::get('/dashboard/submissions/{submission}', [HomeController::class, 'viewSubmission'])->name('submissions.view');
    Route::delete('/dashboard/submissions/{submission}', [HomeController::class, 'deleteSubmission'])->name('submissions.delete');
});
