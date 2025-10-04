<?php
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuctionController; 
use App\Http\Controllers\BidController; 

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Registration / Login
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('register', [RegisterController::class, 'register'])->name('register');

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('login', [LoginController::class, 'login'])->name('login');

Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/home', function () {
    if (auth()->check()) {
        return 'Welcome ' . auth()->user()->name;
    }
    return 'You are not logged in';
})->name('home')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::resource('auctions', AuctionController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('auctions', AuctionController::class);

    // Bid routes
    Route::get('auctions/{auction}/bid', [BidController::class, 'create'])->name('bids.create');
    Route::post('auctions/{auction}/bid', [BidController::class, 'store'])->name('bids.store');
});
