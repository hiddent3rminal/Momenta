<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f7f3">
    <title>@yield('title', 'Momenta') · Momenta</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#242820;--muted:#777a70;--paper:#f7f7f3;--line:#e6e7df;--accent:#667c58;--accent-dark:#4d6242}
        *{box-sizing:border-box}[x-cloak]{display:none!important}body{margin:0;background:var(--paper);color:var(--ink);font-family:'DM Sans',sans-serif}h1,h2,h3,.serif{font-family:'DM Serif Display',serif;font-weight:400;letter-spacing:-.025em}
        a{color:inherit;text-decoration:none}.shell{width:min(1120px,calc(100% - 48px));margin:auto}.nav{height:76px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}
        .brand{font-family:'DM Serif Display',serif;font-size:25px;letter-spacing:-.04em}.brand-mark{display:inline-grid;place-items:center;width:28px;height:28px;margin-right:8px;border-radius:50%;background:#e5eadf;color:var(--accent-dark);font:600 14px 'DM Sans',sans-serif}
        .muted{color:var(--muted)}.button{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 17px;border-radius:7px;border:1px solid transparent;font:600 14px 'DM Sans',sans-serif;cursor:pointer;transition:background .15s,border .15s}
        .button-primary{background:var(--accent);color:white}.button-primary:hover{background:var(--accent-dark)}.button-outline{background:transparent;border-color:#d8dacf}.button-outline:hover{background:#eeefe9}.button-quiet{background:transparent;color:var(--muted);padding:8px}.button-danger{color:#a3483f;background:transparent;padding:8px}
        .field{display:block;width:100%;margin-top:7px;padding:11px 12px;border:1px solid #dfe1d7;border-radius:6px;background:#fff;color:var(--ink);font:400 14px 'DM Sans',sans-serif;outline:none}
        .field:focus{border-color:var(--accent);box-shadow:0 0 0 3px #667c581a}.label{font-size:13px;font-weight:600}.form-row{margin-bottom:18px}.error{color:#a3483f;font-size:12px;margin-top:5px}
        .panel{border:1px solid var(--line);background:#fff;border-radius:8px}.badge{display:inline-flex;align-items:center;border:1px solid var(--line);border-radius:100px;padding:4px 9px;color:#66695f;font-size:11px;font-weight:600;text-transform:capitalize}
        .badge-public{background:#eef2e9;border-color:#dce5d2;color:#566b49}.timeline-rail{position:absolute;left:50%;top:12px;bottom:0;width:1px;background:#dfe2d7;transform:translateX(-50%)}
        .timeline-item{position:relative;width:calc(50% - 42px);margin-bottom:34px}.timeline-item:nth-child(odd){margin-right:auto;text-align:right}.timeline-item:nth-child(even){margin-left:auto;text-align:left}
        .timeline-dot{position:absolute;top:7px;width:11px;height:11px;border:2px solid var(--paper);border-radius:50%;background:var(--accent);box-shadow:0 0 0 1px #8d9d80}
        .timeline-item:nth-child(odd) .timeline-dot{right:-48px}.timeline-item:nth-child(even) .timeline-dot{left:-48px}
        .event-card{padding:18px 20px;border:1px solid var(--line);border-radius:8px;background:#fff;text-align:left}.timeline-item:nth-child(odd) .event-card{text-align:left}
        @media(max-width:680px){.shell{width:min(100% - 32px,560px)}.nav{height:66px}.timeline-rail{left:5px;transform:none}.timeline-item{width:auto;margin:0 0 24px 30px;text-align:left}.timeline-item:nth-child(odd),.timeline-item:nth-child(even){margin-left:30px;text-align:left}.timeline-item:nth-child(odd) .timeline-dot,.timeline-item:nth-child(even) .timeline-dot{left:-30px;right:auto}.timeline-item:nth-child(odd) .event-card{text-align:left}.hero-title{font-size:52px!important}}
    </style>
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
