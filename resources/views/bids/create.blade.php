@extends('layouts.app')

@section('content')
    <h1>Place Bid for {{ $auction->product }}</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bids.store', $auction->id) }}" method="POST">
        @csrf
        <label>Bid Price</label>
        <input type="number" name="price" step="0.01" required>
        <button type="submit" class="btn btn-success">Submit Bid</button>
    </form>
@endsection
