<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\PropertyController;
use App\Http\Controllers\Site\FinancingController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\CuriosityController as SiteCuriosityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\SocialVideoController;
use App\Http\Controllers\Admin\CuriosityController;
use App\Http\Controllers\Admin\FinancingRequestController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/imoveis', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/imoveis/{slug}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/pais/{slug}', [PropertyController::class, 'byCountry'])->name('site.properties.by-country');
Route::get('/imovel/{slug}', [PropertyController::class, 'show'])->name('site.properties.show');
Route::get('/financiamento-eua', [FinancingController::class, 'index'])->name('financing.us');
Route::post('/simular-financiamento', [FinancingController::class, 'simulate'])->name('financing.simulate');
Route::post('/financiamento', [FinancingController::class, 'store'])->name('financing.store');
Route::post('/contato', [ContactController::class, 'store'])->name('contact.store');
Route::get('/curiosidades', [SiteCuriosityController::class, 'index'])->name('curiosities.index');
Route::get('/curiosidades/{id}', [SiteCuriosityController::class, 'show'])->name('curiosities.show');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Auth::routes(['register' => false]);

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // API Routes
    Route::get('api/cities/{country}', function($countryId) {
        return \App\Models\City::where('country_id', $countryId)->get(['id', 'name']);
    });
    
    // Countries & Cities
    Route::resource('countries', CountryController::class);
    Route::post('countries/{country}/cities', [CountryController::class, 'addCity'])->name('countries.cities.store');
    Route::delete('cities/{city}', [CountryController::class, 'deleteCity'])->name('cities.destroy');
    
    // Properties
    Route::resource('properties', AdminPropertyController::class);
    Route::delete('properties/images/{image}', [AdminPropertyController::class, 'deleteImage'])->name('properties.images.delete');
    
    // Partners
    Route::resource('partners', PartnerController::class);
    Route::patch('partners/{partner}/toggle-active', [PartnerController::class, 'toggleActive'])->name('partners.toggleActive');
    
    // Social Videos
    Route::resource('videos', SocialVideoController::class);
    
    // Curiosities
    Route::resource('curiosities', CuriosityController::class);
    
    // Financing Requests
    Route::get('financing', [FinancingRequestController::class, 'index'])->name('financing.index');
    Route::get('financing/{financingRequest}', [FinancingRequestController::class, 'show'])->name('financing.show');
    Route::patch('financing/{financingRequest}/status', [FinancingRequestController::class, 'updateStatus'])->name('financing.updateStatus');
    Route::delete('financing/{financingRequest}', [FinancingRequestController::class, 'destroy'])->name('financing.destroy');
    
    // Services
    Route::resource('services', ServiceController::class);
    
    // About
    Route::get('about', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('about', [AboutController::class, 'update'])->name('about.update');
    
    // Settings
    Route::get('settings', [SettingController::class, 'edit'])->name('settings');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
    
    // Mensagens de Contato
    Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{id}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::post('contacts/{id}/mark-as-read', [AdminContactController::class, 'markAsRead'])->name('contacts.markAsRead');
    Route::post('contacts/{id}/mark-as-unread', [AdminContactController::class, 'markAsUnread'])->name('contacts.markAsUnread');
    Route::post('contacts/{id}/update-notes', [AdminContactController::class, 'updateNotes'])->name('contacts.updateNotes');
    Route::delete('contacts/{id}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
});

