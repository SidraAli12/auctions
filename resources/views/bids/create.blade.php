<h2>Place a Bid for {{ $auction->product }}</h2>

<form action="{{ route('bids.store', $auction->id) }}" method="POST">
    @csrf
    <label>Price:</label>
    <input type="number" name="price" step="0.01" required>
    <button type="submit">Submit Bid</button>
</form>
