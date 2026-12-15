<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', \App\Models\SiteSetting::get('site_name', 'AK Engineer & Services')) &mdash; @yield('subtitle', \App\Models\SiteSetting::get('tagline', 'Trusted Electrical Engineering Solutions'))</title>
    <meta name="description" content="@yield('meta_description', \App\Models\SiteSetting::get('about_text', 'AK Engineer & Services - Trusted Electrical Engineering Solutions'))">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              navy: '#0E2A47',
              navydeep: '#081A2E',
              circuit: '#1C5D99',
              volt: '#FF7A29',
              voltdeep: '#E15E10',
              spark: '#FFC145',
              ink: '#10233B',
              mist: '#F5F7FA',
            },
            fontFamily: {
              display: ['Space Grotesk', 'Inter', 'sans-serif'],
              mono: ['JetBrains Mono', 'ui-monospace', 'monospace'],
            },
          },
        },
      }
    </script>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @stack('styles')
</head>
<body class="bg-mist text-ink antialiased">

    @include('partials.nav')

    <main>
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-5 mt-4">
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/site.js') }}"></script>
    @stack('scripts')
</body>
</html>
