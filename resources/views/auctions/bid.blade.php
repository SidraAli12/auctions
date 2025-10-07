@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Place Bid for {{ $auction->product }}</h2>

    @if(!$auction->isOpen())
        <div class="alert alert-danger">
            This auction is not open for bidding.
        </div>
    @else
        <form action="{{ route('auctions.bid', $auction->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="bid_amount" class="form-label">Bid Price</label>
                <input type="number" name="bid_amount" id="bid_amount" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Submit Bid</button>
        </form>
    @endif
</div>
@endsection
