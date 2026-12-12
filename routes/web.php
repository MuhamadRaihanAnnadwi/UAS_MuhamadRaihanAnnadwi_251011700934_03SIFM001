
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Models\Campaign;

// HALAMAN PUBLIK
Route::get('/', function () {
    $campaigns = \App\Models\Campaign::latest()->get();

    return view('welcome', compact('campaigns'));
})->name('beranda');

Route::get('/tentang', function () {
    return view('public.tentang');
})->name('public.tentang');

Route::get('/layanan', function () {
    return view('public.layanan');
})->name('public.layanan');

// GALERI CAMPAIGN
Route::get('/campaign', function () {
    $campaigns = Campaign::latest()->get();

    return view('public.campaign', compact('campaigns'));
})->name('public.campaign');

// DETAIL CAMPAIGN
Route::get('/campaign/{id}', function ($id) {
    $campaign = Campaign::findOrFail($id);

    return view('public.campaign-detail', compact('campaign'));
})->name('public.campaign.detail');

// LOGIN
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// HALAMAN ADMIN
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('/campaign', CampaignController::class)
    ->except(['show']);

    Route::get('/campaign/export-pdf', [
        \App\Http\Controllers\CampaignPdfController::class,
        'export'
    ])->name('campaign.export-pdf');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
