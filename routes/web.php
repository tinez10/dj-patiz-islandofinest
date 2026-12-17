<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\MixController as AdminMixController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PhotoController as AdminPhotoController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MerchandiseController;
use App\Http\Controllers\MixController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('about', [PageController::class, 'about'])->name('about');
Route::get('services', [PageController::class, 'services'])->name('services');
Route::get('gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('privacy', [PageController::class, 'privacy'])->name('privacy');

Route::get('events', [EventController::class, 'index'])->name('events.index');
Route::get('events/{event:slug}', [EventController::class, 'show'])->name('events.show');

Route::get('mixes', [MixController::class, 'index'])->name('mixes.index');
Route::get('videos', [MixController::class, 'videos'])->name('videos.index');

Route::get('merchandise', [MerchandiseController::class, 'index'])->name('merch.index');
Route::get('merchandise/{product:slug}', [MerchandiseController::class, 'show'])->name('merch.show');

Route::post('orders', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('orders.store');
Route::get('orders/{order:order_number}', [OrderController::class, 'show'])->name('orders.show');
Route::get('orders/{order:order_number}/status', [OrderController::class, 'status'])
    ->middleware('throttle:30,1')
    ->name('orders.status');
Route::post('mpesa/callback', [OrderController::class, 'callback'])->name('mpesa.callback');

Route::get('booking', [BookingController::class, 'index'])->name('booking.index');
Route::post('booking', [BookingController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('booking.store');

Route::get('contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::post('newsletter', [NewsletterController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('newsletter.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::patch('bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
        Route::delete('bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

        Route::get('messages', [AdminMessageController::class, 'index'])->name('messages.index');
        Route::patch('messages/{message}', [AdminMessageController::class, 'update'])->name('messages.update');
        Route::delete('messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('events', [AdminEventController::class, 'index'])->name('events.index');
        Route::post('events', [AdminEventController::class, 'store'])->name('events.store');
        Route::patch('events/{event:id}', [AdminEventController::class, 'update'])->name('events.update');
        Route::delete('events/{event:id}', [AdminEventController::class, 'destroy'])->name('events.destroy');

        Route::get('photos', [AdminPhotoController::class, 'index'])->name('photos.index');
        Route::post('photos', [AdminPhotoController::class, 'store'])->name('photos.store');
        Route::patch('photos/{galleryImage}', [AdminPhotoController::class, 'update'])->name('photos.update');
        Route::delete('photos/{galleryImage}', [AdminPhotoController::class, 'destroy'])->name('photos.destroy');
        Route::post('photos/slots/{key}', [AdminPhotoController::class, 'updateSlot'])->name('photos.slots.update');
        Route::delete('photos/slots/{key}', [AdminPhotoController::class, 'destroySlot'])->name('photos.slots.destroy');

        Route::get('mixes', [AdminMixController::class, 'index'])->name('mixes.index');
        Route::post('mixes', [AdminMixController::class, 'store'])->name('mixes.store');
        Route::patch('mixes/{mix}', [AdminMixController::class, 'update'])->name('mixes.update');
        Route::delete('mixes/{mix}', [AdminMixController::class, 'destroy'])->name('mixes.destroy');

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');

        Route::get('products', [AdminProductController::class, 'index'])->name('products.index');
        Route::post('products', [AdminProductController::class, 'store'])->name('products.store');
        Route::patch('products/{product:id}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product:id}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    });

require __DIR__.'/settings.php';
