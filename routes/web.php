<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\AlbumMediaController;
use App\Http\Controllers\Admin\BookOrderController;
use App\Http\Controllers\Admin\BookPaymentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\BookPurchaseController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\InterestController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\TrackLandingPageVisit;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])
    ->middleware(TrackLandingPageVisit::class)
    ->name('home');
Route::get('/services', [SiteController::class, 'services'])->name('services.index');
Route::get('/services/{service:slug}', [SiteController::class, 'service'])->name('services.show');
Route::get('/work', [SiteController::class, 'work'])->name('work');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::post('/gallery/media/{media}/view', [GalleryController::class, 'recordView'])
    ->middleware('throttle:120,1')
    ->name('gallery.media.view');
Route::get('/gallery/{album}', [GalleryController::class, 'show'])->name('gallery.show');
Route::redirect('/videos', '/gallery')->name('videos');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/books', [SiteController::class, 'books'])->name('books.index');
Route::get('/books/{book:slug}', [SiteController::class, 'book'])->name('books.show');
Route::get('/books/{book:slug}/purchase', [BookPurchaseController::class, 'create'])->name('books.purchase');
Route::post('/books/{book:slug}/purchase', [BookPurchaseController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('books.purchase.store');
Route::get('/books/{book:slug}/purchase/{reference}', [BookPurchaseController::class, 'status'])
    ->name('books.purchase.status');
Route::post('/books/{book:slug}/purchase/{reference}/proof', [BookPurchaseController::class, 'uploadProof'])
    ->middleware('throttle:10,1')
    ->name('books.purchase.proof');
Route::get('/books/{book:slug}/purchase/{reference}/submitted', [BookPurchaseController::class, 'submitted'])
    ->name('books.purchase.submitted');
Route::get('/faq', [SiteController::class, 'faq'])->name('faq');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('contact.store');
Route::post('/interest', [InterestController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('interest.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    Route::post('logout', [AdminAuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('book-orders', [BookOrderController::class, 'index'])->name('book-orders.index');
        Route::get('book-orders/{order}/proof', [BookOrderController::class, 'proof'])->name('book-orders.proof');
        Route::post('book-orders/{order}/approve', [BookOrderController::class, 'approve'])->name('book-orders.approve');
        Route::post('book-orders/{order}/reject', [BookOrderController::class, 'reject'])->name('book-orders.reject');
        Route::delete('book-orders/{order}', [BookOrderController::class, 'destroy'])->name('book-orders.destroy');

        Route::get('book-payment', [BookPaymentController::class, 'edit'])->name('book-payment.edit');
        Route::put('book-payment', [BookPaymentController::class, 'update'])->name('book-payment.update');

        Route::post('albums/{album}/media', [AlbumMediaController::class, 'store'])->name('albums.media.store');
        Route::delete('albums/{album}/media/{media}', [AlbumMediaController::class, 'destroy'])->name('albums.media.destroy');
        Route::resource('albums', AlbumController::class)->except('show');

        Route::get('videos', [VideoController::class, 'index'])->name('videos.index');
        Route::get('videos/{video}/edit', [VideoController::class, 'edit'])->name('videos.edit');
        Route::put('videos/{video}', [VideoController::class, 'update'])->name('videos.update');
        Route::delete('videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');

        Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
        Route::put('inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
        Route::delete('inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

        Route::resource('users', UserController::class)->except('show');

        Route::prefix('content/{resource}')->name('resources.')->group(function () {
            Route::get('/', [ResourceController::class, 'index'])->name('index');
            Route::get('create', [ResourceController::class, 'create'])->name('create');
            Route::post('/', [ResourceController::class, 'store'])->name('store');
            Route::get('{id}/edit', [ResourceController::class, 'edit'])->name('edit');
            Route::put('{id}', [ResourceController::class, 'update'])->name('update');
            Route::delete('{id}', [ResourceController::class, 'destroy'])->name('destroy');
        });
    });
});
