<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/products">{{ config('app.name') }}</a>

            <div class="d-flex align-items-center gap-3">
                @auth
                    @if (auth()->user()->is_admin)
                        <a class="nav-link text-white" href="/admin/products">Admin</a>
                    @endif

                    <a class="nav-link text-white" href="/cart">Cart</a>
                    <a class="nav-link text-white" href="/orders">Orders</a>


                    <span class="text-white">{{ auth()->user()->name }}</span>

                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @endauth

                @guest
                    <a class="nav-link text-white" href="/login">Login</a>
                    <a class="nav-link text-white" href="/register">Register</a>
                @endguest
            </div>
        </div>
    </nav>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>