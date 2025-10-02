@extends('layouts.app')

@section('content')
    <h1>Your Auctions</h1>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <a class="btn btn-primary" href="{{ route('auctions.create') }}">+ Create New Auction</a>

    <table class="table mt-3">
        <tr>
            <th>Product</th>
            <th>Start</th>
            <th>End</th>
            <th>Actions</th>
        </tr>
        @forelse($auctions as $a)
        <tr>
            <td>{{ $a->product }}</td>
            <td>{{ $a->auction_start }}</td>
            <td>{{ $a->auction_end }}</td>
            <td>
                <a class="btn btn-sm btn-warning" href="{{ route('auctions.edit', $a->id) }}">Edit</a>
                <form action="{{ route('auctions.destroy', $a->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Delete auction?')" type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4">No auctions yet.</td>
        </tr>
        @endforelse
    </table>
@endsection
