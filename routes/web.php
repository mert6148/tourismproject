<?php

use App\Http\Controllers\TourismController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [TourismController::class, 'home'])->name('home');
Route::get('/about', [TourismController::class, 'about'])->name('about');
Route::get('/contact', [TourismController::class, 'contact'])->name('contact');
Route::post('/contact', [TourismController::class, 'submitContact'])->name('contact.submit');
Route::get('/destinations', [TourismController::class, 'destinations'])->name('destinations.index');
Route::get('/destinations/{destination:slug}', [TourismController::class, 'destination'])->name('destinations.show');
Route::get('/trips', [TourismController::class, 'trips'])->name('trips.index');
Route::get('/trips/{tourPackage:slug}/reserve', [TourismController::class, 'reservationForm'])->name('reservations.create');
Route::post('/trips/{tourPackage:slug}/reserve', [TourismController::class, 'submitReservation'])->name('reservations.store');
Route::get('/trips/{tourPackage:slug}', [TourismController::class, 'trip'])->name('trips.show');
