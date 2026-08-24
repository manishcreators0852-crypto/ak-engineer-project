<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login &mdash; AK Engineer & Services</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = { theme: { extend: { colors: { navy:'#0E2A47', navydeep:'#081A2E', volt:'#FF7A29', spark:'#FFC145' }, fontFamily: { display:['Space Grotesk','sans-serif'] } } } }
    </script>
</head>
<body class="min-h-screen bg-navy flex items-center justify-center px-5" style="background: radial-gradient(ellipse 120% 80% at 20% 0%, #12345c 0%, #0E2A47 45%, #081A2E 100%);">

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <span class="inline-flex w-14 h-14 rounded-xl bg-volt items-center justify-center text-white text-2xl mb-4">
                <i class="bi bi-lightning-charge-fill"></i>
            </span>
            <h1 class="font-display text-white text-2xl font-bold">AK Engineer & Services</h1>
            <p class="text-white/50 text-sm mt-1 font-mono uppercase tracking-widest">Admin Panel</p>
        </div>

        <div class="bg-white rounded-2xl p-8 shadow-2xl">
            <h2 class="font-display text-lg font-bold text-navy mb-5">Login Karein</h2>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm mb-5">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="text-sm font-medium text-gray-600">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1.5 w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Password</label>
                    <input type="password" name="password" required class="mt-1.5 w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="rounded"> Remember me
                </label>
                <button type="submit" class="w-full bg-volt hover:bg-orange-600 text-white font-semibold py-2.5 rounded-lg transition-colors">
                    Login
                </button>
            </form>
        </div>

        <p class="text-center text-white/30 text-xs mt-6">&copy; {{ date('Y') }} AK Engineer & Services</p>
    </div>
</body>
</html>
