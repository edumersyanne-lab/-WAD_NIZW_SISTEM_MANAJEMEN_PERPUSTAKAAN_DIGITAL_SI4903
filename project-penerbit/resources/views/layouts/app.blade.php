<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Penerbit & Supplier</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @auth
        <div class="container">
            <p>
                Login sebagai:
                {{ Auth::user()->name }}
                ({{ Auth::user()->role }})
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit">
                    Logout
                </button>
            </form>
        </div>
    @endauth

    @yield('content')

</body>
</html>