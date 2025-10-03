<?php
namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    // Show bid form
    public function create(Auction $auction)
    {
        return view('bids.create', compact('auction'));//bids/create.blade.php view ko return karenge aur uske sath auction bhejenge

    }

        // Ye function bid ko database me save karega

    public function store(Request $request, Auction $auction)
    {
        $request->validate([  // Step 1: Validation
         'price' => 'required|numeric|min:1',// User ko price field bharna zaroori hai aur wo number hona chahiye >= 1
        ]);

        Bid::create([
            'price' => $request->price,// form me diya gaya price
            'user_id' => Auth::id(),    // current logged-in user ka id dengy 
            'auction_id' => $auction->id, // jis auction pe bid kiya ja raha hai uska id
        ]);

        return redirect()->route('auctions.show', $auction->id)->with('success', 'Bid placed successfully!');
    } 
}
