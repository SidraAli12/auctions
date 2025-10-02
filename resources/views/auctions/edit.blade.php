@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Auction</h1>

    @if ($errors->any())
      <div style="color:red;">
        <ul>@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
      </div>
    @endif

    <form action="{{ route('auctions.update', $auction->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Product</label><br>
        <input type="text" name="product" value="{{ old('product', $auction->product) }}" required><br><br>

        <label>Auction Start</label><br>
        <input type="datetime-local" name="auction_start" value="{{ \Carbon\Carbon::parse($auction->auction_start)->format('Y-m-d\TH:i') }}" required><br><br>

        <label>Auction End</label><br>
        <input type="datetime-local" name="auction_end" value="{{ \Carbon\Carbon::parse($auction->auction_end)->format('Y-m-d\TH:i') }}" required><br><br>

        <button type="submit">Update Auction</button>
    </form>
</div>
@endsection
