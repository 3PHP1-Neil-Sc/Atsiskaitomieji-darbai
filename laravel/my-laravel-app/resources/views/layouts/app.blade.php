<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('chirps.index') }}"><span class="brand-mark">c</span> Chirper</a>
        <nav class="navigation">
            @auth
                <span class="nav-name">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-button" type="submit">Atsijungti</button>
                </form>
            @else
                <a href="{{ route('login') }}">Prisijungti</a>
                <a class="button button-small" href="{{ route('register') }}">Registruotis</a>
            @endauth
        </nav>
    </header>

    <main class="main-content">
        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <span>Neilas Sceponavicius</span>
        <span class="footer-dot">·</span>
        <span>3PHP-1 klasė</span>
    </footer>
</body>
</html>
