@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Auction</h1>

    @if ($errors->any())
      <div style="color:red;">
        <ul>@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
      </div>
    @endif

    <form action="{{ route('auctions.store') }}" method="POST">
        @csrf
        <label>Product</label><br>
        <input type="text" name="product" value="{{ old('product') }}" required><br><br>

        <label>Auction Start</label><br>
        <input type="datetime-local" name="auction_start" value="{{ old('auction_start') }}" required><br><br>

        <label>Auction End</label><br>
        <input type="datetime-local" name="auction_end" value="{{ old('auction_end') }}" required><br><br>

        <button type="submit">Create Auction</button>
    </form>
</div>
@endsection
