@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-light text-gray-800">Laporan Anda</h1>
            <p class="text-gray-500">Pantau perkembangan pengaduan yang telah Anda kirim.</p>
        </div>
    </div>
<div class="flex justify-center mb-10">
        <div class="inline-flex p-1 bg-slate-100 rounded-2xl border border-slate-200">
            <a href="{{ route('pengaduan.index') }}" class="px-6 py-2 rounded-xl text-sm font-bold transition {{ !request('status') ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500' }}">Semua</a>
            <a href="{{ route('pengaduan.index', ['status' => 'menunggu']) }}" class="px-6 py-2 rounded-xl text-sm font-bold transition {{ request('status') == 'menunggu' ? 'bg-white text-slate-700 shadow-sm' : 'text-slate-500' }}">Menunggu</a>
            <a href="{{ route('pengaduan.index', ['status' => 'proses']) }}" class="px-6 py-2 rounded-xl text-sm font-bold transition {{ request('status') == 'proses' ? 'bg-white text-amber-600 shadow-sm' : 'text-slate-500' }}">Proses</a>
            <a href="{{ route('pengaduan.index', ['status' => 'selesai']) }}" class="px-6 py-2 rounded-xl text-sm font-bold transition {{ request('status') == 'selesai' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500' }}">Selesai</a>
        </div>
    </div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($laporan as $item)
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col">
                <div class="relative h-48 overflow-hidden">
                    @if($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    
                    <div class="absolute top-4 right-4">
                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg
                            {{ $item->status == 'selesai' ? 'bg-emerald-500 text-white' : ($item->status == 'proses' ? 'bg-amber-400 text-white' : 'bg-slate-500 text-white') }}">
                            {{ $item->status }}
                        </span>
                    </div>
                </div>

                <div class="p-8 flex-1 flex flex-col">
                    <div class="mb-4">
                        <span class="text-[10px] font-bold text-blue-500 uppercase tracking-widest">{{ $item->unit_lapor }}</span>
                        <h3 class="text-xl font-bold text-slate-800 line-clamp-1 mt-1">{{ $item->nama }}</h3>
                    </div>
                    
                    <p class="text-slate-500 text-sm leading-relaxed line-clamp-3 mb-6">
                        "{{ $item->detail_laporan }}"
                    </p>

                    <div class="mt-auto pt-6 border-t border-slate-50 flex justify-between items-center text-xs text-slate-400 font-medium">
                        <span>{{ $item->created_at->diffForHumans() }}</span>
                        <div class="flex items-center gap-1 text-slate-700">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"/></svg>
                            <!-- Tracking ID: #{{ $item->id }} -->
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <div class="bg-slate-50 rounded-[3rem] p-12 border-2 border-dashed border-slate-200">
                    <p class="text-slate-400 font-bold uppercase tracking-widest text-sm">Belum ada laporan di kategori ini</p>
                    <a href="{{ route('pengaduan.create') }}" class="inline-block mt-4 text-blue-600 font-bold hover:underline">Buat Laporan Baru &rarr;</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $laporan->links() }}
    </div>
</div>
@endsection