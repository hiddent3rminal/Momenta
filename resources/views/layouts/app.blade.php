<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f7f3">
    <title>@yield('title', 'Momenta') · Momenta</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
</head>
<body>
    <header class="shell nav">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">m</span>momenta</a>
        <nav class="flex items-center gap-2 sm:gap-4 text-sm">
            @auth
                <a class="muted hover:text-stone-900" href="{{ route('dashboard') }}">Your timelines</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="button button-quiet" type="submit">Log out</button></form>
            @else
                <a class="muted hover:text-stone-900" href="{{ route('login') }}">Log in</a>
                <a class="button button-primary" href="{{ route('register') }}">Get started</a>
            @endauth
        </nav>
    </header>
    <main class="shell">
        @if (session('status'))
            <div class="mt-6 rounded-md border border-[#dce5d2] bg-[#eef2e9] px-4 py-3 text-sm text-[#4d6242]" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="shell mt-20 border-t border-[#e6e7df] py-7 text-xs text-[#8a8c83]">
        <span>Momenta</span><span class="float-right">A little space for the moments that matter.</span>
    </footer>
</body>
</html>
