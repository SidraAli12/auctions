<?php
namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    public function create(Auction $auction)
    {
        // show the bid form; view should also check UX (owner/started)
        return view('bids.create', compact('auction'));
    }

    public function store(Request $request, Auction $auction)
    {
        $request->validate([
            'price' => 'required|numeric|min:0.01',
        ]);

        $userId = Auth::id();

        // Refresh auction status (so status is accurate now)
        $auction->refreshStatus();

        // 1) prevent owner bidding on own auction
        if ($auction->user_id === $userId) {  //ager ismy same user bit lagaye ga apny he auction pr tou error aaye ga 
            return back()->withErrors(['price' => 'You cannot bid on your own auction.'])->withInput();
        }

        // 2) only allow bidding when auction is started
        if ($auction->status !== 'started') { //Sirf tabhi bid lag sakti hai jab auction ka status "started" ho. 
            return back()->withErrors(['price' => 'This auction is not open for bidding.'])->withInput();
        }

        // 3) check auction ended just-in-case
        if ($auction->auction_end && $auction->auction_end->isPast()) {  //Agar auction ka end time guzar gaya hai → bid allow nahi hogi.
            $auction->refreshStatus(); // mark expired if needed
            return back()->withErrors(['price' => 'This auction has already ended.'])->withInput();
        }

        // 4) limit: max 3 bids per user on same auction
        $userBidCount = $auction->bids()->where('user_id', $userId)->count();
        if ($userBidCount >= 3) {
            return back()->withErrors(['price' => 'You have reached the maximum of 3 bids for this auction.'])->withInput();
        }

        // 5) optional: require price greater than current highest
        //System current highest bid nikalta hai.
        //New bid usse zyada honi chahiye
        //Agar user chhoti ya barabar bid kare →error
        $highest = $auction->bids()->max('price');                          
        if ($highest !== null && $request->price <= $highest) {
            return back()->withErrors(['price' => "Your bid must be higher than the current highest bid ({$highest})."])->withInput();
        }

        // Passed checks — create the bid
        Bid::create([
            'price' => $request->price,
            'user_id' => $userId,
            'auction_id' => $auction->id,
        ]);

        return redirect()->route('auctions.show', $auction->id)
                         ->with('success', 'Bid placed successfully!');
    }
}
