<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing.home');
Route::post('/demo-request', [LandingController::class, 'storeDemoRequest'])->name('landing.demo');
Route::post('/newsletter', [LandingController::class, 'subscribeNewsletter'])->name('landing.newsletter');

Route::get('/health', [LandingController::class, 'health'])->name('landing.health');

Route::get('/digital-nepal', [LandingController::class, 'digitalNepal'])->name('landing.digital-nepal');

/* ------------------------------------------------------------------ */
/* Admin Console                                                      */
/* ------------------------------------------------------------------ */
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');

Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/leads', [AdminController::class, 'leads'])->name('admin.leads');
Route::patch('/admin/leads/{demoRequest}/status', [AdminController::class, 'updateLeadStatus'])->name('admin.leads.status');
Route::get('/admin/subscribers', [AdminController::class, 'subscribers'])->name('admin.subscribers');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

/* Legacy inquiries console now lives under the admin area */
Route::redirect('/leads', '/admin/leads')->name('landing.leads');
