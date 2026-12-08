<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProgramController;
use App\Http\Middleware\RecordVisit;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->middleware(RecordVisit::class)->name('home');
Route::get('/program/{program}', [ProgramController::class, 'show'])->name('programs.show');
Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post}', [PostController::class, 'show'])->name('posts.show');
Route::post('/kontak', [ContactMessageController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::get('pengaturan', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('landing', [Admin\LandingSectionController::class, 'edit'])->name('landing.edit');
        Route::put('landing', [Admin\LandingSectionController::class, 'update'])->name('landing.update');

        Route::get('pengunjung', [Admin\VisitController::class, 'index'])->name('visits.index');

        Route::resource('statistics', Admin\StatisticController::class)->except('show');
        Route::resource('programs', Admin\ProgramController::class)->except('show');
        Route::resource('posts', Admin\PostController::class)->except('show');
        Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('gallery', Admin\GalleryItemController::class)
            ->parameters(['gallery' => 'galleryItem'])
            ->only(['index', 'store', 'edit', 'update', 'destroy']);
        Route::resource('team-members', Admin\TeamMemberController::class)->except('show');
        Route::resource('partners', Admin\PartnerController::class)->except('show');
        Route::resource('messages', Admin\ContactMessageController::class)->only(['index', 'show', 'destroy']);
    });
});
