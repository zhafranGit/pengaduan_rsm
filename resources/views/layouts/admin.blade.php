<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LAPOR MAS-IT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 antialiased">
    <div class="min-h-screen flex">
        
        @auth
        <aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col sticky top-0 h-screen">
            <div class="p-6 text-xl font-bold border-b border-slate-800">LAPOR MAS IT ADMIN</div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-xl hover:bg-slate-800 {{ request()->routeIs('dashboard') ? 'bg-blue-600' : '' }}">Dashboard</a>
                <a href="{{ route('admin.index') }}" class="block px-4 py-3 rounded-xl hover:bg-slate-800 {{ request()->routeIs('admin.index') ? 'bg-blue-600' : '' }}">Laporan</a>
            </nav>
            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 text-red-400 hover:bg-red-500/10 rounded-xl transition">Logout</button>
                </form>
            </div>
        </aside>
        @endauth

        <div class="flex-1 flex flex-col min-w-0">
            @auth
                <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 sticky top-0 z-10">
                    <h1 class="font-bold text-slate-800">@yield('title')</h1>
                    <span class="text-sm font-medium text-slate-600">{{ Auth::user()->name }}</span>
                </header>
            @endauth

            <main class="{{ Auth::check() ? 'p-8' : 'flex items-center justify-center min-h-screen' }}">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>