@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">My Auctions</h3>

    @foreach ($auctions as $auction)
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">{{ $auction->product }}</h5>
                <p>
                    <strong>Status:</strong> {{ ucfirst($auction->status) }}<br>
                    <strong>Start:</strong> {{ $auction->auction_start->format('d M Y H:i') }}<br>
                    <strong>End:</strong> {{ $auction->auction_end->format('d M Y H:i') }}
                </p>

                @if ($auction->bids->count())
                    <h6>Bids:</h6>
                    <ul class="list-group mb-3">
                        @foreach ($auction->bids as $bid)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $bid->user->name }}</strong> — ${{ $bid->amount }}
                                    @if ($bid->winner)
                                        <span class="badge bg-success ms-2">Winner</span>
                                    @endif
                                </div>

                                @if ($auction->status !== 'sold' && $auction->status !== 'expired')
                                    <form action="{{ route('bids.accept', ['auction' => $auction->id, 'bid' => $bid->id]) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">Accept</button>
                                    </form>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>No bids yet.</p>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endsection
