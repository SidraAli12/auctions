<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuctionController extends Controller
{
    // ✅ Only show auctions created by the logged-in seller
    public function index()
    {
        // 🟢 If user is a seller → show only their auctions
        if (Auth::user()->role === 'seller') {
            $auctions = Auction::where('user_id', Auth::id())
                               ->orderBy('auction_start')
                               ->get();
        } 
        // 🟣 If user is a buyer → show all active auctions to bid on
        else {
            $auctions = Auction::whereIn('status', ['pending', 'started'])
                               ->orderBy('auction_start')
                               ->get();
        }

        return view('auctions.index', compact('auctions'));
    }

    // Show create form
    public function create()
    {
       
        if (Auth::user()->role !== 'seller') {
            abort(403, 'Only sellers can create auctions.');
        }

        return view('auctions.create'); // Naya auction banane ke liye form show karega
    }

    // Store new auction
    public function store(Request $request)
    {
        //  Only sellers can store auctions
        if (Auth::user()->role !== 'seller') {
            abort(403, 'Only sellers can create auctions.');
        }

        $request->validate([
            'product' => 'required|string|max:255',
            'auction_start' => 'required|date',
            'auction_end'   => 'required|date|after:auction_start',
        ]);

        $auction = Auction::create([
            'user_id' => Auth::id(),
            'product' => $request->product,
            'auction_start' => $request->auction_start,
            'auction_end'   => $request->auction_end,
            'status' => 'pending', // explicit
        ]);

        return redirect()->route('auctions.index')->with('success', 'Auction created.');
    }

    // Pahle check kary gye ky auction usi user ka hai jo login hai
    public function show(Auction $auction)
    {
        //  Buyers can view all started/pending auctions to place bids
        //  Sellers can view their own auctions (with bids)
        if (Auth::user()->role === 'seller' && $auction->user_id !== Auth::id()) {
            abort(403, 'You can only view your own auctions.');
        }

        return view('auctions.show', compact('auction'));
    }

    // Show edit form
    public function edit(Auction $auction)
    {
        $this->authorizeOwnership($auction);
        return view('auctions.edit', compact('auction'));
    }

    // Update auction
    public function update(Request $request, Auction $auction)
    {
        $this->authorizeOwnership($auction);

        $request->validate([
            'product' => 'required|string|max:255',
            'auction_start' => 'required|date',
            'auction_end'   => 'required|date|after:auction_start',
        ]);

        $auction->update($request->only('product','auction_start','auction_end'));

        return redirect()->route('auctions.index')->with('success', 'Auction updated.');
    }

    // Delete auction
    public function destroy(Auction $auction)
    {
        $this->authorizeOwnership($auction); 
        $auction->delete();
        return redirect()->route('auctions.index')->with('success', 'Auction deleted.');
    }

    // Simple ownership check (avoids requiring Policy)
    protected function authorizeOwnership(Auction $auction)
    {
        if ($auction->user_id !== Auth::id()) {
            abort(403);
        }
    }

    // Current seller apne khud ke auctions dekh sakta hai, unke saath unki bids bhi
    public function myAuctions()
    {
        //  Only sellers can access this
        if (Auth::user()->role !== 'seller') {
            abort(403, 'Only sellers can view their own auctions.');
        }

        $auctions = Auction::where('user_id', Auth::id())
                           ->with(['bids.user'])
                           ->orderBy('auction_start')
                           ->get();

        return view('auctions.my', compact('auctions'));
    }
}
