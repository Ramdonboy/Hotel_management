<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

// ======================
// PUBLIC ROUTES
// ======================

// Home page
Route::get('/', [AdminController::class, 'home']);

// Optional redirect
Route::get('/home', function () {
    return redirect('/dashboard');
})->name('home');

// Guest can view room details
Route::get('/room_details/{id}', [HomeController::class, 'room_details'])
    ->name('room_details');

// ✅ MOVE THIS OUTSIDE middleware
Route::get('/our_rooms', [HomeController::class, 'our_rooms'])
    ->name('our_rooms');
    Route::get('/hotel_gallary', [HomeController::class, 'hotel_gallary'])
    ->name('hotel_gallary');
     Route::get('/hotel_blog', [HomeController::class, 'hotel_blog'])
    ->name('hotel_blog');
     Route::get('/hotel_contact', [HomeController::class, 'hotel_contact'])
    ->name('hotel_contact');

// ======================
// PROTECTED ROUTES
// ======================
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('dashboard');

    Route::get('/create_room', [AdminController::class, 'create_room'])
        ->name('create_room');

    Route::post('/add_room', [AdminController::class, 'add_room'])
        ->name('add_room');

    Route::get('/view_room', [AdminController::class, 'view_room'])
        ->name('view_room');

    Route::get('/room_delete/{id}', [AdminController::class, 'room_delete'])
        ->name('room_delete');

    Route::get('/room_update/{id}', [AdminController::class, 'room_update'])
        ->name('room_update');

    Route::post('/edit_room/{id}', [AdminController::class, 'edit_room'])
        ->name('edit_room');

    // Booking
    Route::post('/add_booking/{id}', [HomeController::class, 'add_booking'])
        ->name('add_booking');

    Route::get('/bookings', [AdminController::class, 'bookings'])
        ->name('bookings');

    Route::get('/delete_booking/{id}', [AdminController::class, 'delete_booking'])
        ->name('delete_booking');

    Route::get('/approve_book/{id}', [AdminController::class, 'approve_book'])
        ->name('approve_book');

    Route::get('/reject_book/{id}', [AdminController::class, 'reject_book'])
        ->name('reject_book');

    Route::get('/view_gallary', [AdminController::class, 'view_gallary'])
        ->name('view_gallary');

    Route::post('/upload_gallary', [AdminController::class, 'upload_gallary'])
        ->name('upload_gallary');

    Route::get('/delete_gallary/{id}', [AdminController::class, 'delete_gallary'])
        ->name('delete_gallary');

    Route::post('/contact', [HomeController::class, 'contact'])
        ->name('contact');

    Route::get('/all_messages', [AdminController::class, 'all_messages'])
        ->name('all_messages');

    Route::get('/send_mail/{id}', [AdminController::class, 'send_mail'])
        ->name('send_mail');

    Route::post('/mail/{id}', [AdminController::class, 'mail'])
        ->name('mail');
});