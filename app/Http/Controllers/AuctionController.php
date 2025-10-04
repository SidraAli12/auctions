<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuctionController extends Controller
{
        // Current user (jo login hai) uske saare auctions fetch kar raha hai
    // orderBy matlab auctions ko unke start time ke hisaab se sort kardenga
    public function index()
    {
       
        $auctions = Auction::orderBy('auction_start')->get();

    return view('auctions.index', compact('auctions'));
    }

    // Show create form
    public function create()
    {
        return view('auctions.create');     // Naya auction banane ke liye form show karenga (create.blade.php)

    }

    // Store new auction
    public function store(Request $request) //form ky data ko validate kary gye
    {
        $request->validate([
            'product' => 'required|string|max:255',
            'auction_start' => 'required|date',
            'auction_end'   => 'required|date|after:auction_start',
        ]);

        $auction = Auction::create([ //is func we can save data (created in db)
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
       // $this->authorizeOwnership($auction);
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
    protected function authorizeOwnership(Auction $auction) // Agar auction ka user_id current user ke id se match nahi karta
    // to error 403 (forbidden) dikhayega
    {
        if ($auction->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
