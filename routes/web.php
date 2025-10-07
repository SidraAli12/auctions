<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\BidController;

// Default welcome page
Route::get('/', function () {
    return view('welcome');
});

// ----------------------
// AUTH ROUTES
// ----------------------
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('register', [RegisterController::class, 'register'])->name('register');

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('login', [LoginController::class, 'login'])->name('login');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Route::get('/home', function () {
//     if (auth()->check()) {
//         return 'Welcome ' . auth()->user()->name;
//     }
//     return 'You are not logged in';
// })->name('home');

// ----------------------
// AUCTION & BID ROUTES
// ----------------------
Route::middleware('auth')->group(function () {

    // Auctions CRUD (for seller)
    Route::resource('auctions', AuctionController::class);

    // Buyer places bid
    Route::get('auctions/{auction}/bid', [BidController::class, 'create'])->name('bids.create');
    Route::post('auctions/{auction}/bid', [BidController::class, 'store'])->name('bids.store');

    // Seller views bids for their auction
    Route::get('/auction/{id}/bids', [BidController::class, 'showBids'])->name('auction.bids');

    // Seller accepts a bid
    Route::post('/bid/{id}/accept', [BidController::class, 'acceptBid'])->name('bid.accept');

    // Seller’s personal auctions
    Route::get('my-auctions', [AuctionController::class, 'myAuctions'])->name('auctions.my');
});
