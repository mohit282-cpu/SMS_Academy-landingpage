<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing.home');
Route::get('/features', [LandingController::class, 'features'])->name('landing.features');
Route::get('/pricing', [LandingController::class, 'pricing'])->name('landing.pricing');
Route::get('/testimonials', [LandingController::class, 'testimonials'])->name('landing.testimonials');
Route::get('/faq', [LandingController::class, 'faq'])->name('landing.faq');
Route::get('/nepal', [LandingController::class, 'nepal'])->name('landing.nepal');
Route::get('/demo', [LandingController::class, 'demo'])->name('landing.demo');
Route::post('/demo-request', [LandingController::class, 'storeDemoRequest'])->name('landing.demo.store');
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

/* ------------------------------------------------------------------ */
/* Admin Content Portal (controls the full landing page)              */
/* ------------------------------------------------------------------ */
Route::prefix('/admin/content')->name('admin.content.')->group(function () {
    /* Landing Page & Section Settings */
    Route::get('/settings', [\App\Http\Controllers\Admin\ContentController::class, 'settingsEdit'])->name('settings.edit');
    Route::put('/settings', [\App\Http\Controllers\Admin\ContentController::class, 'settingsUpdate'])->name('settings.update');

    /* Features */
    Route::get('/features', [\App\Http\Controllers\Admin\ContentController::class, 'featuresIndex'])->name('features.index');
    Route::get('/features/create', [\App\Http\Controllers\Admin\ContentController::class, 'featuresCreate'])->name('features.create');
    Route::post('/features', [\App\Http\Controllers\Admin\ContentController::class, 'featuresStore'])->name('features.store');
    Route::get('/features/{feature}/edit', [\App\Http\Controllers\Admin\ContentController::class, 'featuresEdit'])->name('features.edit');
    Route::put('/features/{feature}', [\App\Http\Controllers\Admin\ContentController::class, 'featuresUpdate'])->name('features.update');
    Route::delete('/features/{feature}', [\App\Http\Controllers\Admin\ContentController::class, 'featuresDestroy'])->name('features.destroy');

    /* Pricing */
    Route::get('/pricing', [\App\Http\Controllers\Admin\ContentController::class, 'pricingIndex'])->name('pricing.index');
    Route::get('/pricing/create', [\App\Http\Controllers\Admin\ContentController::class, 'pricingCreate'])->name('pricing.create');
    Route::post('/pricing', [\App\Http\Controllers\Admin\ContentController::class, 'pricingStore'])->name('pricing.store');
    Route::get('/pricing/{plan}/edit', [\App\Http\Controllers\Admin\ContentController::class, 'pricingEdit'])->name('pricing.edit');
    Route::put('/pricing/{plan}', [\App\Http\Controllers\Admin\ContentController::class, 'pricingUpdate'])->name('pricing.update');
    Route::delete('/pricing/{plan}', [\App\Http\Controllers\Admin\ContentController::class, 'pricingDestroy'])->name('pricing.destroy');

    /* Testimonials */
    Route::get('/testimonials', [\App\Http\Controllers\Admin\ContentController::class, 'testimonialsIndex'])->name('testimonials.index');
    Route::get('/testimonials/create', [\App\Http\Controllers\Admin\ContentController::class, 'testimonialsCreate'])->name('testimonials.create');
    Route::post('/testimonials', [\App\Http\Controllers\Admin\ContentController::class, 'testimonialsStore'])->name('testimonials.store');
    Route::get('/testimonials/{testimonial}/edit', [\App\Http\Controllers\Admin\ContentController::class, 'testimonialsEdit'])->name('testimonials.edit');
    Route::put('/testimonials/{testimonial}', [\App\Http\Controllers\Admin\ContentController::class, 'testimonialsUpdate'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [\App\Http\Controllers\Admin\ContentController::class, 'testimonialsDestroy'])->name('testimonials.destroy');

    /* FAQs */
    Route::get('/faqs', [\App\Http\Controllers\Admin\ContentController::class, 'faqsIndex'])->name('faqs.index');
    Route::get('/faqs/create', [\App\Http\Controllers\Admin\ContentController::class, 'faqsCreate'])->name('faqs.create');
    Route::post('/faqs', [\App\Http\Controllers\Admin\ContentController::class, 'faqsStore'])->name('faqs.store');
    Route::get('/faqs/{faq}/edit', [\App\Http\Controllers\Admin\ContentController::class, 'faqsEdit'])->name('faqs.edit');
    Route::put('/faqs/{faq}', [\App\Http\Controllers\Admin\ContentController::class, 'faqsUpdate'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [\App\Http\Controllers\Admin\ContentController::class, 'faqsDestroy'])->name('faqs.destroy');
});
