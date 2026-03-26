@extends('layouts.admin')

@section('title', 'Ringkasan Statistik')

@section('content')
<div class="space-y-8">
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex items-center gap-5">
            <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Laporan</p>
                <h3 class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ $total }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex items-center gap-5">
            <div class="w-14 h-14 bg-slate-50 text-slate-500 rounded-2xl flex items-center justify-center shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Menunggu</p>
                <h3 class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ $menunggu }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex items-center gap-5">
            <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Proses</p>
                <h3 class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ $proses }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex items-center gap-5">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Selesai</p>
                <h3 class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ $selesai }}</h3>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-800 text-lg tracking-tight">Laporan Masuk Terbaru</h3>
                <p class="text-xs text-slate-400 mt-1 font-medium tracking-wide">5 Data aktivitas pelaporan terakhir</p>
            </div>
            <a href="{{ route('admin.index') }}" class="px-5 py-2 bg-slate-50 text-blue-600 text-xs font-bold rounded-xl hover:bg-blue-600 hover:text-white transition-all">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 text-slate-400 text-[10px] uppercase tracking-widest font-bold">
                    <tr>
                        <th class="px-8 py-4">Nama Pelapor</th>
                        <th class="px-8 py-4">Unit Terkait</th>
                        <th class="px-8 py-4">Status</th>
                        <th class="px-8 py-4">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($terbaru as $item)
                    <tr class="hover:bg-slate-50/30 transition">
                        <td class="px-8 py-5">
                            <span class="text-sm font-bold text-slate-700">{{ $item->nama }}</span>
                        </td>
                        <td class="px-8 py-5 text-sm text-slate-500 font-medium">
                            {{ $item->unit_lapor }}
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest
                                {{ $item->status == 'selesai' ? 'bg-emerald-100 text-emerald-600' : ($item->status == 'proses' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-500') }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-xs text-slate-400 font-medium">
                            {{ $item->created_at->diffForHumans() }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-10 text-center text-slate-400 italic">Data belum tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection