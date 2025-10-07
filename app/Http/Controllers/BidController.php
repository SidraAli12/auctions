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
        //  Only buyers can access bid form
            $auction->refreshStatus(); // 👈 Force update

        if (Auth::user()->role !== 'buyer') {
            abort(403, 'Only buyers can place bids.');
        }

        return view('bids.create', compact('auction'));
    }

    public function store(Request $request, Auction $auction)
    {
        //  Only buyers can bid
        if (Auth::user()->role !== 'buyer') {
            abort(403, 'Only buyers can place bids.');
        }

        $request->validate([
            'price' => 'required|numeric|min:0.01',
        ]);

        $userId = Auth::id();
        $auction->refreshStatus();

        // 1) prevent owner bidding on own auction
        if ($auction->user_id === $userId) {
            return back()->withErrors(['price' => 'You cannot bid on your own auction.'])->withInput();
        }

        // 2) only allow bidding when auction is started
        if ($auction->status !== 'started') {
            return back()->withErrors(['price' => 'This auction is not open for bidding.'])->withInput();
        }

        // 3) check auction ended
        if ($auction->auction_end && $auction->auction_end->isPast()) {
            $auction->refreshStatus();
            return back()->withErrors(['price' => 'This auction has already ended.'])->withInput();
        }

        // 4) limit: max 3 bids per user on same auction
        $userBidCount = $auction->bids()->where('user_id', $userId)->count();
        if ($userBidCount >= 3) {
            return back()->withErrors(['price' => 'You have reached the maximum of 3 bids for this auction.'])->withInput();
        }

        // 5) price must be higher than current highest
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

    
     // Seller accepts a bid: mark this bid as winner and set auction->status = 'sold'
     
    public function accept(Request $request, Auction $auction, Bid $bid)
    {
        //  Only sellers can accept bids
        if (Auth::user()->role !== 'seller') {
            abort(403, 'Only sellers can accept bids.');
        }

        // 1) Only auction owner can accept
        if ($auction->user_id !== Auth::id()) {
            abort(403, 'Only the seller can accept bids for this auction.');
        }

        // 2) ensure bid belongs to this auction
        if ($bid->auction_id !== $auction->id) {
            abort(400, 'Bid does not belong to this auction.');
        }

        // 3) Do not accept if already sold
        if ($auction->status === 'sold') {
            return back()->withErrors(['bid' => 'This auction is already sold.']);
        }

        // 4) Accept the bid
        $auction->markSold($bid);

        return redirect()->route('auctions.show', $auction->id)
                         ->with('success', 'Bid accepted — auction marked as sold.');
    }
}
