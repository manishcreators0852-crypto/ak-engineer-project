<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') &mdash; Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = { theme: { extend: { colors: { navy:'#0E2A47', navydeep:'#081A2E', volt:'#FF7A29', spark:'#FFC145', ink:'#10233B', mist:'#F5F7FA' }, fontFamily: { display:['Space Grotesk','sans-serif'], mono:['JetBrains Mono','monospace'] } } } }
    </script>
    <style>
        .side-link { display:flex; align-items:center; gap:.75rem; padding:.65rem 1rem; border-radius:.6rem; color:rgba(255,255,255,.6); font-size:.875rem; font-weight:500; transition: all .15s ease; }
        .side-link:hover, .side-link.active { background:rgba(255,255,255,.08); color:#fff; }
        .side-link.active { border-left: 3px solid #FF7A29; }
    </style>
    @stack('styles')
</head>
<body class="bg-mist text-ink antialiased">
<div class="flex min-h-screen">

    <aside class="w-64 bg-navy shrink-0 hidden lg:flex flex-col fixed inset-y-0">
        <div class="flex items-center gap-3 px-6 h-20 border-b border-white/10">
            <span class="w-10 h-10 rounded-lg bg-volt flex items-center justify-center text-white font-bold"><i class="bi bi-lightning-charge-fill"></i></span>
            <div>
                <p class="text-white font-display font-bold text-sm leading-tight">AK Engineer</p>
                <p class="text-white/40 text-[11px] font-mono uppercase">Admin Panel</p>
            </div>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="{{ route('admin.services.index') }}" class="side-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><i class="bi bi-lightning-charge-fill"></i> Services</a>
            <a href="{{ route('admin.projects.index') }}" class="side-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}"><i class="bi bi-images"></i> Projects / Gallery</a>
            <a href="{{ route('admin.testimonials.index') }}" class="side-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}"><i class="bi bi-chat-quote-fill"></i> Testimonials</a>
            <a href="{{ route('admin.founder.edit') }}" class="side-link {{ request()->routeIs('admin.founder.*') ? 'active' : '' }}"><i class="bi bi-person-badge-fill"></i> Founder Profile</a>
            <a href="{{ route('admin.settings.edit') }}" class="side-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="bi bi-gear-fill"></i> Site Settings</a>
            <a href="{{ route('admin.messages.index') }}" class="side-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}"><i class="bi bi-envelope-fill"></i> Enquiries</a>
        </nav>
        <div class="p-4 border-t border-white/10">
            <a href="{{ route('home') }}" target="_blank" class="side-link"><i class="bi bi-box-arrow-up-right"></i> View Website</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="side-link w-full text-left"><i class="bi bi-box-arrow-left"></i> Logout</button>
            </form>
        </div>
    </aside>

    <div class="flex-1 lg:ml-64 flex flex-col min-h-screen">
        <header class="bg-white border-b border-mist-2 h-20 flex items-center justify-between px-6 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="menuBtn" class="lg:hidden text-xl text-navy"><i class="bi bi-list"></i></button>
                <h1 class="font-display font-bold text-lg text-navy">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-navy text-white flex items-center justify-center text-sm font-semibold">
                    {{ auth()->user()->name[0] ?? 'A' }}
                </div>
                <span class="text-sm font-medium text-ink/70 hidden sm:inline">{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        <div id="mobileMenu" class="hidden lg:hidden bg-navy px-4 py-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="side-link">Dashboard</a>
            <a href="{{ route('admin.services.index') }}" class="side-link">Services</a>
            <a href="{{ route('admin.projects.index') }}" class="side-link">Projects</a>
            <a href="{{ route('admin.testimonials.index') }}" class="side-link">Testimonials</a>
            <a href="{{ route('admin.founder.edit') }}" class="side-link">Founder Profile</a>
            <a href="{{ route('admin.settings.edit') }}" class="side-link">Site Settings</a>
            <a href="{{ route('admin.messages.index') }}" class="side-link">Enquiries</a>
        </div>

        <main class="flex-1 p-6">
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm mb-6 flex items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script>
    document.getElementById('menuBtn')?.addEventListener('click', function () {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });
</script>
@stack('scripts')
</body>
</html>
