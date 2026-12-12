
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'AroundMarket') · AroundMarket</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    <header class="topbar">
        <div class="nav wrap">

            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark">a</span>
                around<span>market</span>
            </a>

            <form class="nav-search" action="{{ route('listings.index') }}">
                <input name="q" value="{{ request('q') }}"
                    placeholder="Find mobiles, furniture, services...">
                <button aria-label="Search">⌕</button>
            </form>

            <nav>
                @auth
                    <a href="{{ route('dashboard') }}">My listings</a>

                    <a class="btn btn-small" href="{{ route('listings.create') }}">
                        ＋ Sell
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="nav-link">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Log in</a>

                    <a class="btn btn-small" href="{{ route('register') }}">
                        ＋ Sell
                    </a>
                @endauth
            </nav>

        </div>
    </header>

    <main>

        @if(session('success'))
            <div class="wrap flash success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="wrap flash error">
                Please check the form: {{ $errors->first() }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer>
        <div class="wrap footer-inner">

            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark">a</span>
                around<span>market</span>
            </a>

            <p>Buy better. Sell smarter. Find it around you.</p>

            <small>
                © {{ date('Y') }} AroundMarket · Built with Laravel
            </small>

        </div>
    </footer>

</body>
</html>
