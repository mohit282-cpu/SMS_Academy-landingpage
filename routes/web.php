<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing.home');
Route::post('/demo-request', [LandingController::class, 'storeDemoRequest'])->name('landing.demo');
Route::post('/newsletter', [LandingController::class, 'subscribeNewsletter'])->name('landing.newsletter');

Route::get('/leads', [LandingController::class, 'leads'])->name('landing.leads');
Route::patch('/leads/{demoRequest}/status', [LandingController::class, 'updateLeadStatus'])->name('landing.leads.status');

Route::get('/health', [LandingController::class, 'health'])->name('landing.health');
