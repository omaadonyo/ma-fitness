<?php

use App\Livewire\Admin\ContentSections;
use App\Livewire\Admin\Faqs;
use App\Livewire\Admin\PricingPlans;
use App\Livewire\Admin\Services as AdminServices;
use App\Livewire\Admin\Testimonials;
use App\Livewire\Pages\Classes;
use App\Livewire\Pages\Home;
use App\Livewire\Pages\HowItWorks;
use App\Livewire\Pages\Pricing;
use App\Livewire\Pages\Services;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Marketing Routes
|--------------------------------------------------------------------------
*/
Route::get('/', Home::class)->name('home');
Route::get('/services', Services::class)->name('services');
Route::get('/how-it-works', HowItWorks::class)->name('how-it-works');
Route::get('/pricing', Pricing::class)->name('pricing');
Route::get('/classes', Classes::class)->name('classes');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Admin Routes
    Route::get('/admin/content-sections', ContentSections::class)->name('admin.content-sections');
    Route::get('/admin/testimonials', Testimonials::class)->name('admin.testimonials');
    Route::get('/admin/pricing-plans', PricingPlans::class)->name('admin.pricing-plans');
    Route::get('/admin/faqs', Faqs::class)->name('admin.faqs');
    Route::get('/admin/services', AdminServices::class)->name('admin.services');
});

require __DIR__.'/settings.php';
