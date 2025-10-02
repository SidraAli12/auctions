<!DOCTYPE html>
<html>
<head>
    <title>Auctions App</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap optional --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-light bg-light px-3">
        <a class="navbar-brand" href="{{ url('/') }}">Auctions</a>
        @auth
            <span>Welcome, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Logout</button>
            </form>
        @endauth
        @guest
            <a href="{{ route('login.form') }}">Login</a> |
            <a href="{{ route('register.form') }}">Register</a>
        @endguest
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>
</body>
</html>
