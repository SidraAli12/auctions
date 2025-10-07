@extends('layouts.app')

@section('content')
<h1>{{ $auction->product }}</h1>
<p>Start: {{ $auction->auction_start }} — End: {{ $auction->auction_end }}</p>
<p>Status: <strong>{{ $auction->status }}</strong></p>

{{-- Show bids only if the logged-in user is the seller of this auction --}}
@if(Auth::user()->role === 'seller' && auth()->id() === $auction->user_id)
    <h3>Bids</h3>
    @if($auction->bids->isEmpty())
        <p>No bids yet.</p>
    @else
        <ul>
            @foreach($auction->bids as $bid)
                <li>
                    {{ $bid->user->name }} — {{ $bid->price }}
                    @if($bid->winner)
                        <strong>(WINNER)</strong>
                    @endif

                    {{-- Show Accept button only if auction not sold yet --}}
                    @if(!$bid->winner && $auction->status !== 'sold')
                        <form style="display:inline" method="POST" action="{{ route('bids.accept', [$auction->id, $bid->id]) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-outline-success">Accept</button>
                        </form>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
@endif

{{-- Show "Place Bid" button only for BUYERS --}}
@if(Auth::user()->role === 'buyer' && $auction->status === 'started')
    <a href="{{ route('bids.create', $auction->id) }}" class="btn btn-primary">Place Bid</a>
@endif
@endsection
