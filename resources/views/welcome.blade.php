<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Sistem Pengaduan Masyarakat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <nav class="flex justify-between items-center px-8 py-6 max-w-7xl mx-auto">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2-2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <span class="font-extrabold text-xl tracking-tight">LAPOR MAS IT</span>
        </div>
    @if (Route::has('login'))
        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="px-6 py-2.5 rounded-full bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    Ke Dashboard Admin
                </a>
            @else
                <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-full border border-slate-200 font-semibold text-sm hover:bg-slate-100 transition text-slate-600">
                    Login Admin
                </a>
            @endauth
        </div>
    @endif
    </nav>

    <main class="max-w-7xl mx-auto px-8 pt-16 pb-24 flex flex-col items-center text-center">
        <div class="inline-block px-4 py-1.5 mb-6 text-sm font-bold text-blue-600 bg-blue-50 rounded-full">
            Suara Anda, Perubahan Kami
        </div>
        <h1 class="text-5xl md:text-7xl font-extrabold mb-8 leading-tight tracking-tight">
            Layanan Pengaduan <br> <span class="text-blue-600">Masyarakat Digital.</span>
        </h1>
        <p class="text-lg text-slate-500 max-w-2xl mb-12 leading-relaxed">
            Laporkan kendala, kritik, atau saran Anda secara langsung kepada pihak berwenang. Kami siap mendengarkan dan menindaklanjuti setiap laporan demi kenyamanan bersama.
        </p>

        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('pengaduan.create') }}" class="px-10 py-4 bg-blue-600 text-white rounded-2xl font-bold text-lg shadow-2xl shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all">
                Buat Laporan Sekarang
            </a>
            <a href="{{ route('pengaduan.index') }}" class="px-10 py-4 bg-white border border-slate-200 text-slate-700 rounded-2xl font-bold text-lg hover:bg-slate-50 transition-all">
                Lihat Daftar Laporan
            </a>
        </div>

        <div class="mt-24 grid grid-cols-2 md:grid-cols-3 gap-12 border-t border-slate-200 pt-16 w-full">
            <div>
                <p class="text-4xl font-extrabold text-slate-800">100%</p>
                <p class="text-slate-500 font-medium">Transparan</p>
            </div>
            <div>
                <p class="text-4xl font-extrabold text-slate-800">24/7</p>
                <p class="text-slate-500 font-medium">Akses Online</p>
            </div>
            <div class="col-span-2 md:col-span-1">
                <p class="text-4xl font-extrabold text-slate-800">Responsive</p>
                <p class="text-slate-500 font-medium">Ditindaklanjuti Cepat</p>
            </div>
        </div>
    </main>

    <footer class="text-center py-10 text-slate-400 text-sm">
        &copy; {{ date('Y') }} LAPOR MAS IT. Built with Laravel.
    </footer>

</body>
</html>