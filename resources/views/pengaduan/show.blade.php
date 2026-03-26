@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('pengaduan.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6 transition">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Daftar
    </a>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        @if($pengaduan->foto)
            <div class="w-full h-96">
                <img src="{{ asset('storage/' . $pengaduan->foto) }}" class="w-full h-full object-cover" alt="Lampiran">
            </div>
        @endif

        <div class="p-8">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
                <div>
                    <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider 
                        {{ $pengaduan->status == 'selesai' ? 'bg-green-100 text-green-700' : ($pengaduan->status == 'proses' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">
                        {{ $pengaduan->status }}
                    </span>
                    <h1 class="text-3xl font-bold text-gray-900 mt-4 leading-tight">Laporan dari {{ $pengaduan->nama }}</h1>
                    <p class="text-gray-500 mt-1">Dikirim pada {{ $pengaduan->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>

            <hr class="border-gray-100 mb-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-2">
                    <h2 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Detail Kejadian</h2>
                    <p class="text-gray-700 leading-relaxed text-lg italic">
                        "{{ $pengaduan->detail_laporan }}"
                    </p>
                </div>
                <div class="bg-gray-50 p-6 rounded-2xl">
                    <h2 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Informasi Unit</h2>
                    <div class="flex items-center gap-3 text-gray-700 font-medium">
                        <div class="p-2 bg-blue-100 text-blue-600 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        {{ $pengaduan->unit_lapor }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection