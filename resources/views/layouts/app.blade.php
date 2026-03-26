<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAPOR MAS-IT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #f8f9fa; }
    </style>
</head>
<body>
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="/" class="flex items-center gap-2 bg-white hover:bg-blue-50 text-blue-600 font-medium py-3 px-6 rounded-2xl shadow-sm border border-gray-200 transition-all duration-200">
                <span class="text-blue-600 font-bold text-xl">Lapor Mas IT</span>
                </a>
            </div>
            <div class="flex items-center gap-4">
                <a href="/buat-laporan" class="flex items-center gap-2 bg-white hover:bg-blue-50 text-blue-600 font-medium py-3 px-6 rounded-2xl shadow-sm border border-gray-200 transition-all duration-200">Buat Laporan</a>
                <a href="/laporan" class="flex items-center gap-2 bg-white hover:bg-blue-50 text-blue-600 font-medium py-3 px-6 rounded-2xl shadow-sm border border-gray-200 transition-all duration-200">Daftar Laporan</a>
                
                <div class="h-8 w-8 bg-blue-500 rounded-full flex items-center justify-center text-white font-medium">IT</div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </main>
</body>
<div class="fixed top-5 right-5 z-[100] flex flex-col gap-3">
    
    @if(session('success'))
    <div id="toast-success" class="flex items-center w-full max-w-xs p-4 text-gray-800 bg-white rounded-2xl shadow-xl border-l-4 border-green-500 transform translate-x-0 transition-transform duration-500" role="alert">
        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-full">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
        </div>
        <div class="ml-3 text-sm font-medium">{{ session('success') }}</div>
        <button type="button" onclick="closeToast('toast-success')" class="ml-auto -mx-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 inline-flex h-8 w-8">
            <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14" stroke="currentColor" stroke-width="2"><path d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
        </button>
    </div>
    @endif

    @if(session('error') || $errors->any())
    <div id="toast-error" class="flex items-center w-full max-w-xs p-4 text-gray-800 bg-white rounded-2xl shadow-xl border-l-4 border-red-500" role="alert">
        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-full">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"></path></svg>
        </div>
        <div class="ml-3 text-sm font-medium">
            {{ session('error') ?? 'Terjadi kesalahan pada data Anda.' }}
        </div>
        <button type="button" onclick="closeToast('toast-error')" class="ml-auto -mx-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 inline-flex h-8 w-8">
            <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14" stroke="currentColor" stroke-width="2"><path d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
        </button>
    </div>
    @endif

</div>

<script>
    function closeToast(id) {
        const element = document.getElementById(id);
        element.style.transform = 'translateX(150%)';
        setTimeout(() => element.remove(), 500);
    }

    // Otomatis hilang dalam 5 detik
    setTimeout(() => {
        if(document.getElementById('toast-success')) closeToast('toast-success');
        if(document.getElementById('toast-error')) closeToast('toast-error');
    }, 5000);
</script>
</html>