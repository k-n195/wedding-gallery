<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; background: #faf7f2; color: #2b2622; line-height: 1.5; }
        header { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem; padding: 1rem 1.5rem; background: #fff; border-bottom: 1px solid #e6ded3; font-weight: 600; }
        main { max-width: 26rem; margin: 3rem auto; padding: 0 1rem; }
        label { display: block; margin-top: 1rem; font-weight: 600; }
        input { width: 100%; padding: .65rem; margin-top: .25rem; font: inherit; border: 1px solid #8a7f74; border-radius: 6px; }
        button { margin-top: 1.5rem; padding: .7rem 1.25rem; font: inherit; font-weight: 600; color: #fff; background: #7a4b3a; border: 0; border-radius: 6px; cursor: pointer; }
        nav { display: flex; gap: 1.25rem; }
        nav a, nav button { margin: 0; padding: 0; color: #7a4b3a; background: none; text-decoration: underline; }
        .error { margin: .25rem 0 0; color: #a3201a; }
        .success { padding: .75rem 1rem; background: #e5f2e6; color: #1d5226; border-radius: 6px; }
    </style>
</head>
<body>
    <header>
        <span>{{ config('app.name') }}</span>
        <nav>
            @auth
                @if (auth()->user()->isPhotographer())
                    <a href="{{ route('admin') }}">Photographer area</a>
                @endif
                <a href="{{ route('dashboard') }}">My account</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}">Log in</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </header>
    <main>
        @if (session('status')) <p class="success" role="status">{{ session('status') }}</p> @endif
        @yield('content')
    </main>
</body>
</html>
