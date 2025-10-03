@extends('layouts.app')

@section('content')
    <h1>{{ $auction->product }}</h1>

    <p><strong>Start:</strong> {{ $auction->auction_start }}</p>
    <p><strong>End:</strong> {{ $auction->auction_end }}</p>

    <h3>Bids</h3>
    <ul>
        @forelse($auction->bids as $bid)
            <li>
                <strong>${{ $bid->price }}</strong> 
                by {{ $bid->user->name ?? 'Unknown' }} 
                ({{ $bid->created_at->diffForHumans() }})
            </li>
        @empty
            <li>No bids yet.</li>
        @endforelse
    </ul>

    <a href="{{ route('bids.create', $auction->id) }}" class="btn btn-primary">Place Bid</a>
@endsection
